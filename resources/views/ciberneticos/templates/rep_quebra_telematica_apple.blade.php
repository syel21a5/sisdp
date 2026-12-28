@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR AFASTAMENTO DE SIGILO TELEMÁTICO E NUVEM ICLOUD (APPLE)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, <strong>REPRESENTO</strong> a Vossa Excelência pelo <strong>AFASTAMENTO DO SIGILO DE DADOS ELETRÔNICOS E TELEMÁTICOS</strong>, expedindo-se mandado judicial à empresa <strong>APPLE COMPUTER BRASIL LTDA.</strong> (via <em>lawenforcement@apple.com</em>), para cumprimento no prazo de <strong>05 (cinco) dias</strong>, referente ao período de <strong>{{ $dadosArray['periodo_inicio'] }} até a data do efetivo fornecimento</strong>, sobre a(s) conta(s) Apple ID / iCloud abaixo:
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
    <li><strong>Dados Cadastrais, Aparelhos e Conexões:</strong> nome, e-mails e telefones associados, endereços físicos, marcas/modelos/IMEIs/Serial Numbers dos dispositivos vinculados e logs de conexão IP com porta lógica de origem e fuso UTC;</li>
    <li><strong>Conteúdo Integral iCloud e Backups:</strong> fornecimento integral do <strong>iCloud Photos</strong> (imagens e vídeos com metadados EXIF), <strong>iCloud Drive</strong> e <strong>Backups completos dos dispositivos</strong> (incluindo backups de WhatsApp e Telegram), caixa de e-mails iCloud, Agenda de Contatos, <strong>Apple Notes</strong> e favoritos/histórico Safari;</li>
    <li><strong>Geolocalização e Transações:</strong> histórico de localização/deslocamento (Apple Maps / Locais Frequentes / redes Wi-Fi), registros da App Store/Apple Pay e eventual espelhamento telemático sincronizado pelo prazo legal de 15 (quinze) dias quando aplicável.</li>
</ul>

@include('ciberneticos.components.rodape_representacao', ['canalEnvio' => 'lawenforcement@apple.com'])
