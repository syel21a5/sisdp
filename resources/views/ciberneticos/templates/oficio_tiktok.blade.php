@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'BYTEDANCE BRASIL TECNOLOGIA LTDA. / TIKTOK PTE. LIMITED — Setor de Investigações Legais',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS, LOGS DE CONEXÃO (IP + PORTA LÓGICA + UTC) E PRESERVAÇÃO'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º e art. 15 da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> (nome, data de nascimento, e-mail e telefone de registro/ativação e recuperação, data de criação, dados de monetização/cartões, Device ID/IMEI e logs de IP de criação e acessos com porta lógica de origem e timestamp UTC), bem como a preservação cautelar por 180 dias, referentes ao(s) seguinte(s) perfil(is) na plataforma <strong>TikTok</strong>:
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

@include('ciberneticos.components.rodape_oficio')
