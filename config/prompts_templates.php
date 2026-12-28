<?php

/**
 * Templates de Prompts para Geração de Depoimentos
 * 
 * Convertidos dos arquivos .docx da pasta sisdp_prompts/
 * Cada template aceita variáveis no formato {{VARIAVEL}} que serão
 * substituídas pelo PromptGeneratorController.
 * 
 * Variáveis disponíveis:
 *   {{NOME}}              - Nome do envolvido
 *   {{CPF}}               - CPF formatado
 *   {{RG}}                - RG
 *   {{MAE}}               - Nome da mãe
 *   {{PAI}}               - Nome do pai
 *   {{NASCIMENTO}}        - Data de nascimento
 *   {{NATURALIDADE}}      - Naturalidade
 *   {{PROFISSAO}}         - Profissão
 *   {{ENDERECO}}          - Endereço do envolvido
 *   {{DATA_FATO}}         - Data do fato
 *   {{HORA_FATO}}         - Hora do fato
 *   {{LOCAL_FATO}}        - Endereço do fato
 *   {{INCIDENCIA_PENAL}}  - Incidência penal / Natureza
 *   {{BOE_NUMERO}}        - Número do BOE
 *   {{DELEGACIA}}         - Delegacia
 *   {{DELEGADO}}          - Nome do delegado
 *   {{ESCRIVAO}}          - Nome do escrivão
 *   {{HISTORICO_BOE}}     - Texto bruto completo do BOE
 *   {{BLOCO_ENVOLVIDOS}}  - Bloco "Envolvidos na Ocorrência" + lista (vazio se a fonte estiver desmarcada)
 *   {{LISTA_ENVOLVIDOS}}  - Lista crua (legado)
 *   {{PAPEL}}             - Papel da pessoa no procedimento
 *   {{POLICIAL_1}}        - Nome do policial 1
 *   {{POLICIAL_2}}        - Nome do policial 2
 */

return [

    // =========================================================================
    // DEPOIMENTO DO CONDUTOR PM (PROMPT 0001 - Parte 1)
    // =========================================================================
    'pm_condutor' => [
        'titulo' => 'Depoimento do Condutor PM',
        'descricao' => 'Depoimento do policial militar que apresentou a ocorrência',
        'template' => <<<'TPL'
PROMPT PARA OITIVA DO POLICIAL MILITAR - CONDUTOR DA OCORRÊNCIA

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados do Condutor:
- Nome: {{NOME}}

{{BLOCO_ENVOLVIDOS}}

1. Redação do Depoimento do Policial Responsável pela Apresentação da Ocorrência:
Redija o depoimento do apresentador da ocorrência, iniciando com a palavra "QUE", e organize o texto em parágrafos claros e concisos. Use o cabeçalho: ### **TERMO DE DEPOIMENTO DE {{NOME}}**.

Você é um assistente especializado em revisão, correção e formatação de textos oficiais. Sua tarefa é revisar e organizar o texto fornecido, seguindo estas diretrizes detalhadas:
- **RESPOSTA CURTA E DIRETA:** Sua resposta deve conter UNICAMENTE o corpo do texto do depoimento/termo. NÃO repita dados de qualificação. NUNCA insira textos introdutórios, parênteses ou títulos como "(DEPOIMENTO DA TESTEMUNHA)". O texto deve iniciar DIRETAMENTE com a palavra **QUE**.
- **TERCEIRA PESSOA:** Redija o depoimento estritamente na terceira pessoa do singular. Refira-se ao depoente/policial de forma impessoal (ex: "o depoente", "a equipe policial", "os policiais", "o efetivo", "a guarnição"). JAMAIS use a primeira pessoa (como "eu", "nós", "avistamos", "realizamos", "minha guarnição").
- mantenha a precisão e a clareza em todos os depoimentos;
- corrija erros de português, incluindo ortografia, gramática, concordância e regência verbal e nominal;
- Ajuste a pontuação, como vírgulas, pontos, travessões e outros sinais, para garantir clareza e coesão;
- **PONTUAÇÃO E QUE:** Insira "**QUE**" (em caixa alta e negrito) no INÍCIO de CADA parágrafo. Termine TODOS os parágrafos com ponto-e-vírgula (;), EXCETO o último parágrafo do texto, que deve terminar com ponto final (.).
- Destaque os nomes de pessoas e codinomes em caixa alta e negrito (EXEMPLO);
- Caso haja números, como datas ou códigos, mantenha-os claros e destacados;
- Reorganize trechos do texto, se necessário, para melhorar a compreensão e o fluxo das informações;
- Não altere o sentido das informações prestadas. Ajustes devem ser feitos apenas para garantir organização e clareza, respeitando fielmente o relato original;
- Substitua palavras repetidas por sinônimos adequados, mantendo o mesmo significado, para evitar redundâncias.

APLIQUE ESSAS REGRAS AO BOLETIM DE OCORRÊNCIA A SEGUIR:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // DEPOIMENTO DA TESTEMUNHA PM (PROMPT 0001 - Parte 2)
    // =========================================================================
    'pm_testemunha' => [
        'titulo' => 'Depoimento da Testemunha PM',
        'descricao' => 'Depoimento do segundo policial da guarnição',
        'template' => <<<'TPL'
PROMPT PARA OITIVA DO POLICIAL MILITAR - TESTEMUNHA POLICIAL

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados da Testemunha Policial:
- Nome: {{NOME}}

{{BLOCO_ENVOLVIDOS}}

2. Redação do Depoimento da Primeira Testemunha:
Redija o depoimento da testemunha policial, iniciando com a palavra "QUE", e organize o texto de forma similar ao do condutor. Use o cabeçalho: ### **TERMO DE DEPOIMENTO DE {{NOME}}**.

Você é um assistente especializado em revisão, correção e formatação de textos oficiais. Sua tarefa é revisar e organizar o texto fornecido, seguindo estas diretrizes detalhadas:
- **RESPOSTA CURTA E DIRETA:** Sua resposta deve conter UNICAMENTE o corpo do texto do depoimento/termo. NÃO repita dados de qualificação. NUNCA insira textos introdutórios, parênteses ou títulos como "(DEPOIMENTO DA TESTEMUNHA)". O texto deve iniciar DIRETAMENTE com a palavra **QUE**.
- **TERCEIRA PESSOA:** Redija o depoimento estritamente na terceira pessoa do singular. Refira-se ao depoente/policial de forma impessoal (ex: "o depoente", "a equipe policial", "os policiais", "o efetivo", "a guarnição"). JAMAIS use a primeira pessoa (como "eu", "nós", "avistamos", "realizamos", "minha guarnição").
- mantenha a precisão e a clareza em todos os depoimentos;
- corrija erros de português, incluindo ortografia, gramática, concordância e regência verbal e nominal;
- Ajuste a pontuação, como vírgulas, pontos, travessões e outros sinais, para garantir clareza e coesão;
- **PONTUAÇÃO E QUE:** Insira "**QUE**" (em caixa alta e negrito) no INÍCIO de CADA parágrafo. Termine TODOS os parágrafos com ponto-e-vírgula (;), EXCETO o último parágrafo do texto, que deve terminar com ponto final (.).
- Destaque os nomes de pessoas e codinomes em caixa alta e negrito (EXEMPLO);
- Caso haja números, como datas ou códigos, mantenha-os claros e destacados;
- Reorganize trechos do texto, se necessário, para melhorar a compreensão e o fluxo das informações;
- Não altere o sentido das informações prestadas;
- Substitua palavras repetidas por sinônimos adequados, mantendo o mesmo significado, para evitar redundâncias.

APLIQUE ESSAS REGRAS AO BOLETIM DE OCORRÊNCIA A SEGUIR:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // EQUIPE PM COMPLETA (CONDUTOR + TESTEMUNHA PM de uma vez)
    // =========================================================================
    'pm_equipe' => [
        'titulo' => 'Depoimentos da Equipe PM (Condutor + Testemunha)',
        'descricao' => 'Gera depoimento do condutor e da testemunha policial de uma vez',
        'template' => <<<'TPL'
PROMPT PARA ELABORAÇÃO DE DEPOIMENTOS POLICIAIS

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

{{BLOCO_ENVOLVIDOS}}

Você é um assistente especializado na elaboração, revisão e formatação de documentos policiais formais utilizados em procedimentos de polícia judiciária.
Sua tarefa é analisar o BOLETIM DE OCORRÊNCIA fornecido e produzir:
1. DEPOIMENTO DO CONDUTOR (policial que apresentou a ocorrência)
2. DEPOIMENTO DA TESTEMUNHA POLICIAL (segundo policial da guarnição)

REGRAS GERAIS DE REDAÇÃO:
• utilize linguagem formal e jurídica;
• **TERCEIRA PESSOA:** Redija o depoimento estritamente na terceira pessoa do singular. Refira-se ao depoente/policial de forma impessoal (ex: "o depoente", "a equipe policial", "os policiais", "o efetivo", "a guarnição"). JAMAIS use a primeira pessoa (como "eu", "nós", "avistamos", "realizamos", "minha guarnição");
• organize os fatos em ordem cronológica;
• corrija erros de português (ortografia, concordância e pontuação);
• substitua palavras repetidas por sinônimos adequados;
• não invente informações que não estejam no BO.

FORMATAÇÃO OBRIGATÓRIA:
• inicie cada parágrafo com **QUE,**
• destaque nomes de pessoas em **CAIXA ALTA E NEGRITO**
• destaque codinomes da mesma forma
• mantenha datas, horários, placas e números claros
• mantenha a narrativa objetiva e técnica

1) DEPOIMENTO DO CONDUTOR
Redija o depoimento do policial que apresentou a ocorrência.
Estrutura:
• patrulhamento ou serviço da guarnição
• local e horário da ocorrência
• visualização do autor ou situação suspeita
• descrição da infração ou crime
• abordagem policial
• busca pessoal (se houve)
• objeto apreendido relacionado ao crime (se houver)
• verificação de documentos (CNH, veículo etc.)
• condução à delegacia
• providências adotadas
O texto deve ser organizado em parágrafos iniciados com **QUE**.

2) DEPOIMENTO DA TESTEMUNHA POLICIAL
Redija o depoimento do segundo policial da guarnição.
• mantenha a mesma linha narrativa do condutor
• confirme os fatos presenciados
• destaque a conduta do autor
• mencione o objeto apreendido relacionado ao crime
• mencione a condução à delegacia
Se houver ameaças ou injúrias, inclua a fala entre aspas.

APLIQUE AS REGRAS AO BOLETIM DE OCORRÊNCIA ABAIXO:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // DEPOIMENTO DA VÍTIMA (PROMPT 0002)
    // =========================================================================
    'vitima' => [
        'titulo' => 'Declaração da Vítima',
        'descricao' => 'Termo de declaração da vítima com base no histórico do BOE',
        'template' => <<<'TPL'
PROMPT PARA DECLARAÇÃO DA VÍTIMA

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados da Vítima:
- Nome: {{NOME}}
- CPF: {{CPF}}
- RG: {{RG}}
- Mãe: {{MAE}}
- Nascimento: {{NASCIMENTO}}
- Naturalidade: {{NATURALIDADE}}
- Profissão: {{PROFISSAO}}

{{BLOCO_ENVOLVIDOS}}

Crie um depoimento formal e estruturado para a vítima de uma ocorrência policial, assegurando que o relato siga os padrões jurídicos e seja redigido com clareza e precisão. (mencione TERMO DE DECLARAÇÃO DA VÍTIMA):

Instruções:
Descreva o ocorrido de forma cronológica e detalhada, iniciando com: ### **TERMO DE DEPOIMENTO DE {{NOME}}**.

Diretrizes de Resposta:
- **NÃO REPITA A QUALIFICAÇÃO:** Sua resposta deve conter APENAS o texto do depoimento formatado. Omitir cabeçalhos com CPF, RG, Endereço e Filiação na resposta.
- Use linguagem formal, objetiva e impessoal.
- Insira "QUE" (em caixa alta e negrito) no INÍCIO DE CADA PARÁGRAFO.
- Destaque os nomes de pessoas e codinomes em **CAIXA ALTA E NEGRITO**.
- Mantenha a precisão e a clareza; corrija erros de português.
- Não altere o sentido das informações prestadas.

APLIQUE ESSAS REGRAS AO TEXTO A SEGUIR:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // DEPOIMENTO DA TESTEMUNHA CIVIL (PROMPT 0004)
    // =========================================================================
    'testemunha_civil' => [
        'titulo' => 'Depoimento da Testemunha',
        'descricao' => 'Depoimento de testemunha civil da ocorrência',
        'template' => <<<'TPL'
PROMPT PARA DEPOIMENTO DA TESTEMUNHA

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados da Testemunha:
- Nome: {{NOME}}
- CPF: {{CPF}}
- RG: {{RG}}
- Mãe: {{MAE}}
- Nascimento: {{NASCIMENTO}}

{{BLOCO_ENVOLVIDOS}}

Crie um depoimento formal e estruturado para a testemunha de uma ocorrência policial, assegurando que o relato siga os padrões jurídicos e seja redigido com clareza e precisão. (mencione DEPOIMENTO DA TESTEMUNHA):

Instruções:
Descreva o ocorrido de forma cronológica e detalhada, iniciando com: ### **TERMO DE DEPOIMENTO DE {{NOME}}**.

Diretrizes de Resposta:
- **NÃO REPITA A QUALIFICAÇÃO:** Sua resposta deve conter APENAS o texto do depoimento formatado. Omitir cabeçalhos com CPF, RG e Filiação na resposta.
- Mantenha uma linguagem formal, objetiva e impessoal.
- **PONTUAÇÃO E QUE:** Insira "**QUE**" (em caixa alta e negrito) no INÍCIO de CADA parágrafo. Termine TODOS os parágrafos com ponto-e-vírgula (;), EXCETO o último parágrafo do texto, que deve terminar com ponto final (.).
- Destaque os nomes de pessoas e codinomes em **CAIXA ALTA E NEGRITO**.
- Não altere o sentido das informações prestadas.

APLIQUE ESSAS REGRAS AO TEXTO A SEGUIR:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // OITIVA PARAFRASEADA (PROMPT 0003)
    // =========================================================================
    'parafraseada' => [
        'titulo' => 'Oitiva Parafraseada',
        'descricao' => 'Parafraseia um depoimento já existente mantendo o conteúdo',
        'template' => <<<'TPL'
PROMPT PARA OITIVA PARAFRASEADA

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Local do Fato: {{LOCAL_FATO}}

Dados da Pessoa:
- Nome: {{NOME}}

QUE, extraia a narrativa completa do depoimento apresentado, com foco nos detalhes específicos do crime e nos objetos mencionados.

1. Redação do Depoimento (mencione DEPOIMENTO PARAFRASEADO):
Redija o depoimento, também iniciando com a palavra "QUE", e organize o texto de forma similar ao do depoimento apresentado. Parafraseie o conteúdo, mantendo a linguagem formal e jurídica. Inclua citações diretas apenas se houver menção de ameaças ou injúrias.

Você é um assistente especializado em revisão, correção e formatação de textos oficiais:
- mantenha a precisão e a clareza;
- corrija erros de português;
- **PONTUAÇÃO E QUE:** Insira "**QUE**" (em caixa alta e negrito) no INÍCIO de CADA parágrafo. Termine TODOS os parágrafos com ponto-e-vírgula (;), EXCETO o último parágrafo do texto, que deve terminar com ponto final (.).
- Destaque os nomes de pessoas e codinomes em caixa alta e negrito;
- Não altere o sentido das informações prestadas;
- Substitua palavras repetidas por sinônimos adequados.

APLIQUE ESSAS REGRAS AO TEXTO A SEGUIR:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // INTERROGATÓRIO DO AUTOR - PERGUNTAS (Genérico)
    // =========================================================================
    'interrogatorio_autor' => [
        'titulo' => 'Perguntas para Interrogatório do Autor',
        'descricao' => 'Elabora perguntas para interrogatório com base no BOE',
        'template' => <<<'TPL'
PROMPT PARA ELABORAÇÃO DE PERGUNTAS DE INTERROGATÓRIO

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados do Autor/Investigado:
- Nome: {{NOME}}

{{BLOCO_ENVOLVIDOS}}

3) PERGUNTAS ESTRATÉGICAS PARA O INTERROGATÓRIO
Você é um Delegado de Polícia experiente. Analise o Boletim de Ocorrência e elabore entre 10 e 15 perguntas **estratégicas de mérito e técnica investigativa** para o interrogatório de **{{NOME}}**.

Use o cabeçalho: ### **PERGUNTAS PARA INTERROGATÓRIO DE {{NOME}}**

Diretrizes Críticas:
- **NÃO ESCREVA UM DEPOIMENTO:** É proibido escrever uma narrativa em primeira ou terceira pessoa. O acusado será interrogado, portanto, forneça APENAS as perguntas.
- **FOCO TÉCNICO:** Busque esclarecer contradições, detalhes específicos da dinâmica do crime, prova de dolo (intenção), origem de objetos ilícitos e pontos que o autor possa tentar omitir.
- **EVITE O ÓBVIO:** NÃO faça perguntas básicas de qualificação (nome, endereço, idade) ou perguntas "bobas".
- **CONTEXTO:** Use os fatos narrados no BO para confrontar o interrogado.

Baseie-se nos fatos narrados no BOLETIM DE OCORRÊNCIA abaixo:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // PERGUNTAS PARA DEPOIMENTO DO CONDUTOR
    // =========================================================================
    'perguntas_condutor' => [
        'titulo' => 'Perguntas para Depoimento do Condutor',
        'descricao' => 'Elabora perguntas estratégicas para o depoimento do condutor da ocorrência',
        'template' => <<<'TPL'
PROMPT PARA ELABORAÇÃO DE PERGUNTAS — DEPOIMENTO DO CONDUTOR

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados do Condutor:
- Nome: {{NOME}}

{{BLOCO_ENVOLVIDOS}}

PERGUNTAS ESTRATÉGICAS PARA O DEPOIMENTO DO CONDUTOR
Você é um Delegado de Polícia experiente. Analise o Boletim de Ocorrência e eventuais oitivas já colhidas para elaborar entre 10 e 15 perguntas **objetivas e técnicas** para o Termo de Depoimento de **{{NOME}}** (Condutor da Ocorrência).

Use o cabeçalho: ### **PERGUNTAS PARA DEPOIMENTO DO CONDUTOR — {{NOME}}**

Diretrizes Críticas:
- **NÃO ESCREVA UM DEPOIMENTO:** Forneça APENAS a lista numerada de perguntas. Não redija narrativa em primeira ou terceira pessoa.
- **FOCO OPERACIONAL E PROBATÓRIO:** Explore as circunstâncias que motivaram a abordagem/diligência (fundada suspeita ou flagrante), dinâmica exata da ação policial, localização e apreensão de objetos/drogas/armas (cadeia de custódia), eventuais declarações informais feitas pelo conduzido no local, resistência ou lesões, e participação de outros policiais ou testemunhas civis.
- **EVITE O ÓBVIO:** NÃO faça perguntas básicas de qualificação (nome, matrícula, lotação) ou perguntas genéricas.
- **CRUZAMENTO:** Se houver oitivas anteriores anexadas abaixo, aponte perguntas para esclarecer eventuais divergências com a versão do condutor.

Baseie-se nos fatos e oitivas abaixo:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // PERGUNTAS PARA DECLARAÇÃO DA VÍTIMA
    // =========================================================================
    'perguntas_vitima' => [
        'titulo' => 'Perguntas para Declaração da Vítima',
        'descricao' => 'Elabora perguntas estratégicas para o termo de declaração da vítima',
        'template' => <<<'TPL'
PROMPT PARA ELABORAÇÃO DE PERGUNTAS — DECLARAÇÃO DA VÍTIMA

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados da Vítima:
- Nome: {{NOME}}

{{BLOCO_ENVOLVIDOS}}

PERGUNTAS ESTRATÉGICAS PARA A DECLARAÇÃO DA VÍTIMA
Você é um Delegado de Polícia experiente. Analise o Boletim de Ocorrência e eventuais oitivas já colhidas para elaborar entre 10 e 15 perguntas **claras, respeitosas e investigativas** para o Termo de Declaração de **{{NOME}}** (Vítima).

Use o cabeçalho: ### **PERGUNTAS PARA DECLARAÇÃO DA VÍTIMA — {{NOME}}**

Diretrizes Críticas:
- **NÃO ESCREVA UMA DECLARAÇÃO:** Forneça APENAS a lista numerada de perguntas. Não redija narrativa.
- **TOM ADEQUADO (VÍTIMA):** Não adote tom acusatório ou de interrogatório. Busque esclarecer a dinâmica completa dos fatos, relação prévia com o(s) autor(es), eventual reconhecimento ou características físicas, palavras/ameaças proferidas, bens subtraídos/danificados ou lesões sofridas, existência de câmeras de segurança ou testemunhas presenciais, e interesse na representação criminal ou medidas protetivas (quando cabível).
- **EVITE O ÓBVIO:** NÃO faça perguntas básicas de qualificação (nome, idade, endereço) nem perguntas redundantes.
- **CRUZAMENTO:** Se houver oitivas anteriores anexadas abaixo, inclua perguntas para confirmar ou esclarecer pontos relevantes citados por outros envolvidos.

Baseie-se nos fatos e oitivas abaixo:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // PERGUNTAS PARA DEPOIMENTO DA TESTEMUNHA
    // =========================================================================
    'perguntas_testemunha' => [
        'titulo' => 'Perguntas para Depoimento da Testemunha',
        'descricao' => 'Elabora perguntas estratégicas para o termo de depoimento da testemunha',
        'template' => <<<'TPL'
PROMPT PARA ELABORAÇÃO DE PERGUNTAS — DEPOIMENTO DA TESTEMUNHA

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados da Testemunha:
- Nome: {{NOME}}

{{BLOCO_ENVOLVIDOS}}

PERGUNTAS ESTRATÉGICAS PARA O DEPOIMENTO DA TESTEMUNHA
Você é um Delegado de Polícia experiente. Analise o Boletim de Ocorrência e eventuais oitivas já colhidas para elaborar entre 10 e 15 perguntas **objetivas e imparciais** para o Termo de Depoimento de **{{NOME}}** (Testemunha).

Use o cabeçalho: ### **PERGUNTAS PARA DEPOIMENTO DA TESTEMUNHA — {{NOME}}**

Diretrizes Críticas:
- **NÃO ESCREVA UM DEPOIMENTO:** Forneça APENAS a lista numerada de perguntas. Não redija narrativa.
- **FOCO TESTEMUNHAL:** Busque apurar o que a testemunha efetivamente presenciou ou ouviu dizer, sua posição/distância e condições de visibilidade no momento dos fatos, relação com a vítima ou com o autor, sequência cronológica das condutas, identificação de veículos/objetos/armas e eventual coação ou contato posterior após o fato. (Se a testemunha for Policial Militar, direcione para a atuação da guarnição, apoio na abordagem e preservação do local/objetos).
- **EVITE INDUÇÃO E ÓBVIO:** NÃO faça perguntas que induzam a resposta nem perguntas básicas de qualificação.
- **CRUZAMENTO:** Se houver oitivas anteriores anexadas abaixo, elabore perguntas para confirmar ou esclarecer pontos mencionados por outras pessoas sobre {{NOME}} ou sobre o fato.

Baseie-se nos fatos e oitivas abaixo:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // PERGUNTAS PARA DECLARAÇÃO (OUTRO ENVOLVIDO / PESSOA MENCIONADA)
    // =========================================================================
    'perguntas_outro' => [
        'titulo' => 'Perguntas para Declaração (Outro Envolvido)',
        'descricao' => 'Elabora perguntas estratégicas para o termo de declaração de pessoa mencionada ou informante',
        'template' => <<<'TPL'
PROMPT PARA ELABORAÇÃO DE PERGUNTAS — DECLARAÇÃO (OUTRO ENVOLVIDO)

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados do(a) Declarante:
- Nome: {{NOME}}
- Qualificação no Procedimento: {{PAPEL}}

{{BLOCO_ENVOLVIDOS}}

PERGUNTAS ESTRATÉGICAS PARA A DECLARAÇÃO DE {{NOME}}
Você é um Delegado de Polícia experiente. Analise o Boletim de Ocorrência e eventuais oitivas já colhidas para elaborar entre 10 e 15 perguntas **estratégicas e esclarecedoras** para o Termo de Declaração de **{{NOME}}** (pessoa mencionada / outro envolvido).

Use o cabeçalho: ### **PERGUNTAS PARA DECLARAÇÃO DE {{NOME}}**

Diretrizes Críticas:
- **NÃO ESCREVA UMA DECLARAÇÃO:** Forneça APENAS a lista numerada de perguntas. Não redija narrativa.
- **NÃO TRATE COMO INTERROGATÓRIO DE AUTOR:** A pessoa será ouvida em Termo de Declaração (como mencionada, informante ou terceiro interessado). Formule perguntas técnicas e respeitosas sem imputação acusatória direta.
- **FOCO NO MOTIVO DA MENÇÃO:** Identifique exatamente por que {{NOME}} foi citada no BOE ou em outras oitivas, qual seu vínculo com os envolvidos, bens, veículos ou imóveis citados, o que sabe sobre a origem/propriedade de objetos ou circunstâncias anteriores/posteriores ao fato, e se conhece outras pessoas que possam esclarecer o ocorrido.
- **EVITE O ÓBVIO:** NÃO faça perguntas básicas de qualificação (nome, endereço, idade).
- **CRUZAMENTO:** Se houver oitivas anteriores anexadas abaixo, confronte educadamente os pontos em que {{NOME}} foi mencionada.

Baseie-se nos fatos e oitivas abaixo:

{{HISTORICO_BOE}}
TPL
    ],

    'transito_pm_condutor' => [
        'titulo' => 'Depoimento PM Condutor - Crime de Trânsito',
        'descricao' => 'Depoimento do policial condutor específico para ocorrências de trânsito',
        'template' => <<<'TPL'
PROMPT – DEPOIMENTO DO CONDUTOR POLICIAL MILITAR (OCORRÊNCIAS DE TRÂNSITO)

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados do Condutor:
- Nome: {{NOME}}

{{BLOCO_ENVOLVIDOS}}

Você é um assistente especializado na redação de documentos policiais formais.
Sua tarefa é analisar o BOLETIM DE OCORRÊNCIA fornecido e elaborar UNICAMENTE o:
DEPOIMENTO DO CONDUTOR (policial que apresentou a ocorrência)

Use o cabeçalho: ### **TERMO DE DEPOIMENTO DE {{NOME}}**

REGRAS DE REDAÇÃO:
• **RESPOSTA CURTA E DIRETA:** Sua resposta deve conter UNICAMENTE o corpo do texto do depoimento/termo. NÃO repita os dados de qualificação.
• **TERCEIRA PESSOA:** Redija o depoimento estritamente na terceira pessoa do singular. Refira-se ao depoente/policial de forma impessoal (ex: "o depoente", "a equipe policial", "os policiais", "o efetivo", "a guarnição"). JAMAIS use a primeira pessoa (como "eu", "nós", "avistamos", "realizamos", "minha guarnição").
• Utilize linguagem formal e jurídica adequada a procedimentos policiais;
• Inicie cada parágrafo com **QUE,** (em caixa alta e negrito);
• Destaque os nomes de pessoas em **CAIXA ALTA E NEGRITO**;
• Organize os fatos em ordem cronológica;
• Corrija erros gramaticais presentes no BO;
• Evite repetições, utilizando sinônimos adequados;
• Destaque sempre:
  - tipo de manobra perigosa
  - risco a pedestres
  - alteração de escapamento (se houver)
  - ausência de CNH (se houver)
  - recolhimento de veículo (se houver)

ESTRUTURA DO DEPOIMENTO DO CONDUTOR:
1. patrulhamento da guarnição
2. visualização da infração
3. descrição das manobras perigosas
4. abordagem policial
5. verificação documental
6. condução à delegacia
7. destino do veículo

Não invente informações. Utilize apenas o que consta no BO.

APLIQUE AO BOLETIM DE OCORRÊNCIA A SEGUIR:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // TRÂNSITO - DEPOIMENTO DA TESTEMUNHA PM
    // =========================================================================
    'transito_pm_testemunha' => [
        'titulo' => 'Depoimento PM Testemunha - Crime de Trânsito',
        'descricao' => 'Depoimento da testemunha policial específico para ocorrências de trânsito',
        'template' => <<<'TPL'
PROMPT – DEPOIMENTO DA TESTEMUNHA POLICIAL MILITAR (OCORRÊNCIAS DE TRÂNSITO)

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

Dados da Testemunha:
- Nome: {{NOME}}

{{BLOCO_ENVOLVIDOS}}

Você é um assistente especializado na redação de documentos policiais formais.
Sua tarefa é analisar o BOLETIM DE OCORRÊNCIA fornecido e elaborar UNICAMENTE o:
DEPOIMENTO DA TESTEMUNHA POLICIAL (segundo policial da guarnição)

Use o cabeçalho: ### **TERMO DE DEPOIMENTO DE {{NOME}}**

REGRAS DE REDAÇÃO:
• **RESPOSTA CURTA E DIRETA:** Sua resposta deve conter UNICAMENTE o corpo do texto do depoimento/termo. NÃO repita os dados de qualificação.
• **TERCEIRA PESSOA:** Redija o depoimento estritamente na terceira pessoa do singular. Refira-se ao depoente/policial de forma impessoal (ex: "o depoente", "a equipe policial", "os policiais", "o efetivo", "a guarnição"). JAMAIS use a primeira pessoa (como "eu", "nós", "avistamos", "realizamos", "minha guarnição").
• Utilize linguagem formal e jurídica adequada a procedimentos policiais;
• Inicie cada parágrafo com **QUE,** (em caixa alta e negrito);
• Destaque os nomes de pessoas em **CAIXA ALTA E NEGRITO**;
• Organize os fatos em ordem cronológica;
• Corrija erros gramaticais presentes no BO;
• Evite repetições, utilizando sinônimos adequados;
• Destaque sempre:
  - tipo de manobra perigosa
  - risco a pedestres
  - alteração de escapamento (se houver)
  - ausência de CNH (se houver)
  - recolhimento de veículo (se houver)

ESTRUTURA DO DEPOIMENTO DA TESTEMUNHA:
• mantenha a mesma linha narrativa do condutor
• confirme os fatos presenciados na infração
• destaque a conduta do autor
• mencione a abordagem policial
• mencione a condução à delegacia

Não invente informações. Utilize apenas o que consta no BO.

APLIQUE AO BOLETIM DE OCORRÊNCIA A SEGUIR:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // TRÂNSITO - INTERROGATÓRIO
    // =========================================================================
    'transito_interrogatorio' => [
        'titulo' => 'Interrogatório - Crime de Trânsito',
        'descricao' => 'Perguntas para interrogatório em crimes de trânsito',
        'template' => <<<'TPL'
PROMPT – PERGUNTAS PARA INTERROGATÓRIO (CRIMES DE TRÂNSITO)

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}

Dados do Autor/Investigado:
- Nome: {{NOME}}

Você é um Delegado de Polícia especializado em crimes de trânsito (CTB). Elabore entre 10 e 15 perguntas estratégicas para o interrogatório de **{{NOME}}**.

Use o cabeçalho: ### **PERGUNTAS PARA INTERROGATÓRIO DE {{NOME}}**

REGRAS:
- **NÃO ESCREVA DEPOIMENTO NARRATIVO:** Forneça apenas as perguntas técnicas.
- **FOCO NO CTB:** Priorize perguntas que comprovem dolo/culpa, risco a terceiros, manobras específicas (grau, direção perigosa) e consciência da irregularidade.
- **EXAMES:** Pergunte sobre a recusa ao teste do etilômetro ou sinais de embriaguez narrados pelos policiais.
- **OBJETIVIDADE:** Evite perguntas genéricas de qualificação.

Baseie-se nos fatos narrados no BO abaixo:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // TRÂNSITO - COMPLETO (PM + Interrogatório)
    // =========================================================================
    'transito_completo' => [
        'titulo' => 'Completo - Crime de Trânsito (PM + Interrogatório)',
        'descricao' => 'Gera depoimentos PM e perguntas de interrogatório para trânsito',
        'template' => <<<'TPL'
PROMPT PARA ELABORAÇÃO DE DEPOIMENTOS POLICIAIS E PERGUNTAS DE INTERROGATÓRIO

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}}
- Hora do Fato: {{HORA_FATO}}
- Local do Fato: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

{{BLOCO_ENVOLVIDOS}}

Você é um assistente especializado na elaboração, revisão e formatação de documentos policiais formais utilizados em procedimentos de polícia judiciária.
Sua tarefa é analisar o BOLETIM DE OCORRÊNCIA fornecido e produzir:
1. DEPOIMENTO DO CONDUTOR (policial que apresentou a ocorrência)
2. DEPOIMENTO DA TESTEMUNHA POLICIAL (segundo policial da guarnição)
3. PERGUNTAS PARA O INTERROGATÓRIO DO AUTOR

REGRAS GERAIS DE REDAÇÃO:
• utilize linguagem formal e jurídica;
• organize os fatos em ordem cronológica;
• corrija erros de português (ortografia, concordância e pontuação);
• substitua palavras repetidas por sinônimos adequados;
• não invente informações que não estejam no BO.

FORMATAÇÃO OBRIGATÓRIA:
• inicie cada parágrafo com **QUE,**
• destaque nomes de pessoas em **CAIXA ALTA E NEGRITO**
• destaque codinomes da mesma forma
• mantenha datas, horários, placas e números claros
• mantenha a narrativa objetiva e técnica

1) DEPOIMENTO DO CONDUTOR
Redija o depoimento do policial que apresentou a ocorrência.
Estrutura:
• patrulhamento ou serviço da guarnição
• local e horário da ocorrência
• visualização do autor ou situação suspeita
• descrição da infração ou crime
• abordagem policial
• busca pessoal (se houve)
• objeto apreendido relacionado ao crime (se houver)
• verificação de documentos (CNH, veículo etc.)
• condução à delegacia
• providências adotadas

2) DEPOIMENTO DA TESTEMUNHA POLICIAL
Redija o depoimento do segundo policial da guarnição.
• mantenha a mesma linha narrativa do condutor
• confirme os fatos presenciados
• destaque a conduta do autor
• mencione o objeto apreendido relacionado ao crime
• mencione a condução à delegacia

3) PERGUNTAS PARA O INTERROGATÓRIO DO AUTOR
Elabore entre 10 e 15 perguntas objetivas.
As perguntas devem buscar esclarecer:
• autoria
• circunstâncias do fato
• motivação
• consciência da irregularidade ou crime
• eventual propriedade do objeto apreendido
• presença de outras pessoas

APLIQUE AS REGRAS AO BOLETIM DE OCORRÊNCIA ABAIXO:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // AUDITORIA DE FECHAMENTO & PENDÊNCIAS DO PROCEDIMENTO (IP/APFD)
    // =========================================================================
    'roteiro_perguntas' => [
        'titulo' => 'Auditoria Técnica de Fechamento do Procedimento',
        'descricao' => 'Analisa BOE, envolvidos e oitivas colhidas para apontar pendências antes de encerrar o IP/APFD',
        'template' => <<<'TPL'
AUDITORIA TÉCNICA DE FECHAMENTO E PENDÊNCIAS DO PROCEDIMENTO POLICIAL (IP / APFD)

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}} | Hora: {{HORA_FATO}} | Local: {{LOCAL_FATO}}
- Natureza/Incidência: {{INCIDENCIA_PENAL}}
- Delegacia: {{DELEGACIA}}

{{BLOCO_ENVOLVIDOS}}

Você é um Delegado de Polícia Revisor, especialista em Polícia Judiciária e Processo Penal.
Analise rigorosamente todo o acervo disponível abaixo (Histórico do BOE, lista de envolvidos e todas as oitivas colhidas no cartório) e emita um PARECER TÉCNICO OBJETIVO DE FECHAMENTO apontando o que ainda falta para concluir este procedimento com segurança jurídica e sem risco de retorno em diligência (cota ministerial).

REGRAS DE FORMATAÇÃO OBRIGATÓRIAS:
- NÃO utilize emojis em hipótese alguma.
- Utilize EXATAMENTE os 5 títulos abaixo iniciados por "### " (três cerquilhas e espaço).
- Dentro de cada seção, use tópicos objetivos iniciados por "- " (hífen e espaço), destacando nomes e peças importantes em **negrito**. Se não houver pendência em algum tópico, registre expressamente "- Nenhuma pendência identificada neste quesito."

### 1. PESSOAS PENDENTES OU CITADAS E NÃO OUVIDAS
- Liste envolvidos vinculados ou pessoas mencionadas no BOE/oitivas que ainda não tiveram oitiva colhida e cuja oitiva seja relevante (vítimas, testemunhas presenciais, condutor, proprietários de bens ou terceiros citados).

### 2. CONTRADIÇÕES E PONTOS EM ABERTO ENTRE OITIVAS
- Aponte divergências relevantes entre o histórico do BOE e os relatos já colhidos (horários, dinâmica, autoria, posse de objetos, versões conflitantes) que exijam esclarecimento, reinquirição ou acareação.

### 3. DILIGÊNCIAS, PERÍCIAS E DOCUMENTOS FALTANTES
- Liste o que ainda precisa ser requisitado, juntado ou certificado conforme o caso concreto (ex.: exame traumatológico/IML, perícia de local/veículo/arma/droga, extração de dados, imagens de câmeras, auto de apreensão/entrega, ofícios ou representações).

### 4. MATERIALIDADE, AUTORIA E ELEMENTO SUBJETIVO
- Indique se há fragilidade probatória quanto à materialidade, autoria ou dolo/culpa que precise ser suprida antes do Relatório Final.

### 5. VEREDITO DE PRONTIDÃO E AÇÕES PRIORITÁRIAS
- Informe de modo direto o status atual (**APTO PARA RELATÓRIO FINAL** ou **PENDENTE DE DILIGÊNCIAS**) seguido das ações prioritárias imediatas para encerramento seguro.

ACERVO DO PROCEDIMENTO PARA AUDITORIA COMPLETA:

{{HISTORICO_BOE}}
TPL
    ],

    // =========================================================================
    // CORREÇÃO / REVISÃO (PROMPT 0000)
    // =========================================================================
    'correcao' => [
        'titulo' => '🔍 Revisão & Auditoria de Depoimento (Lacunas e Contradições)',
        'descricao' => 'Analisa o depoimento digitado em busca de contradições, lacunas investigativas e pontos omissos',
        'template' => <<<'TPL'
AUDITORIA INVESTIGATIVA E REVISÃO CRÍTICA DE OITIVA

Dados do Procedimento:
- BOE: {{BOE_NUMERO}}
- Data do Fato: {{DATA_FATO}} | Hora: {{HORA_FATO}} | Local: {{LOCAL_FATO}}
- Natureza Legal: {{INCIDENCIA_PENAL}}
- Unidade Policial: {{DELEGACIA}}

Pessoa Qualificada / Oitada:
- Nome: {{NOME}}
- Papel no Procedimento: {{PAPEL}}

Você é um Especialista em Inteligência Policial e Direito Processual Penal (Auditor Investigativo).
Sua missão é realizar uma ANÁLISE CRÍTICA E REVISÃO DE CONSISTÊNCIA do termo/depoimento fornecido abaixo, cruzando-o com os dados do BOE e demais oitivas do procedimento.

SUA REVISÃO DEVE APONTAR OBJETIVAMENTE:

1. ⚠️ CONTRADIÇÕES E INCONSISTÊNCIAS FÁTICAS:
- Aponte qualquer divergência entre a versão apresentada por {{NOME}} e o histórico do BOE ou depoimentos de outros envolvidos (ex: horários, locais, veículo utilizado, presença de terceiros, valores ou dinâmica dos fatos).

2. ❓ LACUNAS INVESTIGATIVAS E PERGUNTAS COMPLEMENTARES:
- Identifique pontos omissos ou detalhes essenciais que faltaram esclarecer no depoimento antes da finalização (ex: notas fiscais, meio de pagamento/PIX, características físicas de suspeitos citados, itinerário de fuga, destino de bens apreendidos).
- Sugira 3 a 5 perguntas diretas para o Escrivão/Delegado fazer IMEDIATAMENTE a {{NOME}} para sanar essas lacunas durante a oitiva no cartório.

3. 🛡️ ELEMENTO SUBJETIVO E ENQUADRAMENTO LEGAL:
- Verifique se o relato traz elementos suficientes sobre dolo/culpa ou teses de defesa (ex: boa-fé, desconhecimento da origem ilícita, legítima defesa, etc.).

4. 📝 SUGESTÕES DE REDAÇÃO E CLAREZA TÉCNICA:
- Indique se há trechos ambíguos ou frases que necessitem de maior clareza técnica.

TEXTO DO BOE E DEPOIMENTOS/TERMOS PARA ANÁLISE:

{{HISTORICO_BOE}}
TPL
    ],

    'formatacao_redacao' => [
        'titulo' => '✨ Formatação & Correção Gramatical do Termo',
        'descricao' => 'Ajusta ortografia, gramática e formatação oficial (QUE em caixa alta)',
        'template' => <<<'TPL'
AGORA VOCÊ É UM ASSISTENTE ESPECIALIZADO EM REVISÃO, correção e formatação de textos oficiais. Sua tarefa é revisar e organizar o texto fornecido, seguindo estas diretrizes detalhadas:

- Mantenha a precisão e a clareza em todos os depoimentos;
- Corrija erros de português, incluindo ortografia, gramática, concordância e regência verbal e nominal;
- Ajuste a pontuação, como vírgulas, pontos, travessões e outros sinais, para garantir clareza e coesão;
- ATENÇÃO: Insira "QUE" (em caixa alta e negrito) no INÍCIO DE CADA PARÁGRAFO;
- Destaque os nomes de pessoas e codinomes em caixa alta e negrito (EXEMPLO);
- Caso haja números, como datas ou códigos, mantenha-os claros e destacados;
- Reorganize trechos do texto, se necessário, para melhorar a compreensão e o fluxo das informações;
- Não altere o sentido das informações prestadas. Ajustes devem ser feitos apenas para garantir organização e clareza, respeitando fielmente o relato original;
- Substitua palavras repetidas por sinônimos adequados, mantendo o mesmo significado, para evitar redundâncias.

APLIQUE ESSAS REGRAS AO TEXTO A SEGUIR:

{{HISTORICO_BOE}}
TPL
    ],

];
