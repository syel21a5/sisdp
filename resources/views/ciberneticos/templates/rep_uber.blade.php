@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR AFASTAMENTO DE SIGILO DE DADOS ELETRÔNICOS E TRAJETOS (UBER)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, <strong>REPRESENTO</strong> a Vossa Excelência pelo <strong>AFASTAMENTO DO SIGILO DE DADOS ELETRÔNICOS E GEOLOCALIZAÇÃO</strong>, expedindo-se mandado judicial à empresa <strong>UBER DO BRASIL TECNOLOGIA LTDA. / UBER TECHNOLOGIES INC.</strong>, para cumprimento no prazo de <strong>05 (cinco) dias</strong>, referente ao período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, relativamente às contas de passageiros, motoristas, clientes ou entregadores vinculadas aos identificadores abaixo:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais, Dispositivos e Pagamentos:</strong> nome, foto de perfil, CPF, telefone, e-mail, CNH/documentos, placa/modelo de veículo, cartões/contas bancárias, marca/modelo/IMEIs dos aparelhos e logs de IP com porta lógica e geolocalização de criação e login;</li>
    <li><strong>Histórico Integral de Viagens, Pedidos e GPS (.XLS):</strong> todas as corridas e entregas (inclusive canceladas), contendo endereços e coordenadas exatas (latitude e longitude) de solicitação, embarque e desembarque, horários, formas de pagamento, endereços favoritos e registros de telemetria GPS/Wi-Fi.</li>
</ul>

@include('ciberneticos.components.rodape_representacao', ['canalEnvio' => 'https://lert.uber.com'])
