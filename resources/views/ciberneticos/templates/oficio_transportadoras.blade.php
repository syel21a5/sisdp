@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => !empty($dadosArray['empresa_alvo']) ? $dadosArray['empresa_alvo'] : 'EMPRESA BRASILEIRA DE CORREIOS E TELÉGRAFOS (ECT) / JADLOG / TRANSPORTADORAS',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE REMETENTES, DESTINATÁRIOS E RASTREAMENTO DE ENCOMENDAS'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014, art. 15 da Lei nº 12.850/2013 e art. 2º, §2º da Lei nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> os <strong>DADOS CADASTRAIS E REGISTROS LOGÍSTICOS</strong> — incluindo nome completo/razão social de remetentes e destinatários, CPF/CNPJ, telefones, e-mails, notas fiscais vinculadas, endereços completos de coleta e entrega e comprovantes de recebimento assinado — no período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, referentes a:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

@include('ciberneticos.components.rodape_oficio')
