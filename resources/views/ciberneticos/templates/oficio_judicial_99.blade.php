@include('ciberneticos.components.cabecalho_oficio_judicial', [
    'destinatario' => '99 Tecnologia Ltda.'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Pelo presente, em cumprimento à decisão judicial proferida nos autos em epígrafe, <strong>DETERMINA-SE</strong> à empresa <strong>99 TECNOLOGIA LTDA.</strong> que, no prazo de <strong>05 (cinco) dias</strong>, sob pena de multa diária e crime de desobediência, forneça os dados cadastrais, logs de conexão e histórico de viagens referentes ao período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, relativos às contas (passageiros, motoristas ou entregadores) vinculadas a:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais, Dispositivos e Pagamentos:</strong> nome, foto de perfil, CPF, filiação, telefone, e-mail, veículo/placa, cartões/contas 99 Pay, IMEIs e logs de IP com porta lógica;</li>
    <li><strong>Histórico de Viagens e GPS:</strong> todas as corridas (inclusive canceladas), endereços favoritos, partidas, chegadas, horários, formas de pagamento e geolocalização GPS inclusive nos 5 minutos seguintes ao desembarque.</li>
</ul>

@include('ciberneticos.components.rodape_oficio_judicial', ['canalEnvio' => 'juridico@99app.com e safety.monitoramento@99app.com'])
