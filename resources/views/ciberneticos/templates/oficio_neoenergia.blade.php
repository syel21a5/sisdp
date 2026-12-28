@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'NEOENERGIA PERNAMBUCO (COMPANHIA ENERGÉTICA DE PERNAMBUCO - CELPE)',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE UNIDADE CONSUMIDORA / CONTA CONTRATO'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> de unidades consumidoras/instalações ativas e inativas — incluindo nome completo do titular, CPF/CNPJ, número da conta contrato, e-mail, telefones de contato, endereço completo de instalação (logradouro, número, complemento, bairro, CEP e ponto de referência), coordenada geográfica do medidor, numeração do poste/transformador e eventual registro fotográfico da fachada — referentes aos dados abaixo:
</p>

@if(!empty($dadosArray['endereco_alvo']))
<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 12px;">
    <strong>Endereço / Conta Contrato de Referência:</strong> {{ $dadosArray['endereco_alvo'] }}
</p>
@endif

@include('ciberneticos.components.tabela_alvos_cadastro')

@include('ciberneticos.components.rodape_oficio')
