{{-- Cabeçalho padronizado para Ofícios Administrativos Policiais --}}
<p style="text-align: right; line-height: 1.5; margin-bottom: 20px;">
    {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'Afogados da Ingazeira' }} - PE, {{ $dadosArray['data_ext'] ?? date('d/m/Y') }}.
</p>

<p style="text-align: left; line-height: 1.5; margin: 10px 0 18px 0;">
    <strong>Ofício nº {{ $numeroOficio ?? ($dadosArray['numero_oficio'] ?? '______') }}</strong><br>
    <strong>Referência: {{ $dadosArray['referencia_autos'] ?? (!empty($dadosArray['boe']) ? 'BOE nº ' . $dadosArray['boe'] : 'Procedimento Policial Investigativo') }}</strong>
</p>

<div style="margin-bottom: 20px; line-height: 1.5;">
    <p style="margin: 0;"><strong>À Diretoria / Departamento Jurídico e de Atendimento a Requisições Legais</strong></p>
    <p style="margin: 0;"><strong>{{ $destinatario ?? 'Instituição Destinatária' }}</strong></p>
    @if(!empty($assunto))
        <p style="margin: 5px 0 0 0;"><strong>Assunto:</strong> {{ $assunto }}</p>
    @endif
</div>

<p style="text-align: left; line-height: 1.5; margin-bottom: 16px;">
    Senhor(a) Diretor(a),
</p>
