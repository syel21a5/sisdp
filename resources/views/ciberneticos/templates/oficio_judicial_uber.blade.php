@include('ciberneticos.components.cabecalho_oficio_judicial', [
    'destinatario' => 'Uber do Brasil Tecnologia Ltda. / Uber Technologies Inc.'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Pelo presente, em cumprimento à decisão judicial proferida nos autos em epígrafe, <strong>DETERMINA-SE</strong> à empresa <strong>UBER TECHNOLOGIES INC. / UBER DO BRASIL</strong> que, no prazo de <strong>05 (cinco) dias</strong>, sob pena de multa diária e crime de desobediência, forneça os dados cadastrais, registros de conexão e histórico completo de viagens/entregas referentes ao período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, das contas vinculadas a:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais, Dispositivos e Pagamentos:</strong> nome, foto de perfil, CPF, telefone, e-mail, veículo/placa, cartões/contas bancárias, IMEIs dos aparelhos e logs de IP com porta lógica de criação e login;</li>
    <li><strong>Viagens, Pedidos e Geolocalização (.XLS):</strong> histórico completo de viagens e entregas (inclusive canceladas), endereços favoritos, latitudes e longitudes de solicitação, embarque e desembarque, horários, formas de pagamento e telemetria GPS/Wi-Fi.</li>
</ul>

@include('ciberneticos.components.rodape_oficio_judicial', ['canalEnvio' => 'https://lert.uber.com'])
