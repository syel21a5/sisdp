<p style="line-height: 1.6; margin-bottom: 14px;">Ofício nº <strong>{{ $numeroOficio ?? "______" }}</strong>	                         {{ $dadosArray["cidade"] ?? "Afogados da Ingazeira" }} - PE, {{ date("d/m/Y") }}.</p>
<p style="line-height: 1.6; margin-bottom: 14px;">Referência: <strong>BOE nº {{ $dadosArray["boe"] ?? "____________________" }}</strong></p>
<p><br /></p>
<p><br /></p>
<p style="line-height: 1.6; margin-bottom: 14px;">De: <strong>{{ $dadosArray["delegado"] ?? "Bel. Leandro Miranda Mai" }}</strong></p>
<p style="line-height: 1.6; margin-bottom: 14px;">Delegado(a) de Polícia Titular da {{ $dadosArray["delegacia"] ?? "167ª Circunscrição Policial de Afogados da Ingazeira" }}</p>
<p><br /></p>
<p style="line-height: 1.6; margin-bottom: 14px;">Para: <strong>Sistema Nacional de Registro de Hóspedes - </strong><strong>SNRHos</strong></p>
<p><br /></p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Senhor(a) Diretor(a),</p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no  <strong>Art.</strong><strong> 15, da Lei Federal nº 12.850/2013 (Lei sobre “Organizações Criminosas”)</strong>, e  do art 2º, da Lei nº 12.830/2013, vem por intermédio deste, REQUISITAR os <strong>DADOS CADASTRAIS</strong> de hospedagens, incluindo nome do hotel, endereço, data, qualificação do hóspede principal e seus acompanhantes, no período de XX/XX/XXXX à XX/XX/XXXX, dos seguintes hóspedes:</p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Em razão da necessária celeridade exigida pelo caso, <strong>SOLICITO </strong>ainda, que as informações sejam encaminhadas, no <strong>prazo de 72 horas</strong>, para os emails {{ $dadosArray["email_delegacia"] ?? "dp167circ.afogados@policiacivil.pe.gov.br" }}</p>
<p><br /></p>
<p><br /></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;">Atenciosamente,</p>
<p><br /></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;"><strong>{{ $dadosArray["delegado"] ?? "Bel. Leandro Miranda Mai" }}</strong></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;"><strong>Delegad</strong><strong>o(a)</strong><strong> de Polícia</strong></p>
<p><br /></p>
<table class="table table-bordered table-sm" style="width: 100%; margin-bottom: 15px;">
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">NOME</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">CPF</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">XXXXXXXXXXXXXXXXXXXXXXXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">000.000.000-00</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">XXXXXXXXXXXXXXXXXXXXXXXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">000.000.000-00</td>
</tr>
</table>