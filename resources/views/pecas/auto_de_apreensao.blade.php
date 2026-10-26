<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Auto de Apresentação e Apreensão - Editor Profissional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/formularios.css') }}" rel="stylesheet">
</head>
<body class="body-declaracao">
    <div class="editor-wrapper">
        <div class="editor-header">
            <h1 class="editor-title">
                <i class="fas fa-file-contract"></i>
                Editor do AUTO DE APRESENTAÇÃO E APREENSÃO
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
                <!-- TÍTULO PRINCIPAL EM DESTAQUE OFICIAL -->
                <table style="width: 100%; border-collapse: collapse; margin: 10px 0 16px 0; border: 1.5px solid #000; background-color: #f2f2f2;">
                    <tr>
                        <td style="padding: 8px 12px; text-align: center;">
                            <div style="font-family: 'Arial Black', Arial, sans-serif; font-size: 14pt; font-weight: 900; letter-spacing: 1.5px; color: #000; text-transform: uppercase; line-height: 1.25;">
                                AUTO DE APRESENTAÇÃO E APREENSÃO
                            </div>
                            <div style="font-family: Arial, sans-serif; font-size: 10pt; font-weight: bold; letter-spacing: 1px; color: #222; text-transform: uppercase; margin-top: 3px;">
                                BOLETIM DE OCORRÊNCIA Nº {{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : 'NÃO INFORMADO' }}
                            </div>
                        </td>
                    </tr>
                </table>

                <p style="text-align: justify; line-height: 1.6; margin: 0.6em 0; padding: 0; text-indent: 1.5cm;">
                    Aos <strong>{{ !empty($dadosArray['data_ext']) ? $dadosArray['data_ext'] : 'NÃO INFORMADO' }}</strong>, nesta Cidade de
                    <strong>{{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'AFOGADOS DA INGAZEIRA' }}</strong>, Estado de Pernambuco,
                    no Cartório desta Delegacia de Polícia, onde presente se encontrava o(a) Bel.(a)
                    <strong>{{ !empty($dadosArray['delegado']) ? $dadosArray['delegado'] : 'NÃO INFORMADO' }}</strong>, respectivo(a) Delegado(a) de Polícia,
                    comigo, Escrivão(ã) <strong>{{ !empty($dadosArray['escrivao']) ? $dadosArray['escrivao'] : 'NÃO INFORMADO' }}</strong> ao final assinado, compareceu o <strong>APRESENTADOR: {{ !empty($dadosArray['nome']) ? $dadosArray['nome'] : 'NÃO INFORMADO' }}</strong>,
                    já qualificado nos autos, <strong>o qual, na presença das testemunhas abaixo nominadas, apresentou à Autoridade Policial os bens e objetos descritos na relação a seguir:</strong>
                </p>

                <p style="line-height: 1.5; margin: 0.4em 0; padding: 0;">&nbsp;</p>

                <!-- BARRA DE TÍTULO DA RELAÇÃO DE BENS -->
                <p style="text-align: justify; line-height: 1.4; margin: 12px 0 8px 0; font-family: Arial, sans-serif; font-weight: 900; font-size: 11pt; background: #f4f5f7; border-left: 5px solid #000; border-bottom: 1.5px solid #000; padding: 6px 12px; text-transform: uppercase; letter-spacing: 0.8px; color: #000;">
                    RELAÇÃO DISCRIMINADA DOS BENS E OBJETOS APREENDIDOS
                </p>

                @php
                    $apreensaoHtml = '';
                    if (!empty($dadosArray['apreensao'])) {
                        $rawText = $dadosArray['apreensao'];
                        // Dividir por quebras de linha ou ponto e vírgula
                        $linhas = array_values(array_filter(array_map('trim', explode("\n", $rawText))));
                        
                        if (count($linhas) > 0) {
                            $itemsFormatted = [];
                            $itemCount = 1;
                            
                            foreach ($linhas as $linha) {
                                // Se for cabeçalho de grupo de pessoas/autores
                                if (strpos($linha, '<strong>') === 0 || preg_match('/^Objetos apreendidos/i', $linha)) {
                                    $itemsFormatted[] = '<div style="font-weight: bold; margin: 12px 0 6px 0; font-size: 10.5pt; color: #000; text-transform: uppercase; border-bottom: 1px solid #ccc; padding-bottom: 2px;">' . strip_tags($linha, '<strong>') . '</div>';
                                    continue;
                                }

                                // Limpeza de sujeiras como 'Mod: NÃO INFORMADO', 'número de série NÃO INFORMADO'
                                $limpo = $linha;
                                $limpo = preg_replace('/,\s*Mod:\s*NÃO INFORMADO/i', '', $limpo);
                                $limpo = preg_replace('/,\s*número de série\s*NÃO INFORMADO/i', '', $limpo);
                                $limpo = preg_replace('/Marca:\s*NÃO INFORMADO,\s*/i', '', $limpo);
                                $limpo = preg_replace('/Cor:\s*NÃO INFORMADO,\s*/i', '', $limpo);
                                $limpo = rtrim(trim($limpo), ';.');

                                if (!empty($limpo)) {
                                    $numStr = sprintf("%02d", $itemCount++);
                                    $itemsFormatted[] = '
                                    <div style="background: #fafafa; border: 1px solid #e0e0e0; border-left: 4px solid #000; padding: 8px 12px; margin-bottom: 6px; font-size: 10.5pt; line-height: 1.5; color: #000;">
                                        <strong style="color: #000; margin-right: 6px;">ITEM ' . $numStr . ':</strong> ' . $limpo . '.
                                    </div>';
                                }
                            }
                            $apreensaoHtml = implode('', $itemsFormatted);
                        }
                    }

                    if (empty($apreensaoHtml)) {
                        $apreensaoHtml = '
                        <div style="background: #fafafa; border: 1px solid #e0e0e0; border-left: 4px solid #000; padding: 10px 14px; font-size: 10.5pt; color: #000;">
                            <strong>ITEM 01:</strong> Nenhum objeto especificado.
                        </div>';
                    }
                @endphp

                <div style="margin: 10px 0 16px 0;">
                    {!! $apreensaoHtml !!}
                </div>

                <p style="text-align: justify; line-height: 1.6; margin: 0.6em 0; padding: 0; text-indent: 1.5cm;">
                    O Apresentador declarou haver apreendido o(s) material(is) discriminado(s) acima {!! !empty($dadosArray['texto_poder_de']) ? $dadosArray['texto_poder_de'] : 'em poder de <span style="background-color: cyan;">INSERIR NOME DO AUTOR</span>' !!}, referente aos fatos registrados no Boletim de Ocorrência nº <strong>{{ !empty($dadosArray['boe']) ? $dadosArray['boe'] : 'NÃO INFORMADO' }}</strong>.
                </p>

                <p style="text-align: justify; line-height: 1.6; margin: 0.6em 0; padding: 0; text-indent: 1.5cm;">
                    Nada mais havendo a constar, determinou a Autoridade Policial o encerramento do presente Auto de Apresentação e Apreensão, o qual, lido e achado conforme, vai devidamente assinado pela Autoridade Policial, pelo Apresentador, pelas testemunhas presenciais e por mim, Escrivão de Polícia que o digitei.
                </p>

                <p style="line-height: 1.5; margin: 0.4em 0; padding: 0;">&nbsp;</p>

                <p style="text-align: left; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    {{ !empty($dadosArray['cidade']) ? mb_strtoupper($dadosArray['cidade']) : 'AFOGADOS DA INGAZEIRA' }} – PE, {{ !empty($dadosArray['data_comp']) ? mb_strtolower($dadosArray['data_comp']) : (!empty($dadosArray['data_ext']) && strpos($dadosArray['data_ext'], 'dias do mês') === false ? $dadosArray['data_ext'] : '30 de março de 2026') }}.
                </p>

                <p style="line-height: 1.5; margin: 0.4em 0; padding: 0;">&nbsp;</p>

                <!-- ASSINATURAS DO AUTO DE APREENSÃO -->
                <div style="margin-top: 30px; page-break-inside: avoid; break-inside: avoid;">
                    <!-- DELEGADO -->
                    <div style="text-align: center; margin-bottom: 30px;">
                        <div style="border-top: 1.5px solid #000; padding-top: 4px; display: inline-block; width: 65%;">
                            <strong style="font-size: 10.5pt; color: #000;">{{ !empty($dadosArray['delegado']) ? mb_strtoupper($dadosArray['delegado']) : 'DELEGADO(A) DE POLÍCIA' }}</strong><br>
                            <span style="font-size: 9.5pt; color: #333;">Autoridade Policial</span>
                        </div>
                    </div>

                    <!-- APRESENTADOR E ESCRIVÃO -->
                    <table style="width: 100%; border: none; border-collapse: collapse; margin-bottom: 25px;">
                        <tr>
                            <td style="width: 46%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 4px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 10pt; color: #000;">{{ !empty($dadosArray['nome']) ? mb_strtoupper($dadosArray['nome']) : 'APRESENTADOR' }}</strong><br>
                                    <span style="font-size: 9pt; color: #333;">Apresentador / Condutor</span>
                                </div>
                            </td>
                            <td style="width: 8%;"></td>
                            <td style="width: 46%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 4px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 10pt; color: #000;">{{ !empty($dadosArray['escrivao']) ? mb_strtoupper($dadosArray['escrivao']) : 'ESCRIVÃO(Ã) DE POLÍCIA' }}</strong><br>
                                    <span style="font-size: 9pt; color: #333;">Escrivão(ã) de Polícia</span>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <!-- TESTEMUNHAS -->
                    <table style="width: 100%; border: none; border-collapse: collapse;">
                        <tr>
                            <td style="width: 46%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 4px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 9.5pt; color: #000;">1ª TESTEMUNHA</strong><br>
                                    <span style="font-size: 8.5pt; color: #444;">CPF: ______________________</span>
                                </div>
                            </td>
                            <td style="width: 8%;"></td>
                            <td style="width: 46%; text-align: center; border: none; vertical-align: top; padding: 0;">
                                <div style="border-top: 1.5px solid #000; padding-top: 4px; margin: 0 auto; width: 90%;">
                                    <strong style="font-size: 9.5pt; color: #000;">2ª TESTEMUNHA</strong><br>
                                    <span style="font-size: 8.5pt; color: #444;">CPF: ______________________</span>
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
    </script>

    <!-- JavaScript principal -->
    <script src="{{ asset('js/pages/pecas/Apreensao.js') }}?v={{ time() }}"></script>
</body>
</html>



