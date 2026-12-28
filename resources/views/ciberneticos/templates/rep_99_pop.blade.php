@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR AFASTAMENTO DE SIGILO DE DADOS ELETRÔNICOS E VIAGENS (99 TECNOLOGIA)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, <strong>REPRESENTO</strong> a Vossa Excelência pelo <strong>AFASTAMENTO DO SIGILO DE DADOS ELETRÔNICOS E GEOLOCALIZAÇÃO</strong>, expedindo-se mandado judicial à empresa <strong>99 TECNOLOGIA LTDA.</strong>, para cumprimento no prazo de <strong>05 (cinco) dias</strong>, referente ao período de <strong>{{ $dadosArray['periodo_inicio'] }} a {{ $dadosArray['periodo_fim'] }}</strong>, relativamente às contas de passageiros, motoristas ou entregadores (99, 99 Food e 99 Pay) vinculadas a:
</p>

@include('ciberneticos.components.tabela_alvos_cadastro')

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais, Aparelhos e Pagamentos:</strong> nome, foto de perfil, CPF, filiação, telefone, e-mail, placa/modelo de veículo, cartões/contas 99 Pay, IMEIs dos dispositivos e logs de IP com porta lógica de criação e acessos;</li>
    <li><strong>Histórico de Viagens e Geolocalização:</strong> histórico completo de corridas (inclusive canceladas), endereços favoritos, pontos de partida e chegada, horários, formas de pagamento e coordenadas GPS inclusive nos 5 (cinco) minutos subsequentes ao desembarque.</li>
</ul>

@include('ciberneticos.components.rodape_representacao', ['canalEnvio' => 'juridico@99app.com e safety.monitoramento@99app.com'])
