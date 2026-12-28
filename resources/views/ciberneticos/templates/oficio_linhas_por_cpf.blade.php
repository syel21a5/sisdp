@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['operadora_nome']) ? $dadosArray['operadora_nome'] : 'CLARO S.A., TIM S.A. e TELEFÔNICA BRASIL S.A. (VIVO)',
    'assunto' => 'REQUISIÇÃO DE TERMINAIS TELEFÔNICOS, BANDA LARGA, BIOMETRIA E IMEIS POR CPF/CNPJ'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 144, §4º da Constituição Federal, art. 10, §3º da Lei Federal nº 12.965/2014, art. 17-B da Lei nº 9.613/1998, art. 15 da Lei nº 12.850/2013 e art. 2º, §2º da Lei nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> de todos os terminais telefônicos móveis (pré e pós-pagos), fixos e contratos de banda larga ativos ou inativos — incluindo data de habilitação/cancelamento, endereço cadastrado, fotografia <em>selfie</em> de verificação biométrica, cópia de documentos apresentados e respectivos números de <strong>IMEI</strong> vinculados — cadastrados sob o(s) CPF(s)/CNPJ(s) abaixo, abrangendo o período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>:
</p>

@php $cpfs = $dadosArray['lista_cpfs'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 15%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 50%; text-align: left;">CPF / CNPJ Consultado</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 35%; text-align: left;">Período de Vínculo</th>
        </tr>
    </thead>
    <tbody>
        @forelse($cpfs as $idx => $cpf)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $cpf }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar CPF ou CNPJ]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio')
