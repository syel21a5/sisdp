<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ofício - Meta Platforms Inc. (Instagram / Facebook) - Sisdepol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/formularios.css') }}" rel="stylesheet">
</head>
<body class="body-declaracao">
    <div class="editor-wrapper">
        <div class="editor-header">
            <h1 class="editor-title">
                <i class="fab fa-instagram"></i>
                Editor: OFÍCIO - META PLATFORMS INC. (INSTAGRAM / FACEBOOK)
            </h1>
        </div>

        <!-- CABEÇALHO DO DOCUMENTO -->
        <div class="document-container">
            <div class="document-header">
                <div class="header-content">
                    <img src="{{ asset('images/b_PE.jpg') }}" alt="Brasão de Pernambuco">
                    <div class="header-text">
                        <div class="orgao-principal">POLÍCIA CIVIL DE PERNAMBUCO - PCPE</div>
                        <div class="orgao-secundario">Diretoria Integrada do Interior - 2 da Polícia Civil – DINTER - 2</div>
                        <div class="orgao-secundario">Gerência de Controle Operacional do Interior - 2 – GCOI - 2</div>
                        <div class="orgao-secundario">20ª Delegacia Seccional de Polícia – Afogados da Ingazeira – 20ª DESEC</div>
                        <div class="delegacia-info">
                            {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : '167ª Circunscrição Policial de Afogados da Ingazeira' }} –
                            {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'Afogados da Ingazeira' }}
                        </div>
                    </div>
                    <img src="{{ asset('images/b_PCPE.png') }}" alt="Brasão da Polícia Civil">
                </div>
            </div>
        </div>

        <!-- ÁREA DO EDITOR -->
        <div class="editor-area">
            <div id="editor" class="preservar-espacamento">
                
                <p style="text-align: right; line-height: 1.5; margin-bottom: 25px;">
                    {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'Afogados da Ingazeira' }} - PE, {{ $dadosArray['data_ext'] ?? date('d/m/Y') }}.
                </p>

                <p style="text-align: left; line-height: 1.5; margin: 10px 0 20px 0;">
                    <strong>Ofício nº {{ $numeroOficio }}</strong><br>
                    <strong>BOE Ref.: {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : '____________________' }}</strong>
                </p>

                <div style="margin-bottom: 25px; line-height: 1.5;">
                    <p style="margin: 0;"><strong>À Meta Platforms, Inc. / Departamento Jurídico e de Segurança</strong></p>
                    <p style="margin: 0;">1 Meta Way, Menlo Park, CA 94025 / Meta do Brasil</p>
                    <p style="margin: 0; margin-top: 5px;"><strong>Assunto:</strong> REQUISIÇÃO DE DADOS CADASTRAIS, REGISTROS DE CONEXÃO (IP + PORTA LÓGICA + UTC) E PRESERVAÇÃO</p>
                </div>
                
                <p style="text-align: left; line-height: 1.5; margin-bottom: 20px;">
                    Senhor(a) Diretor(a),
                </p>

                <p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 15px;">
                    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, por intermédio da Autoridade Policial subscritora, no uso de suas atribuições legais e com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), no art. 15 da Lei Federal nº 12.850/2013 e no art. 2º da Lei Federal nº 12.830/2013, vem por meio deste <strong>REQUISITAR</strong> o fornecimento dos seguintes dados referentes à conta/perfil abaixo especificado:
                </p>

                <p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 15px;">
                    <strong>1. DADOS CADASTRAIS COMPLETOS:</strong> Nome completo, data de nascimento, e-mail cadastrado, e-mail de recuperação vinculado, números de telefone informados ou vinculados por SMS, data e hora de criação da conta;
                </p>

                <p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 15px;">
                    <strong>2. REGISTROS DE CONEXÃO E ACESSO (LOGS):</strong> Endereços de IP de criação da conta e dos acessos ocorridos no período investigado, acompanhados obrigatoriamente da <strong>PORTA LÓGICA DE ORIGEM</strong> e do <strong>FUSO HORÁRIO EM FORMATO UTC/GMT</strong>, dados essenciais para identificação perante as operadoras no Brasil em razão do compartilhamento por CGNAT;
                </p>

                <p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 20px;">
                    <strong>3. PRESERVAÇÃO CAUTELAR DE DADOS:</strong> A preservação e congelamento imediato de todos os registros de conexão e dados cadastrais pelo prazo mínimo de 180 (cento e oitenta) dias, nos termos do art. 13, §2º e art. 15, §1º da Lei nº 12.965/2014:
                </p>

                <table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                    <thead>
                        <tr style="background-color: #f2f2f2;">
                            <th style="border: 1px solid #333; padding: 8px; text-align: center; width: 10%;">Item</th>
                            <th style="border: 1px solid #333; padding: 8px; text-align: left; width: 45%;">Identificador / Perfil / URL</th>
                            <th style="border: 1px solid #333; padding: 8px; text-align: left; width: 45%;">Período / Detalhes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="border: 1px solid #333; padding: 8px; text-align: center;">01</td>
                            <td style="border: 1px solid #333; padding: 8px;"><strong>{{ !empty($dadosArray['perfil_alvo']) ? $dadosArray['perfil_alvo'] : '@perfil_ou_url_alvo' }}</strong></td>
                            <td style="border: 1px solid #333; padding: 8px;">Últimos 180 dias / Período da invasão/fraude</td>
                        </tr>
                    </tbody>
                </table>

                <p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 20px;">
                    Requisito, ainda, que os usuários das contas não sejam notificados a respeito desta requisição, uma vez que se trata de procedimento investigativo sigiloso, sob as penas do art. 2º, §1º da Lei nº 12.830/2013.
                </p>

                <p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 30px;">
                    Em razão da celeridade exigida, <strong>SOLICITO</strong> que as informações sejam encaminhadas no prazo de <strong>72 (setenta e duas) horas</strong> para o e-mail institucional oficial desta Unidade Policial: <strong>{{ !empty($dadosArray['email_delegacia']) ? $dadosArray['email_delegacia'] : 'dp167circ.afogados@policiacivil.pe.gov.br' }}</strong>.
                </p>

                <p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 40px;">
                    Atenciosamente,
                </p>

                <div style="text-align: center; margin-top: 50px; line-height: 1.5;">
                    <p style="margin: 0;">________________________________________</p>
                    <p style="margin: 0;"><strong>{{ $dadosArray['delegado'] ?? 'Bel. Leandro Miranda Mai' }}</strong></p>
                    <p style="margin: 0;">Delegado(a) de Polícia Titular</p>
                </div>

            </div>

            <div class="editor-stats">
                <div class="stat-item">
                    <i class="fas fa-keyboard"></i>
                    <span id="char-count">0 caracteres</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-file-word"></i>
                    <span id="word-count">0 palavras</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-paragraph"></i>
                    <span id="paragraph-count">0 parágrafos</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-clock"></i>
                    <span>Última alteração: <span id="last-modified">Agora</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="{{ asset('js/DocumentoService.js') }}?v={{ time() }}"></script>

    <script>
        window.dadosParaImpressao = @json($dadosArray);

        function printDocument() {
            const dados = window.dadosParaImpressao || {};
            const content = tinymce.activeEditor.getContent();
            const endpoint = "{{ route('ciberneticos.pdf') }}";
            const dadosParaEnviar = { ...dados, 'conteudo': content };
            DocumentoService.gerar(endpoint, dadosParaEnviar);
        }

        document.addEventListener('DOMContentLoaded', function() {
            DocumentoService.initTinyMCE('#editor', printDocument);
            setInterval(updateStats, 1000);
        });

        function updateStats() {
            if (!tinymce.activeEditor) return;
            const editorContent = tinymce.activeEditor.getContent({format: 'text'});
            const charCount = editorContent.length;
            const body = tinymce.activeEditor.getBody();
            const paragraphCount = body.querySelectorAll('p').length;
            const wordCount = tinymce.activeEditor.plugins.wordcount ? tinymce.activeEditor.plugins.wordcount.body.getWordCount() : 0;

            const charCountEl = document.getElementById('char-count');
            const wordCountEl = document.getElementById('word-count');
            const paragraphCountEl = document.getElementById('paragraph-count');
            const lastModEl = document.getElementById('last-modified');

            if (charCountEl) charCountEl.textContent = charCount + ' caracteres';
            if (wordCountEl) wordCountEl.textContent = wordCount + ' palavras';
            if (paragraphCountEl) paragraphCountEl.textContent = paragraphCount + ' parágrafos';
            if (lastModEl) lastModEl.textContent = new Date().toLocaleTimeString();
        }
    </script>
</body>
</html>
