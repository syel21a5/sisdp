@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['empresa_alvo']) ? $dadosArray['empresa_alvo'] : 'LATAM AIRLINES BRASIL, GOL LINHAS AÉREAS S.A. e AZUL LINHAS AÉREAS BRASILEIRAS S.A.',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE PASSAGEIROS, RESERVAS, BILHETES E MEIOS DE PAGAMENTO'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 144, §4º da Constituição Federal, art. 10, §3º da Lei Federal nº 12.965/2014, art. 15 da Lei nº 12.850/2013 e art. 2º, §2º da Lei nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS E HISTÓRICO DE EMBARQUES/RESERVAS</strong> — incluindo nome completo, RG, CPF, data de nascimento, endereço, telefones, e-mails, localizador (PNR), trechos/voos, assentos, bagagens despachadas, IP de compra e meios de pagamento/cartão utilizado — referentes ao período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, vinculados a:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

@include('ciberneticos.components.rodape_oficio')
