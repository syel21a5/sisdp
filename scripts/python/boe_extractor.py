import sys
import json
import os
import time
import re
import subprocess
import socket
import unicodedata
import urllib.request
import urllib.error

# --- PATCH DE REDE (Força IPv4 em servidores VPS Linux) ---
old_getaddrinfo = socket.getaddrinfo
def new_getaddrinfo(*args, **kwargs):
    responses = old_getaddrinfo(*args, **kwargs)
    return [res for res in responses if res[0] == socket.AF_INET]
socket.getaddrinfo = new_getaddrinfo

# --- Configuração de Ambiente (Apenas Windows) ---
if os.name == 'nt':
    try:
        import site
        user_site = site.getusersitepackages()
        if user_site and user_site not in sys.path:
            sys.path.append(user_site)
        appdata = os.environ.get('APPDATA')
        if appdata:
            py_ver = f"Python{sys.version_info.major}{sys.version_info.minor}"
            hard_path = os.path.join(appdata, "Python", py_ver, "site-packages")
            if os.path.exists(hard_path) and hard_path not in sys.path:
                sys.path.append(hard_path)
    except Exception:
        pass

def ensure_package(module_name: str, pip_name: str):
    try:
        __import__(module_name)
    except ImportError:
        try:
            subprocess.check_call(
                [sys.executable, "-m", "pip", "install", pip_name],
                stdout=subprocess.DEVNULL,
                stderr=subprocess.DEVNULL
            )
        except Exception:
            pass

ensure_package('fitz', 'PyMuPDF')
import fitz

# --- Mapas e Constantes ---
STATE_MAP = {
    'ACRE': 'AC', 'ALAGOAS': 'AL', 'AMAPA': 'AP', 'AMAPÁ': 'AP', 'AMAZONAS': 'AM',
    'BAHIA': 'BA', 'CEARA': 'CE', 'CEARÁ': 'CE', 'DISTRITO FEDERAL': 'DF',
    'ESPIRITO SANTO': 'ES', 'ESPÍRITO SANTO': 'ES', 'GOIAS': 'GO', 'GOIÁS': 'GO',
    'MARANHAO': 'MA', 'MARANHÃO': 'MA', 'MATO GROSSO': 'MT', 'MATO GROSSO DO SUL': 'MS',
    'MINAS GERAIS': 'MG', 'PARA': 'PA', 'PARÁ': 'PA', 'PARAIBA': 'PB', 'PARAÍBA': 'PB',
    'PARANA': 'PR', 'PARANÁ': 'PR', 'PERNAMBUCO': 'PE', 'PIAUI': 'PI', 'PIAUÍ': 'PI',
    'RIO DE JANEIRO': 'RJ', 'RIO GRANDE DO NORTE': 'RN', 'RIO GRANDE DO SUL': 'RS',
    'RONDONIA': 'RO', 'RONDÔNIA': 'RO', 'RORAIMA': 'RR', 'SANTA CATARINA': 'SC',
    'SAO PAULO': 'SP', 'SÃO PAULO': 'SP', 'SERGIPE': 'SE', 'TOCANTINS': 'TO'
}
UFS_VALIDAS = set(STATE_MAP.values())

NOMES_PLACEHOLDER = {
    'DESCONHECIDO', 'DESCONHECIDA', 'NAO INFORMADO', 'NÃO INFORMADO',
    'NAO CONSTA', 'NÃO CONSTA', 'IGNORADO', 'IGNORADA',
    'SEM IDENTIFICACAO', 'SEM IDENTIFICAÇÃO', 'NAO IDENTIFICADO', 'NÃO IDENTIFICADO',
    'N/A', 'NI', 'NAO', 'NÃO'
}

VALORES_VAZIOS = {
    '', 'NAO', 'NÃO', 'NAO INFORMADO', 'NÃO INFORMADO', 'NAO INFORMADA', 'NÃO INFORMADA',
    'DESCONHECIDO', 'DESCONHECIDA', 'NAO CONSTA', 'NÃO CONSTA', 'N/A', 'NI',
    'SEM CHIP', 'NAO POSSUI', 'NÃO POSSUI', 'INDEFINIDO', 'IGNORADO', 'IGNORADA'
}

LOGRADOURO_PREFIX_RE = re.compile(
    r'^(?:RUA|AV\.?|AVENIDA|TRAVESSA|TV\.?|SITIO|SÍTIO|RODOVIA|BR[\-\s]?\d+|PE[\-\s]?\d+|'
    r'ESTRADA|ALAMEDA|PRACA|PRAÇA|BECO|VILA|LOTEAMENTO|LOT\.?|CONJUNTO|CONJ\.?|'
    r'QUADRA|QUADRADO|FAZENDA|CHACARA|CHÁCARA|CORREDOR|PARQUE|LARGO|PATIO|PÁTIO)\b',
    re.IGNORECASE
)

def remover_acentos(texto: str) -> str:
    if not texto:
        return texto
    nfkd = unicodedata.normalize('NFKD', texto)
    return ''.join(c for c in nfkd if not unicodedata.combining(c))

def normalizar_nome(nome: str) -> str:
    if not nome:
        return ""
    nome = re.sub(r'^(?:FISICA\s+PESSOA|JURIDICA\s+PESSOA|FÍSICA\s+PESSOA|JURÍDICA\s+PESSOA|FISICA|JURIDICA|FÍSICA|JURÍDICA):\s*', '', str(nome), flags=re.IGNORECASE)
    sem_acentos = remover_acentos(nome)
    sem_acentos = re.sub(r'^SEM\s+DEFICIENCIAS?\s+', '', sem_acentos, flags=re.IGNORECASE)
    return re.sub(r'\s+', ' ', sem_acentos).strip(' ,;.\-\t\n\r').upper()

def eh_placeholder_pessoa(nome: str) -> bool:
    norm = normalizar_nome(nome)
    if not norm or len(norm) < 3:
        return True
    return norm in NOMES_PLACEHOLDER

def eh_valor_vazio(val: str) -> bool:
    if not val:
        return True
    norm = remover_acentos(re.sub(r'\s+', ' ', str(val)).strip()).upper()
    return norm in VALORES_VAZIOS

def formatar_data(data_str: str) -> str:
    if not data_str or eh_valor_vazio(data_str):
        return ""
    s = str(data_str).strip()
    m = re.search(r'\b(\d{1,2})/(\d{1,2})/(\d{2,4})\b', s)
    if m:
        d, mo, y = int(m.group(1)), int(m.group(2)), m.group(3)
        if len(y) == 2:
            y = ('20' + y) if int(y) <= 50 else ('19' + y)
        if 1 <= d <= 31 and 1 <= mo <= 12:
            return f"{d:02d}/{mo:02d}/{y}"
    m_iso = re.search(r'\b(\d{4})-(\d{1,2})-(\d{1,2})\b', s)
    if m_iso:
        y, mo, d = m_iso.group(1), int(m_iso.group(2)), int(m_iso.group(3))
        if 1 <= d <= 31 and 1 <= mo <= 12:
            return f"{d:02d}/{mo:02d}/{y}"
    return ""

def formatar_cpf_cnpj(doc_str: str) -> str:
    if not doc_str or eh_valor_vazio(doc_str):
        return ""
    digits = re.sub(r'\D', '', str(doc_str))
    if len(digits) == 11:
        return f"{digits[:3]}.{digits[3:6]}.{digits[6:9]}-{digits[9:]}"
    if len(digits) == 14:
        return f"{digits[:2]}.{digits[2:5]}.{digits[5:8]}/{digits[8:12]}-{digits[12:]}"
    return ""

def formatar_telefone(tel_str: str) -> str:
    if not tel_str or eh_valor_vazio(tel_str):
        return ""
    digits = re.sub(r'\D', '', str(tel_str))
    if not digits or set(digits) == {'0'}:
        return ""
    if digits.startswith('55') and len(digits) in (12, 13):
        digits = digits[2:]
    if len(digits) == 11:
        return f"({digits[:2]}) {digits[2:7]}-{digits[7:]}"
    if len(digits) == 10:
        return f"({digits[:2]}) {digits[2:6]}-{digits[6:]}"
    if len(digits) == 9:
        return f"{digits[:5]}-{digits[5:]}"
    if len(digits) == 8:
        return f"{digits[:4]}-{digits[4:]}"
    return ""

def mapear_estado_civil(val: str) -> str:
    if not val or eh_valor_vazio(val):
        return ""
    norm = remover_acentos(val).upper().strip()
    if 'SOLTEIR' in norm:
        return 'Solteiro(a)'
    if 'CASAD' in norm:
        return 'Casado(a)'
    if 'DIVORCIAD' in norm:
        return 'Divorciado(a)'
    if 'VIUV' in norm:
        return 'Viúvo(a)'
    if 'SEPARAD' in norm or 'DESQUITAD' in norm:
        return 'Separado(a)'
    if any(k in norm for k in ('AMASIAD', 'UNIAO ESTAVEL', 'COMPANHEIR', 'CONVIVENT')):
        return 'União Estável'
    return ""

def mapear_escolaridade(val: str) -> str:
    if not val or eh_valor_vazio(val):
        return ""
    norm = remover_acentos(val).upper().strip()
    norm_clean = re.sub(r'[º°\.]', '', norm)
    norm_clean = re.sub(r'\s+', ' ', norm_clean)

    if 'ANALFABET' in norm_clean or 'SEM INSTRUCAO' in norm_clean or 'NAO ALFABETIZAD' in norm_clean:
        return 'Analfabeto'
    if any(k in norm_clean for k in ('POS GRAD', 'POS-GRAD', 'ESPECIALIZACAO', 'MESTRAD', 'DOUTORAD')):
        return 'Pós-graduação'
    if '3' in norm_clean or 'SUPERIOR' in norm_clean or 'UNIVERSIT' in norm_clean or 'GRADUACAO' in norm_clean:
        return 'Superior Incompleto' if 'INCOMPLET' in norm_clean else 'Superior Completo'
    if '2' in norm_clean or 'MEDIO' in norm_clean or 'COLEGIAL' in norm_clean or 'TECNIC' in norm_clean:
        return 'Médio Incompleto' if 'INCOMPLET' in norm_clean else 'Médio Completo'
    if '1' in norm_clean or 'FUNDAMENTAL' in norm_clean or 'PRIMARI' in norm_clean or 'GINASI' in norm_clean:
        return 'Fundamental Incompleto' if 'INCOMPLET' in norm_clean else 'Fundamental Completo'
    if 'ALFABETIZAD' in norm_clean or 'LE E ESCREVE' in norm_clean:
        return 'Fundamental Incompleto'
    return ""

def limpar_cabecalhos_infopol(texto: str) -> str:
    if not texto:
        return ""
    t = texto.replace('\r\n', '\n').replace('\r', '\n').replace('\xa0', ' ')
    # Remove cabeçalho/rodapé de impressão do INFOPOL (PDF e HTML)
    t = re.sub(
        r'\n?\d{2}/\d{2}/\d{4},?[ \t]*\d{2}:\d{2}[ \t]*\n[ \t]*Secretaria de Defesa Social[ \t]*::[ \t]*INFOPOL[ \t]*\n[ \t]*https?://[^\n]+(?:\n[ \t]*\d+/\d+[ \t]*)?',
        '\n',
        t,
        flags=re.IGNORECASE
    )
    t = re.sub(r'^[ \t]*Bandeira do Estado[ \t]*\n', '', t, flags=re.IGNORECASE | re.MULTILINE)
    t = re.sub(r'^[ \t]*https?://(?:security|infopol)\.sds\.pe\.gov\.br/[^\n]+\n?', '', t, flags=re.IGNORECASE | re.MULTILINE)
    return t

def _separar_cidade_colada(token: str, prox_estado_uf: str, cidades_conhecidas: set) -> list:
    """Corrige artefato do innerText do Infopol onde rua/bairro cola na cidade sem espaço (ex: LIRAAFOGADOS DA INGAZEIRA)."""
    t_up = token.upper().strip()
    if t_up in cidades_conhecidas:
        return [token]
    for cid in sorted(cidades_conhecidas, key=len, reverse=True):
        if len(cid) >= 4 and t_up.endswith(cid) and len(t_up) > len(cid):
            split_idx = len(token) - len(cid)
            # Só separa quando realmente colou sem espaço (evita quebrar "AFOGADOS DA INGAZEIRA" em "INGAZEIRA")
            if not token[split_idx - 1].isspace():
                prefixo = token[:split_idx].strip(' ,;-')
                if len(prefixo) >= 3:
                    return [prefixo, cid]
    return [token]

def _formatar_endereco(end_raw: str, cidades_conhecidas: set = None) -> str:
    """
    Formata e limpa endereços do INFOPOL (PCPE) e SISBO (PMPE).
    Reordena inversões típicas do INFOPOL (ex: 'MUNICIPIO DE X, 147, RUA Y, BAIRRO, CIDADE, PE, BRASIL'
    ou 'CIDADE, 68, CEP, BAIRRO, CIDADE, PE, BRASIL, RUA Z') para 'RUA Z, 68, BAIRRO, CIDADE-PE'.
    """
    if not end_raw:
        return ""
    if cidades_conhecidas is None:
        cidades_conhecidas = {
            'AFOGADOS DA INGAZEIRA', 'TABIRA', 'SAO JOSE DO EGITO', 'CARNAIBA', 'SOLIDAO',
            'IGUARACY', 'QUIXABA', 'TUPARETAMA', 'SANTA TEREZINHA', 'BREJINHO', 'ITAPETIM',
            'INGAZEIRA', 'SERRA TALHADA', 'RECIFE', 'CABO DE SANTO AGOSTINHO', 'NATAL', 'PATOS'
        }

    # 1. Cortar vazamento de campos seguintes do formulário
    stop_patterns = [
        r"Rela[çc][ãa]o\s+Intra-familiar", r"Autor\s+Relacionado",
        r"Ramo\s+de\s+Atividade:", r"Nome\s+do\s+Representante:", r"Cargo\s+do\s+Representante:",
        r"Pessoa\s+de\s+Contato:", r"Telefone\s+de\s+Contato:", r"C\.P\.F\.\s*/\s*C\.N\.P\.J\.:",
        r"Identidade\s*/\s*Org\.\s*Exp\.:", r"Data\s+de\s+Nascimento:", r"Sexo:", r"Estado\s+Civil:",
        r"Caracter[ií]sticas\s+F[ií]sicas", r"Dados\s+Profissionais", r"Modus\s+Operandi",
        r"Pessoa\s+com\s+Defici[êe]ncia", r"Local\s+do\s+fato:", r"Local\s+Principal:"
    ]
    cleaned = end_raw
    for pat in stop_patterns:
        cleaned = re.split(pat, cleaned, flags=re.IGNORECASE)[0].strip()

    # Corta caso tenha vazado "A SOCIEDADE" ou cabeçalho de outro envolvido no final
    cleaned = re.sub(r'\s+(?:A\s+SOCIEDADE|SOCIEDADE|A\s+COLETIVIDADE)\s*$', '', cleaned, flags=re.IGNORECASE).strip()

    # 2. Quebra tanto por ';' quanto por ','
    raw_tokens = [p.strip() for p in re.split(r'[;,]', cleaned) if p.strip()]
    tokens = []
    municipio_hint = ""

    for idx, tok in enumerate(raw_tokens):
        tok_norm = remover_acentos(re.sub(r'\s+', ' ', tok)).strip().upper()
        if not tok_norm:
            continue

        # Remove CEPs embutidos (ex: "56800-000 CENTRO" -> "CENTRO", "54000-0000" -> "")
        tok_norm = re.sub(r'\b\d{5}\s*-\s*\d{3,4}\b', '', tok_norm).strip()
        tok_norm = re.sub(r'\b\d{8,9}\b', '', tok_norm).strip()
        # Remove zero solto antes de bairro (ex: "0 COHAB" -> "COHAB", "0 SAO FRANCISCO" -> "SAO FRANCISCO")
        tok_norm = re.sub(r'^0+\s+(?=[A-Z])', '', tok_norm).strip()
        if not tok_norm:
            continue

        # Ignora ruídos conhecidos
        if tok_norm in (
            'BRASIL', '0', '00', '000', 'S/M', 'NAO INFORMADO', 'NAO INFORMADA',
            'COMPLEMENTO NAO INFORMADO', 'NUMERO NAO INFORMADO', 'CEP NAO INFORMADO',
            'PONTO DE REFERENCIA NAO INFORMADO'
        ):
            continue

        m_mun = re.match(r'^MUNICIPIO\s+DE\s+(.+)$', tok_norm)
        if m_mun:
            municipio_hint = m_mun.group(1).strip()
            cidades_conhecidas.add(municipio_hint)
            continue

        # Verifica se o próximo token é um Estado conhecido para separar cidade colada (ex: PONTA NEGRANATAL, RIO GRANDE DO NORTE)
        if idx + 1 < len(raw_tokens):
            prox_norm = remover_acentos(raw_tokens[idx + 1]).strip().upper()
            if prox_norm in STATE_MAP or prox_norm in UFS_VALIDAS:
                split_parts = _separar_cidade_colada(tok_norm, STATE_MAP.get(prox_norm, prox_norm), cidades_conhecidas)
                tokens.extend(split_parts)
                continue

        tokens.append(tok_norm)

    if not tokens and municipio_hint:
        tokens.append(municipio_hint)

    # 3. Se o primeiro token for apenas o nome da cidade repetido lá na frente (ex: "AFOGADOS DA INGAZEIRA, 68, CENTRO, AFOGADOS DA INGAZEIRA, PE"), remove o primeiro
    if len(tokens) >= 3:
        first_t = tokens[0]
        later_upper = set(tokens[1:])
        if first_t in later_upper and not LOGRADOURO_PREFIX_RE.match(first_t):
            tokens.pop(0)

    # 4. Combina Cidade + Estado -> CIDADE-UF
    merged = []
    ponto_referencia = ""
    i = 0
    while i < len(tokens):
        t = tokens[i]
        if any(k in t for k in ('PROXIMO A', 'PROXIMO AO', 'AO LADO', 'EM FRENTE', 'DEFRONTE', 'VIZINHO A')):
            ponto_referencia = t
            i += 1
            continue

        uf_curr = STATE_MAP.get(t, t if t in UFS_VALIDAS else '')
        if uf_curr and merged:
            prev = merged[-1]
            if not re.search(r'-[A-Z]{2}$', prev):
                merged[-1] = f"{prev}-{uf_curr}"
                i += 1
                continue
        elif i + 1 < len(tokens):
            prox = tokens[i + 1]
            uf_prox = STATE_MAP.get(prox, prox if prox in UFS_VALIDAS else '')
            if uf_prox and not LOGRADOURO_PREFIX_RE.match(t) and not re.match(r'^\d+[A-Z]?$', t):
                t = f"{t}-{uf_prox}"
                i += 2
                if t not in merged:
                    merged.append(t)
                continue

        if t not in merged:
            merged.append(t)
        i += 1

    # 5. Reordena quando começa por número e o logradouro veio depois (ex: ['147', 'RUA SAO JOAO', ...] ou ['68', 'CENTRO', 'AFOGADOS-PE', 'RUA BARAO DE LUCENA'])
    if len(merged) >= 2 and re.match(r'^\d{1,5}[A-Z]?$', merged[0]):
        num_tok = merged[0]
        log_idx = None
        for idx_m in range(1, len(merged)):
            if LOGRADOURO_PREFIX_RE.match(merged[idx_m]) and not re.search(r'-[A-Z]{2}$', merged[idx_m]):
                log_idx = idx_m
                break
        if log_idx is not None:
            log_tok = merged.pop(log_idx)
            merged[0] = log_tok
            merged.insert(1, num_tok)

    # Remove duplicatas adjacentes ou logradouro repetido logo após número ("RUA X, 1, RUA X" -> "RUA X, 1")
    dedup = []
    for t in merged:
        if t not in dedup:
            dedup.append(t)

    res = ", ".join(dedup)
    if ponto_referencia:
        res = f"{res} ({ponto_referencia})" if res else ponto_referencia

    res = re.sub(r'\s+', ' ', res).strip(' ,;-')
    if len(res) > 200:
        res = res[:197] + "..."
    return remover_acentos(res).upper()

def _limpar_nome_condutor(raw: str) -> str:
    nome = remover_acentos(raw or '').strip().upper()
    nome = re.sub(r'\b\d+[º°A]?\s*(?:SARGENTO|TENENTE|CAPITAO|MAJOR|CORONEL|CLASSE)\b.*$', '', nome, flags=re.IGNORECASE).strip()
    nome = re.sub(r'\b(?:SUBTENENTE|SARGENTO|CABO|SOLDADO|CAPITAO|TENENTE|MAJOR|CORONEL|DELEGADO|COMISSARIO|AGENTE|ESCRIVAO|MAT\.?|MATRICULA)\b.*$', '', nome, flags=re.IGNORECASE).strip()
    nome = re.sub(r'[\-\d\.:/]+\s*$', '', nome).strip()
    return re.sub(r'\s+', ' ', nome).strip()

def _extrair_campo_ficha(ficha: str, labels_inicio: str, labels_fim: list) -> str:
    fim_union = '|'.join(labels_fim)
    pat = rf'(?:{labels_inicio})\s*:\s*(.*?)(?=\s*;\s*|\s*(?:{fim_union})\s*:|\n|$)'
    m = re.search(pat, ficha, flags=re.IGNORECASE)
    if not m:
        return ""
    val = re.sub(r'\s+', ' ', m.group(1)).strip(' ;,-')
    return "" if eh_valor_vazio(val) else val

def _formatar_quantidade(qtd_raw: str) -> str:
    if not qtd_raw:
        return ""
    s = re.sub(r'\s+', ' ', qtd_raw).strip()
    s = re.split(r'\bValor\b', s, flags=re.IGNORECASE)[0].strip()
    # Ex: "11,0 (UNIDADE)" ou "1,000 (UNIDADE NÃO INFORMADA)" ou "2 (dois)"
    m = re.match(r'^(\d+)(?:[,\.](\d+))?\s*(?:\(([^)]*)\))?', s)
    if not m:
        return "" if eh_valor_vazio(s) else remover_acentos(s).upper()
    inteiro = int(m.group(1))
    dec = m.group(2) or ""
    unidade = remover_acentos((m.group(3) or "").strip()).upper()
    if inteiro == 0 and (not dec or int(dec) == 0):
        return ""
    num_fmt = str(inteiro) if (not dec or int(dec) == 0) else f"{inteiro},{dec.rstrip('0')}"
    if unidade in ('', 'UNIDADE NAO INFORMADA', 'NAO INFORMADA', 'NAO INFORMADO', 'UM', 'DOIS', 'UMA', 'DUAS'):
        return num_fmt
    if unidade == 'UNIDADE':
        return f"{num_fmt} UNIDADE" if inteiro == 1 else f"{num_fmt} UNIDADES"
    return f"{num_fmt} {unidade}"

def _limpar_categoria_marca_modelo(cat_raw: str, is_celular: bool = False) -> str:
    if not cat_raw:
        return ""
    partes = [remover_acentos(p).strip().upper() for p in cat_raw.split('/')]
    limpas = []
    for p in partes:
        if not p or eh_valor_vazio(p) or p in ('OUTRO', 'OUTROS', 'TODOS'):
            continue
        if is_celular and p in ('TELEFONIA MOVEL', 'TELEFONE', 'CELULAR'):
            continue
        if p not in limpas:
            limpas.append(p)
    return ' / '.join(limpas)

def post_process_envolvidos(dados: dict) -> dict:
    for k in ['autores', 'vitimas', 'condutor', 'testemunhas', 'outros']:
        if k not in dados or not isinstance(dados[k], list):
            dados[k] = []
        limpos = []
        for x in dados[k]:
            nome = normalizar_nome(str(x))
            if not nome or eh_placeholder_pessoa(nome):
                continue
            if nome not in limpos:
                limpos.append(nome)
        dados[k] = limpos

    # Remove placeholders do dicionário de detalhes
    if isinstance(dados.get('envolvidos_detalhes'), dict):
        novos_det = {}
        for k, v in dados['envolvidos_detalhes'].items():
            nk = normalizar_nome(k)
            if nk and not eh_placeholder_pessoa(nk):
                if isinstance(v, dict):
                    v['nome'] = nk
                novos_det[nk] = v
        dados['envolvidos_detalhes'] = novos_det

    def remove_from_list(target_list, to_remove_lists):
        rem_set = set()
        for rem_list in to_remove_lists:
            rem_set.update(rem_list)
        return [x for x in target_list if x not in rem_set]

    # Hierarquia estrita: Autores > Vitimas > Condutor > Testemunhas > Outros
    dados['vitimas'] = remove_from_list(dados['vitimas'], [dados['autores']])
    dados['condutor'] = remove_from_list(dados['condutor'], [dados['autores'], dados['vitimas']])
    dados['testemunhas'] = remove_from_list(dados['testemunhas'], [dados['autores'], dados['vitimas'], dados['condutor']])
    dados['outros'] = remove_from_list(dados['outros'], [dados['autores'], dados['vitimas'], dados['condutor'], dados['testemunhas']])

    # Remove de 'outros' entidades coletivas (SOCIEDADE / COLETIVIDADE / ESTADO)
    dados['outros'] = [
        x for x in dados['outros']
        if not re.match(r'^(?:A\s+)?(?:SOCIEDADE|COLETIVIDADE|ESTADO)\b', x)
    ]

    return dados

def parse_boe_python(texto_original: str):
    dados = {
        "boe": "", "boe_pm": "", "ip": "", "natureza": "",
        "delegado": "", "escrivao": "", "delegacia": "",
        "data_fato": "", "hora_fato": "", "end_fato": "",
        "vitimas": [], "autores": [], "testemunhas": [],
        "condutor": [], "outros": [], "celulares": [], "veiculos": [],
        "objetos_apreendidos": "", "envolvidos_detalhes": {}
    }

    if not texto_original or not texto_original.strip():
        return False, dados

    upper_orig = remover_acentos(texto_original).upper()
    is_pcpe = ("INFOPOL" in upper_orig or "POLICIA CIVIL DE PERNAMBUCO" in upper_orig or "DELEGACIA DE POLICIA DA" in upper_orig) and "CERTIDAO CONJUNTA ONLINE" not in upper_orig
    is_pmpe = ("2A PARTE - POLICIA MILITAR" in upper_orig or "2ª PARTE" in texto_original.upper() or "ENVOLVIDO Nº" in texto_original.upper() or "SISBO" in upper_orig) and not is_pcpe

    texto = limpar_cabecalhos_infopol(texto_original)

    # 1. Delegacia / Unidade
    m_del = re.search(r'DELEGACIA DE POL[ÍI]CIA DA\s+([^\n]+)', texto, flags=re.IGNORECASE)
    if m_del:
        del_raw = m_del.group(1).strip()
        del_raw = re.split(r'\s+-\s+DP\d+', del_raw, flags=re.IGNORECASE)[0].strip()
        dados["delegacia"] = remover_acentos(del_raw).upper()
    elif is_pmpe:
        m_unid = re.search(r'Unidade Operacional:\s*([^\n]+)', texto, flags=re.IGNORECASE)
        if m_unid:
            dados["delegacia"] = remover_acentos(m_unid.group(1).strip()).upper()

    # 2. Número do BOE / BO PM
    m_boe = re.search(r'BOLETIM DE OCORR[ÊE]NCIA\s*(?:\(COMPLETO\))?\s*\n?\s*N[º°o\.]*[:\.]?\s*(\d+[A-Z]\d+|\d{10,})\b', texto, flags=re.IGNORECASE)
    if not m_boe:
        m_boe = re.search(r'\b(\d{2}[A-Z]\d{9,12})\b', texto)
    if m_boe:
        val = m_boe.group(1).strip().upper()
        if is_pmpe:
            dados["boe_pm"] = val
            dados["boe"] = ""
        else:
            dados["boe"] = val

    # BO PM Complementar (nos BOEs da PCPE ou PMPE)
    m_comp = re.search(r'Complementa\s+o\s+BO\s*(?:PM)?\s*N[úu]mero:\s*([A-Z0-9/\-]+)', texto, flags=re.IGNORECASE)
    if m_comp:
        comp_val = m_comp.group(1).strip().upper()
        # Se for um BO da PM (ex: 26M0084002295, M-1234567 ou 22026041305443115) e não outro BOE PCPE (25E...)
        if re.match(r'^(?:\d{2}M\d+|M-?\d{6,}|\d{12,})$', comp_val):
            dados["boe_pm"] = comp_val

    if not dados["boe_pm"]:
        m_hist_pm = re.search(r'BOLETIM DE OCORR[ÊE]NCIA\s+(?:PM\s+)?(?:DE\s+)?N[ÚU]MERO[:\s]+(\d{13,20}|\d{2}M\d{8,12})\b', texto, flags=re.IGNORECASE)
        if not m_hist_pm:
            m_hist_pm = re.search(r'\bBO\s*PM(?:PE)?\s*(?:N[º°o\.]*)?[:\s]+(\d{13,20}|\d{2}M\d{8,12})\b', texto, flags=re.IGNORECASE)
        if m_hist_pm:
            dados["boe_pm"] = m_hist_pm.group(1).strip().upper()

    # 3. Natureza(s) (PCPE e PMPE)
    nats_pc = re.findall(r'Natureza:\s*(.*?)(?=\n\s*Data:)', texto, flags=re.DOTALL | re.IGNORECASE)
    if nats_pc:
        nat_list = []
        for n in nats_pc:
            n_clean = remover_acentos(re.sub(r'\s+', ' ', n).strip())
            if n_clean and n_clean not in nat_list:
                nat_list.append(n_clean)
        dados["natureza"] = ' / '.join(nat_list)
    else:
        m_nat_pm = re.search(r'Naturezas?:\s*(.*?)(?=\n\s*Data(?:\s+do\s+Fato)?:)', texto, flags=re.DOTALL | re.IGNORECASE)
        if m_nat_pm:
            n_clean = remover_acentos(re.sub(r'\s+', ' ', m_nat_pm.group(1)).strip())
            dados["natureza"] = n_clean

    # 4. Data e Hora do Fato (PCPE e PMPE)
    m_data_pc = re.search(r'Data:\s*([\d/]+)\s+Hora:\s*([\d:]+)', texto, flags=re.IGNORECASE)
    if m_data_pc:
        dados["data_fato"] = formatar_data(m_data_pc.group(1))
        dados["hora_fato"] = m_data_pc.group(2).strip()
    else:
        m_data_pm = re.search(r'Data\s+do\s+Fato:\s*([\d/]+)(?:\s+([\d:]+))?', texto, flags=re.IGNORECASE)
        if m_data_pm:
            dados["data_fato"] = formatar_data(m_data_pm.group(1))
            if m_data_pm.group(2):
                dados["hora_fato"] = m_data_pm.group(2).strip()

    # 5. Endereço do Fato (PCPE e PMPE)
    m_end_fato = re.search(r'Endere[çc]o\s+do\s+[Ff]ato:\s*(.*?)(?=\n\s*Local\s+(?:do\s+fato|Principal):)', texto, flags=re.DOTALL | re.IGNORECASE)
    if m_end_fato:
        raw_end = re.sub(r'\s+', ' ', m_end_fato.group(1)).strip()
        dados["end_fato"] = _formatar_endereco(raw_end)

    # Policial registrador (para garantir que nunca entre como envolvido/condutor por engano)
    registrador_nome = ""
    m_reg = re.search(r'B\.O\.\s*registrado\s+pelo\s+policial:\s*([^\-\n]+)', texto, flags=re.IGNORECASE)
    if m_reg:
        registrador_nome = normalizar_nome(m_reg.group(1))

    # 6. Condutor da Ocorrência (PCPE rodapé e PMPE Responsáveis)
    m_condutor = re.search(r'Condutor da ocorr[êe]ncia:\s*\n\s*Nome:\s*([^\n]+)', texto, flags=re.IGNORECASE)
    if m_condutor:
        cond_nome = _limpar_nome_condutor(m_condutor.group(1))
        if cond_nome and not eh_placeholder_pessoa(cond_nome):
            dados['condutor'].append(cond_nome)

    # Responsáveis no BO PMPE (* Condutor e * Patrulheiro)
    bloco_resp_pm = re.search(r'\nRespons[áa]veis\s*\n(.*?)(?=\nValida[çc][ãa]o|\nCronologia|\n3[ªa]\s+Parte|\Z)', texto, flags=re.DOTALL | re.IGNORECASE)
    if bloco_resp_pm:
        txt_resp = bloco_resp_pm.group(1)
        m_cond_pm_blocks = re.split(r'\n(?=\*\s*)', '\n' + txt_resp)
        patrulheiro_adicionado = False
        for blk in m_cond_pm_blocks:
            blk = blk.strip()
            if not blk:
                continue
            is_cond_blk = bool(re.match(r'^\*\s*Condutor\b', blk, re.IGNORECASE))
            is_patr_blk = bool(re.match(r'^\*\s*Patrulheiro\b', blk, re.IGNORECASE))
            m_nm = re.search(r'Nome:\s*([^\n]+)', blk, re.IGNORECASE)
            if not m_nm:
                continue
            nm_pm = normalizar_nome(m_nm.group(1))
            if not nm_pm or eh_placeholder_pessoa(nm_pm):
                continue
            m_rg_pm = re.search(r'RG:\s*(\d+)', blk, re.IGNORECASE)
            m_unid_pm = re.search(r'Unidade Operacional:\s*([^\n]+)', blk, re.IGNORECASE)
            rg_fmt = f"{m_rg_pm.group(1)}/PM/PE" if m_rg_pm else ""
            end_pm = remover_acentos(m_unid_pm.group(1).strip()).upper() if m_unid_pm else ""

            if is_cond_blk:
                if nm_pm not in dados['condutor']:
                    dados['condutor'].append(nm_pm)
                if nm_pm not in dados['envolvidos_detalhes']:
                    dados['envolvidos_detalhes'][nm_pm] = {
                        "nome": nm_pm, "cpf": "", "rg": rg_fmt, "nascimento": "",
                        "mae": "", "pai": "", "estado_civil": "", "naturalidade": "",
                        "profissao": "POLICIAL MILITAR", "telefone": "", "endereco": end_pm,
                        "escolaridade": "", "alcunha": ""
                    }
            elif is_patr_blk and not patrulheiro_adicionado:
                # Primeiro patrulheiro entra como testemunha da condução PM
                patrulheiro_adicionado = True
                if nm_pm not in dados['testemunhas']:
                    dados['testemunhas'].append(nm_pm)
                if nm_pm not in dados['envolvidos_detalhes']:
                    dados['envolvidos_detalhes'][nm_pm] = {
                        "nome": nm_pm, "cpf": "", "rg": rg_fmt, "nascimento": "",
                        "mae": "", "pai": "", "estado_civil": "", "naturalidade": "",
                        "profissao": "POLICIAL MILITAR", "telefone": "", "endereco": end_pm,
                        "escolaridade": "", "alcunha": ""
                    }

    # 7. Índice resumido de Envolvidos: "Envolvidos:\nNOME ( PAPEL )"
    blocos_env_idx = re.findall(
        r'Envolvidos:\s*\n(.*?)(?=\n\s*Objetos?(?:\(s\))?[:\s]|\n\s*Natureza:|\n\s*Condutor da ocorr[êe]ncia:|\n\s*Envolvidos\s*\n)',
        texto,
        flags=re.DOTALL | re.IGNORECASE
    )
    for bloco in blocos_env_idx:
        for linha in bloco.strip().split('\n'):
            linha_s = linha.strip()
            if not linha_s or linha_s.startswith('-'):
                continue
            m = re.match(r'^(.*?)\s*\(\s*([^()]+?)\s*\)\s*$', linha_s)
            if not m:
                continue
            nome = normalizar_nome(m.group(1))
            if not nome or eh_placeholder_pessoa(nome):
                continue
            papel = remover_acentos(m.group(2).strip()).upper()

            if 'VITIMA' in papel or 'OFENDID' in papel:
                if nome not in dados['vitimas']:
                    dados['vitimas'].append(nome)
            elif any(p in papel for p in ('AUTOR', 'AGENTE', 'IMPUTADO', 'SUSPEITO', 'CAPTURADO', 'PRESO', 'DETIDO', 'CONDUZIDO', 'INFRATOR', 'INDICIADO', 'ACUSADO')):
                if nome not in dados['autores']:
                    dados['autores'].append(nome)
            elif 'APOIO' in papel or 'TESTEMUNHA' in papel:
                if nome not in dados['testemunhas']:
                    dados['testemunhas'].append(nome)
            elif 'CONDUTOR' in papel:
                if nome not in dados['condutor']:
                    dados['condutor'].append(nome)
            else:
                if nome != registrador_nome and nome not in dados['outros']:
                    dados['outros'].append(nome)

    # 8. Mapa de Proprietários no Resumo de Objetos do Topo (PCPE e PMPE)
    obj_owner_map = {}
    blocos_obj_idx = re.findall(
        r'Objetos:\s*\n(.*?)(?=\n\s*Natureza:|\n\s*Envolvidos\s*\n|\Z)',
        texto,
        flags=re.DOTALL | re.IGNORECASE
    )
    for b_obj in blocos_obj_idx:
        itens_resumo = re.split(r'\n(?=[A-ZÀ-ÿ0-9/\s\(\)]+?:\s*[^\n]+\()', '\n' + b_obj)
        for it_r in itens_resumo:
            it_r = it_r.strip()
            if not it_r:
                continue
            m_head_r = re.match(r'^[^:\n]+:\s*([^\(\n]+?)\s*\(', it_r)
            if not m_head_r:
                continue
            chave_obj = remover_acentos(m_head_r.group(1).strip()).upper()
            m_prop_r = re.search(r'Propriet[áa]rio:\s*(.+?)(?=\s*-\s*Utilizado|\n\s*-|\Z)', it_r, re.IGNORECASE | re.DOTALL)
            if not m_prop_r:
                m_prop_r = re.search(r'Utilizado\s+por:\s*(.+?)(?=\n\s*-|\Z)', it_r, re.IGNORECASE | re.DOTALL)
            if m_prop_r:
                prop_nm = normalizar_nome(re.sub(r'\s+', ' ', m_prop_r.group(1)))
                if prop_nm and not eh_placeholder_pessoa(prop_nm) and not re.match(r'^(?:A\s+)?SOCIEDADE$', prop_nm):
                    obj_owner_map[chave_obj] = prop_nm

    # Resumo PMPE: "CELULAR(...), em posse do(a) Sr(a): Robson Mendes Leite"
    for m_posse_top in re.finditer(r'^([A-ZÀ-ÿ0-9\s]+?)\s*\([^()\n]+\),\s*em\s+posse\s+do\(a\)\s+Sr\(a\):\s*([^\n]+)', texto, flags=re.MULTILINE | re.IGNORECASE):
        ch_pm = remover_acentos(m_posse_top.group(1).strip()).upper()
        pr_pm = normalizar_nome(m_posse_top.group(2))
        if ch_pm and pr_pm and not eh_placeholder_pessoa(pr_pm):
            obj_owner_map[ch_pm] = pr_pm

    # 9. Seção Detalhada de Envolvidos (Qualificação Completa)
    bloco_envolvidos = re.search(
        r'\nEnvolvidos[ \t]*\n(.*?)(?=(?:^|\n)[ \t]*(?:Objetos[ \t]*\n|Complemento[ \t]*\n|Dados\s+Complementares[ \t]*\n|Hist[óo]rico[ \t]*\n)|\Z)',
        '\n' + texto,
        flags=re.DOTALL | re.IGNORECASE
    )
    if bloco_envolvidos:
        txt_env = bloco_envolvidos.group(1)
        is_pmpe_pessoas = bool(re.search(r'(?:^|\n)\s*ENVOLVIDO\s+N[º°o]\s*\d+', txt_env, re.IGNORECASE))

        pessoas_raw = []
        if is_pmpe_pessoas:
            parts = re.split(r'\n(?=\s*ENVOLVIDO\s+N[º°o]\s*\d+)', '\n' + txt_env, flags=re.IGNORECASE)
            for part in parts:
                if not part.strip():
                    continue
                m_nome = re.search(r'(?<!Tipo\s)Pessoa:\s*([^\n]+)', part, re.IGNORECASE)
                if m_nome:
                    nome = re.sub(r'^(?:FÍSICA|JURÍDICA|FISICA|JURIDICA)\s+Pessoa:\s*', '', m_nome.group(1).strip(), flags=re.IGNORECASE).strip()
                    # Verifica papel no bloco PMPE caso não estivesse no resumo
                    m_tipo_env = re.search(r'Tipo\s+de\s+Envolvimento:\s*(.*?)(?=\s*Contato:|\s*RG:|\s*CPF:|\n|$)', part, re.IGNORECASE)
                    if m_tipo_env:
                        papel_pm = remover_acentos(m_tipo_env.group(1)).upper()
                        nm_clean = normalizar_nome(nome)
                        if nm_clean and not eh_placeholder_pessoa(nm_clean):
                            if 'VITIMA' in papel_pm and nm_clean not in dados['vitimas']:
                                dados['vitimas'].append(nm_clean)
                            elif any(k in papel_pm for k in ('AUTOR', 'AGENTE', 'IMPUTADO', 'SUSPEITO', 'INFRATOR')) and nm_clean not in dados['autores']:
                                dados['autores'].append(nm_clean)
                            elif 'TESTEMUNHA' in papel_pm and nm_clean not in dados['testemunhas']:
                                dados['testemunhas'].append(nm_clean)
                    pessoas_raw.append((nome, part, 'PF_PM'))
        else:
            # Captura tanto Pessoa Física (com "Sexo:") quanto Pessoa Jurídica (com "Ramo de Atividade:")
            pattern_pf_pj = re.compile(
                r'^(?:(?P<pf_nome>[A-ZÀ-ÿ0-9][A-ZÀ-ÿ0-9 \t\'.\-]*?)[ \t]+\([^()\n]*?\)[ \t]*Sexo:'
                r'|(?P<pj_nome>[A-ZÀ-ÿ0-9][A-ZÀ-ÿ0-9 \t\'.\-/&]*?)[ \t]*(?:\([^()\n]*?\))?[ \t]*\n[ \t]*Ramo\s+de\s+Atividade:)',
                re.MULTILINE | re.IGNORECASE
            )
            matches = list(pattern_pf_pj.finditer(txt_env))
            for i, match in enumerate(matches):
                is_pj = bool(match.group('pj_nome'))
                nome = (match.group('pj_nome') if is_pj else match.group('pf_nome')).strip()
                start = match.end()
                if is_pj:
                    # Inclui "Ramo de Atividade:" de volta na ficha da PJ
                    start = match.start('pj_nome') + len(match.group('pj_nome'))
                end = matches[i + 1].start() if i + 1 < len(matches) else len(txt_env)
                pessoas_raw.append((nome, txt_env[start:end], 'PJ' if is_pj else 'PF_PC'))

        labels_todos = [
            r'Sexo', r'Orientac[aã]o\s+(?:Sexual|Afetivo[\-\s]sexual)', r'Identidade\s+de\s+G[êe]nero',
            r'Apelido', r'M[ãa]e', r'Pai', r'Data\s+de\s+Nascimento', r'Nascimento', r'Naturalidade',
            r'Documentos', r'RG', r'CPF', r'Contato', r'Estado\s+Civil', r'Escolaridade',
            r'Grau\s+de\s+Instru[çc][ãa]o', r'Turista', r'Profiss[ãa]o', r'Nome\s+da\s+Empresa',
            r'Contato\s+da\s+Empresa', r'Endere[çc]o\s+Profissional', r'Telefones?\s+Celulares?',
            r'Telefones?\s+Fixos?', r'Caracter[ií]sticas\s+F[ií]sicas', r'Endere[çc]o\s+Residencial',
            r'Endere[çc]o\s+Comercial', r'Endere[çc]o', r'Dados\s+Profissionais', r'Modus\s+Operandi',
            r'Pessoa\s+com\s+Defici[êe]ncia', r'Rela[çc][ãa]o\s+Intra-familiar', r'Autor\s+Relacionado',
            r'Ramo\s+de\s+Atividade', r'Nome\s+do\s+Representante', r'Cargo\s+do\s+Representante',
            r'Pessoa\s+de\s+Contato', r'Telefone\s+de\s+Contato'
        ]

        for nome_raw_match, ficha_raw, tipo_ficha in pessoas_raw:
            nome_norm = normalizar_nome(nome_raw_match)
            if not nome_norm or eh_placeholder_pessoa(nome_norm):
                continue

            # Normaliza quebras de linha dentro de valores longos sem perder fronteiras de seção
            ficha_inline = re.sub(r'[ \t]*\n[ \t]*', ' ', ficha_raw)

            p = {
                "nome": nome_norm, "cpf": "", "rg": "", "nascimento": "",
                "mae": "", "pai": "", "estado_civil": "", "naturalidade": "",
                "profissao": "", "telefone": "", "endereco": "", "escolaridade": "",
                "alcunha": ""
            }

            if tipo_ficha == 'PJ':
                m_cnpj = re.search(r'(\d{14})\s*\(CNPJ\)', ficha_inline, re.IGNORECASE)
                if not m_cnpj:
                    m_cnpj = re.search(r'CNPJ[:\s]*([\d\./\-]{14,18})', ficha_inline, re.IGNORECASE)
                if m_cnpj:
                    p['cpf'] = formatar_cpf_cnpj(m_cnpj.group(1))
                tel_pj = _extrair_campo_ficha(ficha_inline, r'Telefone\s+de\s+Contato', labels_todos)
                if tel_pj:
                    p['telefone'] = formatar_telefone(tel_pj)
            else:
                p['mae'] = remover_acentos(_extrair_campo_ficha(ficha_inline, r'M[ãa]e', labels_todos)).upper()
                p['pai'] = remover_acentos(_extrair_campo_ficha(ficha_inline, r'Pai', labels_todos)).upper()
                p['alcunha'] = remover_acentos(_extrair_campo_ficha(ficha_inline, r'Apelido', labels_todos)).upper()
                p['nascimento'] = formatar_data(_extrair_campo_ficha(ficha_inline, r'(?:Data\s+de\s+)?Nascimento', labels_todos))

                # CPF
                m_cpf = re.search(r'(\d{11})\s*\(CPF\)', ficha_inline)
                if not m_cpf:
                    m_cpf = re.search(r'CPF:\s*([\d\.\-]{11,14})', ficha_inline)
                if m_cpf:
                    p['cpf'] = formatar_cpf_cnpj(m_cpf.group(1))

                # RG
                m_rg = re.search(r'([0-9A-Za-z\.\-]+/[A-Za-z]+/[A-Za-z]{2})\s*\(RG\)', ficha_inline)
                if not m_rg:
                    m_rg = re.search(r'([0-9A-Za-z\.\-/]+)\s*\(RG\)', ficha_inline)
                if not m_rg:
                    m_rg = re.search(r'RG:\s*([0-9A-Za-z\.\-/]+)', ficha_inline)
                if m_rg and not eh_valor_vazio(m_rg.group(1)):
                    p['rg'] = remover_acentos(m_rg.group(1).strip()).upper()

                # Naturalidade
                nat_val = _extrair_campo_ficha(ficha_inline, r'Naturalidade', labels_todos)
                if nat_val:
                    nat_parts = [remover_acentos(x).strip().upper() for x in re.split(r'[/;]', nat_val) if x.strip()]
                    nat_parts = [x for x in nat_parts if x != 'BRASIL']
                    if len(nat_parts) >= 2:
                        city, state = nat_parts[0], nat_parts[1]
                        if not eh_valor_vazio(city):
                            uf = STATE_MAP.get(state, state)
                            p['naturalidade'] = f"{city}/{uf}" if uf and not eh_valor_vazio(uf) else city
                    elif len(nat_parts) == 1 and not eh_valor_vazio(nat_parts[0]):
                        city = nat_parts[0]
                        # Se o BO inteiro é de PE e só veio a cidade (padrão PMPE), anexa /PE para cidades de PE conhecidas
                        p['naturalidade'] = f"{city}/PE" if (is_pmpe or is_pcpe) and city not in STATE_MAP else city

                # Estado Civil & Escolaridade (mapeados para os <select> exatos do sistema!)
                ec_raw = _extrair_campo_ficha(ficha_inline, r'Estado\s+Civil', labels_todos)
                p['estado_civil'] = mapear_estado_civil(ec_raw)

                esc_raw = _extrair_campo_ficha(ficha_inline, r'(?:Escolaridade|Grau\s+de\s+Instru[çc][ãa]o)', labels_todos)
                p['escolaridade'] = mapear_escolaridade(esc_raw)

                # Profissão
                prof_raw = _extrair_campo_ficha(ficha_inline, r'Profiss[ãa]o', labels_todos)
                if prof_raw and remover_acentos(prof_raw).upper() not in ('OUTRAS PROFISSOES',):
                    p['profissao'] = remover_acentos(prof_raw).upper()
                elif prof_raw:
                    p['profissao'] = remover_acentos(prof_raw).upper()

                # Telefones (prioriza Celulares sobre Fixos; suporta linhas '-' vazias, pontos, espaços, com/sem DDD)
                for pat_tel in (
                    r'Telefones?\s+Celulares?:\s*(.*?)(?=Telefones?\s+Fixos?:|Caracter[ií]sticas|Endere[çc]o|Pessoa\s+com|Rela[çc][ãa]o|Dados\s+Profissionais|\Z)',
                    r'Telefones?\s+Fixos?:\s*(.*?)(?=Telefones?\s+Celulares?:|Caracter[ií]sticas|Endere[çc]o|Pessoa\s+com|Rela[çc][ãa]o|Dados\s+Profissionais|\Z)'
                ):
                    m_tel_sec = re.search(pat_tel, ficha_raw, flags=re.IGNORECASE | re.DOTALL)
                    if m_tel_sec:
                        cand_tels = re.findall(r'(?:\(?\d{2}\)?[\s\.\-]*)?\d[\d\.\-\s]{6,13}\d', m_tel_sec.group(1))
                        for ct in cand_tels:
                            tf = formatar_telefone(ct)
                            if tf:
                                p['telefone'] = tf
                                break
                    if p['telefone']:
                        break
                if not p['telefone']:
                    contato_pm = _extrair_campo_ficha(ficha_inline, r'Contato', labels_todos)
                    if contato_pm:
                        p['telefone'] = formatar_telefone(contato_pm)

            # Endereços (prioriza Residencial sobre Comercial se houver ambos, ou junta se distintos)
            enderecos_res = []
            enderecos_com = []
            for m_end in re.finditer(
                r'Endere[çc]o\s*(Residencial|Comercial)?\s*:\s*(.+?)(?=\n\s*(?:Endere[çc]o|Dados\s+Profissionais|Caracter[ií]sticas|Pessoa\s+com\s+Defici[êe]ncia|Rela[çc][ãa]o\s+Intra-familiar|Modus\s+Operandi)|\Z)',
                ficha_raw,
                flags=re.IGNORECASE | re.DOTALL
            ):
                tipo_end = (m_end.group(1) or '').strip().upper()
                raw_e = re.sub(r'\s+', ' ', m_end.group(2)).strip()
                if not raw_e or eh_valor_vazio(raw_e):
                    continue
                fmt_e = _formatar_endereco(raw_e)
                if not fmt_e:
                    continue
                if tipo_end == 'COMERCIAL':
                    if fmt_e not in enderecos_com:
                        enderecos_com.append(fmt_e)
                else:
                    if fmt_e not in enderecos_res:
                        enderecos_res.append(fmt_e)

            if enderecos_res:
                p['endereco'] = enderecos_res[0]
            elif enderecos_com:
                p['endereco'] = enderecos_com[0]

            # Remove acentos apenas dos campos livres (preservando Estado Civil e Escolaridade que batem nos <select> HTML!)
            for key in ('nome', 'mae', 'pai', 'naturalidade', 'profissao', 'endereco', 'alcunha', 'rg'):
                if isinstance(p.get(key), str) and p[key]:
                    p[key] = remover_acentos(p[key])

            dados['envolvidos_detalhes'][nome_norm] = p

    # 10. Extração de Objetos, Veículos e Celulares
    bloco_objetos = re.search(
        r'\nObjetos[ \t]*\n(.*?)(?=(?:^|\n)[ \t]*(?:Complemento|Dados\s+Complementares|Hist[óo]rico|Narrativa|Condutor\s+da\s+ocorr[êe]ncia:)[ \t]*(?:\n|:)|\Z)',
        '\n' + texto,
        flags=re.DOTALL | re.IGNORECASE
    )

    # IMEIs mencionados no Complemento/Histórico (fallback para quando o policial só digitou o IMEI na narrativa!)
    texto_complemento = ""
    m_compl = re.search(r'\n(?:Complemento|Dados\s+Complementares|Hist[óo]rico)\s*\n(.*?)(?=\nCondutor\s+da\s+ocorr[êe]ncia:|\Z)', '\n' + texto, flags=re.DOTALL | re.IGNORECASE)
    if m_compl:
        texto_complemento = m_compl.group(1)
    imeis_narrativa = re.findall(r'IMEI\s*(?:N[º°o\.]*)?[:\s]*(\d{15})\b', texto_complemento, flags=re.IGNORECASE)

    if bloco_objetos and bloco_objetos.group(1).strip():
        txt_obj = bloco_objetos.group(1)
        obj_apreendidos_lines = []
        is_pmpe_obj = bool(re.search(r'(?:^|\n)\s*OBJETO\s+N[º°o]\s*\d+', txt_obj, re.IGNORECASE))

        if is_pmpe_obj:
            itens = re.split(r'\n(?=\s*OBJETO\s+N[º°o]\s*\d+)', '\n' + txt_obj, flags=re.IGNORECASE)
            for item in itens:
                item = item.strip()
                if not item:
                    continue
                m_tipo = re.search(r'Tipo\s+do\s+Objeto:\s*([^\n]+)', item, re.IGNORECASE)
                if not m_tipo:
                    continue
                nome_obj_orig = remover_acentos(m_tipo.group(1).strip()).upper()
                nome_obj = re.sub(r'\s*-\s*\d+$', '', nome_obj_orig).strip()

                m_cat = re.search(r'Categoria\s+do\s+Objeto:\s*([^\n]+)', item, re.IGNORECASE)
                categoria = remover_acentos(m_cat.group(1).strip()).upper() if m_cat else ""

                m_apr = re.search(r'Objeto\s+Apreendido:\s*(SIM|N[ÃA]O)', item, re.IGNORECASE)
                is_apreendido = True if not m_apr else (remover_acentos(m_apr.group(1)).upper() == 'SIM')

                m_posse = re.search(r'Em\s+posse\s+de:\s*([^\n]+)', item, re.IGNORECASE)
                prop_item = normalizar_nome(m_posse.group(1)) if m_posse else obj_owner_map.get(nome_obj_orig, "")
                if eh_placeholder_pessoa(prop_item):
                    prop_item = ""

                m_marca = re.search(r'Marca:\s*(.*?)(?=\s*Modelo:|\s*Cor:|\n|\Z)', item, re.IGNORECASE)
                m_modelo = re.search(r'Modelo:\s*(.*?)(?=\s*Cor:|\n|\Z)', item, re.IGNORECASE)
                m_cor = re.search(r'Cor:\s*(.*?)(?=\s*N[úu]mero\s+de\s+S[ée]rie:|\s*Caracter[ií]sticas|\n|\Z)', item, re.IGNORECASE)

                marca = remover_acentos(m_marca.group(1)).strip(' ,;.-\t\n\r').upper() if m_marca else ""
                modelo = remover_acentos(m_modelo.group(1)).strip(' ,;.-\t\n\r').upper() if m_modelo else ""
                cor = remover_acentos(m_cor.group(1)).strip(' ,;.-\t\n\r').upper() if m_cor else ""
                if eh_valor_vazio(marca): marca = ""
                if eh_valor_vazio(modelo): modelo = ""
                if eh_valor_vazio(cor): cor = ""

                marca_modelo_val = " ".join([x for x in (marca, modelo) if x]).strip()

                m_qtd = re.search(r'Quantidade:\s*([^\n]+)', item, re.IGNORECASE)
                qtd_fmt = _formatar_quantidade(m_qtd.group(1)) if m_qtd else ""

                detalhes = []
                if marca_modelo_val:
                    detalhes.append(f"Mod: {marca_modelo_val}")
                if cor:
                    detalhes.append(f"Cor: {cor}")

                is_celular = any(k in categoria or k in nome_obj for k in ('TELEF', 'CELULAR', 'SMARTPHONE'))
                is_veiculo = any(k in categoria or k in nome_obj for k in ('VEIC', 'AUTOM', 'MOTO', 'CARRO', 'CAMINHAO', 'ONIBUS'))

                if is_celular:
                    c = {"marca_modelo": marca_modelo_val or nome_obj, "imei1": "", "imei2": "", "proprietario": prop_item, "apreendido": is_apreendido}
                    m_i1 = re.search(r'Imei\s*1:\s*(\d{15})', item, re.IGNORECASE)
                    m_i2 = re.search(r'Imei\s*2:\s*(\d{15})', item, re.IGNORECASE)
                    imeis_all = re.findall(r'\b(\d{15})\b', item)
                    if m_i1: c['imei1'] = m_i1.group(1)
                    elif len(imeis_all) >= 1: c['imei1'] = imeis_all[0]
                    if m_i2: c['imei2'] = m_i2.group(1)
                    elif len(imeis_all) >= 2: c['imei2'] = imeis_all[1]

                    if c['imei1']: detalhes.append(f"IMEI1: {c['imei1']}")
                    if c['imei2']: detalhes.append(f"IMEI2: {c['imei2']}")
                    dados['celulares'].append(c)
                elif is_veiculo:
                    v = {"marca_modelo": marca_modelo_val or nome_obj, "placa": "", "chassi": "", "cor": cor, "proprietario": prop_item, "apreendido": is_apreendido}
                    m_pl = re.search(r'Placa\s*[:\-]?\s*([A-Z]{3}[-\s]?[0-9][A-Z0-9][0-9]{2}|[A-Z]{3}[-\s]?[0-9]{4})\b', item, re.IGNORECASE)
                    if m_pl: v['placa'] = re.sub(r'[\-\s]', '', m_pl.group(1).upper())
                    m_ch = re.search(r'Chassi\s*[:\-]?\s*([A-Z0-9]{17})\b', item, re.IGNORECASE)
                    if m_ch: v['chassi'] = m_ch.group(1).upper()
                    if v['placa']: detalhes.append(f"Placa: {v['placa']}")
                    if v['chassi']: detalhes.append(f"Chassi: {v['chassi']}")
                    dados['veiculos'].append(v)

                if qtd_fmt:
                    detalhes.append(f"Qtd: {qtd_fmt}")

                if is_apreendido:
                    titulo_obj = f"{nome_obj} ({categoria})" if categoria and categoria != nome_obj else nome_obj
                    linha_obj = f"{titulo_obj} - {', '.join(detalhes)}" if detalhes else titulo_obj
                    obj_apreendidos_lines.append(linha_obj)

        else:
            # Lógica PCPE (INFOPOL)
            itens = re.split(r'\n(?=[A-ZÀ-ÿ0-9/.\-\s\(\)]+?\s*\([^()\n]+\)\s*\n\s*Categoria/Marca/Modelo:)', '\n' + txt_obj, flags=re.IGNORECASE)
            if len(itens) <= 1:
                itens = re.split(r'\n(?=[^:\n]+\s*\([^()\n]+\)\s*\n)', '\n' + txt_obj)

            for item in itens:
                item = item.strip()
                if not item or 'Categoria/Marca/Modelo:' not in item:
                    continue

                m_header = re.match(r'^([^\n\(]+?)\s*\(([^()\n]+)\)', item)
                if not m_header:
                    continue

                nome_obj_orig = remover_acentos(m_header.group(1).strip()).upper()
                # Remove sufixo de índice do Infopol ("VEICULO - 0" -> "VEICULO", "CELULAR 01" -> "CELULAR", "MARTELO (1)" -> "MARTELO")
                nome_obj = re.sub(r'(?:\s*-\s*\d+|\s+0\d+|\s*\(\d+\))$', '', nome_obj_orig).strip()
                categoria = remover_acentos(m_header.group(2).strip()).upper()

                m_apr = re.search(r'Objeto\s+apreendido:\s*(Sim|N[ãa]o)', item, flags=re.IGNORECASE)
                is_apreendido = True if not m_apr else (remover_acentos(m_apr.group(1)).upper() == 'SIM')

                prop_item = obj_owner_map.get(nome_obj_orig, "") or obj_owner_map.get(nome_obj, "")

                m_cat_mod = re.search(r'Categoria/Marca/Modelo:\s*(.*?)(?=\s*-\s*Objeto\s+apreendido:|\n|\Z)', item, flags=re.IGNORECASE | re.DOTALL)
                cat_mod_raw = re.sub(r'\s+', ' ', m_cat_mod.group(1)).strip() if m_cat_mod else ""

                m_cor = re.search(r'\bCor:\s*(.*?)(?=\s+Quantidade:|\s+Valor|\n|\Z)', item, flags=re.IGNORECASE)
                cor = remover_acentos(m_cor.group(1)).strip(' ,;.-\t\n\r').upper() if m_cor else ""
                if eh_valor_vazio(cor) or cor == 'OUTRA COR':
                    cor = ""

                m_desc = re.search(r'Descri[çc][ãa]o:\s*(.*?)(?=\s*N[úu]mero\s+de\s+S[ée]rie:|\s*Cor:|\s*Quantidade:|\Z)', item, flags=re.IGNORECASE | re.DOTALL)
                desc_val = remover_acentos(re.sub(r'\s+', ' ', m_desc.group(1))).strip(' ,;.-\t\n\r').upper() if m_desc else ""
                if eh_valor_vazio(desc_val) or desc_val in (nome_obj, categoria, 'VEICULO', 'CELULAR', 'ARMA BRANCA', 'DOCUMENTO', 'MOEDA'):
                    desc_val = ""

                m_serie = re.search(r'N[úu]mero\s+de\s+S[ée]rie:\s*(.*?)(?=\s*Cor:|\s*Quantidade:|\s*Valor|\n|\Z)', item, flags=re.IGNORECASE)
                serie_val = remover_acentos(re.sub(r'\s+', ' ', m_serie.group(1))).strip(' ,;.-\t\n\r').upper() if m_serie else ""
                if eh_valor_vazio(serie_val):
                    serie_val = ""

                m_qtd = re.search(r'Quantidade:\s*(.*?)(?=\s*Valor\s+Unit[áa]rio:|\s*Valor\s+Total:|\n|\Z)', item, flags=re.IGNORECASE | re.DOTALL)
                qtd_fmt = _formatar_quantidade(m_qtd.group(1)) if m_qtd else ""

                m_val_tot = re.search(r'Valor\s+Total:\s*([\d\.,]+)\s*\(REAL\)', item, flags=re.IGNORECASE)
                if not m_val_tot:
                    m_val_tot = re.search(r'Valor\s+Unit[áa]rio:\s*([\d\.,]+)\s*\(REAL\)', item, flags=re.IGNORECASE)
                valor_real = ""
                if m_val_tot:
                    v_str = m_val_tot.group(1).strip()
                    if v_str not in ('0,00', '0.00', '0'):
                        valor_real = f"R$ {v_str}"

                is_veiculo = any(k in categoria or k in nome_obj for k in ('VEICULO', 'AUTOMOVEL', 'MOTOCICLETA', 'ONIBUS', 'MICROONIBUS', 'CAMINHAO'))
                is_celular = any(k in categoria or k in nome_obj for k in ('TELEF', 'CELULAR', 'SMARTPHONE'))
                is_moeda = any(k in categoria or k in nome_obj for k in ('MOEDA', 'DINHEIRO', 'NUMERARIO'))

                if is_veiculo:
                    mod_clean = _limpar_categoria_marca_modelo(cat_mod_raw, is_celular=False)
                    v = {"marca_modelo": mod_clean, "placa": "", "chassi": "", "cor": cor, "proprietario": prop_item, "apreendido": is_apreendido}

                    m_pl = re.search(r'Placa\s*[:\-]?\s*([A-Z]{3}[-\s]?[0-9][A-Z0-9][0-9]{2}|[A-Z]{3}[-\s]?[0-9]{4})\b', item, re.IGNORECASE)
                    if m_pl:
                        v['placa'] = re.sub(r'[\-\s]', '', m_pl.group(1).upper())
                    if v['placa'] == 'XXX0000':
                        v['placa'] = ''

                    m_ch = re.search(r'Chassi\s*[:\-]?\s*([A-Z0-9]{17})\b', item, re.IGNORECASE)
                    if m_ch:
                        v['chassi'] = m_ch.group(1).upper()

                    # Tenta enriquecer modelo exato pela narrativa se tiver placa (ex: "HONDA/ CG 150 TITAN EX, COR VERMELHA, PLACA NQB-5260")
                    if v['placa'] and texto_complemento:
                        pl_pat = v['placa'][:3] + r'[-\s]?' + v['placa'][3:]
                        m_nar_v = re.search(rf'([A-Z0-9]+/\s*[A-Z0-9\s]{2,25}?)\s*,\s*COR\s+[A-Z]+\s*,\s*PLACA\s+{pl_pat}', remover_acentos(texto_complemento).upper())
                        if m_nar_v:
                            v['marca_modelo'] = re.sub(r'\s+', ' ', m_nar_v.group(1)).strip()

                    dados['veiculos'].append(v)

                    if is_apreendido:
                        det = []
                        if v['marca_modelo']: det.append(f"Marca/Modelo: {v['marca_modelo']}")
                        if v['placa']: det.append(f"Placa: {v['placa']}")
                        if v['chassi']: det.append(f"Chassi: {v['chassi']}")
                        if v['cor']: det.append(f"Cor: {v['cor']}")
                        if desc_val and not v['placa'] and len(desc_val) > 10:
                            det.append(f"Desc: {desc_val}")
                        obj_apreendidos_lines.append(f"VEICULO - {', '.join(det)}" if det else "VEICULO")

                elif is_celular:
                    mod_clean = _limpar_categoria_marca_modelo(cat_mod_raw, is_celular=True)
                    # Se a descrição trouxer o modelo real (ex: "MOTOROLA E32"), usa!
                    if desc_val and len(desc_val) <= 35 and 'APARELHO' not in desc_val:
                        mod_clean = desc_val

                    c = {"marca_modelo": mod_clean or "CELULAR", "imei1": "", "imei2": "", "proprietario": prop_item, "apreendido": is_apreendido}

                    m_i1 = re.search(r'IMEI\s*1:\s*(\d{15})\b', item, re.IGNORECASE)
                    m_i2 = re.search(r'IMEI\s*2:\s*(\d{15})\b', item, re.IGNORECASE)
                    imeis_item = re.findall(r'(?:IMEI\s*N?[º°o\.]?\s*:?\s*|\b)(\d{15})\b', item, re.IGNORECASE)
                    if m_i1: c['imei1'] = m_i1.group(1)
                    elif len(imeis_item) >= 1: c['imei1'] = imeis_item[0]
                    if m_i2: c['imei2'] = m_i2.group(1)
                    elif len(imeis_item) >= 2 and imeis_item[1] != c['imei1']: c['imei2'] = imeis_item[1]

                    # Valida Número de Série: NUNCA aceitar número de telefone "(87)9.9650-5779 OPERADORA TIM" como IMEI!
                    is_serie_phone = bool(re.search(r'OPERADORA|\(\d{2}\)|\d{2}\.\d\.\d{4}', serie_val))
                    if not c['imei1'] and serie_val and not is_serie_phone and re.match(r'^[A-Z0-9]{8,20}$', serie_val):
                        c['imei1'] = serie_val

                    # Fallback: se celular apreendido ficou sem IMEI e há exatamente 1 IMEI na narrativa
                    if is_apreendido and not c['imei1'] and len(imeis_narrativa) == 1:
                        c['imei1'] = imeis_narrativa[0]

                    dados['celulares'].append(c)

                    if is_apreendido:
                        det = []
                        if mod_clean: det.append(f"Mod: {mod_clean}")
                        if cor: det.append(f"Cor: {cor}")
                        if c['imei1']: det.append(f"IMEI1: {c['imei1']}")
                        if c['imei2']: det.append(f"IMEI2: {c['imei2']}")
                        if serie_val and not is_serie_phone and serie_val != c['imei1']:
                            det.append(f"Série: {serie_val}")
                        if desc_val and len(desc_val) > 15:
                            det.append(f"Desc: {desc_val}")
                        if qtd_fmt: det.append(f"Qtd: {qtd_fmt}")
                        obj_apreendidos_lines.append(f"CELULAR - {', '.join(det)}" if det else "CELULAR")

                else:
                    if is_apreendido:
                        det = []
                        mod_clean = _limpar_categoria_marca_modelo(cat_mod_raw, is_celular=False)
                        if mod_clean and mod_clean != nome_obj:
                            det.append(f"Mod: {mod_clean}")
                        if is_moeda and valor_real:
                            det.append(f"Desc: QUANTIA EM ESPECIE NO VALOR DE {valor_real}")
                        elif desc_val:
                            det.append(f"Desc: {desc_val}")
                        if cor:
                            det.append(f"Cor: {cor}")
                        if serie_val:
                            det.append(f"Série: {serie_val}")
                        if qtd_fmt and not is_moeda:
                            det.append(f"Qtd: {qtd_fmt}")

                        titulo_obj = f"{nome_obj} ({categoria})" if categoria and categoria not in (nome_obj, 'OUTROS TIPO DE OBJETO') else nome_obj
                        obj_apreendidos_lines.append(f"{titulo_obj} - {', '.join(det)}" if det else titulo_obj)

        # Ordena celulares/veículos colocando os apreendidos primeiro
        dados['celulares'].sort(key=lambda x: 0 if x.get('apreendido', True) else 1)
        dados['veiculos'].sort(key=lambda x: 0 if x.get('apreendido', True) else 1)

        if obj_apreendidos_lines:
            dados['objetos_apreendidos'] = "\n".join(obj_apreendidos_lines)

    # 11. Pós-processamento estrito de envolvidos, deduplicação e hierarquia de papéis
    dados = post_process_envolvidos(dados)

    # Reconciliação final de chaves de envolvidos_detalhes com nomes das listas
    todos_nomes_listas = []
    for k in ('autores', 'vitimas', 'condutor', 'testemunhas', 'outros'):
        for nm in dados[k]:
            if nm not in todos_nomes_listas:
                todos_nomes_listas.append(nm)

    detalhes_reconciliados = {}
    for nome_lista in todos_nomes_listas:
        if nome_lista in dados['envolvidos_detalhes']:
            detalhes_reconciliados[nome_lista] = dados['envolvidos_detalhes'][nome_lista]
            detalhes_reconciliados[nome_lista]['nome'] = nome_lista
            continue
        nome_norm = normalizar_nome(nome_lista)
        for chave_det, val_det in dados['envolvidos_detalhes'].items():
            if normalizar_nome(chave_det) == nome_norm:
                val_det['nome'] = nome_lista
                detalhes_reconciliados[nome_lista] = val_det
                break

    for chave_det, val_det in dados['envolvidos_detalhes'].items():
        nome_norm = normalizar_nome(chave_det)
        if not eh_placeholder_pessoa(nome_norm) and not any(normalizar_nome(k) == nome_norm for k in detalhes_reconciliados):
            detalhes_reconciliados[chave_det] = val_det

    dados['envolvidos_detalhes'] = detalhes_reconciliados

    # Fallback de proprietário padrão para veículos/celulares sem dono identificado
    proprietario_padrao = ''
    for k in ('autores', 'vitimas', 'condutor', 'testemunhas', 'outros'):
        candidatos = [x for x in dados.get(k, []) if not re.match(r'^(?:A\s+)?(?:SOCIEDADE|COLETIVIDADE|ESTADO)\b', x)]
        if candidatos:
            proprietario_padrao = candidatos[0]
            break

    if proprietario_padrao:
        for v in dados.get('veiculos', []):
            if isinstance(v, dict) and not v.get('proprietario'):
                v['proprietario'] = proprietario_padrao
        for c in dados.get('celulares', []):
            if isinstance(c, dict) and not c.get('proprietario'):
                c['proprietario'] = proprietario_padrao

    has_id = bool(dados["boe"] or dados["boe_pm"])
    has_pessoas = len(dados["envolvidos_detalhes"]) > 0
    has_categorias = any(len(dados[k]) > 0 for k in ('vitimas', 'autores', 'testemunhas', 'condutor'))
    is_success = has_id and (has_pessoas or has_categorias)
    return is_success, dados


def clean_boe_raw_text(texto: str) -> str:
    texto = limpar_cabecalhos_infopol(texto)
    pattern_historico = r'(?:^|\n)(Complemento|Hist[óo]rico(?:\s+da\s+ocorr[êe]ncia)?|Historico)[:\s]*\n.*?(?=\nCondutor da ocorr[êe]ncia:|\nB\.O\. registrado pelo policial:|\Z)'
    texto = re.sub(pattern_historico, '\n\n[HISTORICO/NARRATIVA REMOVIDO VIA PYTHON PARA ECONOMIA DE TOKENS DA IA]\n\n', texto, flags=re.DOTALL | re.IGNORECASE)
    texto = re.sub(r'\n{3,}', '\n\n', texto)
    return texto.strip()

def fallback_json(error_msg: str):
    print(json.dumps({"success": False, "error": error_msg}))
    sys.exit(1)

def ler_arquivo(file_path: str, clean_mode: bool = True) -> str:
    abs_path = os.path.abspath(file_path)
    if not os.path.exists(file_path):
        return f"ERRO_DEBUG: Arquivo nao encontrado no caminho: {abs_path}"

    ext = os.path.splitext(file_path)[1].lower()
    try:
        if ext == '.pdf':
            try:
                doc = fitz.open(file_path)
            except Exception as e_fitz:
                return f"ERRO_DEBUG: Biblioteca PyMuPDF (fitz) falhou ao abrir o PDF: {str(e_fitz)}"

            full_text = ""
            for page in doc:
                full_text += page.get_text() + "\n"
            doc.close()
            return clean_boe_raw_text(full_text) if clean_mode else full_text
        else:
            with open(file_path, 'r', encoding='utf-8') as f:
                raw = f.read()
            return clean_boe_raw_text(raw) if clean_mode else raw
    except Exception as e_gen:
        return f"ERRO_DEBUG: Erro geral ao ler arquivo: {str(e_gen)}"

def get_prompt(texto):
    return f"""Extraia todos os dados deste Boletim de Ocorrência (PCPE ou PMPE) e retorne APENAS um JSON válido.
Inclua em "objetos_apreendidos" SOMENTE objetos com "Objeto apreendido: Sim" (nunca inclua "Objeto apreendido: Não").

TEXTO DO BOE:
{texto}"""

def call_deepseek(texto, api_key):
    url = "https://api.deepseek.com/chat/completions"
    headers = {
        "Content-Type": "application/json",
        "Authorization": f"Bearer {api_key}"
    }
    payload = {
        "model": "deepseek-chat",
        "messages": [
            {"role": "system", "content": "Você é um assistente especialista em extrair dados de Boletins de Ocorrência da Polícia Civil e Militar de Pernambuco."},
            {"role": "user", "content": get_prompt(texto)}
        ],
        "temperature": 0.1
    }

    req = urllib.request.Request(url, data=json.dumps(payload).encode(), headers=headers)
    with urllib.request.urlopen(req, timeout=60) as response:
        res = json.loads(response.read().decode())
        return res['choices'][0]['message']['content']

def process_with_deepseek(texto, config):
    if not config.get('deepseek_key'):
        return {"success": False, "error": "Chave do DeepSeek não configurada no .env."}

    max_tentativas = 3
    for tentativa in range(1, max_tentativas + 1):
        try:
            res = call_deepseek(texto, config['deepseek_key'])
            match = re.search(r'\{.*\}', res, re.DOTALL)
            dados = json.loads(match.group(0) if match else res)
            dados = post_process_envolvidos(dados)
            return dados
        except Exception as e:
            err_msg = str(e)
            if tentativa < max_tentativas and ("503" in err_msg or "timeout" in err_msg.lower() or "unavailable" in err_msg.lower()):
                time.sleep(5)
            else:
                return {"success": False, "error": f"Falha na IA (DeepSeek) apos {tentativa} tentativa(s): {err_msg}"}

if __name__ == "__main__":
    import argparse
    parser = argparse.ArgumentParser()
    parser.add_argument("file_path")
    parser.add_argument("--type", default='apfd')
    args = parser.parse_args()

    texto_raw_original = ler_arquivo(args.file_path, clean_mode=False)
    if texto_raw_original.startswith("ERRO_DEBUG:"):
        fallback_json(texto_raw_original)
    if not texto_raw_original.strip():
        fallback_json("O arquivo foi lido mas resultou em texto vazio. Verifique se o PDF contém texto selecionável.")

    success_py, py_data = parse_boe_python(texto_raw_original)
    py_data['texto_raw'] = texto_raw_original
    print(json.dumps({"success": True, "dados": py_data}, ensure_ascii=False))
