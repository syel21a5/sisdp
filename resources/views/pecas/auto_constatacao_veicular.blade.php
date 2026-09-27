<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AUTO DE CONSTATAÇÃO PRELIMINAR DE PERÍCIA AD HOC DE IDENTIFICAÇÃO VEICULAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/formularios.css') }}" rel="stylesheet">
</head>
<body class="body-declaracao">
    <div class="editor-wrapper">
        <div class="editor-header">
            <h1 class="editor-title">
                <i class="fas fa-car-crash"></i>
                Editor do AUTO DE CONSTATAÇÃO VEICULAR (AD HOC)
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
                            {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : '167ª CIRCUNSCRIÇÃO POLICIAL' }} –
                            {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'AFOGADOS DA INGAZEIRA' }}
                        </div>
                    </div>
                    <img src="{{ asset('images/b_PCPE.png') }}" alt="Brasão da Polícia Civil">
                </div>
            </div>
        </div>

        <!-- ÁREA DO EDITOR -->
        <div class="editor-area">
            <div id="editor" class="preservar-espacamento">

                <p style="text-align: center; font-weight: bold; font-size: 13pt; margin-bottom: 12px; text-transform: uppercase;">
                    AUTO DE CONSTATAÇÃO PRELIMINAR DE PERÍCIA AD HOC DE IDENTIFICAÇÃO VEICULAR
                </p>

                <!-- QUADRO DE INFORMACÕES DO PROCEDIMENTO -->
                <div style="border: 1.5px solid #000; background-color: #f8f9fa; padding: 10px 14px; margin-bottom: 15px; font-size: 9.5pt; line-height: 1.45;">
                    <table style="width: 100%; border-collapse: collapse;" border="0">
                        <tr>
                            <td style="padding: 2px 0;"><strong>PROCEDIMENTO:</strong> {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'INQUÉRITO POLICIAL Nº 0000.0000.000000-00' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 2px 0;"><strong>BOLETIM DE OCORRÊNCIA:</strong> {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : '24E0257001416' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 2px 0;"><strong>AUTORIDADE POLICIAL:</strong> Bel. {{ !empty($dadosArray['delegado']) ? $dadosArray['delegado'] : 'LEANDRO MIRANDA MAI' }} – Delegado(a) de Polícia</td>
                        </tr>
                        <tr>
                            <td style="padding: 2px 0;"><strong>PERITOS NOMEADOS (AD HOC):</strong> {{ !empty($dadosArray['perito1_nome']) ? mb_strtoupper($dadosArray['perito1_nome']) : (!empty($dadosArray['policial_1']) ? mb_strtoupper($dadosArray['policial_1']) : 'PAULO LEITE MAYCHROVICZ') }} e {{ !empty($dadosArray['perito2_nome']) ? mb_strtoupper($dadosArray['perito2_nome']) : (!empty($dadosArray['policial_2']) ? mb_strtoupper($dadosArray['policial_2']) : 'INARIO RAFAEL BARBOSA OLIVEIRA') }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 2px 0;"><strong>INVESTIGADO / POSSUIDOR:</strong> {{ !empty($dadosArray['investigado']) ? mb_strtoupper($dadosArray['investigado']) : 'VICENTE FRANCISCO DE ALMEIDA' }}</td>
                        </tr>
                    </table>
                </div>

                <!-- SEÇÃO I -->
                <p style="text-align: justify; line-height: 1.6; margin: 0.5em 0 0.3em 0; font-weight: bold;">
                    I – DA NOMEAÇÃO E COMPROMISSO DOS PERITOS AD HOC
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Aos {{ !empty($dadosArray['data_extenso']) ? $dadosArray['data_extenso'] : 'Vinte e Dois dias do mês de Abril do ano de 2026 (22/04/2026)' }}, nesta cidade de {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'AFOGADOS DA INGAZEIRA' }}, Estado de Pernambuco, no Cartório da 167ª CIRCUNSCRIÇÃO, onde se encontrava presente a Autoridade Policial subscritora, {{ !empty($dadosArray['delegado']) ? $dadosArray['delegado'] : 'LEANDRO MIRANDA MAI' }}, Delegado(a) de Polícia, comigo Escrivão de Polícia ao final assinado, foram nomeados na forma do art. 159, §§ 1º e 2º, c/c art. 6º, VII, do Código de Processo Penal, os Policiais Civis {{ !empty($dadosArray['perito1_nome']) ? mb_strtoupper($dadosArray['perito1_nome']) : (!empty($dadosArray['policial_1']) ? mb_strtoupper($dadosArray['policial_1']) : 'PAULO LEITE MAYCHROVICZ') }} e {{ !empty($dadosArray['perito2_nome']) ? mb_strtoupper($dadosArray['perito2_nome']) : (!empty($dadosArray['policial_2']) ? mb_strtoupper($dadosArray['policial_2']) : 'INARIO RAFAEL BARBOSA OLIVEIRA') }}, pessoas idôneas e portadoras de diploma de curso superior, aos quais a Autoridade deferiu o compromisso legal de bem e fielmente desempenharem as funções de PERITOS AD HOC, examinando o veículo automotor apreendido e respondendo aos quesitos formulados, relatando com exatidão o que encontrarem e observarem, do que foi lavrado o respectivo termo.
                </p>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO II -->
                <p style="text-align: justify; line-height: 1.6; margin: 0.5em 0 0.3em 0; font-weight: bold;">
                    II – DA DESCRIÇÃO DO OBJETO EXAMINADO
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Os Peritos <em>ad hoc</em> designados procederam ao exame físico, visual e técnico preliminar no veículo apreendido constante do Auto de Apresentação e Apreensão alusivo ao BO nº {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : '24E0257001416' }}, tratando-se de: <strong>{{ !empty($dadosArray['alienacao_bem']) ? $dadosArray['alienacao_bem'] : (!empty($dadosArray['veiculo_descricao']) ? $dadosArray['veiculo_descricao'] : 'Motocicleta G6 PLAYER, cor preta, ostentando placa oficial DCI-5196, com numeração de chassi suprimida por desbaste/raspagem mecânica.') }}</strong>
                </p>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO III -->
                <p style="text-align: justify; line-height: 1.6; margin: 0.5em 0 0.3em 0; font-weight: bold;">
                    III – DA CONSTATAÇÃO TÉCNICO-PERICIAL PRELIMINAR
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Realizados os exames externos e a análise minuciosa dos sinais de identificação veicular, constataram os Peritos o seguinte:
                </p>
                <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.6;">
                    <li><strong>1. Placa de Identificação Veicular:</strong> {{ !empty($dadosArray['constatacao_placa']) ? $dadosArray['constatacao_placa'] : 'O veículo ostentava a placa DCI-5196. Em consulta aos sistemas policiais, verificou-se necessidade de confronto com os demais elementos identificadores.' }}</li>
                    <li><strong>2. Numeração do Chassi (VIN) / Motor:</strong> {{ !empty($dadosArray['constatacao_chassi']) ? $dadosArray['constatacao_chassi'] : 'No tubo da coluna de direção / quadro do veículo, constatou-se intervenção mecânica violenta consistente em desbaste, lixamento e raspagem da superfície metálica original, com supressão total da numeração de chassi original.' }}</li>
                </ul>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO IV -->
                <p style="text-align: justify; line-height: 1.6; margin: 0.5em 0 0.3em 0; font-weight: bold;">
                    IV – RESPOSTA AOS QUESITOS DA AUTORIDADE POLICIAL
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    <strong>1º Quesito:</strong> O veículo examinado apresenta sinais de adulteração, remarcação ou supressão em seus elementos identificadores?<br>
                    <strong>Resposta:</strong> {{ !empty($dadosArray['resposta_quesito1']) ? $dadosArray['resposta_quesito1'] : 'SIM. Foram constatados sinais claros de adulteração e intervenção mecânica nos seus sinais identificadores.' }}
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    <strong>2º Quesito:</strong> A placa de identificação ostentada confere com os padrões oficiais e corresponde aos dados cadastrais de fábrica do veículo examinado?<br>
                    <strong>Resposta:</strong> {{ !empty($dadosArray['resposta_quesito2']) ? $dadosArray['resposta_quesito2'] : 'NÃO. Constatam-se desconformidades entre a placa ostentada e os elementos identificadores do bem.' }}
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    <strong>3º Quesito:</strong> Há necessidade de perícia técnica oficial metalográfica?<br>
                    <strong>Resposta:</strong> {{ !empty($dadosArray['resposta_quesito3']) ? $dadosArray['resposta_quesito3'] : 'SIM. Indispensável a realização de perícia técnica definitiva metalográfica pelo Instituto de Criminalística (IC/SDS-PE), com aplicação de reagentes químicos, para revelação dos caracteres originais de fábrica.' }}
                </p>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO V -->
                <p style="text-align: justify; line-height: 1.6; margin: 0.5em 0 0.3em 0; font-weight: bold;">
                    V – CONCLUSÃO E ENCERRAMENTO
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Nada mais havendo a relatar, os Peritos <em>ad hoc</em> deram por concluídos os trabalhos, encerrando o presente Auto de Constatação Preliminar, o qual, lido e achado conforme, vai devidamente assinado pela Autoridade Policial, pelos Peritos <em>ad hoc</em> nomeados e pelo Escrivão de Polícia que o digitou, para que surta seus legais e jurídicos efeitos nos autos do Inquérito Policial nº {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'INQUÉRITO POLICIAL Nº 0000.0000.000000-00' }}.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>
                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'Afogados da Ingazeira' }} – PE, {{ !empty($dadosArray['data_ext']) ? $dadosArray['data_ext'] : date('d/m/Y') }}.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- ASSINATURAS -->
                <div style="margin-top: 35px; page-break-inside: avoid; break-inside: avoid;">
                    <table style="width: 100%; border: none;">
                        <tr>
                            <td style="width: 50%; text-align: center; border: none; vertical-align: top;">
                                ________________________________________<br>
                                <strong>{{ !empty($dadosArray['delegado']) ? $dadosArray['delegado'] : 'LEANDRO MIRANDA MAI' }}</strong><br>
                                Delegado(a) de Polícia Civil
                            </td>
                            <td style="width: 50%; text-align: center; border: none; vertical-align: top;">
                                ________________________________________<br>
                                <strong>{{ !empty($dadosArray['escrivao']) ? $dadosArray['escrivao'] : 'ESCRIVÃO DE POLÍCIA' }}</strong><br>
                                Escrivão(ã) de Polícia
                            </td>
                        </tr>
                    </table>
                </div>

                <div style="margin-top: 30px; page-break-inside: avoid; break-inside: avoid;">
                    <table style="width: 100%; border: none;">
                        <tr>
                            <td style="width: 50%; text-align: center; border: none; vertical-align: top;">
                                ________________________________________<br>
                                <strong>{{ !empty($dadosArray['perito1_nome']) ? mb_strtoupper($dadosArray['perito1_nome']) : (!empty($dadosArray['policial_1']) ? mb_strtoupper($dadosArray['policial_1']) : 'PAULO LEITE MAYCHROVICZ') }}</strong><br>
                                Perito <em>ad hoc</em>
                            </td>
                            <td style="width: 50%; text-align: center; border: none; vertical-align: top;">
                                ________________________________________<br>
                                <strong>{{ !empty($dadosArray['perito2_nome']) ? mb_strtoupper($dadosArray['perito2_nome']) : (!empty($dadosArray['policial_2']) ? mb_strtoupper($dadosArray['policial_2']) : 'INARIO RAFAEL BARBOSA OLIVEIRA') }}</strong><br>
                                Perito <em>ad hoc</em>
                            </td>
                        </tr>
                    </table>
                </div>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO VI - ANEXO FOTOGRÁFICO NA PÁGINA 3 EXCLUSIVA -->
                <div style="page-break-before: always; page-break-inside: avoid; break-inside: avoid;">
                    <p style="text-align: justify; line-height: 1.4; margin: 0 0 4px 0; font-weight: bold; font-size: 11pt;">
                        VI – REGISTRO FOTOGRÁFICO DAS CONSTATAÇÕES
                    </p>
                    <p style="text-align: justify; line-height: 1.3; margin: 0 0 16px 0; font-size: 9.5pt;">
                        Abaixo constam os registros fotográficos das evidências materiais preliminarmente constatadas pelos peritos:
                    </p>
                    <table style="width: 100%; border-collapse: collapse; page-break-inside: avoid; break-inside: avoid;" border="0">
                        <tbody>
                            <tr style="page-break-inside: avoid; break-inside: avoid;">
                                <td style="width: 48%; padding: 2px 2px 14px 2px; vertical-align: top; text-align: center;">
                                    <div style="border: 1.5px solid #000; background-color: #fafafa; padding: 4px;">
                                        <div style="font-weight: bold; margin-bottom: 3px; font-size: 8.5pt; color: #000; text-transform: uppercase;">FOTO 01 – VISÃO GERAL LATERAL DO VEÍCULO</div>
                                        @if(!empty($dadosArray['foto1']))
                                            <img src="{{ $dadosArray['foto1'] }}" style="width: 100%; max-height: 290px; object-fit: contain; display: block; border: 1px solid #ccc; margin: 0 auto;">
                                        @else
                                            <div style="height: 250px; width: 100%; border: 1px dashed #bbb; background: #fff; line-height: 250px; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                        @endif
                                        <div style="font-size: 7.5pt; margin-top: 3px; color: #333; line-height: 1.1; text-align: center;">Visão geral do veículo examinado nas dependências desta Delegacia de Polícia.</div>
                                    </div>
                                </td>
                                <td style="width: 4%;"></td>
                                <td style="width: 48%; padding: 2px 2px 14px 2px; vertical-align: top; text-align: center;">
                                    <div style="border: 1.5px solid #000; background-color: #fafafa; padding: 4px;">
                                        <div style="font-weight: bold; margin-bottom: 3px; font-size: 8.5pt; color: #000; text-transform: uppercase;">FOTO 02 – DETALHE DA PLACA</div>
                                        @if(!empty($dadosArray['foto2']))
                                            <img src="{{ $dadosArray['foto2'] }}" style="width: 100%; max-height: 290px; object-fit: contain; display: block; border: 1px solid #ccc; margin: 0 auto;">
                                        @else
                                            <div style="height: 250px; width: 100%; border: 1px dashed #bbb; background: #fff; line-height: 250px; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                        @endif
                                        <div style="font-size: 7.5pt; margin-top: 3px; color: #333; line-height: 1.1; text-align: center;">Detalhe da placa ostentada no veículo com desconformidades aparentes.</div>
                                    </div>
                                </td>
                            </tr>
                            <tr style="page-break-inside: avoid; break-inside: avoid;">
                                <td style="width: 48%; padding: 2px; vertical-align: top; text-align: center;">
                                    <div style="border: 1.5px solid #000; background-color: #fafafa; padding: 4px;">
                                        <div style="font-weight: bold; margin-bottom: 3px; font-size: 8.5pt; color: #000; text-transform: uppercase;">FOTO 03 – COLUNA DE DIREÇÃO (LOCAL DO CHASSI)</div>
                                        @if(!empty($dadosArray['foto3']))
                                            <img src="{{ $dadosArray['foto3'] }}" style="width: 100%; max-height: 290px; object-fit: contain; display: block; border: 1px solid #ccc; margin: 0 auto;">
                                        @else
                                            <div style="height: 250px; width: 100%; border: 1px dashed #bbb; background: #fff; line-height: 250px; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                        @endif
                                        <div style="font-size: 7.5pt; margin-top: 3px; color: #333; line-height: 1.1; text-align: center;">Tubo da coluna de direção exibindo danos à pintura e marcas de fricção/abrasão mecânica.</div>
                                    </div>
                                </td>
                                <td style="width: 4%;"></td>
                                <td style="width: 48%; padding: 2px; vertical-align: top; text-align: center;">
                                    <div style="border: 1.5px solid #000; background-color: #fafafa; padding: 4px;">
                                        <div style="font-weight: bold; margin-bottom: 3px; font-size: 8.5pt; color: #000; text-transform: uppercase;">FOTO 04 – MACRO DA NUMERAÇÃO DO CHASSI/MOTOR</div>
                                        @if(!empty($dadosArray['foto4']))
                                            <img src="{{ $dadosArray['foto4'] }}" style="width: 100%; max-height: 290px; object-fit: contain; display: block; border: 1px solid #ccc; margin: 0 auto;">
                                        @else
                                            <div style="height: 250px; width: 100%; border: 1px dashed #bbb; background: #fff; line-height: 250px; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                        @endif
                                        <div style="font-size: 7.5pt; margin-top: 3px; color: #333; line-height: 1.1; text-align: center;">Numeração gravada sobre superfície alterada com sinais claros de adulteração.</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
