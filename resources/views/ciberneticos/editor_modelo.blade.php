<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $modelo['titulo'] ?? 'Editor de Peça Cibernética' }} - Sisdepol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="{{ asset('css/formularios.css') }}" rel="stylesheet">
</head>
<body class="body-declaracao">
    <div class="editor-wrapper">
        <div class="editor-header d-flex align-items-center justify-content-between">
            <h1 class="editor-title fs-5 mb-0">
                <i class="bi {{ $modelo['icone'] ?? 'bi-file-earmark-text' }} me-2"></i>
                Editor: {{ mb_strtoupper($modelo['titulo'] ?? 'DOCUMENTO CIBERNÉTICO') }}
            </h1>
            <span class="badge {{ $modelo['badge_class'] ?? 'bg-info-subtle text-info' }} px-3 py-2">
                {{ $modelo['badge'] ?? 'Ofício' }}
            </span>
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
                {!! $conteudoHtml !!}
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
