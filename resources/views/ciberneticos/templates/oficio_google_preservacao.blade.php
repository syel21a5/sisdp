@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'GOOGLE BRASIL INTERNET LTDA. / GOOGLE LLC — Law Enforcement Request System (LERS)',
    'assunto' => 'REQUISIÇÃO DE PRESERVAÇÃO CAUTELAR DE DADOS E REGISTROS (ART. 13 E 15 DO MARCO CIVIL)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro nos arts. 13, §2º e 15, §§1º e 2º da Lei Federal nº 12.965/2014 (Marco Civil da Internet) e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR A PRESERVAÇÃO CAUTELAR IMEDIATA</strong>, pelo prazo mínimo de 180 (cento e oitenta) dias (até ulterior processamento da respectiva ordem judicial de quebra de sigilo), de todos os dados e metadados vinculados à(s) Conta(s) Google abaixo indicada(s):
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

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A preservação deve abranger integralmente: (a) Dados Cadastrais e dispositivos vinculados (IMEIs/Android ID); (b) Registros de Conexão e Acesso (IPs, portas lógicas e timestamps UTC); (c) Conteúdo do Gmail; (d) Google Fotos e metadados EXIF; (e) Google Drive (incluindo backups de WhatsApp e Google One); (f) Histórico de Localização (Google Maps / Waze); (g) Histórico de Pesquisas, Contatos e Google Calendar.
</p>

@include('ciberneticos.components.rodape_oficio')
