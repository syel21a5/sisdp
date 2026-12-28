@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['empresa_alvo']) ? mb_strtoupper($dadosArray['empresa_alvo'], 'UTF-8') : 'PLATAFORMA DE COMÉRCIO ELETRÔNICO (MERCADO LIVRE / SHOPEE / AMAZON)',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS, ENDEREÇOS DE ENTREGA, TRANSAÇÕES E LOGS DE CONEXÃO'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> (nome completo, data de nascimento, CPF/CNPJ, e-mails, telefones, cópias de documentos de identificação enviados, endereços de cobrança e de entrega cadastrados, IMEIs/identificadores dos dispositivos com o aplicativo instalado, IP e porta lógica de criação e acesso no período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, bem como contas bancárias/carteiras vinculadas) referentes aos usuários, vendedores ou compradores relacionados a seguir:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro', ['incluirPerfis' => true])

@include('ciberneticos.components.rodape_oficio')
