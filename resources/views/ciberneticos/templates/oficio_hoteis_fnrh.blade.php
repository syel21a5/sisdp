@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'SISTEMA NACIONAL DE REGISTRO DE HÓSPEDES (SNRHos / FNRH — Ministério do Turismo) / REDE HOTELEIRA',
    'assunto' => 'REQUISIÇÃO DE FICHAS NACIONAIS DE REGISTRO DE HÓSPEDES (CHECK-IN, CHECK-OUT E ACOMPANHANTES)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS DE HOSPEDAGEM (FNRH)</strong> — incluindo estabelecimento hoteleiro, endereço, datas/horários de entrada e saída, placa de veículo declarada, telefone/e-mail informados e qualificação de acompanhantes — no período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, referentes ao(s) seguinte(s) nacional(is):
</p>

@php $hospedes = $dadosArray['lista_hospedes'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 88%; text-align: left;">Nome Completo / CPF do Hóspede Investigado</th>
        </tr>
    </thead>
    <tbody>
        @forelse($hospedes as $idx => $hp)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $hp }}</strong></td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar Nome Completo e CPF do investigado]</strong></td>
            </tr>
        @endforelse
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio')
