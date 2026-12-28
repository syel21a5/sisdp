@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR QUEBRA DE SIGILO E INTERCEPTAÇÃO TELEFÔNICA E TELEMÁTICA (LEI Nº 9.296/1996)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, presentes os requisitos autorizadores do art. 2º da Lei Federal nº 9.296/1996 (indícios razoáveis de autoria em infração punida com reclusão e impossibilidade de produção da prova por outros meios disponíveis), <strong>REPRESENTO</strong> a Vossa Excelência pela decretação da <strong>INTERCEPTAÇÃO TELEFÔNICA E QUEBRA DE SIGILO TELEFÔNICO/TELEMÁTICO</strong>, pelo prazo inicial de <strong>15 (quinze) dias</strong>, dos terminais móveis e IMEIs abaixo qualificados, expedindo-se mandados às operadoras <strong>CLARO, TIM, VIVO e OI</strong> para cumprimento imediato (em até 02 horas), com desvio ao <strong>Sistema Guardião</strong> da Diretoria de Inteligência da PCPE:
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
            <th style="border: 1px solid #333; padding: 7px 10px; width: 36%;">Alvo / Qualificação</th>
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

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Monitoramento em Tempo Real e Troca de Chips:</strong> desvio de áudio de chamadas efetuadas/recebidas, conteúdo de SMS/MMS, extratos de conexão IP (2G/3G/4G/5G), ERBs de deslocamento (CGI, latitude, longitude, azimute e raio) e monitoramento automático de novos chips habilitados nos IMEIs alvo;</li>
    <li><strong>Bilhetagem Pretérita e Cadastro:</strong> extratos reversos com ERBs em formato .XLSX e qualificação cadastral completa (incluindo biometria/selfie) dos alvos e interlocutores, habilitando-se acesso nos portais das operadoras (Vigia / Portal Jud / Infoguard) para o e-mail institucional <strong>{{ $dadosArray['email_delegacia'] ?? 'dp167circ.afogados@policiacivil.pe.gov.br' }}</strong> sob responsabilidade de <strong>{{ $dadosArray['delegado'] ?? 'Bel. Leandro Miranda Mai' }}</strong>.</li>
</ul>

@include('ciberneticos.components.rodape_representacao')
