@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'APPLE COMPUTER BRASIL LTDA. / Apple Global Law Enforcement Operations (lawenforcement@apple.com)',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE CONTA APPLE ID / ICLOUD E LOGS DE CONEXÃO'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 144, §4º da Constituição Federal, art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet) e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> da(s) Conta(s) Apple ID / iCloud abaixo indicada(s) — incluindo nome completo, data de nascimento, endereço físico, telefones e e-mails associados e de recuperação, data de criação da conta, logs de IP de criação e acessos (com porta lógica de origem e timestamp UTC), bem como todos os dispositivos vinculados (IMEI, Serial Number, UDID, MAC Address) e registros cadastrais no iTunes/App Store:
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

@include('ciberneticos.components.rodape_oficio')
