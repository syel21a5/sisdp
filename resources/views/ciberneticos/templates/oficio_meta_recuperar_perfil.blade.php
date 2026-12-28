@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'Meta Platforms, Inc. (Instagram / Facebook) — Equipe de Resposta a Autoridades Policiais',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS DO INVASOR E RESTAURAÇÃO DE CONTA HACKEADA À VÍTIMA TITULAR'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Considerando investigação policial formalmente registrada nesta Unidade Policial ({{ $dadosArray['referencia_autos'] }}), apurando invasão de dispositivo informático e fraude eletrônica (arts. 154-A e 171, §2º-A do Código Penal), e com fundamento no art. 2º, §2º da Lei nº 12.830/2013 e art. 10, §3º da Lei nº 12.965/2014, <strong>REQUISITO</strong> e <strong>COMUNICO</strong> o que segue:
</p>

@php
    $perfilOrig = !empty($dadosArray['perfil_invadido']) ? $dadosArray['perfil_invadido'] : (!empty($dadosArray['lista_perfis'][0]) ? $dadosArray['lista_perfis'][0] : '@[informar_perfil_da_vitima]');
    $perfilNovo = trim((string) ($dadosArray['perfil_renomeado'] ?? ''));
    $dtInv = !empty($dadosArray['data_invasao']) ? $dadosArray['data_invasao'] : (!empty($dadosArray['data_fato']) ? $dadosArray['data_fato'] : $dadosArray['periodo_inicio']);
    $emailNovo = !empty($dadosArray['email_novo_seguro']) ? $dadosArray['email_novo_seguro'] : '[informar_novo_email_seguro_sem_vinculo_meta]';
    $emailAntigo = !empty($dadosArray['email_antigo']) ? $dadosArray['email_antigo'] : 'Não recordado / Não informado';
    $telAntigo = !empty($dadosArray['telefone_antigo']) ? $dadosArray['telefone_antigo'] : (!empty($dadosArray['vitima_telefone']) ? $dadosArray['vitima_telefone'] : 'Não informado');
@endphp

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 12px;">
    <strong>1. DADOS CADASTRAIS E LOGS DO INVASOR:</strong> O fornecimento dos dados cadastrais alterados pelo invasor (novo e-mail e telefone inseridos na conta) e dos registros de conexão IP (com porta lógica de origem e fuso UTC) registrados a partir de <strong>{{ $dtInv }}</strong> até a presente data, referentes à invasão da conta pertencente à vítima <strong>{{ !empty($dadosArray['vitima_nome']) ? $dadosArray['vitima_nome'] : '[Nome da Vítima]' }}</strong>{{ !empty($dadosArray['vitima_cpf']) ? ' (CPF ' . $dadosArray['vitima_cpf'] . ')' : '' }};
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>2. RESTAURAÇÃO DE ACESSO AO TITULAR LEGÍTIMO:</strong> O envio de link exclusivo de redefinição/recuperação da conta invadida diretamente para o <strong>novo endereço de e-mail seguro</strong> informado pela vítima (desvinculado de outras contas Meta), conforme quadro técnico de verificação abaixo:
</p>

<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <tbody>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; width: 38%; background: #f8f9fa;"><strong>Titular Legítimo (Vítima)</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ !empty($dadosArray['vitima_nome']) ? $dadosArray['vitima_nome'] : '[Nome da Vítima]' }}{{ !empty($dadosArray['vitima_cpf']) ? ' — CPF: ' . $dadosArray['vitima_cpf'] : '' }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Perfil Original Invadido (@ / URL)</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $perfilOrig }}</strong>@if($perfilNovo !== '') (alterado pelo invasor para <strong>{{ $perfilNovo }}</strong>)@endif</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>Data Aproximada da Invasão</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dtInv }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #f8f9fa;"><strong>E-mail e Telefone Antigos da Conta</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;">E-mail anterior: {{ $emailAntigo }} | Telefone anterior: {{ $telAntigo }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #333; padding: 7px 10px; background: #eef6ff;"><strong>NOVO E-mail Seguro p/ Link de Recuperação</strong></td>
            <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $emailNovo }}</strong></td>
        </tr>
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio', ['ocultarSigilo' => true])
