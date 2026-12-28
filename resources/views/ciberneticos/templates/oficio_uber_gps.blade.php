@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'UBER DO BRASIL TECNOLOGIA LTDA. (via portal https://lert.uber.com)',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DE VIAGENS POR COORDENADA GEOGRÁFICA E JANELA TEMPORAL'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    A <strong>POLÍCIA CIVIL DO ESTADO DE PERNAMBUCO</strong>, pela Autoridade Policial subscritora, com fulcro no art. 10, §3º da Lei Federal nº 12.965/2014 (Marco Civil da Internet), art. 15 da Lei Federal nº 12.850/2013 e art. 2º, §2º da Lei Federal nº 12.830/2013, vem por intermédio deste <strong>REQUISITAR</strong> a identificação e os <strong>DADOS CADASTRAIS COMPLETOS</strong> (nome completo, CPF, fotografia, telefone, e-mail, IMEI do dispositivo, forma de pagamento, bem como marca, modelo, cor e placa do veículo) dos motoristas parceiros, entregadores e passageiros/usuários que iniciaram, encerraram ou realizaram embarque/desembarque de corridas ou entregas na área geográfica e janela de tempo especificadas abaixo:
</p>

<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <tbody>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; width: 34%; background: #f8f9fa;"><strong>Endereço / Local de Referência</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['endereco_alvo']) ? $dadosArray['endereco_alvo'] : (!empty($dadosArray['end_fato']) ? $dadosArray['end_fato'] : '[Informar endereço de referência]') }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Coordenadas Geográficas e Raio</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ !empty($dadosArray['coordenadas_gps']) ? $dadosArray['coordenadas_gps'] : '[Informar Latitude, Longitude e Raio em metros]' }}</strong></td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Janela Temporal — Início</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['data_hora_inicio']) ? $dadosArray['data_hora_inicio'] : ($dadosArray['periodo_inicio'] . ' às 00:00:00') }} (Horário de Brasília - GMT-3)</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Janela Temporal — Término</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['data_hora_fim']) ? $dadosArray['data_hora_fim'] : ($dadosArray['periodo_inicio'] . ' às 23:59:59') }} (Horário de Brasília - GMT-3)</td>
        </tr>
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio')
