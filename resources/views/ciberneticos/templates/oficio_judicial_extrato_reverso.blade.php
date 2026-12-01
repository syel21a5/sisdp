<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Ofício nº <strong>{{ $numeroOficio ?? "______" }}</strong></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Data: <strong>{{ date("d/m/Y") }}</strong></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Processo / BOE nº: <strong>{{ $dadosArray["boe"] ?? "____________________" }}</strong></p>
<p><br /></p>
<p style="line-height: 1.6; margin-bottom: 14px;">Ao: <strong>CLARO / OI / TIM / VIVO.</strong></p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;"><strong>DEFIRO</strong> o pedido de <strong>EXTRATO REVERSO E ERB</strong> dos seguintes <strong>terminais telefônicos e </strong><strong>IMEIs</strong>:</p>
<p><br /></p>
<p style="line-height: 1.6; margin-bottom: 14px;"><strong>(XX) 9XXXX-XXXX (CLARO)</strong></p>
<p style="line-height: 1.6; margin-bottom: 14px;"><strong>(XX) 9XXXX-XXXX (OI)</strong></p>
<p style="line-height: 1.6; margin-bottom: 14px;"><strong>350000000000000</strong></p>
<p style="line-height: 1.6; margin-bottom: 14px;"><strong>351000000000000</strong></p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;"><strong>DETERMINANDO</strong> que as operadoras de telefonia <strong>CLARO, OI, TIM e VIVO</strong>, no prazo de <strong>05 (cinco) dias</strong>, sob pena de incursão no crime de desobediência, cumpra a determinação, fornecendo os seguintes dados:</p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Os <strong>EXTRATOS REVERSOS</strong> com as <strong>ERB’s</strong>, das <strong>CHAMADAS E MENSAGENS</strong> <strong>REALIZADAS</strong> e <strong>RECEBIDAS; e EXTRATOS DE INTERNET PROTOCOL (IP), DAS CONEXÕES 2G, 3G, 4G e 5G,</strong> durante o período de <strong>XX/XX/20XX</strong><strong> a </strong><strong>XX/XX/20XX</strong>;</p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Os arquivos gerados deverão ter a extensão <strong>XLS</strong> ou <strong>XLSX</strong>, compatíveis com o programa Excel, apartados por planilhas de chamadas recebidas, chamadas enviadas, SMS enviados, SMS recebidos e extrato de Internet Protocol (IP); Conter nome do proprietário da linha, entre outras informações que julgar necessárias;</p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Cada evento registrado, nos arquivos, deverá conter as seguintes informações mínimas: Data; Hora Início; Duração; Hora Término; Terminal chamante; terminal chamado; Remetente; Destinatário; IMEIs do chamante e chamado; CGI; Endereço da ERB com Latitude, Longitude, Azimute, Raio; e dados cadastrais dos interlocutores.</p>
<p><br /></p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Este mandado judicial deverá ser encaminhado às Operadoras<strong>, </strong>e a respectiva resposta deve ser direcionada aos e-mails {{ $dadosArray["email_delegacia"] ?? "dp167circ.afogados@policiacivil.pe.gov.br" }}<strong>, </strong>{{ $dadosArray["email_delegacia"] ?? "dp167circ.afogados@policiacivil.pe.gov.br" }}, constando como referência o n° do Processo indicado.</p>
<p style="text-align: justify; line-height: 1.6; margin-bottom: 14px;">Importante ressaltar que deve ser observado o mais rigoroso sigilo na tramitação dos presentes autos, haja vista a natureza da medida objeto da representação em epígrafe, e que a autoridade policial, tão logo conclua as investigações, encaminhe os autos ao Ministério Público, para fins das providências legais cabíveis.</p>
<p><br /></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;"><strong>{{ $dadosArray["delegado"] ?? "Bel. Leandro Miranda Mai" }}</strong></p>
<p style="text-align: center; line-height: 1.6; margin-bottom: 14px;">Juiz de Direito</p>
<p><br /></p>