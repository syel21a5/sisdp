@include('ciberneticos.components.cabecalho_oficio_judicial', [
    'destinatario' => 'Meta Platforms, Inc. (1 Meta Way, Menlo Park, CA 94025) / Facebook Serviços Online do Brasil Ltda.'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Pelo presente, em cumprimento à decisão judicial proferida nos autos acima epigrafados, <strong>DETERMINA-SE</strong> à empresa <strong>META PLATFORMS, INC.</strong> que, no prazo de <strong>05 (cinco) dias</strong>, sob pena de multa diária e crime de desobediência, forneça os registros de acesso, dados cadastrais e conteúdos telemáticos referentes ao período de <strong>{{ $dadosArray['periodo_inicio'] }} {{ str_starts_with($dadosArray['periodo_fim'] ?? '', 'até') ? $dadosArray['periodo_fim'] : 'até ' . ($dadosArray['periodo_fim'] ?? 'a data do efetivo fornecimento') }}</strong>, sobre o(s) seguinte(s) perfil(is) do <strong>Facebook / Instagram</strong>:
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

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais Completos:</strong> e-mails, logs de criação, terminais telefônicos e e-mails de recuperação, dados de cartões/pagamentos e contas vinculadas aos mesmos dispositivos (<em>Machine Cookies</em>);</li>
    <li><strong>Atividades e Conexões:</strong> logs completos de conexão IP, acompanhados das respectivas <strong>portas lógicas de origem</strong>, datas e horários em padrão UTC;</li>
    <li><strong>Geolocalização e Conteúdos:</strong> registros de localização (GPS, Bluetooth e Wi-Fi), bem como comunicações e mídias abrangidas pela decisão judicial em anexo.</li>
</ul>

@include('ciberneticos.components.rodape_oficio_judicial', ['canalEnvio' => 'https://www.facebook.com/records'])
