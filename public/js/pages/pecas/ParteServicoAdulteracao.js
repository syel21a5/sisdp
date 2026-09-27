/**
 * JS para Parte de Serviço - Adulteração Veicular utilizando TinyMCE 6 e DocumentoService
 */

function printDocument() {
    console.log('🟢 GERANDO PDF DE PARTE DE SERVIÇO - ADULTERAÇÃO VEICULAR...');
    
    const dados = window.dadosParaImpressao || {};
    const content = tinymce.activeEditor ? tinymce.activeEditor.getContent() : document.getElementById('editor').innerHTML;
    const rotaGeracaoPdf = window.rotaGeracaoPdf || '/parte-servico-adulteracao-pdf';

    // Dados para envio via POST
    const dadosParaEnviar = {
        'orgao_emissor': 'PARTE DE SERVIÇO - ADULTERAÇÃO VEICULAR',
        'cidade': dados.cidade || '',
        'delegacia': dados.delegacia || '',
        'delegado': dados.delegado || '',
        'escrivao': dados.escrivao || '',
        'boe': dados.boe || '',
        'conteudo': content,
        'html': content
    };

    // Usar DocumentoService para envio seguro via POST
    DocumentoService.gerar(rotaGeracaoPdf, dadosParaEnviar);
}

function printDocx() {
    console.log('🟦 GERANDO DOCX DE PARTE DE SERVIÇO - ADULTERAÇÃO VEICULAR...');
    
    const dados = window.dadosParaImpressao || {};
    const content = tinymce.activeEditor ? tinymce.activeEditor.getContent() : document.getElementById('editor').innerHTML;
    const rotaGeracaoDocx = '/parte-servico-adulteracao-docx';

    const dadosParaEnviar = {
        'orgao_emissor': 'PARTE DE SERVIÇO - ADULTERAÇÃO VEICULAR',
        'cidade': dados.cidade || '',
        'delegacia': dados.delegacia || '',
        'delegado': dados.delegado || '',
        'escrivao': dados.escrivao || '',
        'boe': dados.boe || '',
        'conteudo': content,
        'html': content
    };

    DocumentoService.gerar(rotaGeracaoDocx, dadosParaEnviar);
}

window.printDocx = printDocx;

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar TinyMCE com o DocumentoService no elemento #editor
    DocumentoService.initTinyMCE('#editor', printDocument);

    // Atualizar estatísticas periodicamente
    setInterval(updateStats, 1000);
});

function updateStats() {
    if (!tinymce.activeEditor) return;
    
    const editorContent = tinymce.activeEditor.getContent({format: 'text'});
    const charCount = editorContent.length;
    const body = tinymce.activeEditor.getBody();
    const paragraphCount = body ? body.getElementsByTagName('p').length : 0;
    
    const charEl = document.getElementById('char-count');
    const parEl = document.getElementById('paragraph-count');
    if (charEl) charEl.textContent = charCount + ' caracteres';
    if (parEl) parEl.textContent = paragraphCount + ' parágrafos';
}
