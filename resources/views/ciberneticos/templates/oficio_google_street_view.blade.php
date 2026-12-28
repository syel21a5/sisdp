@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'GOOGLE BRASIL INTERNET LTDA. / GOOGLE LLC — Setor Jurídico e LERS',
    'assunto' => 'REQUISIÇÃO DE IMAGENS ORIGINAIS SEM DESFOQUE DO GOOGLE STREET VIEW'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 6º, III do Código de Processo Penal, art. 2º, §2º da Lei Federal nº 12.830/2013 e Lei Federal nº 12.965/2014, vem por intermédio deste <strong>REQUISITAR</strong> o fornecimento das <strong>IMAGENS ORIGINAIS EM ALTA RESOLUÇÃO E SEM DESFOQUE/CENSURA</strong> (permitindo a visualização nítida de placas veiculares, fachadas e indivíduos) capturadas pelo serviço <strong>Google Street View</strong> no ponto geográfico especificado a seguir:
</p>

<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <tbody>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; width: 32%; background: #f8f9fa;"><strong>Endereço / Logradouro</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['endereco_alvo']) ? $dadosArray['endereco_alvo'] : (!empty($dadosArray['end_fato']) ? $dadosArray['end_fato'] : '[Informar logradouro/endereço]') }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Coordenadas Geográficas</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ !empty($dadosArray['coordenadas_gps']) ? $dadosArray['coordenadas_gps'] : '[Informar Latitude e Longitude]' }}</strong></td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Período / Captura Referência</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['data_captura']) ? $dadosArray['data_captura'] : ($dadosArray['periodo_inicio'] ?? 'Captura disponível na plataforma') }}</td>
        </tr>
        @if(!empty($dadosArray['lista_placas']))
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Alvo / Veículo de Interesse</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ implode(', ', $dadosArray['lista_placas']) }}</td>
        </tr>
        @endif
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio')
