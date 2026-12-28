@include('ciberneticos.components.cabecalho_oficio', [
    'destinatario' => 'Meta Platforms, Inc. (Instagram / Facebook) — Departamento Jurídico e de Segurança',
    'assunto' => 'REQUISIÇÃO DE DADOS CADASTRAIS, PRESERVAÇÃO DE LOGS E REMOÇÃO DE PERFIL FALSO (FAKE)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Considerando a instauração de investigação criminal nesta Unidade Policial ({{ $dadosArray['referencia_autos'] }}) e com fundamento no art. 2º, §2º da Lei nº 12.830/2013, art. 10, §3º e art. 15 da Lei nº 12.965/2014 (Marco Civil da Internet) e art. 15 da Lei nº 12.850/2013, <strong>REQUISITO</strong> e <strong>NOTIFICO</strong> o seguinte:
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 12px;">
    <strong>1. FORNECIMENTO E PRESERVAÇÃO DE DADOS CADASTRAIS:</strong> O envio dos dados cadastrais completos (e-mail, telefone de registro/recuperação, data de criação e logs de IP com porta lógica de origem em UTC desde <strong>{{ $dadosArray['periodo_inicio'] }}</strong>), bem como a preservação cautelar das evidências antes da desativação definitiva do(s) perfil(is) abaixo;
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>2. NOTIFICAÇÃO DE PERFIL FALSO E REMOÇÃO:</strong> Notifico formalmente haver sido constatada nesta Delegacia de Polícia a criação fraudulenta do(s) perfil(is) abaixo com uso indevido de nome, imagem e/ou identidade da vítima <strong>{{ !empty($dadosArray['vitima_nome']) ? $dadosArray['vitima_nome'] : '[Nome da Vítima]' }}</strong>{{ !empty($dadosArray['vitima_cpf']) ? ' (CPF ' . $dadosArray['vitima_cpf'] . ')' : '' }}, configurando em tese falsa identidade (art. 307 do CP), crimes contra a honra e/ou fraude eletrônica, em manifesta violação à legislação pátria e aos Termos de Uso da plataforma, razão pela qual se solicita a <strong>imediata remoção/desativação pública do perfil falso</strong> após a preservação dos respectivos registros técnicos{!! !empty($dadosArray['processo_judicial']) ? ', em atendimento igualmente aos autos do Processo Judicial nº <strong>' . e($dadosArray['processo_judicial']) . '</strong>' : '' !!}:
</p>

@php $perfis = $dadosArray['lista_perfis'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 53%; text-align: left;">Perfil / @Username / URL / ID Alvo</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 35%; text-align: left;">Período Abrangido</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perfis as $idx => $pf)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $pf }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar @perfil ou URL alvo]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

@include('ciberneticos.components.rodape_oficio')
