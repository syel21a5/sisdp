@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'INDRIVER BRASIL (SUOL INNOVATIONS LTD. / INDRIVE)',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE PASSAGEIROS E MOTORISTAS'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> — incluindo nome, fotografia, e-mail, CPF, telefones, endereços cadastrados, IMEIs, IP e porta lógica de criação, cópias de documentos enviados no cadastro, meios de pagamento e modelo/placa de veículos — de contas de passageiros ou motoristas na plataforma <strong>inDrive</strong>, no período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, vinculadas aos identificadores abaixo:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

@include('ciberneticos.components.rodape_oficio')
