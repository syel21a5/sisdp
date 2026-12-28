@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'UBER DO BRASIL TECNOLOGIA LTDA. (via portal https://lert.uber.com)',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE PASSAGEIROS, MOTORISTAS OU ENTREGADORES'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> — incluindo nome, fotografia de perfil, e-mail, CPF, telefones vinculados, endereços cadastrados, IMEIs/Device ID, IP e porta lógica de criação, coordenadas geográficas de criação, cópias de documentos enviados no cadastro, dados bancários/cartões de crédito e modelo/placa de veículos — de contas cadastradas (passageiros, motoristas, clientes ou entregadores) vinculadas aos dados abaixo, no período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

@include('ciberneticos.components.rodape_oficio')
