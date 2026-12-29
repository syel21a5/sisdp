import os
import sys
import time
import re
import json
import argparse
from pathlib import Path
from playwright.sync_api import sync_playwright, TimeoutError as PlaywrightTimeoutError


def send_msg(success, message, status="processing", data=None):
    """Envia progresso para o PHP via STDOUT (JSON por linha)."""
    print(json.dumps({
        "success": success,
        "message": message,
        "status": status,
        "data": data
    }, ensure_ascii=False), flush=True)


def load_config():
    """Lê credenciais do STDIN (enviadas pelo PHP/FastAPI) ou do arquivo de fallback."""
    # Prioridade 1: STDIN (enviado pelo api_server.py / Controller)
    if not sys.stdin.isatty():
        try:
            line = sys.stdin.readline()
            if line:
                data = json.loads(line)
                if data.get("usuario") and data.get("senha"):
                    data["usuario"] = re.sub(r'\D', '', str(data["usuario"]))
                    return data
        except Exception:
            pass

    # Prioridade 2: Arquivo de configuração local (infopol_config.txt)
    config_file = Path(__file__).parent / "infopol_config.txt"
    if config_file.exists():
        config = {}
        with open(config_file, "r", encoding="utf-8") as f:
            for line in f:
                line = line.strip()
                if "=" in line:
                    key, val = line.split("=", 1)
                    config[key] = val
        if config.get("usuario") and config.get("senha"):
            config["usuario"] = re.sub(r'\D', '', str(config["usuario"]))
            return config

    return None


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--action', choices=['login', 'search', 'download', 'search_number', 'list_unidades'], default='download')
    parser.add_argument('--nome', default='')
    parser.add_argument('--inicio', default='')
    parser.add_argument('--fim', default='')
    parser.add_argument('--delegacia', default='')
    parser.add_argument('--output_dir', default='')
    parser.add_argument('--session_file', default='')
    parser.add_argument('--indices', default='') # Lista de índices separados por vírgula para download
    parser.add_argument('--envolvimento', default='0')
    args = parser.parse_args()

    config = load_config()
    # No modo search/download, as credenciais podem vir da sessão salva
    if not config and args.action == 'login':
        send_msg(False, "Credenciais não configuradas para login.", "error")
        sys.exit(1)

    nome_pesquisa = args.nome.strip()
    data_inicio = args.inicio.strip()
    data_fim = args.fim.strip()
    delegacia_filtro = args.delegacia.strip()
    session_file = args.session_file if args.session_file else None
    indices_selecionados = [int(i) for i in args.indices.split(',')] if args.indices else []

    # Determina pasta de destino
    if args.output_dir:
        pasta_destino = Path(args.output_dir)
    else:
        pasta_destino = Path.home() / "Desktop" / f"BOEs - {nome_pesquisa.upper()}"

    try:
        with sync_playwright() as p:
            # Configuração do Proxy via proxy_util (túnel do PC > Data Impulse)
            from proxy_util import select_proxy
            proxy_settings = select_proxy()

            # Configuração do Navegador
            browser = p.chromium.launch(headless=True, slow_mo=50, proxy=proxy_settings)
            
            # Tenta carregar sessão existente
            context_args = {
                "viewport": {'width': 1366, 'height': 768},
                "user_agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36"
            }
            if session_file and os.path.exists(session_file) and os.path.getsize(session_file) > 5 and args.action != 'login':
                context_args["storage_state"] = session_file
            
            context = browser.new_context(**context_args)
            page = context.new_page()

            # Captura diálogos nativos (alertas JavaScript da SDS) para evitar travamento
            dialog_msgs = []
            page.on("dialog", lambda d: (dialog_msgs.append(d.message), d.accept()))

            # ============================================================
            # AÇÃO: LOGIN
            # ============================================================
            if args.action == 'login':
                send_msg(True, "Acessando portal para login...", "logging_in")
                page.goto("https://infopol.sds.pe.gov.br/pernambuco/", timeout=90000, wait_until="domcontentloaded")
                
                usr_clean = re.sub(r'\D', '', str(config.get("usuario", "")))
                page.locator("input[name='usr'], input[type='text'], input[name='j_username'], input[name*='Login']").first.fill(usr_clean)
                page.locator("input[name='pwd'], input[type='password'], input[name='j_password']").first.fill(config.get("senha", ""))
                
                # Clica e aguarda a navegação ser triggada (domcontentloaded)
                try:
                    with page.expect_navigation(wait_until="domcontentloaded", timeout=40000):
                        page.locator("input[type='submit'], button:has-text('Entrar'), #btnEntrar").first.click()
                except Exception:
                    pass

                if dialog_msgs:
                    send_msg(False, f"Alerta da SDS: {dialog_msgs[-1]}", "error")
                    browser.close()
                    return

                if "j_security_check" in page.url or page.get_by_text(re.compile("usuário ou senha inválidos", re.IGNORECASE)).is_visible():
                    send_msg(False, "Falha no login: Usuário ou senha incorretos.", "error")
                    browser.close()
                    return

                if session_file:
                    os.makedirs(os.path.dirname(session_file), exist_ok=True)
                    context.storage_state(path=session_file)
                    send_msg(True, "Conectado com sucesso!", "connected")
                else:
                    send_msg(True, "Login ok (sessão não salva).", "connected")
                
                browser.close()
                return

            # ============================================================
            # AÇÃO: SEARCH_NUMBER (BUSCA DIRETA POR NÚMERO DO BOE)
            # ============================================================
            if args.action == 'list_unidades':
                page.goto("https://infopol.sds.pe.gov.br/pernambuco/PesquisaBO.do", timeout=40000, wait_until="domcontentloaded")
                opts = page.locator("select[name='tpUnidadeOperacional'] option").all()
                unidades = []
                for opt in opts:
                    v = opt.get_attribute("value")
                    t = (opt.inner_text() or "").strip()
                    if v and v != "0":
                        unidades.append({"value": v, "text": t})
                with open("/tmp/unidades_sds.json", "w", encoding="utf-8") as f:
                    json.dump(unidades, f, ensure_ascii=False, indent=2)
                send_msg(True, f"Unidades salvas: {len(unidades)}", "unidades_listed", {"total": len(unidades)})
                browser.close()
                return

            if args.action == 'search_number':
                numero_boe_alvo = args.nome.strip()
                send_msg(True, f"Buscando BOE {numero_boe_alvo} no Infopol...", "searching_number")

                # Tenta ir direto para PesquisaBO.do reaproveitando a sessão ativa (storage_state)
                try:
                    page.goto("https://infopol.sds.pe.gov.br/pernambuco/PesquisaBO.do", timeout=40000, wait_until="domcontentloaded")
                except Exception:
                    pass

                # Se não encontrou o campo numBO, a sessão expirou ou não existe -> autentica com config já carregado
                if page.locator("input[name='numBO']").count() == 0:
                    if not config or not config.get("usuario") or not config.get("senha"):
                        send_msg(False, "Sessão Infopol expirada ou credenciais não configuradas. Conecte-se em Sincronizar Infopol.", "error")
                        browser.close()
                        return

                    page.goto("https://infopol.sds.pe.gov.br/pernambuco/", timeout=40000, wait_until="domcontentloaded")
                    if "Login.do" in page.url or page.locator("input[type='password']").count() > 0:
                        usr_clean = re.sub(r'\D', '', str(config.get("usuario", "")))
                        page.locator("input[name='usr'], input[type='text'], input[name='j_username'], input[name*='Login']").first.fill(usr_clean)
                        page.locator("input[name='pwd'], input[type='password'], input[name='j_password']").first.fill(config["senha"])
                        try:
                            with page.expect_navigation(wait_until="domcontentloaded", timeout=40000):
                                page.locator("input[type='submit'], button:has-text('Entrar'), #btnEntrar").first.click()
                        except Exception:
                            pass

                    if session_file:
                        try:
                            os.makedirs(os.path.dirname(session_file), exist_ok=True)
                            context.storage_state(path=session_file)
                        except Exception:
                            pass

                    page.goto("https://infopol.sds.pe.gov.br/pernambuco/PesquisaBO.do", timeout=40000, wait_until="domcontentloaded")

                if page.locator("input[name='numBO']").count() == 0:
                    send_msg(False, "Não foi possível acessar a tela de pesquisa do Infopol (verifique login/túnel).", "error")
                    browser.close()
                    return

                # Preencher o número do BOE no campo de número
                page.locator("input[name='numBO']").fill(numero_boe_alvo)

                # Clicar Pesquisar
                try:
                    button_pesquisar = page.get_by_role("button", name="Pesquisar")
                    button_pesquisar.click()
                except Exception:
                    page.locator("input.defaultButton[value='Pesquisar']").click()

                page.wait_for_selector("text=TOTAL DE BOLETINS", timeout=30000)

                # Verificar se encontrou o boletim
                links = page.get_by_text("Completo", exact=True).all()
                if len(links) == 0:
                    send_msg(False, f"BOE {numero_boe_alvo} não localizado no Infopol.", "not_found")
                    browser.close()
                    return

                send_msg(True, "BOE localizado! Abrindo ocorrência para extração...", "extracting")

                # Clicar no link 'Completo' para abrir o popup e extrair o texto/conteúdo estruturado
                with context.expect_page() as popup_info:
                    links[0].click()

                popup = popup_info.value
                popup.wait_for_load_state("domcontentloaded")
                try:
                    popup.wait_for_selector("text=BOLETIM DE OCORR", timeout=15000)
                except Exception:
                    pass
                try:
                    popup.wait_for_load_state("networkidle", timeout=8000)
                except Exception:
                    pass

                # Captura o texto do popup separando spans adjacentes que colariam rua+cidade sem espaço
                texto_boe = popup.evaluate("""() => {
                    document.querySelectorAll('span, font').forEach(el => {
                        const next = el.nextSibling;
                        if (next && next.nodeType === 1 && el.textContent && next.textContent) {
                            const a = el.textContent;
                            const b = next.textContent;
                            if (!/\\s$/.test(a) && !/^[,;:\\s\\)\\/]/.test(b)) {
                                el.insertAdjacentText('afterend', ', ');
                            }
                        }
                    });
                    return document.body.innerText;
                }""")
                popup.close()

                send_msg(True, "Dados do BOE baixados do Infopol com sucesso!", "success_extracted", {
                    "numero_boe": numero_boe_alvo,
                    "texto": texto_boe
                })
                browser.close()
                return
            if args.action == 'search':
                send_msg(True, "Navegando para pesquisa...", "searching")
                try:
                    page.goto("https://infopol.sds.pe.gov.br/pernambuco/PesquisaBO.do", timeout=40000, wait_until="domcontentloaded")
                except Exception:
                    try:
                        menu_proc = page.get_by_text("PROCEDIMENTOS")
                        menu_proc.hover()
                        link_pesquisa = page.get_by_text("Pesquisa de BO")
                        with page.expect_navigation(wait_until="domcontentloaded", timeout=60000):
                            link_pesquisa.click()
                    except Exception:
                        pass
                
                # Se não carregou o campo de pesquisa, a sessão está expirada ou deslogada
                if page.locator("input[name='nomeEnvolvido']").count() == 0:
                    send_msg(True, "Sessão na SDS expirou por inatividade. Reautenticando automaticamente...", "reauthenticating")
                    if not config or not config.get("usuario") or not config.get("senha"):
                        config = load_config()
                    if config and config.get("usuario") and config.get("senha"):
                        page.goto("https://infopol.sds.pe.gov.br/pernambuco/", timeout=40000, wait_until="domcontentloaded")
                        usr_clean = re.sub(r'\D', '', str(config.get("usuario", "")))
                        page.locator("input[name='usr'], input[type='text'], input[name='j_username'], input[name*='Login']").first.fill(usr_clean)
                        page.locator("input[name='pwd'], input[type='password'], input[name='j_password']").first.fill(config["senha"])
                        try:
                            with page.expect_navigation(wait_until="domcontentloaded", timeout=40000):
                                page.locator("input[type='submit'], button:has-text('Entrar'), #btnEntrar").first.click()
                        except Exception:
                            pass
                        if session_file:
                            try:
                                os.makedirs(os.path.dirname(session_file), exist_ok=True)
                                context.storage_state(path=session_file)
                            except Exception:
                                pass
                        page.goto("https://infopol.sds.pe.gov.br/pernambuco/PesquisaBO.do", timeout=40000, wait_until="domcontentloaded")
                    else:
                        send_msg(False, "Sessão expirada. Por favor, conecte-se novamente.", "expired")
                        browser.close()
                        return

                # Preencher Nome
                try:
                    label_nome = page.get_by_text("Nome do envolvido:", exact=False).first
                    label_nome.locator("xpath=following::input[1]").fill(nome_pesquisa)
                except Exception:
                    try:
                        page.locator("input[name='nomeEnvolvido']").fill(nome_pesquisa)
                    except Exception:
                        send_msg(False, "Não foi possível localizar o campo 'Nome do envolvido'.", "error")
                        browser.close()
                        return

                # Seleciona Tipo(s) de Envolvimento (Multi-seleção suportada, ex: "6,7")
                codigos_env = [c.strip() for c in str(getattr(args, 'envolvimento', '0') or '0').split(',') if c.strip()]
                if not codigos_env or '0' in codigos_env:
                    codigos_env = ['0']

                nome_codigos = {
                    '0': 'Todos', '6': 'Autor/Agente', '7': 'Suspeito', '9': 'Capturado',
                    '10': 'Autor-Vítima', '3': 'Vítima', '4': 'Testemunha', '8': 'Noticiante',
                    '11': 'Proprietário', '12': 'Preposto', '1': 'Outro'
                }

                results = []
                vistos_bo = set()

                for idx_c, cod in enumerate(codigos_env):
                    lbl = nome_codigos.get(str(cod), f"Cód. {cod}")
                    if len(codigos_env) > 1:
                        send_msg(True, f"Consultando SDS para {lbl} ({idx_c+1}/{len(codigos_env)})...", "searching")
                    else:
                        send_msg(True, f"Consultando base SDS ({lbl})...", "searching")

                    # Se for a 2ª iteração ou posterior, navega de volta para PesquisaBO.do
                    if idx_c > 0:
                        page.goto("https://infopol.sds.pe.gov.br/pernambuco/PesquisaBO.do", timeout=40000, wait_until="domcontentloaded")

                    # Preencher Nome
                    try:
                        page.locator("input[name='nomeEnvolvido']").fill(nome_pesquisa)
                    except Exception:
                        try:
                            label_nome = page.get_by_text("Nome do envolvido:", exact=False).first
                            label_nome.locator("xpath=following::input[1]").fill(nome_pesquisa)
                        except Exception:
                            pass

                    # Seleciona Tipo de Envolvimento
                    try:
                        select_env = page.locator("select[name='tpEnvolvido']")
                        if select_env.count() > 0:
                            select_env.select_option(value=str(cod))
                    except Exception:
                        pass

                    # Preencher Unidade (Delegacia específica ou Seccional / DESEC)
                    is_desec = False
                    desec_codigos_boe = set()
                    if delegacia_filtro:
                        if str(delegacia_filtro).startswith("DESEC_"):
                            is_desec = True
                            try:
                                with open("/www/wwwroot/sisdepol.syel.com.br/public/data_circunscricoes_pe.json") as f:
                                    cat = json.load(f)
                                for item in cat:
                                    if item.get("filtro_infopol") == delegacia_filtro:
                                        desec_codigos_boe = set(item.get("codigos_boe", []))
                                        break
                            except Exception:
                                pass
                            # Na SDS, para buscar a DESEC inteira, fazemos busca ampla e filtramos os BOEs
                            try:
                                select_unidade = page.locator("select[name='tpUnidadeOperacional']")
                                if select_unidade.count() > 0:
                                    select_unidade.select_option(value="0")
                            except Exception:
                                pass
                        else:
                            try:
                                select_unidade = page.locator("select[name='tpUnidadeOperacional']")
                                if select_unidade.count() > 0:
                                    selected = False
                                    for opt in select_unidade.locator("option").all():
                                        v = opt.get_attribute("value")
                                        if v == str(delegacia_filtro):
                                            select_unidade.select_option(value=v)
                                            selected = True
                                            break
                                    if not selected:
                                        for opt in select_unidade.locator("option").all():
                                            if delegacia_filtro in (opt.inner_text() or ""):
                                                select_unidade.select_option(value=opt.get_attribute("value"))
                                                break
                            except Exception:
                                pass

                    # Preencher Datas
                    if data_inicio:
                        try: page.locator("#dtRegistroDe").fill(data_inicio)
                        except: pass
                    if data_fim:
                        try: page.locator("#dtRegistroAte").fill(data_fim)
                        except: pass

                    # Clicar Pesquisar
                    try:
                        with page.expect_navigation(wait_until="domcontentloaded", timeout=40000):
                            page.locator("input[value='Pesquisar']").first.click()
                    except Exception:
                        try:
                            page.locator("input.defaultButton[value='Pesquisar'], button:has-text('Pesquisar')").first.click()
                        except Exception:
                            pass

                    try:
                        page.wait_for_function(
                            "() => document.body.innerText.includes('TOTAL DE BOLETINS') || " +
                            "document.body.innerText.includes('NÃO EXISTEM BOLETINS') || " +
                            "document.body.innerText.includes('Não existem registros') || " +
                            "document.body.innerText.includes('Não existem registros para os filtros') || " +
                            "document.body.innerText.includes('Erro de sistema') || " +
                            "document.body.innerText.includes('0 registro')",
                            timeout=15000
                        )
                    except Exception:
                        pass

                    links = page.get_by_text("Completo", exact=True).all()
                    for link in links:
                        try:
                            row = link.locator("xpath=ancestor::tr[1]")
                            cells = row.locator("td").all()
                            if len(cells) >= 6:
                                bo_num = cells[0].inner_text().strip()
                                if bo_num and "TOTAL" not in bo_num.upper() and bo_num not in vistos_bo:
                                    # Se foi filtrado por DESEC, verifica se a delegacia no BOE pertence à DESEC
                                    if is_desec and desec_codigos_boe:
                                        cod_unidade = bo_num[3:7] if len(bo_num) >= 7 else ""
                                        if cod_unidade not in desec_codigos_boe:
                                            continue  # Ignora ocorrência fora da DESEC
                                    
                                    vistos_bo.add(bo_num)
                                    item = {
                                        "index": len(results),
                                        "numero": bo_num
                                    }
                                    results.append(item)
                                    send_msg(True, f"Localizado {bo_num} ({lbl})...", "partial_result", {"item": item, "current": len(results), "total": len(results)})
                        except Exception:
                            pass

                if len(results) == 0:
                    send_msg(False, "Nenhum resultado encontrado.", "no_results")
                    browser.close()
                    return

                send_msg(True, f"Concluído! {len(results)} boletins localizados.", "search_finished", {})
                browser.close()
                return

            # ============================================================
            # AÇÃO: DOWNLOAD (BAIXAR SELECIONADOS)
            # ============================================================
            if args.action == 'download':
                # Re-executa a pesquisa para chegar na lista (necessário pois o INFOPOL é stateful)
                page.goto("https://infopol.sds.pe.gov.br/pernambuco/PesquisaBO.do", timeout=40000, wait_until="domcontentloaded")
                if "Login.do" in page.url or page.locator("input[name='pwd'], input[type='password']").count() > 0:
                    send_msg(True, "Sessão na SDS expirou. Reautenticando para download...", "reauthenticating")
                    if not config or not config.get("usuario") or not config.get("senha"):
                        config = load_config()
                    if config and config.get("usuario") and config.get("senha"):
                        usr_clean = re.sub(r'\D', '', str(config.get("usuario", "")))
                        page.locator("input[name='usr'], input[type='text'], input[name='j_username'], input[name*='Login']").first.fill(usr_clean)
                        page.locator("input[name='pwd'], input[type='password'], input[name='j_password']").first.fill(config["senha"])
                        try:
                            with page.expect_navigation(wait_until="domcontentloaded", timeout=40000):
                                page.locator("input[type='submit'], button:has-text('Entrar'), #btnEntrar").first.click()
                        except Exception:
                            pass
                        page.goto("https://infopol.sds.pe.gov.br/pernambuco/PesquisaBO.do", timeout=40000, wait_until="domcontentloaded")
                
                # Preencher e pesquisar novamente (resumido)
                label_nome = page.get_by_text("Nome do envolvido:", exact=False).first
                label_nome.locator("xpath=following::input[1]").fill(nome_pesquisa)
                if data_inicio: page.locator("#dtRegistroDe").first.fill(data_inicio)
                if data_fim: page.locator("#dtRegistroAte").first.fill(data_fim)
                page.get_by_role("button", name="Pesquisar").click()
                page.wait_for_selector("text=TOTAL DE BOLETINS")

                links = page.get_by_text("Completo", exact=True).all()
                
                pasta_destino.mkdir(parents=True, exist_ok=True)
                downloaded_count = 0

                for idx in indices_selecionados:
                    if idx >= len(links): continue
                    
                    send_msg(True, f"Baixando item {idx+1}...", "downloading", {"current": downloaded_count + 1, "total": len(indices_selecionados)})
                    link = links[idx]
                    
                    # Tenta capturar o número do BO diretamente da tabela
                    numero_bo = ""
                    try:
                        row = link.locator("xpath=ancestor::tr[1]")
                        cells = row.locator("td").all()
                        if len(cells) >= 6:
                            numero_bo = cells[0].inner_text().strip()
                    except Exception: pass

                    with context.expect_page() as popup_info:
                        link.click()
                    
                    popup = popup_info.value
                    try:
                        popup.wait_for_load_state("load", timeout=30000)
                        popup.wait_for_timeout(500) # Pequena margem de segurança visual para gerar PDF

                        # Fallback agressivo por Regex se não achar pela Tabela (Formato: numérico seguido de letras e números)
                        if not numero_bo:
                            bo_match = re.search(r'\b\d+[A-Za-z]\d+\b', popup.content())
                            numero_bo = bo_match.group(0).upper() if bo_match else f"Item_Desconhecido_{idx+1}"

                        nome_pdf = f"BOE - {numero_bo}.pdf"
                        
                        popup.pdf(path=str(pasta_destino / nome_pdf), format="A4", print_background=True)
                        downloaded_count += 1
                        popup.close()
                    except Exception as e:
                        send_msg(True, f"Erro ao baixar item {idx+1}: {str(e)}", "warning")
                        if not popup.is_closed(): popup.close()

                send_msg(True, "Downloads concluídos!", "finished", {"total": downloaded_count})
                browser.close()
                return

    except Exception as e:
        send_msg(False, f"Erro crítico: {str(e)}", "error")
        try:
            if 'browser' in locals() and browser: browser.close()
        except: pass


if __name__ == "__main__":
    main()
