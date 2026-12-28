@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'IFOOD.COM AGÊNCIA DE RESTAURANTES ONLINE S.A. — Departamento Jurídico',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS, ENDEREÇOS DE ENTREGA, IMEIS E MEIOS DE PAGAMENTO'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> — incluindo nome, e-mail, CPF/CNPJ, telefones, todos os endereços de entrega cadastrados (com rua, número, complemento, CEP e ponto de referência), IMEIs dos aparelhos com o aplicativo instalado, IP e porta lógica de criação, coordenadas geográficas e dados bancários/cartões vinculados — de contas de clientes, estabelecimentos ou entregadores cadastrados na plataforma <strong>iFood</strong>, no período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

@include('ciberneticos.components.rodape_oficio')
