@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'WhatsApp LLC — 1601 Willow Road, Menlo Park, CA 94025 / Representação Legal no Brasil',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS, LOGS DE ACESSO (IP + PORTA LÓGICA + UTC), IMEI E WHATSAPP PAY'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º e art. 15 da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os seguintes elementos técnicos e cadastrais referentes à(s) conta(s) WhatsApp abaixo listada(s):
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 10px;">
    <strong>1. DADOS CADASTRAIS E DE DISPOSITIVO:</strong> Data e hora de registro/ativação da conta, nome de exibição, fotografia atual do perfil, endereço de e-mail de verificação/recuperação em duas etapas, modelo de hardware/sistema operacional e número(s) de <strong>IMEI / Device ID</strong> vinculado(s);
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 10px;">
    <strong>2. REGISTROS DE CONEXÃO E PRESERVAÇÃO:</strong> Endereços IP de criação e acessos no período indicado, acompanhados obrigatoriamente da <strong>PORTA LÓGICA DE ORIGEM</strong> e do <strong>FUSO HORÁRIO UTC/GMT</strong>, bem como a preservação cautelar dos registros por 180 dias;
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>3. WHATSAPP PAGAMENTOS (META PAY):</strong> Havendo cadastro no serviço de pagamentos, nome completo, CPF, instituições financeiras, agências, contas bancárias e cartões vinculados:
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

@include('ciberneticos.components.rodape_oficio')
