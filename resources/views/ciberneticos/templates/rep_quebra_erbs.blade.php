@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR QUEBRA DE REGISTROS TELEFÔNICOS DE ESTAÇÕES RÁDIO-BASE (ERBs)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, <strong>REPRESENTO</strong> a Vossa Excelência para que determine às operadoras <strong>CLARO, TIM, VIVO (TELEFÔNICA) e OI</strong>, no prazo de <strong>72 (setenta e duas) horas</strong>, a <strong>QUEBRA DO SIGILO TELEFÔNICO E TELEMÁTICO DAS ESTAÇÕES RÁDIO-BASE (ERBs)</strong> que dão cobertura à área geográfica e janela temporal do evento criminoso abaixo delimitadas:
</p>

<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <tbody>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; width: 34%; background: #f8f9fa;"><strong>Local / Endereço de Abrangência</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['endereco_alvo']) ? $dadosArray['endereco_alvo'] : (!empty($dadosArray['end_fato']) ? $dadosArray['end_fato'] : '[Informar endereço/local do crime]') }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Coordenadas Geográficas</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ !empty($dadosArray['coordenadas_gps']) ? $dadosArray['coordenadas_gps'] : '[Informar Latitude e Longitude]' }}</strong></td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Início da Varredura</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['data_hora_inicio']) ? $dadosArray['data_hora_inicio'] : ($dadosArray['periodo_inicio'] . ' às 00:00:00') }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Término da Varredura</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['data_hora_fim']) ? $dadosArray['data_hora_fim'] : ($dadosArray['periodo_inicio'] . ' às 23:59:59') }}</td>
        </tr>
    </tbody>
</table>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Os arquivos deverão ser gerados em formato <strong>.XLS ou .XLSX</strong>, apartados por planilhas de chamadas efetuadas, chamadas recebidas, SMS enviados/recebidos e conexões de dados móveis (IP 2G, 3G, 4G e 5G), contendo: Data, Hora Início, Duração, Hora Término, Terminal Origem, Terminal Destino, IMEI, CGI, Endereço da ERB, Latitude, Longitude, Azimute, além da qualificação cadastral completa (Nome, CPF/CNPJ, RG, Filiação e Endereço) dos titulares dos terminais conectados.
</p>

@include('ciberneticos.components.rodape_representacao')
