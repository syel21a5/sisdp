@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['operadora_nome']) ? $dadosArray['operadora_nome'] : 'CLARO S.A., TIM S.A. e TELEFÔNICA BRASIL S.A. (VIVO)',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE TITULAR, BIOMETRIA E IMEIS VINCULADOS A TERMINAL TELEFÔNICO'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 144, §4º da Constituição Federal, art. 10, §3º da Lei Federal nº 12.965/2014, art. 15 da Lei nº 12.850/2013 e art. 2º, §2º da Lei nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> (nome completo, CPF/CNPJ, filiação, data de nascimento, endereço completo com CEP, data de habilitação/status da linha, fotografia <em>selfie</em> de verificação biométrica, cópia de documentos de identificação e relação de todos os <strong>IMEIs</strong> utilizados) referentes ao(s) terminal(is) telefônico(s) listado(s) abaixo:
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
