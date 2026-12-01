<p style="line-height: 1.6; margin-bottom: 14px;">Ofício nº <strong>{{ $numeroOficio ?? "______" }}</strong>	                         {{ $dadosArray["cidade"] ?? "Afogados da Ingazeira" }} - PE, {{ date("d/m/Y") }}.</p>
<p style="line-height: 1.6; margin-bottom: 14px;">Referência: <strong>BOE nº {{ $dadosArray["boe"] ?? "____________________" }}</strong></p>
<p><br /></p>
<p><br /></p>
<p style="line-height: 1.6; margin-bottom: 14px;">De: <strong>{{ $dadosArray["delegado"] ?? "Bel. Leandro Miranda Mai" }}</strong></p>
<p style="line-height: 1.6; margin-bottom: 14px;">Delegado(a) de Polícia Titular da {{ $dadosArray["delegacia"] ?? "167ª Circunscrição Policial de Afogados da Ingazeira" }}</p>
<p><br /></p>
<p style="line-height: 1.6; margin-bottom: 14px;">Para: <strong>Autarquia de Trânsito e Transporte Urbano do Recife (CTTU)</strong></p>
<p><br /></p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Senhor(a) Diretor(a),</p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no artigo 144, § 4º da Constituição Federal, artigo 103 da Constituição Estadual, artigo 4º e seguintes do Código de Processo Penal, artigo 1º, parágrafo único da Lei 9296/96 e Art. 10,§ 3º combinado com a Lei nº 12.830/2013, vem por intermédio deste, REQUISITAR, o <strong>EXTRATO DE DESLOCAMENTO</strong>, das capturas através da tecnologia OCR, incluindo endereço de instalação do equipamento, sentido, data, horário e fotografia, no período de XX/XX/20XX a XX/XX/20XX, dos veículos abaixo:</p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Em razão da necessária celeridade exigida pelo caso, <strong>SOLICITO </strong>ainda, que as informações sejam encaminhadas, no <strong>prazo de 72 horas</strong>, para os emails {{ $dadosArray["email_delegacia"] ?? "dp167circ.afogados@policiacivil.pe.gov.br" }} e <strong>xxxxxxxxxpp</strong></p>
<p><br /></p>
<p><br /></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;">Atenciosamente,</p>
<p><br /></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;"><strong>{{ $dadosArray["delegado"] ?? "Bel. Leandro Miranda Mai" }}</strong></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;"><strong>Delegado</strong><strong>(a)</strong><strong> de Polícia</strong></p>
<p><br /></p>
<table class="table table-bordered table-sm" style="width: 100%; margin-bottom: 15px;">
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">PLACA</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">PPP-0000</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">PPP-0001</td>
</tr>
<tr>
<td style="padding: 6px; border: 1px solid #dee2e6;">PPP-0002</td>
</tr>
</table>