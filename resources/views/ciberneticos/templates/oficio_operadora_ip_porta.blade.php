<p style="line-height: 1.6; margin-bottom: 14px;">Ofício nº <strong>{{ $numeroOficio ?? "______" }}</strong>	                         {{ $dadosArray["cidade"] ?? "Afogados da Ingazeira" }} - PE, {{ date("d/m/Y") }}.</p>
<p style="line-height: 1.6; margin-bottom: 14px;">Referência: <strong>BOE nº {{ $dadosArray["boe"] ?? "____________________" }}</strong></p>
<p><br /></p>
<p><br /></p>
<p style="line-height: 1.6; margin-bottom: 14px;">De: <strong>{{ $dadosArray["delegado"] ?? "Bel. Leandro Miranda Mai" }}</strong></p>
<p style="line-height: 1.6; margin-bottom: 14px;">Delegado(a) de Polícia Titular da {{ $dadosArray["delegacia"] ?? "167ª Circunscrição Policial de Afogados da Ingazeira" }}</p>
<p><br /></p>
<p style="line-height: 1.6; margin-bottom: 14px;">Para: <strong>Diretor(a) da XXXXXXXXXXXXXXXXX S.A.</strong></p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Senhor(a) Diretor(a),</p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no artigo art. 10 §3º da lei Federal nº 12.965/2014 (<strong>Marco Civil</strong>), e do art 2º, da Lei nº 12.830/2013, vem por intermédio deste, solicitar os <strong>DADOS CADASTRAIS DO</strong><strong>S</strong><strong> USUÁRIO</strong><strong>S</strong><strong>/CLIENTE</strong><strong>S</strong>, que utilizaram as conexões de internet nos dias e horários, conforme tabela abaixo:</p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">   *Trata-se do horário <strong>(GMT00:00)</strong>	</p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Em caso de utilização de <strong>CGNAT</strong>, solicito que seja fornecida a relação de todos os clientes que encontravam-se conectados nos dias e horários descritos.</p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Tratando-se de conexão de telefonia móvel, solicito os <strong>IMEIs</strong> vinculados nos últimos 12 meses. </p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Em razão da necessária celeridade exigida pelo caso, <strong>SOLICITO </strong>ainda, que as informações sejam encaminhadas, no <strong>prazo de 72 horas</strong>, para os emails {{ $dadosArray["email_delegacia"] ?? "dp167circ.afogados@policiacivil.pe.gov.br" }} e <strong>xxxxxxxxxxxxxx</strong><strong>@</strong><strong>gmail</strong><strong>/ou/</strong><strong>hotmail.com</strong>.</p>
<p><br /></p>
<p><br /></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;">Atenciosamente,</p>
<p><br /></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;"><strong>{{ $dadosArray["delegado"] ?? "Bel. Leandro Miranda Mai" }}</strong></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;"><strong>Delegado(a)</strong><strong> de Polícia</strong></p>
<p><br /></p>
<table class="table table-bordered table-sm" style="width: 100%; margin-bottom: 15px;">
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">IP ANDDRESS</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">PORTA</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">DATA</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">HORA GMT*</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">XXX.XXX.XXX.XXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;"></td>
<td style="padding: 6px; border: 1px solid #dee2e6;">XX/XX/XXXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">00:00:00</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">XXX.XXX.XXX.XXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;"></td>
<td style="padding: 6px; border: 1px solid #dee2e6;">XX/XX/XXXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">00:00:00</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">XXX.XXX.XXX.XXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;"></td>
<td style="padding: 6px; border: 1px solid #dee2e6;">XX/XX/XXXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">00:00:00</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">XXX.XXX.XXX.XXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;"></td>
<td style="padding: 6px; border: 1px solid #dee2e6;">XX/XX/XXXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">00:00:00</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">XXX.XXX.XXX.XXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;"></td>
<td style="padding: 6px; border: 1px solid #dee2e6;">XX/XX/XXXX</td>
<td style="padding: 6px; border: 1px solid #dee2e6;">00:00:00</td>
</tr>
</table>