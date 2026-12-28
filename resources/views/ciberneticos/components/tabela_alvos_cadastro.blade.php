{{-- Tabela dinâmica limpa de identificadores (CPFs, Telefones, E-mails, Perfis, etc.) - sem linhas vazias repetidas --}}
@php
    $cpfs = $dadosArray['lista_cpfs'] ?? [];
    $tels = $dadosArray['lista_telefones'] ?? [];
    $emails = $dadosArray['lista_emails'] ?? [];
    $perfis = $dadosArray['lista_perfis'] ?? [];
    $mostrarPerfis = !empty($incluirPerfis) && !empty($perfis);
    $temAlgum = !empty($cpfs) || !empty($tels) || !empty($emails) || $mostrarPerfis;
@endphp

@if($temAlgum)
    <table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #333; padding: 7px 10px; width: 28%; text-align: left;">Tipo de Identificador</th>
                <th style="border: 1px solid #333; padding: 7px 10px; width: 72%; text-align: left;">Dados Alvo da Requisição</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cpfs as $c)
                <tr>
                    <td style="border: 1px solid #333; padding: 7px 10px;"><strong>CPF / CNPJ</strong></td>
                    <td style="border: 1px solid #333; padding: 7px 10px;">{{ $c }}</td>
                </tr>
            @endforeach
            @foreach($tels as $t)
                <tr>
                    <td style="border: 1px solid #333; padding: 7px 10px;"><strong>Telefone / Terminal</strong></td>
                    <td style="border: 1px solid #333; padding: 7px 10px;">{{ $t }}</td>
                </tr>
            @endforeach
            @foreach($emails as $em)
                <tr>
                    <td style="border: 1px solid #333; padding: 7px 10px;"><strong>E-mail</strong></td>
                    <td style="border: 1px solid #333; padding: 7px 10px;">{{ $em }}</td>
                </tr>
            @endforeach
            @if($mostrarPerfis)
                @foreach($perfis as $pf)
                    <tr>
                        <td style="border: 1px solid #333; padding: 7px 10px;"><strong>Perfil / Conta / Link</strong></td>
                        <td style="border: 1px solid #333; padding: 7px 10px;">{{ $pf }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
@else
    <table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #333; padding: 7px 10px; width: 30%; text-align: left;">Identificador</th>
                <th style="border: 1px solid #333; padding: 7px 10px; width: 70%; text-align: left;">Dados do Alvo Investigado</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>CPF / Telefone / E-mail</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">[Informar CPF, Telefone ou E-mail do alvo]</td>
            </tr>
        </tbody>
    </table>
@endif
