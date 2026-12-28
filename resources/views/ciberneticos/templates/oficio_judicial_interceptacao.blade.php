@include('ciberneticos.components.cabecalho_oficio_judicial', [
    'destinatario' => 'Representantes Legais das Operadoras CLARO S.A., TIM S.A., TELEFÔNICA BRASIL S.A. (VIVO) e OI S.A.'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Pelo presente, em cumprimento à decisão judicial de interceptação telefônica e telemática (Lei nº 9.296/1996) proferida nos autos em epígrafe, <strong>DETERMINA-SE</strong> às concessionárias <strong>CLARO, TIM, VIVO e OI</strong> que, no prazo máximo de <strong>02 (duas) horas</strong>, sob pena de multa diária e crime de desobediência, implantem a <strong>IMEDIATA INTERCEPTAÇÃO TELEFÔNICA E QUEBRA DE SIGILO</strong> (pelo prazo de 15 dias, com desvio ao <strong>Sistema Guardião</strong> da DINTEL/PCPE), sobre os terminais e IMEIs abaixo:
</p>

@php
    $tels = $dadosArray['lista_telefones'] ?? [];
    $imeis = $dadosArray['lista_imeis'] ?? [];
    $alvosRaw = $dadosArray['cpfs_alvos'] ?? '';
    $alvosStr = is_array($alvosRaw) ? implode(', ', array_filter($alvosRaw)) : trim((string) $alvosRaw);
    $alvosTxt = $alvosStr !== '' ? $alvosStr : (!empty($dadosArray['autor_nome']) ? ($dadosArray['autor_nome'] . (!empty($dadosArray['autor_cpf']) ? ' - CPF ' . $dadosArray['autor_cpf'] : '')) : 'Investigado nos autos');
    $maxRows = max(count($tels), count($imeis), 1);
@endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 36%;">Alvo Qualificado</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 28%;">Terminal Telefônico</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 24%;">IMEI</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%;">Operadoras</th>
        </tr>
    </thead>
    <tbody>
        @for($i = 0; $i < $maxRows; $i++)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $alvosTxt }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $tels[$i] ?? ($i === 0 ? '[Informar Terminal]' : '-') }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $imeis[$i] ?? '-' }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">Todas</td>
            </tr>
        @endfor
    </tbody>
</table>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Deverão ser fornecidos em tempo real os desvios de voz, conteúdo SMS/MMS, conexões IP (2G/3G/4G/5G), ERBs de deslocamento (CGI, latitude, longitude, azimute e raio), monitoramento automático de novos chips inseridos nos IMEIs alvo, bem como bilhetagem pretérita (.XLSX) e dados cadastrais completos (incluindo selfie biométrica), disponibilizando-se credenciais nos sistemas <strong>Vigia / Portal Jud / Infoguard</strong> para o e-mail institucional <strong>{{ $dadosArray['email_delegacia'] ?? 'dp167circ.afogados@policiacivil.pe.gov.br' }}</strong> (Autoridade Policial responsável: <strong>{{ $dadosArray['delegado'] ?? 'Bel. Leandro Miranda Mai' }}</strong>).
</p>

@include('ciberneticos.components.rodape_oficio_judicial')
