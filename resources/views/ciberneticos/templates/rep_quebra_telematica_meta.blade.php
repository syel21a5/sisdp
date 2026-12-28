@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR QUEBRA DE SIGILO DE DADOS E COMUNICAÇÕES TELEMÁTICAS (META / INSTAGRAM E FACEBOOK)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, demonstrada a indispensabilidade da prova e a inadequação de outros meios investigativos, <strong>REPRESENTO</strong> a Vossa Excelência pelo <strong>AFASTAMENTO DO SIGILO TELEMÁTICO E FORNECIMENTO DE REGISTROS E CONTEÚDOS</strong>, expedindo-se ordem judicial à empresa <strong>META PLATFORMS, INC.</strong> (1 Meta Way, Menlo Park, CA 94025 / Facebook Serviços Online do Brasil Ltda.), para cumprimento no prazo de <strong>05 (cinco) dias</strong>, relativamente ao(s) seguinte(s) perfil(is) do <strong>Instagram / Facebook</strong>:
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

<p style="text-align: justify; line-height: 1.6; margin-bottom: 10px;">
    Determinando-se expressamente o fornecimento, referente ao período de <strong>{{ $dadosArray['periodo_inicio'] }} {{ str_starts_with($dadosArray['periodo_fim'] ?? '', 'a ') ? $dadosArray['periodo_fim'] : 'até ' . ($dadosArray['periodo_fim'] ?? 'a data do efetivo fornecimento') }}</strong>, de:
</p>
<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais Completos:</strong> nome, e-mails, logs de criação, terminais telefônicos e e-mails de recuperação (2FA), meios de pagamento/cartões e outras contas associadas aos mesmos dispositivos (<em>Machine Cookies</em>);</li>
    <li><strong>Registros de Conexão e Acesso:</strong> logs completos de endereços IP, respectivas <strong>portas lógicas de origem</strong>, datas e horários exatos em padrão UTC/GMT;</li>
    <li><strong>Geolocalização:</strong> registros de localização do dispositivo coletados via GPS, Bluetooth ou redes Wi-Fi;</li>
    <li><strong>Comunicações Privadas e Conteúdo:</strong> mensagens trocadas via <strong>Instagram Direct</strong> e <strong>Facebook Messenger</strong> (textos, áudios, imagens, vídeos e aba de solicitações de contato), bem como publicações, Stories/Reels arquivados, itens excluídos recentemente, metadados EXIF, histórico de pesquisas e relação de seguidores/seguindo.</li>
</ul>

@include('ciberneticos.components.rodape_representacao', ['canalEnvio' => 'https://www.facebook.com/records'])
