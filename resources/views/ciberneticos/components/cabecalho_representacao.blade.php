{{-- Cabeçalho e Fundamentação Inicial para Representações Cautelares ao Juízo --}}
<p style="text-align: left; line-height: 1.6; margin-bottom: 20px;">
    <strong>EXCELENTÍSSIMO(A) SENHOR(A) JUIZ(A) DE DIREITO DA {{ mb_strtoupper($dadosArray['vara_judicial'] ?? ('VARA CRIMINAL DA COMARCA DE ' . ($dadosArray['comarca'] ?? 'AFOGADOS DA INGAZEIRA')), 'UTF-8') }} - PE</strong>
</p>

<p style="text-align: left; line-height: 1.5; margin-bottom: 20px;">
    <strong>Referência Policial:</strong> {{ $dadosArray['referencia_autos'] ?? 'Procedimento Policial Investigativo' }}<br>
    @if(!empty($dadosArray['processo_judicial']))
        <strong>Processo Judicial Ref.:</strong> {{ $dadosArray['processo_judicial'] }}<br>
    @endif
    <strong>Unidade Representante:</strong> {{ $dadosArray['delegacia'] ?? '167ª Circunscrição Policial de Afogados da Ingazeira' }}
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 16px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, por intermédio do(a) Delegado(a) de Polícia infra-assinado(a), <strong>{{ $dadosArray['delegado'] ?? 'Bel. Leandro Miranda Mai' }}</strong>, Titular da {{ $dadosArray['delegacia'] ?? '167ª Circunscrição Policial de Afogados da Ingazeira' }}, no uso de suas atribuições constitucionais e legais conferidas pelo art. 144, §4º da Constituição Federal, arts. 4º e 6º do Código de Processo Penal, art. 2º, §1º da Lei Federal nº 12.830/2013 e Lei Federal nº 12.965/2014 (Marco Civil da Internet), vem, respeitosamente, à presença de Vossa Excelência apresentar
</p>

<p style="text-align: center; line-height: 1.5; margin: 18px 0;">
    <strong>{{ $tituloRepresentacao ?? 'REPRESENTAÇÃO CAUTELAR POR AFASTAMENTO DE SIGILO TELEMÁTICO E DE DADOS ELETRÔNICOS' }}</strong>
</p>

<p style="text-align: left; line-height: 1.5; margin: 18px 0 10px 0;">
    <strong>I – DA SÍNTESE FÁTICA E DA IMPRESCINDIBILIDADE DA MEDIDA</strong>
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 16px;">
    {{ $dadosArray['paragrafo_fatico'] ?? 'Trata-se de investigação criminal em curso nesta Unidade Policial na qual restou demonstrada a imprescindibilidade da medida cautelar ora pleiteada para individualização da autoria e materialidade delitiva.' }}
</p>

<p style="text-align: left; line-height: 1.5; margin: 18px 0 10px 0;">
    <strong>II – DA FUNDAMENTAÇÃO JURÍDICA</strong>
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 16px;">
    A proteção constitucional à intimidade e ao sigilo de dados e comunicações (art. 5º, X e XII, da CF/88) não possui caráter absoluto, cedendo diante do interesse público da persecução penal mediante ordem judicial devidamente fundamentada, quando presentes o <em>fumus comissi delicti</em> e o <em>periculum in mora</em>. Nos termos dos arts. 7º, II e III, 10, §1º, 11, 13, 15 e 22 da Lei Federal nº 12.965/2014 (Marco Civil da Internet) c/c a Lei nº 9.296/1996, impõe-se a intervenção jurisdicional para determinar o fornecimento integral dos registros de conexão, acesso a aplicações e dados telemáticos indispensáveis à elucidação do ilícito penal.
</p>

<p style="text-align: left; line-height: 1.5; margin: 18px 0 10px 0;">
    <strong>III – DOS PEDIDOS E DETERMINAÇÕES EXPRESSAS</strong>
</p>
