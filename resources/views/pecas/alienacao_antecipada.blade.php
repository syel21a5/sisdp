<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Alienação Antecipada - Editor Profissional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/formularios.css') }}" rel="stylesheet">
</head>
<body class="body-declaracao">
    <div class="editor-wrapper">
        <div class="editor-header">
            <h1 class="editor-title">
                <i class="fas fa-gavel"></i>
                Editor: REPRESENTAÇÃO PELA ALIENAÇÃO ANTECIPADA
            </h1>
        </div>

        <!-- CABEÇALHO DO DOCUMENTO -->
        <div class="document-container">
            <div class="document-header">
                <div class="header-content">
                    <img src="{{ asset('images/b_PE.jpg') }}" alt="Brasão de Pernambuco">
                    <div class="header-text">
                        <div class="orgao-principal">POLÍCIA CIVIL DE PERNAMBUCO - PCPE</div>
                        <div class="orgao-secundario">Diretoria Integrada do Interior - 2 da Policia Civil – DINTER - 2</div>
                        <div class="orgao-secundario">Gerência de Controle Operacional do Interior - 2 – GCOI - 2</div>
                        <div class="orgao-secundario">20ª Delegacia Seccional de Polícia – Afogados da Ingazeira – 20ª DESEC</div>
                        <div class="delegacia-info">
                            {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : 'NÃO INFORMADO' }} –
                            {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'NÃO INFORMADO' }}
                        </div>
                    </div>
                    <img src="{{ asset('images/b_PCPE.png') }}" alt="Brasão da Polícia Civil">
                </div>
            </div>
        </div>

        <!-- ÁREA DO EDITOR -->
        <div class="editor-area">
            <div id="editor" class="preservar-espacamento">
                <!-- CONTEÚDO DO DOCUMENTO -->
                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    EXCELENTÍSSIMO(A) SENHOR(A) DOUTOR(A) JUIZ(A) DE DIREITO DA COMARCA DE {{ !empty($dadosArray['alienacao_comarca']) ? mb_strtoupper($dadosArray['alienacao_comarca']) : (!empty($dadosArray['cidade']) ? mb_strtoupper($dadosArray['cidade']) : 'AFOGADOS DA INGAZEIRA') }} – ESTADO DE PERNAMBUCO
                </p>
                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>
                
                <ul style="list-style-type: disc; margin-left: 20px;">
                    <li><strong>PROCEDIMENTO POLICIAL:</strong> INQUÉRITO POLICIAL Nº {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'NÃO INFORMADO' }}</li>
                    <li><strong>BOLETIM DE OCORRÊNCIA:</strong> {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : 'NÃO INFORMADO' }} (Flagrante Delito / Complementa BO nº {{ !empty($dadosArray['boe_pm']) ? $dadosArray['boe_pm'] : 'NÃO INFORMADO' }})</li>
                    <li><strong>BEM APREENDIDO:</strong> {{ !empty($dadosArray['alienacao_bem']) ? $dadosArray['alienacao_bem'] : 'Veículo automotor apreendido' }}</li>
                    <li><strong>IMPUTADO:</strong> {{ !empty($dadosArray['lista_autores']) ? implode(', ', array_column($dadosArray['lista_autores'], 'nome')) : (!empty($dadosArray['autores']) ? implode(', ', array_column($dadosArray['autores'], 'nome')) : 'NÃO INFORMADO') }}</li>
                    <li><strong>VÍTIMA:</strong> A Sociedade / A Fé Pública</li>
                    <li><strong>TIPIFICAÇÃO PENAL:</strong> {{ !empty($dadosArray['incidencia_penal']) ? $dadosArray['incidencia_penal'] : 'Art. 311, § 2º, inciso III, do Código Penal Brasileiro' }}</li>
                </ul>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold; font-size: 14pt;">
                    REPRESENTAÇÃO PELA ALIENAÇÃO ANTECIPADA DE VEÍCULO AUTOMOTOR APREENDIDO
                </p>
                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    (Artigo 144-A do Código de Processo Penal)
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, por intermédio do Delegado de Polícia Titular da {{ !empty($dadosArray['alienacao_delegacia']) ? $dadosArray['alienacao_delegacia'] : (!empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : '167ª Circunscrição de Afogados da Ingazeira/PE') }}, no uso de suas atribuições constitucionais e legais conferidas pelo art. 144, § 4º, da Constituição Federal e art. 6º do Código de Processo Penal, no âmbito do <strong>Inquérito Policial nº {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'NÃO INFORMADO' }}</strong>, vem, respeitosamente, perante Vossa Excelência, com fundamento no <strong>artigo 144-A do Código de Processo Penal</strong>, apresentar a presente <strong>REPRESENTAÇÃO PELA ALIENAÇÃO ANTECIPADA DE VEÍCULO AUTOMOTOR APREENDIDO</strong>, pelas razões fáticas e jurídicas a seguir expostas:
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    <strong>PRELIMINARMENTE (DAS NOTIFICAÇÕES E INTIMAÇÕES ELETRÔNICAS):</strong><br>
                    Requer-se que todas as futuras notificações, despachos, decisões interlocutórias e intimações dirigidas a esta Autoridade Policial sejam formalmente encaminhadas à Delegacia de Polícia através do endereço eletrônico institucional: <strong>{{ !empty($dadosArray['alienacao_email']) ? $dadosArray['alienacao_email'] : 'dp167circ.afogados@policiacivil.pe.gov.br' }}</strong>.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    I – DOS FATOS E CUSTÓDIA DO BEM
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Trata-se de Inquérito Policial formalmente instaurado em decorrência da autuação em flagrante delito registrada no Boletim de Ocorrência nº {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : 'NÃO INFORMADO' }}, onde restou apreendida pela Polícia Militar o veículo em questão.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    II – DO COMPROMETIMENTO DA SALUBRIDADE, ÔNUS E AUSÊNCIA DE PLANTÃO 24 HORAS
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    A permanência contínua e o acúmulo de veículos apreendidos no pátio/dependências desta Delegacia de Polícia comprometem sensivelmente a salubridade e a higiene do ambiente policial, haja vista que a exposição contínua às intempéries acumula água pluvial e sujeira, tornando-se vetor em potencial para a proliferação de endemias.
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Outrossim, tal custódia impõe indevido e desproporcional ônus de guarda e conservação de bens materiais ao Estado de Pernambuco. Frise-se que, em razão da limitação estrutural e de efetivo, NESTA DELEGACIA DE POLÍCIA INEXISTE PLANTÃO POLICIAL DE 24 HORAS, de modo que o veículo acaba por permanecer sem a devida vigilância contínua nos períodos noturnos, finais de semana e feriados, tornando-se altamente suscetível a furtos, arrombamentos, subtração de peças/acessórios e vandalismo.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    III – DO DIREITO E DA NECESSIDADE DE ALIENAÇÃO ANTECIPADA (ART. 144-A DO CPP)
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    O art. 144-A do Código de Processo Penal preconiza que o juiz determinará a alienação antecipada para a preservação do valor econômico dos bens sempre que estiverem sujeitos a qualquer grau de deterioração ou depreciação, ou quando houver manifesta dificuldade para sua manutenção.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    IV – DOS PEDIDOS
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Diante do exposto, com fundamento no art. 144-A do Código de Processo Penal, a <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong> requer a Vossa Excelência:
                </p>
                <ol style="text-align: justify; margin-left: 20px;">
                    <li>O <strong>DEFERIMENTO</strong> da alienação antecipada do veículo apreendido, com base no art. 144-A do CPP;</li>
                    <li>A <strong>determinação em caráter urgente</strong> à Perícia Criminal Veicular da Unidade Regional de Polícia Científica para a realização e juntada do laudo pericial definitivo;</li>
                    <li>A <strong>determinação ao DETRAN/PE</strong> para a imediata remoção do veículo das dependências da Delegacia de Polícia;</li>
                    <li>O <strong>depósito do montante arrecadado</strong> em conta judicial remunerada vinculada ao presente feito criminal;</li>
                    <li>A <strong>determinação para a expedição de Certificado de Registro de Veículo (CRV/CRLV)</strong> em favor do arrematante, inteiramente livre e desembaraçado de multas ou gravames anteriores;</li>
                    <li>A <strong>remessa da respeitável decisão interlocutória e de todas as intimações/notificações</strong> ao e-mail institucional: <strong>{{ !empty($dadosArray['alienacao_email']) ? $dadosArray['alienacao_email'] : 'dp167circ.afogados@policiacivil.pe.gov.br' }}</strong>.</li>
                </ol>

                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Nestes termos, pede e aguarda deferimento.
                </p>
                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'Afogados da Ingazeira' }} – PE, {{ !empty($dadosArray['data_ext']) ? $dadosArray['data_ext'] : date('d/m/Y') }}.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>
                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- Área de assinaturas -->
                <div class="assinatura-area" style="margin-top: 40px; text-align: center;">
                    <p style="text-align: center; line-height: 1.4; margin: 0.1em 0; padding: 0;"><strong>{{ !empty($dadosArray['delegado']) ? $dadosArray['delegado'] : 'NÃO INFORMADO' }}</strong></p>
                    <p style="text-align: center; line-height: 1.4; margin: 0.1em 0; padding: 0;">Delegado(a) de Polícia</p>
                </div>
            </div>

            <div class="editor-stats">
                <div class="stat-item">
                    <i class="fas fa-keyboard"></i>
                    <span id="char-count">0 caracteres</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-paragraph"></i>
                    <span id="paragraph-count">0 parágrafos</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-clock"></i>
                    <span>Última alteração: <span id="last-modified">Agora</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="{{ asset('js/DocumentoService.js') }}?v={{ time() }}"></script>

    <!-- Dados para JavaScript -->
    <script>
        window.dadosParaImpressao = @json($dadosArray);
        window.rotaGeracaoPdf = "{{ route('alienacao.antecipada.pdf') }}";
    </script>

    <!-- JavaScript principal -->
    <script src="{{ asset('js/pages/pecas/AlienacaoAntecipada.js') }}?v={{ time() }}"></script>
</body>
</html>
