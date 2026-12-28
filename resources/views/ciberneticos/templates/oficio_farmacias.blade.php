@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['empresa_alvo']) ? $dadosArray['empresa_alvo'] : 'EMPREENDIMENTOS PAGUE MENOS S.A., RAIA DROGASIL S.A. e REDES FARMACÊUTICAS',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS, ENDEREÇOS DE ENTREGA E HISTÓRICO DE COMPRAS POR CPF'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014, art. 15 da Lei nº 12.850/2013 e art. 2º, §2º da Lei nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> — incluindo nome completo, data de nascimento, CPF, telefones, e-mails, endereços de entrega cadastrados, IMEIs/IP de acesso ao aplicativo e relação de filiais físicas onde foram efetuadas compras presenciais ou pedidos de delivery — no período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, vinculados a:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

@include('ciberneticos.components.rodape_oficio')
