@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR AFASTAMENTO DE SIGILO TELEMÁTICO E FLUXO DE METADADOS (WHATSAPP LLC)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, <strong>REPRESENTO</strong> a Vossa Excelência pelo <strong>AFASTAMENTO DO SIGILO DE DADOS ELETRÔNICOS E TELEMÁTICOS</strong>, expedindo-se mandado judicial à empresa <strong>WHATSAPP LLC</strong> (1601 Willow Road, Menlo Park, CA 94025), para cumprimento no prazo de <strong>05 (cinco) dias</strong>, em relação à(s) conta(s) WhatsApp abaixo especificada(s):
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
    <li><strong>Monitoramento Cautelar de Metadados de Fluxo (15 dias):</strong> encaminhamento dos extratos de mensagens e chamadas (enviadas e recebidas), contendo data, hora, fuso UTC, números remetentes e destinatários, tipo/tamanho de mídia, endereço IP e porta lógica de origem da conta monitorada e de seus interlocutores;</li>
    <li><strong>Dados Pretéritos (desde {{ $dadosArray['periodo_inicio'] }} até o efetivo fornecimento):</strong> dados cadastrais completos (nome, foto de perfil, e-mail vinculado), logs de conexão IP com respectivas portas lógicas em UTC, dados de hardware/sistema operacional, números de <strong>IMEI</strong> e MAC Address vinculados;</li>
    <li><strong>Agenda, Grupos e Pagamentos:</strong> lista de contatos simétricos e assimétricos, relação de grupos (com identificadores de participantes e administradores), histórico de alteração de números, registros de localização compartilhada e dados cadastrais/transacionais do <strong>WhatsApp Pagamentos (Meta Pay)</strong>.</li>
</ul>

@include('ciberneticos.components.rodape_representacao', ['canalEnvio' => 'https://www.whatsapp.com/records'])
