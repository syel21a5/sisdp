@include('ciberneticos.components.cabecalho_oficio_judicial', [
    'destinatario' => 'Google Brasil Internet Ltda. / Google LLC (1600 Amphitheatre Parkway, Mountain View, CA 94043)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Pelo presente, em cumprimento à decisão judicial proferida nos autos em epígrafe, <strong>DETERMINA-SE</strong> à empresa <strong>GOOGLE LLC / GOOGLE BRASIL</strong> que, no prazo de <strong>05 (cinco) dias</strong>, sob pena de multa diária e crime de desobediência, forneça os dados cadastrais, registros de conexão e conteúdos armazenados referentes ao período de <strong>{{ $dadosArray['periodo_inicio'] }} {{ str_starts_with($dadosArray['periodo_fim'] ?? '', 'até') ? $dadosArray['periodo_fim'] : 'até ' . ($dadosArray['periodo_fim'] ?? 'a data do efetivo fornecimento') }}</strong>, sobre a(s) Conta(s) Google abaixo:
</p>

@php $emails = $dadosArray['lista_emails'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 53%; text-align: left;">Conta / Endereço Eletrônico Alvo</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 35%; text-align: left;">Período Requisitado</th>
        </tr>
    </thead>
    <tbody>
        @forelse($emails as $idx => $em)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $em }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar e-mail / conta alvo]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais, Dispositivos e Conexões:</strong> nome, e-mails e telefones vinculados/recuperação, marcas/modelos/IMEIs/Android ID dos aparelhos e logs completos de conexão IP com porta lógica de origem e timestamp UTC;</li>
    <li><strong>Conteúdo em Nuvem:</strong> caixa postal <strong>Gmail</strong>, <strong>Google Fotos</strong> (com metadados EXIF), <strong>Google Drive / Google One</strong> (incluindo backups de WhatsApp/Telegram), Contatos (VCF), Google Keep e Calendar;</li>
    <li><strong>Geolocalização e Serviços:</strong> histórico de localização/linha do tempo (Google Maps e Waze), redes Wi-Fi, histórico de pesquisas/Chrome e cartões/transações Google Pay.</li>
</ul>

@include('ciberneticos.components.rodape_oficio_judicial', ['canalEnvio' => 'https://lers.google.com'])
