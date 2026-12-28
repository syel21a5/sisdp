@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'Banco Central do Brasil (BACEN) — Departamento de Atendimento Institucional / DICT / CCS',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS E RELATÓRIO DE CHAVES PIX (DICT / CCS)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, por intermédio da Autoridade Policial subscritora, no uso de suas atribuições legais e com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por meio deste <strong>REQUISITAR</strong>:
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 12px;">
    <strong>1. RELATÓRIO DE CHAVES PIX (DICT):</strong> contendo nome completo/razão social do titular, CPF/CNPJ, chave PIX vinculada, prestador de serviço de pagamento (instituição financeira), número da agência, número e tipo da conta, data de criação/registro da chave e histórico de portabilidade/exclusão;
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 16px;">
    <strong>2. DADOS CADASTRAIS DE CLIENTES DO SISTEMA FINANCEIRO NACIONAL (CCS):</strong> incluindo relação completa de vínculos e relacionamentos bancários ativos e encerrados (data de início e fim, instituição, agência e conta) referentes ao(s) seguinte(s) identificador(es):
</p>

@php
    $chaves = $dadosArray['lista_pix'] ?? [];
    if (empty($chaves) && !empty($dadosArray['lista_cpfs'])) {
        $chaves = $dadosArray['lista_cpfs'];
    }
    $tipoChave = !empty($dadosArray['pix_tipo']) ? $dadosArray['pix_tipo'] : 'Chave PIX / CPF / Identificador';
@endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 33%; text-align: left;">Tipo de Identificador</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 55%; text-align: left;">Chave PIX / CPF / CNPJ / Telefone / E-mail</th>
        </tr>
    </thead>
    <tbody>
        @forelse($chaves as $idx => $ch)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $tipoChave }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $ch }}</strong></td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $tipoChave }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar Chave PIX ou CPF alvo]</strong></td>
            </tr>
        @endforelse
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio')
