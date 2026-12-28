@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR QUEBRA DE SIGILO TELEMÁTICO E DADOS DE CONEXÃO (X / TWITTER)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, <strong>REPRESENTO</strong> a Vossa Excelência pelo <strong>AFASTAMENTO DO SIGILO TELEMÁTICO E FORNECIMENTO DE REGISTROS</strong>, expedindo-se mandado judicial à empresa <strong>X BRASIL INTERNET LTDA. (TWITTER INC.)</strong>, para cumprimento no prazo de <strong>05 (cinco) dias</strong>, referente ao período de <strong>{{ $dadosArray['periodo_inicio'] }} até a data do efetivo fornecimento</strong>, sobre o(s) perfil(is) abaixo:
</p>

@php $perfis = $dadosArray['lista_perfis'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 53%; text-align: left;">Perfil / @Username / URL / ID Alvo</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 35%; text-align: left;">Período Abrangido</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perfis as $idx => $pf)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $pf }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar @perfil ou URL alvo]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais e Financeiros:</strong> e-mails e telefones vinculados e de recuperação, logs de criação, dados de assinatura/cartões e endereço de faturamento;</li>
    <li><strong>Conexões, Geolocalização e Mensagens Diretas:</strong> registros completos de conexão IP com respectivas portas lógicas de origem e timestamps UTC, coordenadas de geolocalização (latitude/longitude) e conteúdo de Mensagens Diretas (DMs) e publicações arquivadas/excluídas.</li>
</ul>

@include('ciberneticos.components.rodape_representacao')
