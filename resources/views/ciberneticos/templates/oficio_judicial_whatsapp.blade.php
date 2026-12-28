@include('ciberneticos.components.cabecalho_oficio_judicial', [
    'destinatario' => 'WhatsApp LLC (1601 Willow Road, Menlo Park, CA 94025) / Representação Legal no Brasil'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Pelo presente, em cumprimento à decisão judicial proferida nos autos em epígrafe, <strong>DETERMINA-SE</strong> à empresa <strong>WHATSAPP LLC</strong> que, no prazo de <strong>05 (cinco) dias</strong>, sob pena de multa diária e crime de desobediência, forneça os registros e metadados referentes ao período de <strong>{{ $dadosArray['periodo_inicio'] }} {{ str_starts_with($dadosArray['periodo_fim'] ?? '', 'até') ? $dadosArray['periodo_fim'] : 'até ' . ($dadosArray['periodo_fim'] ?? 'a data do efetivo fornecimento') }}</strong>, relativos à(s) conta(s) WhatsApp abaixo:
</p>

@php $tels = $dadosArray['lista_telefones'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 53%; text-align: left;">Linha Telefônica / Conta Alvo</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 35%; text-align: left;">Período Abrangido</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tels as $idx => $tel)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $tel }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar número telefônico com DDD]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Fluxo Telemático de Metadados (15 dias, conforme decisão):</strong> extratos de mensagens e chamadas enviadas/recebidas, contendo data, hora, fuso UTC, remetentes, destinatários, endereços IP e portas lógicas de origem;</li>
    <li><strong>Dados Cadastrais, Dispositivos e Conexões:</strong> nome, foto de perfil, e-mail vinculado, logs de conexão IP com portas lógicas em UTC, modelo de aparelho, números de <strong>IMEI</strong> e MAC Address;</li>
    <li><strong>Contatos, Grupos e Pagamentos:</strong> agenda de contatos simétricos/assimétricos, relação de grupos e integrantes, histórico de alteração de números, registros de localização e dados do WhatsApp Pagamentos.</li>
</ul>

@include('ciberneticos.components.rodape_oficio_judicial', ['canalEnvio' => 'https://www.whatsapp.com/records'])
