@include('ciberneticos.components.cabecalho_representacao', [
    'tituloRepresentacao' => 'REPRESENTAÇÃO CAUTELAR POR AFASTAMENTO DE SIGILO TELEMÁTICO E NUVEM (MICROSOFT CORPORATION)'
])

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    <strong>ANTE O EXPOSTO</strong>, <strong>REPRESENTO</strong> a Vossa Excelência pelo <strong>AFASTAMENTO DO SIGILO DE DADOS ELETRÔNICOS E TELEMÁTICOS</strong>, expedindo-se mandado judicial à empresa <strong>MICROSOFT INFORMÁTICA LTDA. / MICROSOFT CORPORATION</strong>, para cumprimento no prazo de <strong>05 (cinco) dias</strong>, referente ao período de <strong>{{ $dadosArray['periodo_inicio'] }} até a data do efetivo fornecimento</strong>, sobre a(s) conta(s) Microsoft abaixo:
</p>

@php $emails = $dadosArray['lista_emails'] ?? []; @endphp
<table class="tabela-dados" style="width: 100%; border-collapse: collapse; margin: 18px 0;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #333; padding: 7px 10px; width: 12%; text-align: center;">Item</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 53%; text-align: left;">Conta / Endereço Eletrônico Alvo</th>
            <th style="border: 1px solid #333; padding: 7px 10px; width: 35%; text-align: left;">Período Requisitado</th>
        </tr>
    </thead>
    <tbody>
        @forelse($emails as $idx => $em)
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>{{ $em }}</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @empty
            <tr>
                <td style="border: 1px solid #333; padding: 7px 10px; text-align: center;">01</td>
                <td style="border: 1px solid #333; padding: 7px 10px;"><strong>[Informar e-mail / conta alvo]</strong></td>
                <td style="border: 1px solid #333; padding: 7px 10px;">{{ $dadosArray['periodo_inicio'] ?? '' }} a {{ $dadosArray['periodo_fim'] ?? date('d/m/Y') }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

<ul style="line-height: 1.6; text-align: justify; margin-bottom: 16px;">
    <li><strong>Dados Cadastrais, Dispositivos e Logs IP:</strong> nome completo, e-mails e telefones secundários/recuperação, marcas/modelos/IMEIs de aparelhos vinculados e logs completos de conexão IP com porta lógica de origem e timestamp UTC;</li>
    <li><strong>Correio Eletrônico e Armazenamento em Nuvem:</strong> conteúdo integral da caixa postal <strong>Outlook / Hotmail</strong> (todas as pastas e anexos), arquivos, fotos e vídeos armazenados no <strong>OneDrive</strong> (com metadados EXIF), anotações do OneNote e registros de contas Skype/Xbox vinculadas.</li>
</ul>

@include('ciberneticos.components.rodape_representacao', ['canalEnvio' => 'https://leportal.microsoft.com/home'])
