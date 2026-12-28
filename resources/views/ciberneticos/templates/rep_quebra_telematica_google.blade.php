@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR AFASTAMENTO DE SIGILO TELEMÁTICO E ARMAZENAMENTO EM NUVEM (GOOGLE LLC)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, <strong>REPRESENTO</strong> a Vossa Excelência pelo <strong>AFASTAMENTO DO SIGILO DE DADOS ELETRÔNICOS E TELEMÁTICOS</strong>, expedindo-se mandado judicial à empresa <strong>GOOGLE BRASIL INTERNET LTDA. / GOOGLE LLC</strong>, para cumprimento no prazo de <strong>05 (cinco) dias</strong>, referente ao período de <strong>{{ $dadosArray['periodo_inicio'] }} até a data do efetivo fornecimento</strong>, sobre a(s) Conta(s) Google abaixo:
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
    <li><strong>Dados Cadastrais, Dispositivos e Logs IP:</strong> nome, e-mails e telefones de recuperação, endereços físicos, marcas/modelos/IMEIs/Android ID dos aparelhos vinculados e logs completos de conexão IP com porta lógica de origem e timestamp UTC;</li>
    <li><strong>Nuvem, E-mails e Backups:</strong> conteúdo integral do <strong>Gmail</strong> (todas as pastas e anexos), <strong>Google Fotos</strong> (imagens/vídeos com metadados EXIF), <strong>Google Drive / Google One</strong> (incluindo arquivos de backup do WhatsApp e Telegram), <strong>Google Keep</strong>, Agenda (Calendar) e lista de contatos (VCF);</li>
    <li><strong>Geolocalização, Navegação e Finanças:</strong> histórico completo de localização e linha do tempo do <strong>Google Maps</strong> e <strong>Waze</strong>, redes Wi-Fi acessadas, histórico de pesquisas/navegação e credenciais sincronizadas no Chrome, aplicativos Play Store e cartões/transações no <strong>Google Pay</strong>.</li>
</ul>

@include('ciberneticos.components.rodape_representacao', ['canalEnvio' => 'https://lers.google.com'])
