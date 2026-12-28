{{-- Rodapé padronizado para Ofícios Administrativos Policiais --}}
@if(empty($ocultarJustificativa))
<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    {{ $dadosArray['paragrafo_justificativa'] ?? 'Ressalta-se que a presente requisição é imprescindível para a instrução de procedimento investigativo policial em trâmite nesta Unidade Policial, visando à elucidação da materialidade e autoria delitiva.' }}
</p>
@endif

@if(empty($ocultarSigilo))
<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 14px;">
    Requisita-se, ainda, que o(s) usuário(s) ou titular(es) não seja(m) cientificado(s) ou notificado(s) acerca desta requisição, por se tratar de investigação criminal de caráter sigiloso (art. 20 do CPP), sob pena de responsabilidade penal nos termos do art. 2º, §1º da Lei Federal nº 12.830/2013 e art. 330 do Código Penal.
</p>
@endif

<p style="text-align: justify; line-height: 1.6; text-indent: 40px; margin-bottom: 24px;">
    Em razão da necessária celeridade exigida pela investigação, <strong>SOLICITO</strong> que as informações requisitadas sejam encaminhadas no prazo de <strong>{{ $prazoHoras ?? '72 (setenta e duas) horas' }}</strong> exclusivamente para o e-mail institucional oficial desta Unidade Policial: <strong>{{ !empty($dadosArray['email_delegacia']) ? $dadosArray['email_delegacia'] : 'dp167circ.afogados@policiacivil.pe.gov.br' }}</strong>, mencionando em referência o número deste Ofício e do procedimento ({{ $dadosArray['referencia_autos'] ?? '' }}).
</p>

<p style="text-align: center; line-height: 1.5; margin-bottom: 35px;">
    Atenciosamente,
</p>

<div style="text-align: center; margin-top: 35px; line-height: 1.5;">
    <p style="margin: 0; text-align: center;">________________________________________</p>
    <p style="margin: 0; text-align: center;"><strong>{{ $dadosArray['delegado'] ?? 'Bel. Leandro Miranda Mai' }}</strong></p>
    <p style="margin: 0; text-align: center;">Delegado(a) de Polícia Titular — {{ $dadosArray['delegacia'] ?? '167ª Circunscrição Policial de Afogados da Ingazeira' }}</p>
</div>
