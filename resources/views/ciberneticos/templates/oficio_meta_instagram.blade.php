@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'Meta Platforms, Inc. (Instagram / Facebook) — 1 Meta Way, Menlo Park, CA 94025 / Facebook Serviços Online do Brasil Ltda.',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS, LOGS DE CONEXÃO (IP + PORTA LÓGICA + UTC) E PRESERVAÇÃO CAUTELAR'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º e arts. 13 e 15 da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por meio deste <strong>REQUISITAR</strong>, relativamente ao(s) perfil(is)/conta(s) do <strong>Instagram / Facebook</strong> abaixo especificado(s):
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 10px;">
    <strong>1. DADOS CADASTRAIS COMPLETOS:</strong> Nome registrado, data de nascimento, e-mail de cadastro, e-mail(s) de recuperação vinculado(s), número(s) de telefone atuais e de recuperação (2FA/SMS), data/hora de criação da conta, dados de pagamento/anúncios (Meta Ads) e contas associadas ao mesmo dispositivo (<em>Machine Cookies</em>);
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 10px;">
    <strong>2. REGISTROS DE CONEXÃO E ACESSO:</strong> Endereços IP de criação e dos acessos compreendidos no período abaixo, acompanhados obrigatoriamente da <strong>PORTA LÓGICA DE ORIGEM</strong> e do <strong>TIMESTAMP EM UTC/GMT</strong> (indispensáveis à individualização em ambiente CGNAT);
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>3. PRESERVAÇÃO CAUTELAR:</strong> O congelamento e preservação imediata de todos os registros de acesso e conteúdos vinculados pelo prazo mínimo de 180 (cento e oitenta) dias (art. 15, §2º da Lei nº 12.965/2014):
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
