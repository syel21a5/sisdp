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
                <!-- TÍTULO -->
                <p style="text-align: center; line-height: 1.4; margin: 0.2em 0 0.8em 0; padding: 0; font-weight: bold; font-size: 13pt; text-transform: uppercase;">
                    PARTE DE SERVIÇO Nº {{ !empty($dadosArray['boe']) ? preg_replace('/\D/', '', $dadosArray['boe']) : date('Ymd') }}
                </p>

                <!-- QUADRO DE REFERÊNCIA OFICIAL (MOLDURA SÓLIDA) -->
                <table style="width: 100%; border: 1.5px solid #000; border-collapse: collapse; margin-bottom: 1.2em; background-color: #fafafa;">
                    <tbody>
                        <tr>
                            <td style="padding: 10px 14px; font-size: 11pt; line-height: 1.6; border: none;">
                                <div style="margin-bottom: 4px;"><strong>PROCEDIMENTO:</strong> INQUÉRITO POLICIAL Nº {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'NÃO INFORMADO' }}</div>
                                <div style="margin-bottom: 4px;"><strong>BOLETIM DE OCORRÊNCIA:</strong> {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : 'NÃO INFORMADO' }} (Flagrante Delito / Complementa BO nº {{ !empty($dadosArray['boe_pm']) ? $dadosArray['boe_pm'] : 'NÃO INFORMADO' }})</div>
                                <div style="margin-bottom: 4px;"><strong>DE:</strong> EQUIPE DE INVESTIGAÇÃO DA {{ !empty($dadosArray['delegacia']) ? mb_strtoupper($dadosArray['delegacia']) : 'DELEGACIA DE POLÍCIA DA 167ª CIRCUNSCRIÇÃO' }}</div>
                                <div style="margin-bottom: 4px;"><strong>A(O):</strong> Bel. {{ !empty($dadosArray['delegado']) ? mb_strtoupper($dadosArray['delegado']) : 'NÃO INFORMADO' }} – Delegado(a) de Polícia Titular</div>
                                <div><strong>ASSUNTO:</strong> Cumprimento de Ordem de Serviço / Relatório Circunstanciado de Inspeção e Constatação de Adulteração Veicular com Instrução Fotográfica</div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <p style="text-align: justify; line-height: 1.6; margin: 0.8em 0 0.4em 0; padding: 0; font-weight: bold;">
                    Senhor(a) Delegado(a),
                </p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Levamos ao conhecimento de Vossa Excelência, para os devidos fins de instrução dos autos do Inquérito Policial epigrafado, que, em fiel cumprimento à determinação e Ordem de Serviço subscrita por V.Sª., a Equipe de Investigação desta Unidade Policial procedeu à rigorosa inspeção visual, análise técnica preliminar dos sinais identificadores e registro fotográfico minucioso do veículo apreendido e apresentado pela Polícia Militar de Pernambuco no bojo do Auto de Apresentação e Apreensão alusivo ao BO nº {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : 'NÃO INFORMADO' }}, encontrado na posse do imputado <strong>{{ !empty($dadosArray['lista_autores']) ? mb_strtoupper(implode(', ', array_column($dadosArray['lista_autores'], 'nome'))) : (!empty($dadosArray['autores']) ? mb_strtoupper(implode(', ', array_column($dadosArray['autores'], 'nome'))) : 'NÃO INFORMADO') }}</strong>.
                </p>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO I -->
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    I – DA QUALIFICAÇÃO DO VEÍCULO E ADULTERAÇÕES CONSTATADAS
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Trata-se de: <strong>{{ !empty($dadosArray['alienacao_bem']) ? $dadosArray['alienacao_bem'] : (!empty($dadosArray['veiculo_descricao']) ? $dadosArray['veiculo_descricao'] : 'Veículo automotor apreendido') }}</strong>.
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.4em 0 0.2em 0; padding: 0;">
                    Na inspeção técnica realizada no pátio desta Delegacia de Polícia, restaram identificadas as seguintes desconformidades materiais:
                </p>
                <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.6;">
                    <li><strong>Placa de Identificação Veicular:</strong> {{ !empty($dadosArray['constatacao_placa']) ? $dadosArray['constatacao_placa'] : 'Constatou-se placa artesanal e/ou em desacordo com os padrões regulamentares do CONTRAN/SENATRAN, desprovida de lacre e película oficial de segurança, com indícios manifestos de adulteração ou clonagem.' }}</li>
                    <li><strong>Numeração do Chassi (VIN) / Motor:</strong> {{ !empty($dadosArray['constatacao_chassi']) ? $dadosArray['constatacao_chassi'] : 'No tubo da coluna de direção / quadro do veículo, constatou-se intervenção mecânica violenta consistente em desbaste, lixamento e raspagem da superfície metálica original, com supressão total da numeração de chassi original.' }}</li>
                </ul>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO II -->
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    II – RELATÓRIO DE INSTRUÇÃO FOTOGRÁFICA DAS EVIDÊNCIAS
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Seguem os registros fotográficos das evidências materiais preliminarmente constatadas pelos policiais investigadores:
                </p>
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 10px;" border="1">
                    <tbody>
                        <tr>
                            <td style="width: 50%; padding: 10px; vertical-align: top; text-align: center; border: 1px solid #000;">
                                <p style="font-weight: bold; margin: 0 0 5px 0; font-size: 10pt;">FOTO 01 – VISÃO GERAL LATERAL DO VEÍCULO</p>
                                @if(!empty($dadosArray['foto1']))
                                    <div style="margin: 8px 0;"><img src="{{ $dadosArray['foto1'] }}" style="max-width: 100%; max-height: 220px; border: 1px solid #ddd; object-fit: contain;"></div>
                                @else
                                    <div style="height: 140px; border: 1px dashed #bbb; background: #fdfdfd; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                @endif
                                <p style="font-size: 9pt; margin: 0; color: #333;">Visão geral do veículo examinado nas dependências desta Delegacia de Polícia.</p>
                            </td>
                            <td style="width: 50%; padding: 10px; vertical-align: top; text-align: center; border: 1px solid #000;">
                                <p style="font-weight: bold; margin: 0 0 5px 0; font-size: 10pt;">FOTO 02 – DETALHE DA PLACA</p>
                                @if(!empty($dadosArray['foto2']))
                                    <div style="margin: 8px 0;"><img src="{{ $dadosArray['foto2'] }}" style="max-width: 100%; max-height: 220px; border: 1px solid #ddd; object-fit: contain;"></div>
                                @else
                                    <div style="height: 140px; border: 1px dashed #bbb; background: #fdfdfd; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                @endif
                                <p style="font-size: 9pt; margin: 0; color: #333;">Detalhe da placa ostentada no veículo com desconformidades aparentes.</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%; padding: 10px; vertical-align: top; text-align: center; border: 1px solid #000;">
                                <p style="font-weight: bold; margin: 0 0 5px 0; font-size: 10pt;">FOTO 03 – COLUNA DE DIREÇÃO (LOCAL DO CHASSI)</p>
                                @if(!empty($dadosArray['foto3']))
                                    <div style="margin: 8px 0;"><img src="{{ $dadosArray['foto3'] }}" style="max-width: 100%; max-height: 220px; border: 1px solid #ddd; object-fit: contain;"></div>
                                @else
                                    <div style="height: 140px; border: 1px dashed #bbb; background: #fdfdfd; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                @endif
                                <p style="font-size: 9pt; margin: 0; color: #333;">Tubo da coluna de direção exibindo danos à pintura e marcas de fricção/abrasão mecânica.</p>
                            </td>
                            <td style="width: 50%; padding: 10px; vertical-align: top; text-align: center; border: 1px solid #000;">
                                <p style="font-weight: bold; margin: 0 0 5px 0; font-size: 10pt;">FOTO 04 – MACRO DA NUMERAÇÃO DO CHASSI/MOTOR</p>
                                @if(!empty($dadosArray['foto4']))
                                    <div style="margin: 8px 0;"><img src="{{ $dadosArray['foto4'] }}" style="max-width: 100%; max-height: 220px; border: 1px solid #ddd; object-fit: contain;"></div>
                                @else
                                    <div style="height: 140px; border: 1px dashed #bbb; background: #fdfdfd; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                @endif
                                <p style="font-size: 9pt; margin: 0; color: #333;">Numeração gravada sobre superfície alterada com sinais claros de adulteração.</p>
                            </td>
                        </tr>

                        <!-- Fotos Extras (Linha 3: Fotos 05 e 06 se houver alguma) -->
                        @if(!empty($dadosArray['foto5']) || !empty($dadosArray['foto6']))
                        <tr>
                            <td style="width: 50%; padding: 10px; vertical-align: top; text-align: center; border: 1px solid #000;">
                                <p style="font-weight: bold; margin: 0 0 5px 0; font-size: 10pt;">FOTO 05 – {{ !empty($dadosArray['legenda5']) ? mb_strtoupper($dadosArray['legenda5']) : 'DETALHE ESPECÍFICO' }}</p>
                                @if(!empty($dadosArray['foto5']))
                                    <div style="margin: 8px 0;"><img src="{{ $dadosArray['foto5'] }}" style="max-width: 100%; max-height: 220px; border: 1px solid #ddd; object-fit: contain;"></div>
                                @else
                                    <div style="height: 140px; border: 1px dashed #bbb; background: #fdfdfd; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                @endif
                                <p style="font-size: 9pt; margin: 0; color: #333;">Registro pericial complementar da evidência material observada.</p>
                            </td>
                            <td style="width: 50%; padding: 10px; vertical-align: top; text-align: center; border: 1px solid #000;">
                                <p style="font-weight: bold; margin: 0 0 5px 0; font-size: 10pt;">FOTO 06 – {{ !empty($dadosArray['legenda6']) ? mb_strtoupper($dadosArray['legenda6']) : 'DETALHE ESPECÍFICO' }}</p>
                                @if(!empty($dadosArray['foto6']))
                                    <div style="margin: 8px 0;"><img src="{{ $dadosArray['foto6'] }}" style="max-width: 100%; max-height: 220px; border: 1px solid #ddd; object-fit: contain;"></div>
                                @else
                                    <div style="height: 140px; border: 1px dashed #bbb; background: #fdfdfd; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                @endif
                                <p style="font-size: 9pt; margin: 0; color: #333;">Registro pericial complementar da evidência material observada.</p>
                            </td>
                        </tr>
                        @endif

                        <!-- Fotos Extras (Linha 4: Fotos 07 e 08 se houver alguma) -->
                        @if(!empty($dadosArray['foto7']) || !empty($dadosArray['foto8']))
                        <tr>
                            <td style="width: 50%; padding: 10px; vertical-align: top; text-align: center; border: 1px solid #000;">
                                <p style="font-weight: bold; margin: 0 0 5px 0; font-size: 10pt;">FOTO 07 – {{ !empty($dadosArray['legenda7']) ? mb_strtoupper($dadosArray['legenda7']) : 'DETALHE ESPECÍFICO' }}</p>
                                @if(!empty($dadosArray['foto7']))
                                    <div style="margin: 8px 0;"><img src="{{ $dadosArray['foto7'] }}" style="max-width: 100%; max-height: 220px; border: 1px solid #ddd; object-fit: contain;"></div>
                                @else
                                    <div style="height: 140px; border: 1px dashed #bbb; background: #fdfdfd; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                @endif
                                <p style="font-size: 9pt; margin: 0; color: #333;">Registro pericial complementar da evidência material observada.</p>
                            </td>
                            <td style="width: 50%; padding: 10px; vertical-align: top; text-align: center; border: 1px solid #000;">
                                <p style="font-weight: bold; margin: 0 0 5px 0; font-size: 10pt;">FOTO 08 – {{ !empty($dadosArray['legenda8']) ? mb_strtoupper($dadosArray['legenda8']) : 'DETALHE ESPECÍFICO' }}</p>
                                @if(!empty($dadosArray['foto8']))
                                    <div style="margin: 8px 0;"><img src="{{ $dadosArray['foto8'] }}" style="max-width: 100%; max-height: 220px; border: 1px solid #ddd; object-fit: contain;"></div>
                                @else
                                    <div style="height: 140px; border: 1px dashed #bbb; background: #fdfdfd; display: flex; align-items: center; justify-content: center; margin: 8px 0; color: #888; font-size: 9pt;">[Espaço reservado para registro fotográfico]</div>
                                @endif
                                <p style="font-size: 9pt; margin: 0; color: #333;">Registro pericial complementar da evidência material observada.</p>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>

                <p style="line-height: 1.5; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- SEÇÃO III -->
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0; font-weight: bold;">
                    III – CONCLUSÃO E ENCAMINHAMENTO
                </p>
                <p style="text-align: justify; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    Sendo esses os fatos e constatações técnicas apuradas pela equipe, finalizamos a presente Parte de Serviço e submetemos este relatório formal e respectivo anexo fotográfico à apreciação de V.Sª., para que seja formalmente acostado aos autos do Inquérito Policial nº {{ !empty($dadosArray['ip']) ? $dadosArray['ip'] : 'NÃO INFORMADO' }} e sirva de subsídio à subsequente requisição de exame pericial definitivo junto ao Instituto de Criminalística (IC/SDS-PE).
                </p>

                <p style="line-height: 1.6; margin: 0.2em 0; padding: 0;">&nbsp;</p>

                <!-- DATA -->
                <p style="text-align: center; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    {{ !empty($dadosArray['cidade']) ? mb_strtoupper($dadosArray['cidade']) : 'AFOGADOS DA INGAZEIRA' }} – PE, {{ !empty($dadosArray['data_ext']) ? $dadosArray['data_ext'] : date('d/m/Y') }}.
                </p>

                <!-- ASSINATURAS (Equipe / Policiais Investigadores lado a lado) -->
                <div style="margin-top: 40px;">
                    <table style="width: 100%; border: none;">
                        <tr>
                            <td style="width: 50%; text-align: center; border: none; vertical-align: top;">
                                ________________________________________<br>
                                <strong>{{ !empty($dadosArray['policial_1']) ? mb_strtoupper($dadosArray['policial_1']) : (!empty($dadosArray['perito1_nome']) ? mb_strtoupper($dadosArray['perito1_nome']) : 'POLICIAL CIVIL') }}</strong><br>
                                Equipe de Investigação
                            </td>
                            <td style="width: 50%; text-align: center; border: none; vertical-align: top;">
                                ________________________________________<br>
                                <strong>{{ !empty($dadosArray['policial_2']) ? mb_strtoupper($dadosArray['policial_2']) : (!empty($dadosArray['perito2_nome']) ? mb_strtoupper($dadosArray['perito2_nome']) : 'POLICIAL CIVIL') }}</strong><br>
                                Equipe de Investigação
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
