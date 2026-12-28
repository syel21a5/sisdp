@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['banco_nome']) ? mb_strtoupper($dadosArray['banco_nome'], 'UTF-8') : 'INSTITUIÇÃO FINANCEIRA / BANCO DIGITAL DESTINATÁRIO',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS, SELFIE BIOMÉTRICA, LOGS DE CONEXÃO E DADOS DE CONTA'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, por intermédio da Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por meio deste <strong>REQUISITAR</strong> o fornecimento dos seguintes elementos cadastrais e registros técnicos referentes à(s) conta(s) sob investigação:
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 10px;">
    <strong>1. DADOS CADASTRAIS COMPLETOS:</strong> Nome completo, filiação, data de nascimento, CPF/CNPJ, e-mails cadastrados, números de telefone atuais e históricos, endereços residenciais/comerciais completos (com complemento, CEP e ponto de referência) e chaves PIX vinculadas;
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>2. ELEMENTOS DIGITAIS E BIOMÉTRICOS DE ABERTURA:</strong> Fotografia de verificação facial (<em>selfie</em> biométrica), cópia digitalizada dos documentos de identificação enviados no onboarding, endereço IP de criação da conta e últimos acessos (com porta lógica de origem e timestamp UTC), IMEI/Device ID dos aparelhos com o aplicativo instalado e coordenadas geográficas de abertura:
</p>

@if(!empty($dadosArray['banco_nome']) || !empty($dadosArray['banco_agencia']) || !empty($dadosArray['banco_conta']) || !empty($dadosArray['lista_pix']))
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 16px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 32%;">Instituição</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 28%;">Agência / Conta</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 40%;">Chave PIX / Titular Investigado</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['banco_nome']) ? $dadosArray['banco_nome'] : 'Instituição Destinatária' }}</td>
            <td style="border: 1px solid #333; padding: 7px 10px;">
                {{ !empty($dadosArray['banco_agencia']) ? 'Ag: ' . $dadosArray['banco_agencia'] . ' ' : '' }}
                {{ !empty($dadosArray['banco_conta']) ? 'Conta: ' . $dadosArray['banco_conta'] : (empty($dadosArray['banco_agencia']) ? 'Conforme identificador ao lado' : '') }}
            </td>
            <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ !empty($dadosArray['lista_pix']) ? implode(', ', $dadosArray['lista_pix']) : ($dadosArray['autor_nome'] ?: 'Conforme tabela cadastral abaixo') }}</strong></td>
        </tr>
    </tbody>
</table>
@endif

@include('ciberneticos.components.tabela_alvos_cadastro')

@include('ciberneticos.components.rodape_oficio')
