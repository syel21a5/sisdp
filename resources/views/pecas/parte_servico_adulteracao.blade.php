<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Parte de Serviço - Adulteração Veicular - Editor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/formularios.css') }}" rel="stylesheet">
</head>
<body class="body-declaracao">
    <div class="editor-wrapper">
        <div class="editor-header">
            <h1 class="editor-title">
                <i class="fas fa-clipboard-list"></i>
                Editor: PARTE DE SERVIÇO - ADULTERAÇÃO VEICULAR
            </h1>
        </div>

        <!-- CABEÇALHO DO DOCUMENTO -->
        <div class="document-container">
            <div class="document-header">
                <div class="header-content">
                    <img src="{{ asset('images/b_PE.jpg') }}" alt="Brasão de Pernambuco">
                    <div class="header-text">
                        <div class="orgao-principal">POLÍCIA CIVIL DE PERNAMBUCO - PCPE</div>
                        <div class="orgao-secundario">Diretoria Integrada do Interior - 2 – DINTER - 2</div>
                        <div class="orgao-secundario">Gerência de Controle Operacional do Interior - 2 – GCOI - 2</div>
                        <div class="orgao-secundario">20ª Delegacia Seccional de Polícia – Afogados da Ingazeira – 20ª DESEC</div>
                        <div class="delegacia-info">
                            {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : 'DELEGACIA DE POLÍCIA DA 167ª CIRCUNSCRIÇÃO' }} –
                            {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'AFOGADOS DA INGAZEIRA' }}/PE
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
                                PARTE DE SERVIÇO
                            </div>
                            <div style="font-family: Arial, sans-serif; font-size: 10pt; font-weight: bold; letter-spacing: 1px; color: #222; text-transform: uppercase; margin-top: 3px;">
                                INSPEÇÃO TÉCNICA E RELATÓRIO DE ADULTERAÇÃO VEICULAR
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- QUADRO DE REFERÊNCIA OFICIAL (MOLDURA SÓLIDA) -->
                <table style="width: 100%; border: 1.5px solid #000; border-collapse: collapse; margin-bottom: 1.2em; background-color: #fafafa; font-size: 9.5pt; line-height: 1.45;">
                    <tbody>
                        <tr>
                            <td style="padding: 4px 10px; border-bottom: 1px solid #dcdcdc; width: 55%;">
                                <strong>PROCEDIMENTO:</strong> {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'INQUÉRITO POLICIAL Nº 0000.0000.000000-00' }}
                            </td>
                            <td style="padding: 4px 10px; border-bottom: 1px solid #dcdcdc; border-left: 1px solid #dcdcdc; width: 45%;">
                                <strong>BOLETIM DE OCORRÊNCIA:</strong> {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : 'NÃO INFORMADO' }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding: 4px 10px; border-bottom: 1px solid #dcdcdc;">
                                <strong>DE:</strong> EQUIPE DE INVESTIGAÇÃO DA {{ !empty($dadosArray['delegacia']) ? mb_strtoupper($dadosArray['delegacia']) : 'DELEGACIA DE POLÍCIA DA 167ª CIRCUNSCRIÇÃO' }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding: 4px 10px; border-bottom: 1px solid #dcdcdc;">
                                <strong>A(O):</strong> {{ !empty($dadosArray['delegado']) ? mb_strtoupper($dadosArray['delegado']) : 'DELEGADO(A) DE POLÍCIA' }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding: 4px 10px;">
                                <strong>ASSUNTO:</strong> Relatório de Inspeção e Constatação de Adulteração Veicular com Instrução Fotográfica
                            </td>
                        </tr>
                    </tbody>
                </table>

                <p style="text-align: justify; line-height: 1.6; margin: 0.8em 0 0.4em 0; padding: 0; font-weight: bold;">
                    Senhor(a) Delegado(a),
                </p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; text-indent: 1.5cm;">
                    Levamos ao conhecimento de Vossa Excelência, para os devidos fins de instrução dos autos do Inquérito Policial epigrafado, que, em fiel cumprimento à determinação e Ordem de Serviço subscrita por V.Sª., a Equipe de Investigação desta Unidade Policial procedeu à rigorosa inspeção visual, análise técnica preliminar dos sinais identificadores e registro fotográfico minucioso do veículo apreendido e apresentado pela Polícia Militar de Pernambuco no bojo do Auto de Apresentação e Apreensão alusivo ao BO nº {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : 'NÃO INFORMADO' }}, encontrado na posse do imputado <strong>{{ !empty($dadosArray['lista_autores']) ? mb_strtoupper(implode(', ', array_column($dadosArray['lista_autores'], 'nome'))) : (!empty($dadosArray['autores']) ? mb_strtoupper(implode(', ', array_column($dadosArray['autores'], 'nome'))) : 'NÃO INFORMADO') }}</strong>.
                </p>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO I -->
                <p style="text-align: justify; line-height: 1.4; margin: 16px 0 8px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                    I – DA QUALIFICAÇÃO DO VEÍCULO E ADULTERAÇÕES CONSTATADAS
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; text-indent: 1.5cm;">
                    Trata-se de: <strong>{{ !empty($dadosArray['alienacao_bem']) ? $dadosArray['alienacao_bem'] : (!empty($dadosArray['veiculo_descricao']) ? $dadosArray['veiculo_descricao'] : 'Veículo automotor apreendido') }}</strong>
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.4em 0 0.2em 0; padding: 0;">
                    Na inspeção técnica realizada no pátio desta Delegacia de Polícia, restaram identificadas as seguintes desconformidades materiais:
                </p>
                <div style="margin: 8px 0 12px 0;">
                    <div style="background: #fdfdfd; border: 1px solid #e2e2e2; border-left: 3px solid #000; padding: 8px 12px; margin-bottom: 8px;">
                        <div style="font-weight: bold; margin-bottom: 2px; color: #000;">1. Placa de Identificação Veicular:</div>
                        <div style="text-align: justify; line-height: 1.5; color: #111;">{{ !empty($dadosArray['constatacao_placa']) ? $dadosArray['constatacao_placa'] : 'Constatou-se placa artesanal e/ou em desacordo com os padrões regulamentares do CONTRAN/SENATRAN, desprovida de lacre e película oficial de segurança, com indícios manifestos de adulteração ou clonagem.' }}</div>
                    </div>
                    <div style="background: #fdfdfd; border: 1px solid #e2e2e2; border-left: 3px solid #000; padding: 8px 12px; margin-bottom: 8px;">
                        <div style="font-weight: bold; margin-bottom: 2px; color: #000;">2. Numeração do Chassi (VIN) / Motor:</div>
                        <div style="text-align: justify; line-height: 1.5; color: #111;">{{ !empty($dadosArray['constatacao_chassi']) ? $dadosArray['constatacao_chassi'] : 'No tubo da coluna de direção / quadro do veículo, constatou-se intervenção mecânica violenta consistente em desbaste, lixamento e raspagem da superfície metálica original, com supressão total da numeração de chassi original.' }}</div>
                    </div>
                </div>

                <!-- SEÇÃO II - REGISTRO FOTOGRÁFICO (PÁGINA DEDICADA) -->
                <div style="page-break-before: always; page-break-inside: avoid; break-inside: avoid; margin-top: 5px;">
                    <p style="text-align: justify; line-height: 1.4; margin: 0 0 6px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                        II – RELATÓRIO DE INSTRUÇÃO FOTOGRÁFICA DAS EVIDÊNCIAS
                    </p>
                    <p style="text-align: justify; line-height: 1.3; margin: 0 0 8px 0; font-size: 9.5pt;">
                        Abaixo constam os registros fotográficos das evidências materiais preliminarmente constatadas pelos policiais investigadores:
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

                <!-- SEÇÃO III - CONCLUSÃO E ENCAMINHAMENTO (PÁGINA FINAL) -->
                <div style="page-break-before: always; page-break-inside: avoid; break-inside: avoid; margin-top: 20px;">
                    <p style="text-align: justify; line-height: 1.4; margin: 0 0 8px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                        III – CONCLUSÃO E ENCAMINHAMENTO
                    </p>
                    <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; text-indent: 1.5cm;">
                        Sendo esses os fatos e constatações técnicas apuradas pela equipe, finalizamos a presente Parte de Serviço e submetemos este relatório formal e respectivo anexo fotográfico à apreciação de V.Sª., para que seja formalmente acostado aos autos do Inquérito Policial nº {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'NÃO INFORMADO' }} e sirva de subsídio à subsequente requisição de exame pericial definitivo junto ao Instituto de Criminalística (IC/SDS-PE).
                    </p>
                </div>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- DATA -->
                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    {{ !empty($dadosArray['cidade']) ? mb_strtoupper($dadosArray['cidade']) : 'AFOGADOS DA INGAZEIRA' }} – PE, {{ !empty($dadosArray['data_comp']) ? mb_strtolower($dadosArray['data_comp']) : (!empty($dadosArray['data_ext']) && strpos($dadosArray['data_ext'], 'dias do mês') === false ? $dadosArray['data_ext'] : '30 de março de 2026') }}.
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- ASSINATURAS (Equipe / Policiais Investigadores lado a lado) -->
                <div style="margin-top: 40px; page-break-inside: avoid; break-inside: avoid;">
                    <table style="width: 100%; border: none; border-collapse: collapse;">
                        <tr>
                            <td style="width: 45%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 5px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 10.5pt; color: #000;">{{ !empty($dadosArray['policial_1']) ? mb_strtoupper($dadosArray['policial_1']) : (!empty($dadosArray['perito1_nome']) ? mb_strtoupper($dadosArray['perito1_nome']) : 'PAULO LEITE MAYCHROVICZ') }}</strong><br>
                                    <span style="font-size: 9.5pt; color: #333;">Equipe de Investigação</span>
                                </div>
                            </td>
                            <td style="width: 10%;"></td>
                            <td style="width: 45%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 5px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 10.5pt; color: #000;">{{ !empty($dadosArray['policial_2']) ? mb_strtoupper($dadosArray['policial_2']) : (!empty($dadosArray['perito2_nome']) ? mb_strtoupper($dadosArray['perito2_nome']) : 'INARIO RAFAEL BARBOSA OLIVEIRA') }}</strong><br>
                                    <span style="font-size: 9.5pt; color: #333;">Equipe de Investigação</span>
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
        window.rotaGeracaoPdf = "{{ route('parte.servico.adulteracao.pdf') }}";
    </script>

    <!-- JavaScript principal -->
    <script src="{{ asset('js/pages/pecas/ParteServicoAdulteracao.js') }}?v={{ time() }}"></script>
</body>
</html>
