<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Intimação - Editor Profissional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/formularios.css') }}" rel="stylesheet">
</head>
<body class="body-intimacao">
    <div class="editor-wrapper">
        <div class="editor-header">
            <h1 class="editor-title">
                <i class="fas fa-gavel"></i>
                Editor de INTIMAÇÃO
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
                @php
                    $condicaoTexto = 'prestar depoimento na condição de TESTEMUNHA';
                    if (!empty($dadosArray['condicao'])) {
                        $c = strtoupper($dadosArray['condicao']);
                        if (str_contains($c, 'VIT')) {
                            $condicaoTexto = 'prestar declarações na condição de VÍTIMA';
                        } elseif (str_contains($c, 'INV') || str_contains($c, 'AUT')) {
                            $condicaoTexto = 'ser interrogado(a) na condição de INVESTIGADO(A)';
                        } elseif (str_contains($c, 'DEC')) {
                            $condicaoTexto = 'prestar declarações pertinentes ao fato';
                        }
                    }
                    $cidadeDelegacia = !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'Afogados da Ingazeira';
                @endphp

                <!-- ==================== 1ª VIA (INTIMADO) ==================== -->
                <table style="width: 100%; border-collapse: collapse; margin: 6px 0 10px 0; border: 1.5px solid #000; background-color: #f2f2f2;">
                    <tr>
                        <td style="padding: 5px 10px; text-align: center;">
                            <span style="font-family: 'Arial Black', Arial, sans-serif; font-size: 11pt; font-weight: 900; letter-spacing: 1.5px; color: #000;">
                                MANDADO DE INTIMAÇÃO
                            </span>
                        </td>
                    </tr>
                </table>

                <!-- ESPAÇAMENTO / ENTER ENTRE O TÍTULO E O TEXTO -->
                <p style="margin: 0; line-height: 1.0; font-size: 8.5pt;">&nbsp;</p>

                <p style="text-align: justify; text-indent: 2cm; margin-bottom: 10px; line-height: 1.35; font-size: 9.5pt;">Pela presente, fica a pessoa de <strong>{{ !empty($dadosArray['Nome']) ? mb_strtoupper($dadosArray['Nome']) : '[NOME DO INTIMADO]' }}</strong>, residente à {{ !empty($dadosArray['Endereco']) ? $dadosArray['Endereco'] : '[ENDEREÇO NÃO INFORMADO]' }}, contato: <strong>{{ !empty($dadosArray['Telefone']) ? $dadosArray['Telefone'] : '[NÃO INFORMADO]' }}</strong>, <strong>INTIMADA</strong> a comparecer perante esta Autoridade Policial, munida de documento oficial de identificação com foto (RG/CNH) e CPF, no endereço desta Delegacia de Polícia no Município de {{ $cidadeDelegacia }}-PE, a fim de <strong>{{ $condicaoTexto }}</strong>, visando instruir procedimento policial referente ao Boletim de Ocorrência nº <strong>{{ !empty($dadosArray['BOE']) ? $dadosArray['BOE'] : '[BOE]' }}</strong>.</p>

                <!-- QUADRO DE AGENDAMENTO EQUILIBRADO -->
                <table style="width: 100%; border-collapse: collapse; margin: 8px 0; border: 1.5px solid #000; background-color: #fafafa; font-size: 9pt;">
                    <tr>
                        <td style="padding: 5px 10px; width: 52%; border-right: 1px solid #ccc; border-bottom: 1px solid #eee;">
                            📅 <strong>DATA DA OITIVA:</strong> {{ !empty($dadosArray['dataoitiva']) ? $dadosArray['dataoitiva'] : '[DATA]' }}
                        </td>
                        <td style="padding: 5px 10px; width: 48%; border-bottom: 1px solid #eee;">
                            ⏰ <strong>HORÁRIO:</strong> {{ !empty($dadosArray['hora']) ? $dadosArray['hora'] : '[HORA]' }} horas
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px 10px; background-color: #f5f5f5;">
                            📍 <strong>LOCAL DE COMPARECIMENTO:</strong> {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : 'DELEGACIA DE POLÍCIA' }} – {{ $cidadeDelegacia }}/PE
                        </td>
                    </tr>
                </table>

                <!-- BOX NOTA LEGAL -->
                <div style="border: 1px solid #777; background-color: #f9f9f9; padding: 6px 10px; margin: 8px 0; font-size: 7.5pt; text-align: justify; line-height: 1.25;">
                    <strong>⚠️ ADVERTÊNCIA LEGAL (CRIME DE DESOBEDIÊNCIA):</strong> O não comparecimento injustificado na data e horário aprazados poderá acarretar a condução coercitiva da testemunha/investigado (arts. 218 e 260 do Código de Processo Penal), bem como a instauração de procedimento criminal pelo crime de desobediência a ordem legal de funcionário público, capitulado no <strong>art. 330 do Código Penal Brasileiro</strong> (pena: detenção de quinze dias a seis meses, e multa).
                </div>

                <p style="text-align: center; font-weight: bold; margin: 6px 0 !important; font-size: 9.5pt;">C U M P R A - S E</p>

                <p style="text-align: justify; font-size: 8.5pt; margin: 4px 0 !important; line-height: 1.3;">DADO E LAVRADO nesta Cidade de {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : '[CIDADE]' }}/PE, no Cartório desta Delegacia de Polícia da {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : '[CIRC]' }}, ao(s) {{ !empty($dadosArray['data_comp']) ? $dadosArray['data_comp'] : '[DATA-1]' }}. EU, {{ !empty($dadosArray['escrivao']) ? $dadosArray['escrivao'] : '_____________________' }}, Escrivão, o digitei.</p>

                <p style="text-align: center; margin: 4px 0 !important; font-size: 8.5pt;">{{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : '[CIDADE]' }}, {{ !empty($dadosArray['data']) ? $dadosArray['data'] : '[DATA]' }}</p>

                <!-- ESPAÇAMENTO / ENTER ACIMA DO DELEGADO -->
                <p style="margin: 0; line-height: 1.0; font-size: 8pt;">&nbsp;</p>

                <p style="text-align: center; font-weight: bold; margin: 6px 0 2px 0 !important; font-size: 9pt;"><strong>{{ !empty($dadosArray['delegado']) ? mb_strtoupper($dadosArray['delegado']) : '[DELEGADO]' }}</strong></p>
                <p style="text-align: center; margin: 0 0 10px 0 !important; font-size: 8pt;">DELEGADO(A) DE POLÍCIA</p>

                <p style="text-align: left; margin: 6px 0 8px 0 !important; font-size: 8.5pt;">Recebedor(a): _____________________________________________________ &nbsp;&nbsp;&nbsp;&nbsp; Data: ____/____/________</p>

                <!-- SEGUNDO CABEÇALHO SERÁ INSERIDO AUTOMATICAMENTE AQUI PELO CONTROLLER -->

                <!-- ==================== 2ª VIA (CONTRAFÉ) ==================== -->
                <div style="margin-top: 6px; padding-top: 2px;">
                    <table style="width: 100%; border-collapse: collapse; margin: 4px 0 8px 0; border: 1.5px solid #000; background-color: #f2f2f2;">
                        <tr>
                            <td style="padding: 4px 10px; text-align: center;">
                                <span style="font-family: 'Arial Black', Arial, sans-serif; font-size: 10pt; font-weight: 900; letter-spacing: 1px; color: #000;">
                                    MANDADO DE INTIMAÇÃO <span style="font-family: Arial, sans-serif; font-size: 8.5pt; font-weight: normal;">(2ª VIA - CONTRAFÉ / CARTÓRIO)</span>
                                </span>
                            </td>
                        </tr>
                    </table>

                    <!-- ESPAÇAMENTO / ENTER ENTRE O TÍTULO E O TEXTO NA 2ª VIA -->
                    <p style="margin: 0; line-height: 1.0; font-size: 8.5pt;">&nbsp;</p>

                    <p style="text-align: justify; text-indent: 2cm; margin-bottom: 10px; line-height: 1.35; font-size: 9.5pt;">Pela presente, fica a pessoa de <strong>{{ !empty($dadosArray['Nome']) ? mb_strtoupper($dadosArray['Nome']) : '[NOME DO INTIMADO]' }}</strong>, residente à {{ !empty($dadosArray['Endereco']) ? $dadosArray['Endereco'] : '[ENDEREÇO NÃO INFORMADO]' }}, contato: <strong>{{ !empty($dadosArray['Telefone']) ? $dadosArray['Telefone'] : '[NÃO INFORMADO]' }}</strong>, <strong>INTIMADA</strong> a comparecer perante esta Autoridade Policial, munida de documento oficial de identificação com foto (RG/CNH) e CPF, no endereço desta Delegacia de Polícia no Município de {{ $cidadeDelegacia }}-PE, a fim de <strong>{{ $condicaoTexto }}</strong>, visando instruir procedimento policial referente ao Boletim de Ocorrência nº <strong>{{ !empty($dadosArray['BOE']) ? $dadosArray['BOE'] : '[BOE]' }}</strong>.</p>

                    <!-- QUADRO DE AGENDAMENTO EQUILIBRADO -->
                    <table style="width: 100%; border-collapse: collapse; margin: 8px 0; border: 1.5px solid #000; background-color: #fafafa; font-size: 9pt;">
                        <tr>
                            <td style="padding: 5px 10px; width: 52%; border-right: 1px solid #ccc; border-bottom: 1px solid #eee;">
                                📅 <strong>DATA DA OITIVA:</strong> {{ !empty($dadosArray['dataoitiva']) ? $dadosArray['dataoitiva'] : '[DATA]' }}
                            </td>
                            <td style="padding: 5px 10px; width: 48%; border-bottom: 1px solid #eee;">
                                ⏰ <strong>HORÁRIO:</strong> {{ !empty($dadosArray['hora']) ? $dadosArray['hora'] : '[HORA]' }} horas
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding: 5px 10px; background-color: #f5f5f5;">
                                📍 <strong>LOCAL DE COMPARECIMENTO:</strong> {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : 'DELEGACIA DE POLÍCIA' }} – {{ $cidadeDelegacia }}/PE
                            </td>
                        </tr>
                    </table>

                    <!-- BOX NOTA LEGAL -->
                    <div style="border: 1px solid #777; background-color: #f9f9f9; padding: 6px 10px; margin: 8px 0; font-size: 7.5pt; text-align: justify; line-height: 1.25;">
                        <strong>⚠️ ADVERTÊNCIA LEGAL (CRIME DE DESOBEDIÊNCIA):</strong> O não comparecimento injustificado na data e horário aprazados poderá acarretar a condução coercitiva da testemunha/investigado (arts. 218 e 260 do Código de Processo Penal), bem como a instauração de procedimento criminal pelo crime de desobediência a ordem legal de funcionário público, capitulado no <strong>art. 330 do Código Penal Brasileiro</strong> (pena: detenção de quinze dias a seis meses, e multa).
                    </div>

                    <p style="text-align: center; font-weight: bold; margin: 6px 0 !important; font-size: 9.5pt;">C U M P R A - S E</p>

                    <p style="text-align: justify; font-size: 8.5pt; margin: 4px 0 !important; line-height: 1.3;">DADO E LAVRADO nesta Cidade de {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : '[CIDADE]' }}/PE, no Cartório desta Delegacia de Polícia da {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : '[CIRC]' }}, ao(s) {{ !empty($dadosArray['data_comp']) ? $dadosArray['data_comp'] : '[DATA-1]' }}. EU, {{ !empty($dadosArray['escrivao']) ? $dadosArray['escrivao'] : '_____________________' }}, Escrivão, o digitei.</p>

                    <p style="text-align: center; margin: 4px 0 !important; font-size: 8.5pt;">{{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : '[CIDADE]' }}, {{ !empty($dadosArray['data']) ? $dadosArray['data'] : '[DATA]' }}</p>

                    <!-- ESPAÇAMENTO / ENTER ACIMA DO DELEGADO -->
                    <p style="margin: 0; line-height: 1.0; font-size: 8pt;">&nbsp;</p>

                    <p style="text-align: center; font-weight: bold; margin: 6px 0 2px 0 !important; font-size: 9pt;"><strong>{{ !empty($dadosArray['delegado']) ? mb_strtoupper($dadosArray['delegado']) : '[DELEGADO]' }}</strong></p>
                    <p style="text-align: center; margin: 0 0 10px 0 !important; font-size: 8pt;">DELEGADO(A) DE POLÍCIA</p>

                    <p style="text-align: left; margin: 6px 0 4px 0 !important; font-size: 8.5pt;">Recebi a 2ª via (Contrafé): _______________________________________ &nbsp;&nbsp;&nbsp;&nbsp; Data: ____/____/________</p>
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

    <script>
        window.dadosParaImpressao = {
            delegacia: @json(isset($dadosArray['delegacia']) ? strtoupper($dadosArray['delegacia']) : 'NÃO INFORMADO'),
            cidade: @json(isset($dadosArray['cidade']) ? strtoupper($dadosArray['cidade']) : 'NÃO INFORMADO'),
            delegado: @json(isset($dadosArray['delegado']) ? strtoupper($dadosArray['delegado']) : ''),
            escrivao: @json(isset($dadosArray['escrivao']) ? strtoupper($dadosArray['escrivao']) : ''),
            nome: @json(isset($dadosArray['Nome']) ? strtoupper($dadosArray['Nome']) : ''),
            endereco: @json(isset($dadosArray['Endereco']) ? strtoupper($dadosArray['Endereco']) : ''),
            telefone: @json(isset($dadosArray['Telefone']) ? $dadosArray['Telefone'] : ''),
            hora: @json(isset($dadosArray['hora']) ? $dadosArray['hora'] : ''),
            dataoitiva: @json(isset($dadosArray['dataoitiva']) ? $dadosArray['dataoitiva'] : ''),
            boe: @json(isset($dadosArray['BOE']) ? $dadosArray['BOE'] : ''),
            data: @json(isset($dadosArray['data']) ? $dadosArray['data'] : ''),
            data_comp: @json(isset($dadosArray['data_comp']) ? $dadosArray['data_comp'] : '')
        };
    </script>

    <!-- ✅ DEPENDÊNCIAS DO SISTEMA -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- TinyMCE 6 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="{{ asset('js/DocumentoService.js') }}?v={{ time() }}"></script>

    <!-- JavaScript principal -->
    <script src="{{ asset('js/pages/intimacao/Intimacao_editor.js') }}?v={{ time() }}"></script>
</body>
</html>

