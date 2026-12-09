# Mini-Agente Local Windows (Sisdepol / SisDP)

Permite que o **Sisdepol** (`https://sisdepol.syel.com.br`) e o **SisDP** (`https://sisdp.syel.com.br`) busquem e abram documentos locais (`.pdf`, `.doc`, `.docx`, `.xlsx`, etc.) ou pastas do Windows Explorer dentro das **pastas-mãe** autorizadas por você.

## Como usar

1. Execute `iniciar_agente.bat` (ou `python agente_local.py`).
2. Clique em **"+ Adicionar Pasta-Mãe"** e escolha a pasta da delegacia (ex.: `C:\SysDP\SysDPINQUERITO_FULL\DocumentosModelos` ou `\\SERVIDOR\Inqueritos`).
   - Você pode adicionar quantas pastas-mãe quiser.
   - A configuração fica salva em `%APPDATA%\SysDP_AgenteLocal\config.json`.
3. No site (`Sisdepol` / `SisDP`), clique no botão **Docs PC** na barra superior.

## Segurança

- O servidor local escuta **apenas** em `127.0.0.1:18765`.
- Só aceita requisições vindas de `sisdepol.syel.com.br`, `sisdp.syel.com.br` e `localhost`.
- Só lê/abre arquivos que estejam estritamente dentro das pastas-mãe cadastradas por você.

## Gerar executável único (`.exe`) opcional

```powershell
pip install pyinstaller
pyinstaller --noconsole --onefile --name "SysDP_AgenteLocal" agente_local.py
```
O `.exe` será gerado em `dist\SysDP_AgenteLocal.exe` e não exige Python instalado em outros computadores.
