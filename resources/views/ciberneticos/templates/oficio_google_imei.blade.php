@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'GOOGLE BRASIL INTERNET LTDA. / GOOGLE LLC — Setor de Investigações Legais (LERS)',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE CONTAS GOOGLE VINCULADAS A APARELHO POR IMEI'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º e art. 15, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> a identificação e os <strong>DADOS CADASTRAIS COMPLETOS das Contas Google</strong> que realizaram login/ativação no(s) dispositivo(s) Android identificado(s) pelo(s) número(s) de <strong>IMEI</strong> abaixo — incluindo nome, data de nascimento, endereço Gmail, telefones e e-mails de recuperação, data de ativação, endereços IP de acesso (com porta lógica de origem e timestamp UTC), Android ID, Serial Number, MAC Address e dados do Google Pay:
</p>

@php $imeis = $dadosArray['lista_imeis'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 53%; text-align: left;">Número de IMEI / Serial do Aparelho</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 35%; text-align: left;">Período Pesquisado</th>
        </tr>
    </thead>
    <tbody>
        @forelse($imeis as $idx => $im)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $im }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar número de IMEI de 15 dígitos]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio')
