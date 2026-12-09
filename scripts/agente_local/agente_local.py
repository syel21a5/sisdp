"""
Mini-Agente Local Windows para Sisdepol / SisDP.

Permite que o site web (https://sisdepol.syel.com.br e https://sisdp.syel.com.br)
localize e abra documentos locais (.pdf, .doc, .docx, etc.) ou pastas no Windows
Explorer a partir das pastas-mãe autorizadas pelo usuário.
"""

from __future__ import annotations

import argparse
import json
import mimetypes
import os
import queue
import re
import subprocess
import sys
import threading
import unicodedata
from datetime import datetime
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path
from typing import Any
from urllib.parse import parse_qs, urlparse

import tkinter as tk
from tkinter import filedialog, messagebox, ttk

APP_NAME = "SysDP Agente Local"
APP_VERSION = "1.0.0"
DEFAULT_PORT = 18765
DEFAULT_EXTENSIONS = [
    ".pdf",
    ".doc",
    ".docx",
    ".odt",
    ".xls",
    ".xlsx",
    ".txt",
    ".rtf",
    ".jpg",
    ".jpeg",
    ".png",
]
ALLOWED_ORIGIN_PATTERNS = (
    re.compile(r"^https?://(www\.)?sisdepol\.syel\.com\.br$"),
    re.compile(r"^https?://(www\.)?sisdp\.syel\.com\.br$"),
    re.compile(r"^http://localhost(:\d+)?$"),
    re.compile(r"^http://127\.0\.0\.1(:\d+)?$"),
)


def normalize_text(value: str) -> str:
    """Remove acentos e converte para minúsculas para busca flexível."""
    nfkd = unicodedata.normalize("NFKD", value or "")
    no_accents = "".join(ch for ch in nfkd if not unicodedata.combining(ch))
    return no_accents.lower()


def get_config_path() -> Path:
    appdata = os.environ.get("APPDATA")
    if appdata:
        base = Path(appdata) / "SysDP_AgenteLocal"
    else:
        base = Path.home() / ".sysdp_agente_local"
    base.mkdir(parents=True, exist_ok=True)
    return base / "config.json"


class AgentConfig:
    """Gerencia configuração persistente das pastas-mãe e porta."""

    def __init__(self, path: Path) -> None:
        self.path = path
        self.lock = threading.Lock()
        self.port: int = DEFAULT_PORT
        self.roots: list[str] = []
        self.extensions: list[str] = list(DEFAULT_EXTENSIONS)
        self.max_results: int = 150
        self.load()

    def load(self) -> None:
        with self.lock:
            if not self.path.exists():
                self._save_unlocked()
                return
            try:
                data = json.loads(self.path.read_text(encoding="utf-8"))
                self.port = int(data.get("port", DEFAULT_PORT))
                raw_roots = data.get("roots", [])
                self.roots = [str(Path(r)) for r in raw_roots if str(r).strip()]
                raw_exts = data.get("extensions", DEFAULT_EXTENSIONS)
                self.extensions = [
                    e.lower() if e.startswith(".") else f".{e.lower()}"
                    for e in raw_exts
                    if str(e).strip()
                ]
                self.max_results = int(data.get("max_results", 150))
            except Exception:
                self._save_unlocked()

    def _save_unlocked(self) -> None:
        payload = {
            "port": self.port,
            "roots": self.roots,
            "extensions": self.extensions,
            "max_results": self.max_results,
        }
        self.path.write_text(
            json.dumps(payload, indent=2, ensure_ascii=False),
            encoding="utf-8",
        )

    def add_root(self, folder: str) -> tuple[bool, str]:
        cleaned = str(Path(folder).resolve()) if os.path.exists(folder) else folder.strip()
        if not cleaned:
            return False, "Pasta inválida."
        with self.lock:
            existing_norm = {r.lower() for r in self.roots}
            if cleaned.lower() in existing_norm:
                return False, "Esta pasta já está cadastrada."
            self.roots.append(cleaned)
            self._save_unlocked()
            return True, cleaned

    def remove_root(self, folder: str) -> bool:
        target = folder.strip().lower()
        with self.lock:
            before = len(self.roots)
            self.roots = [r for r in self.roots if r.lower() != target]
            if len(self.roots) != before:
                self._save_unlocked()
                return True
            return False

    def snapshot(self) -> dict[str, Any]:
        with self.lock:
            return {
                "port": self.port,
                "roots": list(self.roots),
                "extensions": list(self.extensions),
                "max_results": self.max_results,
            }


def is_path_within_roots(target_path: str, roots: list[str]) -> Path | None:
    """Garante que o caminho alvo esteja dentro de uma das pastas-mãe autorizadas."""
    if not target_path or not roots:
        return None
    try:
        resolved_target = Path(target_path).resolve()
    except Exception:
        return None

    for root in roots:
        try:
            resolved_root = Path(root).resolve()
            if resolved_target == resolved_root or resolved_root in resolved_target.parents:
                return resolved_target
        except Exception:
            continue
    return None


def search_documents(
    roots: list[str],
    extensions: list[str],
    query: str = "",
    ext_filter: str = "",
    limit: int = 120,
) -> dict[str, Any]:
    """Busca arquivos nas pastas-mãe por nome/caminho e filtra por extensão."""
    tokens = [t for t in normalize_text(query).split() if t]
    allowed_exts = set(extensions)

    if ext_filter == "pdf":
        allowed_exts = {".pdf"}
    elif ext_filter == "word":
        allowed_exts = {".doc", ".docx", ".odt", ".rtf"}
    elif ext_filter == "planilha":
        allowed_exts = {".xls", ".xlsx"}

    results: list[dict[str, Any]] = []
    scanned_files = 0
    truncated = False

    for root_str in roots:
        root_path = Path(root_str)
        if not root_path.exists() or not root_path.is_dir():
            continue

        for dirpath, dirnames, filenames in os.walk(root_path):
            # Ignora pastas ocultas/temporárias
            dirnames[:] = [
                d for d in dirnames
                if not d.startswith(".") and d.lower() not in {"$recycle.bin", "system volume information"}
            ]

            for fname in filenames:
                if fname.startswith("~$") or fname.startswith("."):
                    continue

                ext = Path(fname).suffix.lower()
                if allowed_exts and ext not in allowed_exts:
                    continue

                scanned_files += 1
                full_path = Path(dirpath) / fname

                try:
                    rel_path = str(full_path.relative_to(root_path))
                except Exception:
                    rel_path = fname

                haystack = normalize_text(f"{fname} {rel_path}")
                if tokens and not all(tok in haystack for tok in tokens):
                    continue

                try:
                    stat = full_path.stat()
                    size_bytes = stat.st_size
                    mtime = stat.st_mtime
                except OSError:
                    size_bytes = 0
                    mtime = 0.0

                results.append(
                    {
                        "name": fname,
                        "ext": ext.lstrip("."),
                        "path": str(full_path),
                        "folder": str(full_path.parent),
                        "root": str(root_path),
                        "relative": rel_path,
                        "size": size_bytes,
                        "modified_ts": mtime,
                        "modified": datetime.fromtimestamp(mtime).strftime("%d/%m/%Y %H:%M") if mtime else "",
                    }
                )

                if len(results) >= limit * 3:
                    truncated = True
                    break
            if truncated:
                break
        if truncated:
            break

    # Ordena pelos modificados mais recentemente
    results.sort(key=lambda item: item["modified_ts"], reverse=True)
    return {
        "ok": True,
        "total": len(results[:limit]),
        "truncated": truncated or len(results) > limit,
        "scanned": scanned_files,
        "items": results[:limit],
    }


def make_handler(config: AgentConfig, gui_bridge: "GuiBridge"):
    class AgentHTTPHandler(BaseHTTPRequestHandler):
        protocol_version = "HTTP/1.1"

        def log_message(self, format: str, *args: Any) -> None:
            # Silencia log padrão no stderr; usamos o log da GUI
            return

        def _allowed_origin(self) -> str | None:
            origin = self.headers.get("Origin", "").strip()
            if not origin:
                return None
            for pattern in ALLOWED_ORIGIN_PATTERNS:
                if pattern.match(origin):
                    return origin
            return None

        def _send_cors_headers(self) -> None:
            origin = self._allowed_origin()
            if origin:
                self.send_header("Access-Control-Allow-Origin", origin)
                self.send_header("Vary", "Origin")
            self.send_header("Access-Control-Allow-Methods", "GET, POST, OPTIONS")
            self.send_header("Access-Control-Allow-Headers", "Content-Type, X-Sisdp-Token")
            self.send_header("Access-Control-Allow-Private-Network", "true")

        def _send_json(self, status: int, payload: dict[str, Any]) -> None:
            body = json.dumps(payload, ensure_ascii=False).encode("utf-8")
            self.send_response(status)
            self._send_cors_headers()
            self.send_header("Content-Type", "application/json; charset=utf-8")
            self.send_header("Content-Length", str(len(body)))
            self.end_headers()
            self.wfile.write(body)

        def _read_json_body(self) -> dict[str, Any]:
            length = int(self.headers.get("Content-Length", "0") or "0")
            if length <= 0:
                return {}
            raw = self.rfile.read(length)
            try:
                return json.loads(raw.decode("utf-8"))
            except Exception:
                return {}

        def _ensure_origin_allowed(self) -> bool:
            origin = self.headers.get("Origin", "").strip()
            if origin and self._allowed_origin() is None:
                self._send_json(403, {"ok": False, "error": f"Origem não autorizada: {origin}"})
                return False
            return True

        def do_OPTIONS(self) -> None:
            self.send_response(204)
            self._send_cors_headers()
            self.send_header("Content-Length", "0")
            self.end_headers()

        def do_GET(self) -> None:
            if not self._ensure_origin_allowed():
                return

            parsed = urlparse(self.path)
            qs = parse_qs(parsed.query)
            snap = config.snapshot()

            if parsed.path == "/health":
                self._send_json(
                    200,
                    {
                        "ok": True,
                        "app": APP_NAME,
                        "version": APP_VERSION,
                        "port": snap["port"],
                        "roots_count": len(snap["roots"]),
                        "roots": [
                            {"path": r, "exists": Path(r).exists()} for r in snap["roots"]
                        ],
                    },
                )
                return

            if parsed.path == "/roots":
                self._send_json(
                    200,
                    {
                        "ok": True,
                        "roots": [
                            {"path": r, "exists": Path(r).exists()} for r in snap["roots"]
                        ],
                    },
                )
                return

            if parsed.path == "/search":
                q = (qs.get("q", [""])[0] or "").strip()
                ext = (qs.get("ext", [""])[0] or "").strip().lower()
                try:
                    limit = min(max(int(qs.get("limit", [snap["max_results"]])[0]), 1), 300)
                except Exception:
                    limit = snap["max_results"]

                data = search_documents(
                    roots=snap["roots"],
                    extensions=snap["extensions"],
                    query=q,
                    ext_filter=ext,
                    limit=limit,
                )
                gui_bridge.log(f"Busca '{q or '*'}' ({ext or 'todos'}): {data['total']} arquivo(s)")
                self._send_json(200, data)
                return

            if parsed.path == "/view":
                raw_path = (qs.get("path", [""])[0] or "").strip()
                resolved = is_path_within_roots(raw_path, snap["roots"])
                if not resolved or not resolved.exists() or not resolved.is_file():
                    self._send_json(404, {"ok": False, "error": "Arquivo não encontrado ou fora das pastas-mãe."})
                    return

                mime, _ = mimetypes.guess_type(str(resolved))
                mime = mime or "application/octet-stream"
                data = resolved.read_bytes()
                self.send_response(200)
                self._send_cors_headers()
                self.send_header("Content-Type", mime)
                self.send_header("Content-Disposition", f'inline; filename="{resolved.name}"')
                self.send_header("Content-Length", str(len(data)))
                self.end_headers()
                self.wfile.write(data)
                gui_bridge.log(f"Visualizado no navegador: {resolved.name}")
                return

            self._send_json(404, {"ok": False, "error": "Endpoint não encontrado."})

        def do_POST(self) -> None:
            if not self._ensure_origin_allowed():
                return

            parsed = urlparse(self.path)
            body = self._read_json_body()
            snap = config.snapshot()

            if parsed.path == "/roots/pick":
                selected = gui_bridge.pick_folder_sync(timeout=60.0)
                if not selected:
                    self._send_json(200, {"ok": False, "cancelled": True, "message": "Nenhuma pasta selecionada."})
                    return
                added, msg = config.add_root(selected)
                gui_bridge.refresh_roots()
                if added:
                    gui_bridge.log(f"Pasta-mãe adicionada via site: {msg}")
                self._send_json(
                    200,
                    {
                        "ok": added,
                        "path": msg if added else selected,
                        "message": "Pasta adicionada com sucesso." if added else msg,
                        "roots": [
                            {"path": r, "exists": Path(r).exists()} for r in config.snapshot()["roots"]
                        ],
                    },
                )
                return

            if parsed.path == "/roots/remove":
                target = str(body.get("path", "")).strip()
                removed = config.remove_root(target)
                gui_bridge.refresh_roots()
                if removed:
                    gui_bridge.log(f"Pasta-mãe removida via site: {target}")
                self._send_json(
                    200,
                    {
                        "ok": removed,
                        "roots": [
                            {"path": r, "exists": Path(r).exists()} for r in config.snapshot()["roots"]
                        ],
                    },
                )
                return

            if parsed.path == "/open":
                raw_path = str(body.get("path", "")).strip()
                resolved = is_path_within_roots(raw_path, snap["roots"])
                if not resolved or not resolved.exists():
                    self._send_json(404, {"ok": False, "error": "Caminho não encontrado ou fora das pastas autorizadas."})
                    return
                try:
                    os.startfile(str(resolved))  # type: ignore[attr-defined]
                    gui_bridge.log(f"Aberto no Windows: {resolved.name}")
                    self._send_json(200, {"ok": True, "path": str(resolved)})
                except Exception as exc:
                    self._send_json(500, {"ok": False, "error": str(exc)})
                return

            if parsed.path == "/reveal":
                raw_path = str(body.get("path", "")).strip()
                resolved = is_path_within_roots(raw_path, snap["roots"])
                if not resolved or not resolved.exists():
                    self._send_json(404, {"ok": False, "error": "Caminho não encontrado ou fora das pastas autorizadas."})
                    return
                try:
                    if resolved.is_file():
                        subprocess.Popen(["explorer", "/select,", str(resolved)])
                    else:
                        os.startfile(str(resolved))  # type: ignore[attr-defined]
                    gui_bridge.log(f"Explorer aberto para: {resolved.name}")
                    self._send_json(200, {"ok": True, "path": str(resolved)})
                except Exception as exc:
                    self._send_json(500, {"ok": False, "error": str(exc)})
                return

            self._send_json(404, {"ok": False, "error": "Endpoint não encontrado."})

    return AgentHTTPHandler


class GuiBridge:
    """Ponte thread-safe entre o servidor HTTP e a interface Tkinter."""

    def __init__(self) -> None:
        self.actions: queue.Queue[tuple[str, Any]] = queue.Queue()

    def log(self, message: str) -> None:
        self.actions.put(("log", message))

    def refresh_roots(self) -> None:
        self.actions.put(("refresh_roots", None))

    def pick_folder_sync(self, timeout: float = 60.0) -> str | None:
        event = threading.Event()
        box: dict[str, str | None] = {"path": None}
        self.actions.put(("pick_folder", (event, box)))
        event.wait(timeout=timeout)
        return box["path"]


class AgentWindow:
    """Janela principal de gerenciamento do Agente Local."""

    def __init__(self, config: AgentConfig, bridge: GuiBridge, minimized: bool = False) -> None:
        self.config = config
        self.bridge = bridge

        self.root = tk.Tk()
        self.root.title(f"{APP_NAME} v{APP_VERSION}")
        self.root.geometry("680x440")
        self.root.minsize(580, 380)

        self._build_ui()
        self.refresh_roots()
        self.append_log(f"Agente ativo em http://127.0.0.1:{self.config.port}")
        if minimized:
            self.root.iconify()

        self.root.after(150, self._poll_bridge)

    def _build_ui(self) -> None:
        main = ttk.Frame(self.root, padding=14)
        main.pack(fill=tk.BOTH, expand=True)

        header = ttk.Frame(main)
        header.pack(fill=tk.X, pady=(0, 10))

        ttk.Label(
            header,
            text=f"{APP_NAME} — Documentos Locais (Sisdepol / SisDP)",
            font=("Segoe UI", 12, "bold"),
        ).pack(side=tk.LEFT)

        ttk.Label(
            header,
            text=f"● Online (127.0.0.1:{self.config.port})",
            foreground="#198754",
            font=("Segoe UI", 9, "bold"),
        ).pack(side=tk.RIGHT)

        ttk.Label(
            main,
            text="Pastas-mãe autorizadas (o site busca e abre PDFs, DOCs e arquivos dentro destas pastas):",
            font=("Segoe UI", 9),
        ).pack(anchor=tk.W, pady=(0, 6))

        list_frame = ttk.Frame(main)
        list_frame.pack(fill=tk.BOTH, expand=True)

        self.listbox = tk.Listbox(list_frame, font=("Consolas", 9), height=7, selectmode=tk.SINGLE)
        self.listbox.pack(side=tk.LEFT, fill=tk.BOTH, expand=True)

        scroll = ttk.Scrollbar(list_frame, orient=tk.VERTICAL, command=self.listbox.yview)
        scroll.pack(side=tk.RIGHT, fill=tk.Y)
        self.listbox.configure(yscrollcommand=scroll.set)

        btns = ttk.Frame(main)
        btns.pack(fill=tk.X, pady=8)

        ttk.Button(btns, text="+ Adicionar Pasta-Mãe", command=self._on_add).pack(side=tk.LEFT, padx=(0, 6))
        ttk.Button(btns, text="Remover Selecionada", command=self._on_remove).pack(side=tk.LEFT, padx=(0, 6))
        ttk.Button(btns, text="Abrir Pasta no Explorer", command=self._on_open_folder).pack(side=tk.LEFT, padx=(0, 6))
        ttk.Button(btns, text="Minimizar", command=self.root.iconify).pack(side=tk.RIGHT)

        ttk.Label(main, text="Registro de atividades:", font=("Segoe UI", 9, "bold")).pack(anchor=tk.W, pady=(4, 2))
        self.log_text = tk.Text(main, height=7, font=("Consolas", 8), state=tk.DISABLED, bg="#f8f9fa")
        self.log_text.pack(fill=tk.X)

    def refresh_roots(self) -> None:
        self.listbox.delete(0, tk.END)
        for folder in self.config.snapshot()["roots"]:
            suffix = "" if Path(folder).exists() else "  [PASTA NÃO ENCONTRADA]"
            self.listbox.insert(tk.END, f"{folder}{suffix}")

    def append_log(self, msg: str) -> None:
        stamp = datetime.now().strftime("%H:%M:%S")
        self.log_text.configure(state=tk.NORMAL)
        self.log_text.insert(tk.END, f"[{stamp}] {msg}\n")
        self.log_text.see(tk.END)
        self.log_text.configure(state=tk.DISABLED)

    def _on_add(self) -> None:
        folder = filedialog.askdirectory(title="Selecione a Pasta-Mãe de Documentos")
        if not folder:
            return
        added, msg = self.config.add_root(folder)
        if added:
            self.refresh_roots()
            self.append_log(f"Pasta adicionada: {msg}")
        else:
            messagebox.showinfo(APP_NAME, msg)

    def _on_remove(self) -> None:
        sel = self.listbox.curselection()
        if not sel:
            return
        raw = self.listbox.get(sel[0]).replace("  [PASTA NÃO ENCONTRADA]", "")
        if self.config.remove_root(raw):
            self.refresh_roots()
            self.append_log(f"Pasta removida: {raw}")

    def _on_open_folder(self) -> None:
        sel = self.listbox.curselection()
        if not sel:
            return
        raw = self.listbox.get(sel[0]).replace("  [PASTA NÃO ENCONTRADA]", "")
        if Path(raw).exists():
            os.startfile(raw)  # type: ignore[attr-defined]
        else:
            messagebox.showwarning(APP_NAME, "Pasta não encontrada neste computador.")

    def _poll_bridge(self) -> None:
        while True:
            try:
                action, payload = self.bridge.actions.get_nowait()
            except queue.Empty:
                break

            if action == "log":
                self.append_log(str(payload))
            elif action == "refresh_roots":
                self.refresh_roots()
            elif action == "pick_folder":
                event, box = payload
                try:
                    self.root.deiconify()
                    self.root.lift()
                    self.root.attributes("-topmost", True)
                    self.root.after(200, lambda: self.root.attributes("-topmost", False))
                    chosen = filedialog.askdirectory(
                        parent=self.root,
                        title="Escolha uma Pasta-Mãe para o Sisdepol / SisDP",
                    )
                    box["path"] = chosen or None
                finally:
                    event.set()

        self.root.after(150, self._poll_bridge)

    def run(self) -> None:
        self.root.mainloop()


def main() -> None:
    parser = argparse.ArgumentParser(description=APP_NAME)
    parser.add_argument("--minimized", action="store_true", help="Inicia minimizado na barra de tarefas.")
    args = parser.parse_args()

    config = AgentConfig(get_config_path())
    bridge = GuiBridge()

    handler_cls = make_handler(config, bridge)
    server = ThreadingHTTPServer(("127.0.0.1", config.port), handler_cls)
    srv_thread = threading.Thread(target=server.serve_forever, daemon=True)
    srv_thread.start()

    window = AgentWindow(config, bridge, minimized=args.minimized)
    try:
        window.run()
    finally:
        server.shutdown()


if __name__ == "__main__":
    main()
