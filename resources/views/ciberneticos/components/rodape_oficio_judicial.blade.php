{{-- Rodapé padronizado para Ofícios / Mandados de Cumprimento de Decisão Judicial (sem atribuir cargo de Juiz ao Delegado!) --}}
<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    O presente ofício/mandado judicial é encaminhado{{ !empty($canalEnvio) ? ' por meio do canal oficial ' . $canalEnvio : '' }}, devendo a resposta integral e os arquivos técnicos ser remetidos diretamente ao e-mail institucional da Unidade Policial responsável pela investigação: <strong>{{ !empty($dadosArray['email_delegacia']) ? $dadosArray['email_delegacia'] : 'dp167circ.afogados@policiacivil.pe.gov.br' }}</strong>, sob a responsabilidade da Autoridade Policial <strong>{{ $dadosArray['delegado'] ?? 'Bel. Leandro Miranda Mai' }}</strong> ({{ $dadosArray['delegacia'] ?? '167ª Circunscrição Policial' }}), mencionando expressamente o número do Processo Judicial e a referência policial ({{ $dadosArray['referencia_autos'] ?? '' }}).
</p>

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Determina-se que a empresa destinatária <strong>não notifique nem dê ciência aos usuários/titulares</strong> acerca do afastamento do sigilo ora determinado, por tramitar o feito sob segredo de justiça, sob pena de multa de R$ 100.000,00 (cem mil reais), fixando-se ainda multa diária de R$ 10.000,00 (dez mil reais), até o limite de R$ 100.000,00 (cem mil reais), em caso de descumprimento ou cumprimento parcial desta ordem judicial, nos termos do art. 537 do CPC, sem prejuízo das sanções por crime de desobediência.
</p>

<p style="text-align: right; line-height: 1.5; margin: 22px 0 35px 0;">
    {{ !empty($dadosArray['comarca']) ? $dadosArray['comarca'] : ($dadosArray['cidade'] ?? 'Afogados da Ingazeira') }} - PE, {{ $dadosArray['data_ext'] ?? date('d/m/Y') }}.
</p>

<div style="text-align: center; margin-top: 30px; line-height: 1.5;">
    <p style="margin: 0; text-align: center;">________________________________________</p>
    @if(!empty($dadosArray['juiz_nome']))
        <p style="margin: 0; text-align: center;"><strong>{{ $dadosArray['juiz_nome'] }}</strong></p>
    @endif
    <p style="margin: 0; text-align: center;"><strong>Juiz(a) de Direito</strong></p>
    <p style="margin: 0; text-align: center;">{{ $dadosArray['vara_judicial'] ?? ('Vara Criminal da Comarca de ' . ($dadosArray['comarca'] ?? 'Afogados da Ingazeira')) }}</p>
</div>
