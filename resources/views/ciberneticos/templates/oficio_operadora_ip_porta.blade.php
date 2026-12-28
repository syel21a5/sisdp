@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['operadora_nome']) ? mb_strtoupper($dadosArray['operadora_nome'], 'UTF-8') : 'OPERADORA DE TELECOMUNICAÇÕES / PROVEDOR DE CONEXÃO À INTERNET',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE ASSINANTE POR CONEXÃO IP + PORTA LÓGICA + UTC (CGNAT)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS DO ASSINANTE/USUÁRIO</strong> (nome completo, CPF/CNPJ, filiação, endereço de instalação e cobrança completo, telefones de contato e e-mail) que utilizou a(s) conexão(ões) de internet abaixo discriminada(s):
</p>

@php $conexoes = $dadosArray['lista_conexoes_ip'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 10%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 32%; text-align: left;">Endereço IP</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 22%; text-align: left;">Porta Lógica Origem</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 36%; text-align: left;">Data e Hora (Fuso UTC / GMT 00:00)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($conexoes as $idx => $cx)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $cx['ip'] }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $cx['porta'] ?: 'Informar porta' }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $cx['data_hora'] ?: ($dadosArray['periodo_inicio'] . ' UTC') }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar Endereço IP]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar Porta]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">[Informar Data/Hora UTC]</td>
            </tr>
        @endforelse
    </tbody>
</table>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>OBSERVAÇÃO TÉCNICA (CGNAT / REDE MÓVEL):</strong> Os registros temporais acima encontram-se em padrão <strong>UTC (GMT 00:00)</strong>. Em caso de compartilhamento de endereço IPv4 por tecnologia CGNAT, a individualização deve observar estritamente a <strong>Porta Lógica de Origem</strong> informada. Tratando-se de conexão via telefonia móvel (SMP), requisita-se igualmente o número da linha (MSISDN) e o(s) número(s) de <strong>IMEI</strong> vinculado(s) nos últimos 12 (doze) meses.
</p>

@include('ciberneticos.components.rodape_oficio')
