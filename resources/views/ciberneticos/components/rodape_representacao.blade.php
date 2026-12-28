{{-- Rodapé padronizado para Representações Cautelares ao Juízo --}}
<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Requer-se que conste expressamente na decisão judicial determinação para que a empresa destinatária <strong>se abstenha de notificar ou cientificar os usuários/titulares investigados</strong> acerca da presente medida, por tramitar a investigação sob absoluto segredo de justiça (art. 20 do CPP), fixando-se multa de R$ 100.000,00 (cem mil reais) em caso de violação do sigilo, bem como multa diária (astreintes) de R$ 10.000,00 (dez mil reais) em caso de descumprimento injustificado ou cumprimento parcial da ordem, nos termos do art. 537 do CPC c/c art. 3º do CPP.
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 22px;">
    Em razão da celeridade exigida, requer-se que a resposta e os arquivos técnicos decorrentes do cumprimento do mandado judicial sejam encaminhados diretamente ao e-mail institucional oficial desta Unidade Policial: <strong>{{ !empty($dadosArray['email_delegacia']) ? $dadosArray['email_delegacia'] : 'dp167circ.afogados@policiacivil.pe.gov.br' }}</strong>{{ !empty($canalEnvio) ? ' (com protocolo via ' . $canalEnvio . ')' : '' }}, fazendo referência ao número do Processo Judicial e ao procedimento policial ({{ $dadosArray['referencia_autos'] ?? '' }}), após ouvido o ilustre representante do Ministério Público.
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 16px;">
    Nestes termos, representa e aguarda deferimento.
</p>

<p style="text-align: right; line-height: 1.5; margin-bottom: 35px;">
    {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'Afogados da Ingazeira' }} - PE, {{ $dadosArray['data_ext'] ?? date('d/m/Y') }}.
</p>

<div style="text-align: center; margin-top: 30px; line-height: 1.5;">
    <p style="margin: 0; text-align: center;">________________________________________</p>
    <p style="margin: 0; text-align: center;"><strong>{{ $dadosArray['delegado'] ?? 'Bel. Leandro Miranda Mai' }}</strong></p>
    <p style="margin: 0; text-align: center;">Delegado(a) de Polícia Titular — {{ $dadosArray['delegacia'] ?? '167ª Circunscrição Policial de Afogados da Ingazeira' }}</p>
</div>
