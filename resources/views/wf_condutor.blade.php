<!-- Formulário de Qualificação Rápida em Memória (Não grava em banco) -->
<div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
    <div class="card-header bg-white py-2 px-3 border-bottom d-flex align-items-center justify-content-between">
        <span class="fw-bold text-dark fs-6">
            <i class="bi bi-person-bounding-box text-primary me-2"></i>Qualificação da Pessoa para Emissão de Peça
        </span>
        <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 0.75rem;">
            <i class="bi bi-info-circle me-1"></i>Preenchimento em Memória (Não persiste no banco)
        </span>
    </div>
    <div class="card-body p-3">
        <form id="formCondutor">
            @csrf
            <input type="hidden" name="id" id="condutor_id">

            <!-- Linha 1: Nome e Alcunha -->
            <div class="row g-2 mb-2">
                <div class="col-lg-6 col-12">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">NOME COMPLETO</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control fw-semibold" placeholder="Nome Completo" name="Nome" id="inputNomeCondutor" required>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ALCUNHA / VULGO</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                        <input type="text" class="form-control" placeholder="Alcunha / Apelido" name="Alcunha" id="inputAlcunha">
                    </div>
                </div>
            </div>

            <!-- Linha 2: Nascimento, Idade, Estado Civil, Naturalidade -->
            <div class="row g-2 mb-2">
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DATA DE NASCIMENTO</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-calendar3"></i></span>
                        <input type="text" class="form-control date-mask" placeholder="DD/MM/AAAA" name="Nascimento" id="inputDataNascimento">
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">IDADE</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-hourglass-split"></i></span>
                        <input type="text" class="form-control bg-light fw-bold" placeholder="Idade" id="inputIdade" name="Idade" readonly>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ESTADO CIVIL</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-heart"></i></span>
                        <select class="form-select form-select-sm" name="EstCivil" id="inputEstadoCivil">
                            <option value="">Selecione...</option>
                            <option value="Solteiro(a)">SOLTEIRO(A)</option>
                            <option value="Casado(a)">CASADO(A)</option>
                            <option value="Divorciado(a)">DIVORCIADO(A)</option>
                            <option value="Viúvo(a)">VIÚVO(A)</option>
                            <option value="Separado(a)">SEPARADO(A)</option>
                            <option value="União Estável">UNIÃO ESTÁVEL</option>
                        </select>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">NATURALIDADE / UF</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-geo"></i></span>
                        <input type="text" class="form-control" placeholder="Cidade / UF de Nascimento" name="Naturalidade" id="inputNaturalidade">
                    </div>
                </div>
            </div>

            <!-- Linha 3: Escolaridade, RG, CPF, Telefone -->
            <div class="row g-2 mb-2">
                <div class="col-xl-3 col-lg-6 col-md-12">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">GRAU DE INSTRUÇÃO</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-mortarboard"></i></span>
                        <select class="form-select form-select-sm" name="Instrucao" id="inputInstrucao">
                            <option value="">Selecione...</option>
                            <option value="FUNDAMENTAL COMPLETO">FUNDAMENTAL COMPLETO</option>
                            <option value="FUNDAMENTAL INCOMPLETO">FUNDAMENTAL INCOMPLETO</option>
                            <option value="MÉDIO COMPLETO">MÉDIO COMPLETO</option>
                            <option value="MEDIO INCOMPLETO">MEDIO INCOMPLETO</option>
                            <option value="SUPERIOR COMPLETO">SUPERIOR COMPLETO</option>
                            <option value="SUPERIOR INCOMPLETO">SUPERIOR INCOMPLETO</option>
                            <option value="PÓS-GRADUAÇÃO">PÓS-GRADUAÇÃO</option>
                            <option value="ANALFABETO">ANALFABETO</option>
                            <option value="ASSINA O NOME">ASSINA O NOME</option>
                        </select>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">RG / ÓRGÃO EXPEDIDOR</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-card-heading"></i></span>
                        <input type="text" class="form-control rg-mask font-monospace" placeholder="Nº do RG" name="RG" id="inputRG" maxlength="50">
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">CPF</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light text-primary"><i class="bi bi-upc-scan"></i></span>
                        <input type="text" class="form-control cpf-mask font-monospace fw-bold text-primary" placeholder="000.000.000-00" name="CPF" id="inputCPF" required>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-12">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">TELEFONE / WHATSAPP</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light text-success"><i class="bi bi-whatsapp"></i></span>
                        <input type="text" class="form-control phone-mask font-monospace" placeholder="(00) 00000-0000" name="Telefone" id="inputTelefone">
                    </div>
                </div>
            </div>

            <!-- Linha 4: Profissão, Mãe, Pai -->
            <div class="row g-2 mb-2">
                <div class="col-lg-3 col-md-12">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">PROFISSÃO / OCUPAÇÃO</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-briefcase"></i></span>
                        <input type="text" class="form-control" placeholder="Profissão" name="Profissao" id="inputProfissao">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">NOME DA MÃE</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-person-heart"></i></span>
                        <input type="text" class="form-control" placeholder="Filiação Materna" name="Mae" id="inputMae">
                    </div>
                </div>
                <div class="col-lg-5 col-md-6">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">NOME DO PAI</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" placeholder="Filiação Paterna" name="Pai" id="inputPai">
                    </div>
                </div>
            </div>

            <!-- Linha 5: Endereço -->
            <div class="row g-2">
                <div class="col-12">
                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ENDEREÇO RESIDENCIAL COMPLETO</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" class="form-control" placeholder="Rua, Número, Bairro, Cidade - UF, Ponto de Referência" name="Endereco" id="inputEndereco">
                    </div>
                </div>
            </div>

            <!-- Botões e Pesquisa Rápida de Documentos -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-4 mb-3 p-3 bg-light rounded border border-light-subtle">
                <button type="button" class="btn btn-outline-danger px-4 fw-bold shadow-sm" id="btnLimparCondutor">
                    <i class="bi bi-eraser-fill me-1"></i> Limpar Formulário
                </button>

                <!-- Campo de autocomplete para documentos -->
                <div class="position-relative flex-grow-1" style="max-width: 600px;">
                    <div class="input-group shadow-sm">
                        <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-file-text"></i></span>
                        <input type="text" class="form-control border-start-0" id="termoDocumentoCondutor"
                               placeholder="Buscar peça policial (ex: DECLARAÇÃO)..." style="box-shadow: none;">
                        <button type="button" class="btn btn-dark fw-bold px-4" id="btnImprimirDocumentoCondutor">
                            <i class="bi bi-printer me-1"></i> Gerar Peça
                        </button>
                    </div>
                    <div class="list-group mt-1 position-absolute w-100 shadow-lg" id="sugestoesDocumentosCondutor" style="display: none; z-index: 1000;">
                        <!-- Sugestões aparecerão aqui dinamicamente -->
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

    <!-- Modal para impressão -->
    <div class="modal fade" id="modalImpressao" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Opções de Impressão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Impressora</label>
                        <select class="form-select" id="seletorImpressora">
                            <option value="padrao">Impressora Padrão</option>
                            <option value="pdf">Salvar como PDF</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Orientação</label>
                        <select class="form-select" id="orientacaoImpressao">
                            <option value="retrato">Retrato</option>
                            <option value="paisagem">Paisagem</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Margens (mm)</label>
                        <input type="number" class="form-control" id="margemImpressao" value="15" min="0" max="50">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnConfirmarImpressao">Imprimir</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Definir as rotas para impressão de documentos
    var rotasImpressao = {
        // DEFINIAR AS ROTAS DE IMPRESSAO DESVINCULADAS A NUMOFICIOCONTROLLER
        'TERMO DE LIBERACAO DE MENOR - INFRATOR': "{{ route('liberacao.infrator', ['dados' => '--DADOS--']) }}",

        // DEFINIAR AS ROTAS DE IMPRESSAO VINCULADAS A NUMOFICIOCONTROLLER
        'AUTO DE APRESENTACAO E APREENSAO': "{{ route('auto.apreensao', ['dados' => '--DADOS--']) }}",
        'TERMO DE RESTITUICAO': "{{ route('termo.restituicao', ['dados' => '--DADOS--']) }}",
        'TERMO DE RENUNCIA E DESISTENCIA DE REPRESENTACAO': "{{ route('termo.renuncia.representacao', ['dados' => '--DADOS--']) }}",
        'TERMO DE REPRESENTACAO': "{{ route('termo.representacao', ['dados' => '--DADOS--']) }}",
        'TERMO DE COMPROMISSO': "{{ route('termo.compromisso.juizo', ['dados' => '--DADOS--']) }}",

        // DEFINIAR AS ROTAS DE IMPRESSAO p/ PERICIAS OU LAUDOS AQUI ABAIXO
        "LAUDO TRAUMATOLOGICO IML": "{{ route('termo.traumatologico.iml', ['dados' => '--DADOS--']) }}",

        // ✅ CERTIDÃO NADA CONSTA - POLÍCIA ÁGIL
        "CERTIDAO NADA CONSTA POLICIA AGIL": "{{ route('certidao.nada.consta.policia.agil', ['dados' => '--DADOS--']) }}",

        // DEFINIAR AS ROTAS DE IMPRESSAO ( MANDADO DE PRISAO ) AQUI ABAIXO
        'OFICIOS MANDADO DE PRISAO': "{{ route('numoficio.mp', ['dados' => '--DADOS--']) }}"
    };
</script>
