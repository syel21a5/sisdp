@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'BOM NEGÓCIO ATIVIDADES DE INTERNET LTDA. (OLX BRASIL) — Departamento Jurídico',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE ANUNCIANTE/PERFIL, TELEFONE, LOGS DE IP E OLX PAY'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS COMPLETOS</strong> (nome completo, data de nascimento, CPF/CNPJ, e-mails, telefones validados, endereços cadastrados, IMEIs/Device ID dos aparelhos com o aplicativo instalado, endereço IP com porta lógica e timestamp UTC de criação da conta e de publicação do anúncio, coordenadas geográficas e dados bancários/cartões vinculados à carteira OLX Pay) referentes ao(s) perfil(is)/anúncio(s) e identificador(es) a seguir:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro', ['incluirPerfis' => true])

@include('ciberneticos.components.rodape_oficio')
