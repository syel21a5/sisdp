@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['orgao_transito']) ? $dadosArray['orgao_transito'] : 'Órgão Executivo de Trânsito / Monitoramento Viário (CTTU / DER-PE / PRF)',
    'assunto' => 'REQUISIÇÃO DE EXTRATO DE DESLOCAMENTO VEICULAR E REGISTROS FOTOGRÁFICOS (OCR / RADARES)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 144, §4º da Constituição Federal, arts. 4º e 6º do Código de Processo Penal e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> o <strong>EXTRATO COMPLETO DE DESLOCAMENTO VEICULAR (LEITURA OCR)</strong> — contendo endereço/coordenada do equipamento, sentido da via, data, horário exato e respectivas fotografias panorâmicas/de placa capturadas — referente ao período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, do(s) veículo(s) listado(s) abaixo:
</p>

@php $placas = $dadosArray['lista_placas'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 15%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 45%; text-align: left;">Placa do Veículo</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 40%; text-align: left;">Período de Monitoramento</th>
        </tr>
    </thead>
    <tbody>
        @forelse($placas as $idx => $pl)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $pl }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar Placa do Veículo]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio', ['ocultarSigilo' => true])
