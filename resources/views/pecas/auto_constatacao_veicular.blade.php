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

                <!-- TÍTULO PRINCIPAL EM DESTAQUE OFICIAL -->
                <table style="width: 100%; border-collapse: collapse; margin: 10px 0 16px 0; border: 1.5px solid #000; background-color: #f2f2f2;">
                    <tr>
                        <td style="padding: 8px 12px; text-align: center;">
                            <div style="font-family: 'Arial Black', Arial, sans-serif; font-size: 14pt; font-weight: 900; letter-spacing: 1.5px; color: #000; text-transform: uppercase; line-height: 1.25;">
                                AUTO DE CONSTATAÇÃO PRELIMINAR
                            </div>
                            <div style="font-family: Arial, sans-serif; font-size: 10.5pt; font-weight: bold; letter-spacing: 1px; color: #222; text-transform: uppercase; margin-top: 3px;">
                                PERÍCIA AD HOC DE IDENTIFICAÇÃO VEICULAR
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- QUADRO DE INFORMAÇÕES DO PROCEDIMENTO (DESIGN MODERNO & OFICIAL) -->
                <table style="width: 100%; border: 1.5px solid #000; border-collapse: collapse; margin-bottom: 15px; background-color: #fafafa; font-size: 9.5pt; line-height: 1.45;">
                    <tbody>
                        <tr>
                            <td style="padding: 4px 10px; border-bottom: 1px solid #dcdcdc; width: 55%;">
                                <strong>PROCEDIMENTO:</strong> {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'INQUÉRITO POLICIAL Nº 0000.0000.000000-00' }}
                            </td>
                            <td style="padding: 4px 10px; border-bottom: 1px solid #dcdcdc; border-left: 1px solid #dcdcdc; width: 45%;">
                                <strong>BOLETIM DE OCORRÊNCIA:</strong> {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : '24E0257001416' }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding: 4px 10px; border-bottom: 1px solid #dcdcdc;">
                                <strong>AUTORIDADE POLICIAL:</strong> {{ !empty($dadosArray['delegado']) ? $dadosArray['delegado'] : 'LEANDRO MIRANDA MAI' }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding: 4px 10px; border-bottom: 1px solid #dcdcdc;">
                                <table style="width: 100%; border: none; font-size: 9.5pt;" border="0">
                                    <tr>
                                        <td style="width: 32%; border: none; padding: 0; font-weight: bold; white-space: nowrap;">
                                            PERITOS NOMEADOS (AD HOC):
                                        </td>
                                        <td style="width: 34%; border: none; padding: 0;">
                                            1. {{ !empty($dadosArray['perito1_nome']) ? mb_strtoupper($dadosArray['perito1_nome']) : (!empty($dadosArray['policial_1']) ? mb_strtoupper($dadosArray['policial_1']) : 'PAULO LEITE MAYCHROVICZ') }}
                                        </td>
                                        <td style="width: 34%; border: none; padding: 0;">
                                            2. {{ !empty($dadosArray['perito2_nome']) ? mb_strtoupper($dadosArray['perito2_nome']) : (!empty($dadosArray['policial_2']) ? mb_strtoupper($dadosArray['policial_2']) : 'INARIO RAFAEL BARBOSA OLIVEIRA') }}
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding: 4px 10px;">
                                <strong>INVESTIGADO / POSSUIDOR:</strong> {{ !empty($dadosArray['investigado']) ? mb_strtoupper($dadosArray['investigado']) : 'VICENTE FRANCISCO DE ALMEIDA' }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- SEÇÃO I -->
                <p style="text-align: justify; line-height: 1.4; margin: 16px 0 8px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                    I – DA NOMEAÇÃO E COMPROMISSO DOS PERITOS AD HOC
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.4em 0; padding: 0; text-indent: 1.5cm;">
                    Aos {{ !empty($dadosArray['data_extenso']) ? $dadosArray['data_extenso'] : 'Vinte e Dois dias do mês de Abril do ano de 2026 (22/04/2026)' }}, nesta cidade de {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'AFOGADOS DA INGAZEIRA' }}, Estado de Pernambuco, no Cartório da 167ª CIRCUNSCRIÇÃO, onde se encontrava presente a Autoridade Policial subscritora, {{ !empty($dadosArray['delegado']) ? $dadosArray['delegado'] : 'LEANDRO MIRANDA MAI' }}, Delegado(a) de Polícia, comigo Escrivão de Polícia ao final assinado, foram nomeados na forma do art. 159, §§ 1º e 2º, c/c art. 6º, VII, do Código de Processo Penal, os Policiais Civis {{ !empty($dadosArray['perito1_nome']) ? mb_strtoupper($dadosArray['perito1_nome']) : (!empty($dadosArray['policial_1']) ? mb_strtoupper($dadosArray['policial_1']) : 'PAULO LEITE MAYCHROVICZ') }} e {{ !empty($dadosArray['perito2_nome']) ? mb_strtoupper($dadosArray['perito2_nome']) : (!empty($dadosArray['policial_2']) ? mb_strtoupper($dadosArray['policial_2']) : 'INARIO RAFAEL BARBOSA OLIVEIRA') }}, pessoas idôneas e portadoras de diploma de curso superior, aos quais a Autoridade deferiu o compromisso legal de bem e fielmente desempenharem as funções de PERITOS AD HOC, examinando o veículo automotor apreendido e respondendo aos quesitos formulados, relatando com exatidão o que encontrarem e observarem, do que foi lavrado o respectivo termo.
                </p>

                <!-- SEÇÃO II -->
                <p style="text-align: justify; line-height: 1.4; margin: 18px 0 8px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                    II – DA DESCRIÇÃO DO OBJETO EXAMINADO
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.4em 0; padding: 0; text-indent: 1.5cm;">
                    Os Peritos <em>ad hoc</em> designados procederam ao exame físico, visual e técnico preliminar no veículo apreendido constante do Auto de Apresentação e Apreensão alusivo ao BO nº {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : '24E0257001416' }}, tratando-se de: <strong>{{ !empty($dadosArray['alienacao_bem']) ? str_replace('NÃO INFORMADO, ', '', $dadosArray['alienacao_bem']) : (!empty($dadosArray['veiculo_descricao']) ? str_replace('NÃO INFORMADO, ', '', $dadosArray['veiculo_descricao']) : 'Motocicleta G6 PLAYER, cor preta, ostentando placa oficial DCI-5196, com numeração de chassi suprimida por desbaste/raspagem mecânica.') }}</strong>
                </p>

                <!-- SEÇÃO III -->
                <p style="text-align: justify; line-height: 1.4; margin: 18px 0 8px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                    III – DA CONSTATAÇÃO TÉCNICO-PERICIAL PRELIMINAR
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.4em 0; padding: 0; text-indent: 1.5cm;">
                    Realizados os exames externos e a análise minuciosa dos sinais de identificação veicular, constataram os Peritos o seguinte:
                </p>
                <div style="margin: 8px 0 12px 0;">
                    <div style="background: #fdfdfd; border: 1px solid #e2e2e2; border-left: 3px solid #000; padding: 8px 12px; margin-bottom: 8px;">
                        <div style="font-weight: bold; margin-bottom: 2px; color: #000;">1. Placa de Identificação Veicular:</div>
                        <div style="text-align: justify; line-height: 1.5; color: #111;">{{ !empty($dadosArray['constatacao_placa']) ? $dadosArray['constatacao_placa'] : 'O veículo ostentava a placa DCI-5196. Em consulta aos sistemas policiais, verificou-se necessidade de confronto com os demais elementos identificadores.' }}</div>
                    </div>
                    <div style="background: #fdfdfd; border: 1px solid #e2e2e2; border-left: 3px solid #000; padding: 8px 12px; margin-bottom: 8px;">
                        <div style="font-weight: bold; margin-bottom: 2px; color: #000;">2. Numeração do Chassi (VIN) / Motor:</div>
                        <div style="text-align: justify; line-height: 1.5; color: #111;">{{ !empty($dadosArray['constatacao_chassi']) ? $dadosArray['constatacao_chassi'] : 'No tubo da coluna de direção / quadro do veículo, constatou-se intervenção mecânica violenta consistente em desbaste, lixamento e raspagem da superfície metálica original, com supressão total da numeração de chassi original.' }}</div>
                    </div>
                </div>

                <!-- SEÇÃO IV -->
                <p style="text-align: justify; line-height: 1.4; margin: 18px 0 8px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                    IV – RESPOSTA AOS QUESITOS DA AUTORIDADE POLICIAL
                </p>
                <div style="margin: 8px 0 12px 0;">
                    <div style="background: #fcfcfc; border: 1px solid #dcdcdc; border-left: 4px solid #000; padding: 12px 16px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                        <div style="font-weight: bold; margin-bottom: 6px; font-size: 11.5pt; color: #000; line-height: 1.4;">
                            1º QUESITO: O veículo examinado apresenta sinais de adulteração, remarcação ou supressão em seus elementos identificadores?
                        </div>
                        <div style="text-align: justify; line-height: 1.6; font-size: 11pt; color: #000;">
                            <strong style="text-transform: uppercase; letter-spacing: 0.3px; color: #000;">RESPOSTA:</strong> {{ !empty($dadosArray['resposta_quesito1']) ? $dadosArray['resposta_quesito1'] : 'SIM. Foram constatados sinais claros de adulteração e intervenção mecânica nos seus sinais identificadores.' }}
                        </div>
                    </div>
                    <div style="background: #fcfcfc; border: 1px solid #dcdcdc; border-left: 4px solid #000; padding: 12px 16px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                        <div style="font-weight: bold; margin-bottom: 6px; font-size: 11.5pt; color: #000; line-height: 1.4;">
                            2º QUESITO: A placa de identificação ostentada confere com os padrões oficiais e corresponde aos dados cadastrais de fábrica do veículo examinado?
                        </div>
                        <div style="text-align: justify; line-height: 1.6; font-size: 11pt; color: #000;">
                            <strong style="text-transform: uppercase; letter-spacing: 0.3px; color: #000;">RESPOSTA:</strong> {{ !empty($dadosArray['resposta_quesito2']) ? $dadosArray['resposta_quesito2'] : 'NÃO. Constatam-se desconformidades entre a placa ostentada e os elementos identificadores do bem.' }}
                        </div>
                    </div>
                    <div style="background: #fcfcfc; border: 1px solid #dcdcdc; border-left: 4px solid #000; padding: 12px 16px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                        <div style="font-weight: bold; margin-bottom: 6px; font-size: 11.5pt; color: #000; line-height: 1.4;">
                            3º QUESITO: Há necessidade de perícia técnica oficial metalográfica?
                        </div>
                        <div style="text-align: justify; line-height: 1.6; font-size: 11pt; color: #000;">
                            <strong style="text-transform: uppercase; letter-spacing: 0.3px; color: #000;">RESPOSTA:</strong> {{ !empty($dadosArray['resposta_quesito3']) ? $dadosArray['resposta_quesito3'] : 'SIM. Indispensável a realização de perícia técnica definitiva metalográfica pelo Instituto de Criminalística (IC/SDS-PE), com aplicação de reagentes químicos, para revelação dos caracteres originais de fábrica.' }}
                        </div>
                    </div>
                </div>

                <!-- SEÇÃO V - REGISTRO FOTOGRÁFICO DAS CONSTATAÇÕES -->
                <div style="page-break-before: always; page-break-inside: avoid; break-inside: avoid; margin-top: 5px;">
                    <p style="text-align: justify; line-height: 1.4; margin: 0 0 6px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                        V – REGISTRO FOTOGRÁFICO DAS CONSTATAÇÕES
                    </p>
                    <p style="text-align: justify; line-height: 1.3; margin: 0 0 8px 0; font-size: 9.5pt;">
                        Abaixo constam os registros fotográficos das evidências materiais preliminarmente constatadas pelos peritos:
                    </p>
                    <table style="width: 100%; border-collapse: collapse; page-break-inside: avoid; break-inside: avoid;" border="0">
                        <tbody>
                            <tr style="page-break-inside: avoid; break-inside: avoid;">
                                <td style="width: 48%; padding: 2px 2px 18px 2px; vertical-align: top; text-align: center;">
                                    <div style="border: 1.5px solid #000; background-color: #fafafa; padding: 5px;">
                                        <div style="font-weight: bold; margin-bottom: 4px; font-size: 8.5pt; color: #000; text-transform: uppercase;">FOTO 01 – VISÃO GERAL LATERAL DO VEÍCULO</div>
                                        @if(!empty($dadosArray['foto1']))
                                            <img src="{{ $dadosArray['foto1'] }}" style="width: 100%; max-height: 305px; object-fit: contain; display: block; border: 1px solid #ccc; margin: 0 auto;">
                                        @else
                                            <div style="height: 280px; width: 100%; border: 1px dashed #bbb; background: #fff; line-height: 280px; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                        @endif
                                        <div style="font-size: 7.5pt; margin-top: 4px; color: #333; line-height: 1.1; text-align: center;">Visão geral do veículo examinado nas dependências desta Delegacia de Polícia.</div>
                                    </div>
                                </td>
                                <td style="width: 4%;"></td>
                                <td style="width: 48%; padding: 2px 2px 18px 2px; vertical-align: top; text-align: center;">
                                    <div style="border: 1.5px solid #000; background-color: #fafafa; padding: 5px;">
                                        <div style="font-weight: bold; margin-bottom: 4px; font-size: 8.5pt; color: #000; text-transform: uppercase;">FOTO 02 – DETALHE DA PLACA</div>
                                        @if(!empty($dadosArray['foto2']))
                                            <img src="{{ $dadosArray['foto2'] }}" style="width: 100%; max-height: 305px; object-fit: contain; display: block; border: 1px solid #ccc; margin: 0 auto;">
                                        @else
                                            <div style="height: 280px; width: 100%; border: 1px dashed #bbb; background: #fff; line-height: 280px; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                        @endif
                                        <div style="font-size: 7.5pt; margin-top: 4px; color: #333; line-height: 1.1; text-align: center;">Detalhe da placa ostentada no veículo com desconformidades aparentes.</div>
                                    </div>
                                </td>
                            </tr>
                            <tr style="page-break-inside: avoid; break-inside: avoid;">
                                <td style="width: 48%; padding: 2px; vertical-align: top; text-align: center;">
                                    <div style="border: 1.5px solid #000; background-color: #fafafa; padding: 5px;">
                                        <div style="font-weight: bold; margin-bottom: 4px; font-size: 8.5pt; color: #000; text-transform: uppercase;">FOTO 03 – COLUNA DE DIREÇÃO (LOCAL DO CHASSI)</div>
                                        @if(!empty($dadosArray['foto3']))
                                            <img src="{{ $dadosArray['foto3'] }}" style="width: 100%; max-height: 305px; object-fit: contain; display: block; border: 1px solid #ccc; margin: 0 auto;">
                                        @else
                                            <div style="height: 280px; width: 100%; border: 1px dashed #bbb; background: #fff; line-height: 280px; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                        @endif
                                        <div style="font-size: 7.5pt; margin-top: 4px; color: #333; line-height: 1.1; text-align: center;">Tubo da coluna de direção exibindo danos à pintura e marcas de fricção/abrasão mecânica.</div>
                                    </div>
                                </td>
                                <td style="width: 4%;"></td>
                                <td style="width: 48%; padding: 2px; vertical-align: top; text-align: center;">
                                    <div style="border: 1.5px solid #000; background-color: #fafafa; padding: 5px;">
                                        <div style="font-weight: bold; margin-bottom: 4px; font-size: 8.5pt; color: #000; text-transform: uppercase;">FOTO 04 – MACRO DA NUMERAÇÃO DO CHASSI/MOTOR</div>
                                        @if(!empty($dadosArray['foto4']))
                                            <img src="{{ $dadosArray['foto4'] }}" style="width: 100%; max-height: 305px; object-fit: contain; display: block; border: 1px solid #ccc; margin: 0 auto;">
                                        @else
                                            <div style="height: 280px; width: 100%; border: 1px dashed #bbb; background: #fff; line-height: 280px; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                        @endif
                                        <div style="font-size: 7.5pt; margin-top: 4px; color: #333; line-height: 1.1; text-align: center;">Numeração gravada sobre superfície alterada com sinais claros de adulteração.</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO VI - CONCLUSÃO E ENCERRAMENTO (PÁGINA 4) -->
                <div style="page-break-before: always; page-break-inside: avoid; break-inside: avoid; margin-top: 20px;">
                    <p style="text-align: justify; line-height: 1.4; margin: 0 0 8px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                        VI – CONCLUSÃO E ENCERRAMENTO
                    </p>
                    <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                        Nada mais havendo a relatar, os Peritos <em>ad hoc</em> deram por concluídos os trabalhos, encerrando o presente Auto de Constatação Preliminar, o qual, lido e achado conforme, vai devidamente assinado pela Autoridade Policial, pelos Peritos <em>ad hoc</em> nomeados e pelo Escrivão de Polícia que o digitou, para que surta seus legais e jurídicos efeitos nos autos do Inquérito Policial nº {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'INQUÉRITO POLICIAL Nº 0000.0000.000000-00' }}.
                    </p>
                </div>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>
                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    {{ !empty($dadosArray['cidade']) ? mb_strtoupper($dadosArray['cidade']) : 'AFOGADOS DA INGAZEIRA' }} – PE, {{ !empty($dadosArray['data_comp']) ? mb_strtolower($dadosArray['data_comp']) : (!empty($dadosArray['data_ext']) && strpos($dadosArray['data_ext'], 'dias do mês') === false ? $dadosArray['data_ext'] : '30 de março de 2026') }}.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- ASSINATURAS (NO FINAL DO DOCUMENTO) -->
                <div style="margin-top: 40px; page-break-inside: avoid; break-inside: avoid;">
                    <table style="width: 100%; border: none; border-collapse: collapse;">
                        <tr>
                            <td style="width: 45%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 5px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 10.5pt; color: #000;">{{ !empty($dadosArray['delegado']) ? mb_strtoupper($dadosArray['delegado']) : 'LEANDRO MIRANDA MAI' }}</strong><br>
                                    <span style="font-size: 9.5pt; color: #333;">Delegado(a) de Polícia Civil</span>
                                </div>
                            </td>
                            <td style="width: 10%;"></td>
                            <td style="width: 45%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 5px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 10.5pt; color: #000;">{{ !empty($dadosArray['escrivao']) ? mb_strtoupper($dadosArray['escrivao']) : 'VANDELEYS DA SILVA LIMA' }}</strong><br>
                                    <span style="font-size: 9.5pt; color: #333;">Escrivão(ã) de Polícia</span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" style="height: 40px;"></td>
                        </tr>
                        <tr>
                            <td style="width: 45%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 5px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 10.5pt; color: #000;">{{ !empty($dadosArray['perito1_nome']) ? mb_strtoupper($dadosArray['perito1_nome']) : (!empty($dadosArray['policial_1']) ? mb_strtoupper($dadosArray['policial_1']) : 'PAULO LEITE MAYCHROVICZ') }}</strong><br>
                                    <span style="font-size: 9.5pt; color: #333;">Perito <em>ad hoc</em></span>
                                </div>
                            </td>
                            <td style="width: 10%;"></td>
                            <td style="width: 45%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 5px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 10.5pt; color: #000;">{{ !empty($dadosArray['perito2_nome']) ? mb_strtoupper($dadosArray['perito2_nome']) : (!empty($dadosArray['policial_2']) ? mb_strtoupper($dadosArray['policial_2']) : 'INARIO RAFAEL BARBOSA OLIVEIRA') }}</strong><br>
                                    <span style="font-size: 9.5pt; color: #333;">Perito <em>ad hoc</em></span>
                                </div>
                            </td>
                        </tr>
                    </table>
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
        window.rotaGeracaoPdf = "{{ route('auto.constatacao.veicular.pdf') }}";
    </script>

    <!-- JavaScript principal -->
    <script src="{{ asset('js/pages/pecas/AutoConstatacaoVeicular.js') }}?v={{ time() }}"></script>
</body>
</html>
