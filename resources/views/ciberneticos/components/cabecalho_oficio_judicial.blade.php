{{-- Cabeçalho padronizado para Ofícios / Mandados de Cumprimento de Decisão Judicial --}}
<p style="text-align: left; line-height: 1.6; margin-bottom: 16px;">
    <strong>Ofício / Mandado Judicial nº {{ $numeroOficio ?? ($dadosArray['numero_oficio'] ?? '______') }}</strong><br>
    <strong>Data:</strong> {{ $dadosArray['data_comp'] ?? date('d/m/Y') }}<br>
    <strong>Processo Judicial nº:</strong> <strong>{{ !empty($dadosArray['processo_judicial']) ? $dadosArray['processo_judicial'] : '[Informar nº do Processo Judicial PJe]' }}</strong><br>
    <strong>Juízo Expedidor:</strong> {{ $dadosArray['vara_judicial'] ?? ('Vara Criminal da Comarca de ' . ($dadosArray['comarca'] ?? 'Afogados da Ingazeira')) }}<br>
    <strong>Referência Policial:</strong> {{ $dadosArray['referencia_autos'] ?? 'Procedimento Investigativo' }} ({{ $dadosArray['delegacia'] ?? '167ª Circunscrição Policial de Afogados da Ingazeira' }})
</p>

<p style="text-align: left; line-height: 1.6; margin-bottom: 18px;">
    <strong>Ao(À): {{ $destinatario ?? 'Empresa Destinatária' }}</strong>
</p>
