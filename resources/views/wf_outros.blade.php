<!-- Sub-abas de OUTRO -->
<ul class="nav nav-tabs mt-1 fw-bold" id="subAbasOutro" role="tablist" style="margin-top: -10px;">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#dados-outro" role="tab">
            <i class="bi bi-person-lines-fill text-primary me-1"></i> Dados Pessoais
        </a>
    </li>
</ul>

<!-- Conteúdo das sub-abas de OUTRO -->
<div class="tab-content mt-2">
    <!-- DADOS PESSOAIS -->
    <div class="tab-pane fade show active" id="dados-outro" role="tabpanel">
        <form id="formOutro">
            @csrf
            <input type="hidden" name="id" id="outro_id">

            <!-- 1. BARRA DE AÇÕES SUPERIOR (ESTILO DASHBOARD POLICIAL) -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-action fw-semibold" id="btnNovoOutro">
                            <i class="bi bi-file-earmark-plus me-1"></i> Novo
                        </button>
                        <button type="button" class="btn btn-sm btn-primary btn-action fw-bold px-3 shadow-sm" id="btnSalvarOutro">
                            <i class="bi bi-save me-1"></i> Salvar
                        </button>
                        <button type="button" class="btn btn-sm btn-add-chip btn-action fw-semibold shadow-sm" id="btnAddOutroToChip" title="Adicionar aos Envolvidos da Ocorrência">
                            <i class="bi bi-plus-circle me-1"></i> Add
                        </button>
                        <button type="button" class="btn btn-sm btn-warning btn-action fw-semibold" id="btnEditarOutro" disabled>
                            <i class="bi bi-pencil-square me-1"></i> Editar
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-primary btn-action fw-semibold" id="btnIntimarOutro" title="Intimar este Envolvido (Leva para o Módulo de Intimação)">
                            <i class="bi bi-envelope-paper me-1"></i> Intimar
                        </button>
                        <button type="button" class="btn btn-sm btn-danger btn-action fw-semibold text-white" id="btnExcluirOutro" disabled>
                            <i class="bi bi-trash me-1"></i> Excluir
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary btn-action fw-semibold" id="btnLimparOutro">
                            <i class="bi bi-x-circle me-1"></i> Limpar
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-action fw-semibold" id="btnFecharOutro">
                            <i class="bi bi-x-lg me-1"></i> Fechar
                        </button>
                    </div>

                    <!-- Busca e Impressão Rápida de Peças -->
                    <div class="position-relative flex-grow-1" style="min-width: 260px; max-width: 480px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-file-text"></i></span>
                            <input type="text" class="form-control border-start-0" id="termoDocumentoOutro" placeholder="Buscar peça policial (ex: DECLARAÇÃO)...">
                            <button type="button" class="btn btn-dark fw-bold px-3" id="btnImprimirDocumentoOutro">
                                <i class="bi bi-printer me-1"></i> Imprimir
                            </button>
                        </div>
                        <div class="list-group mt-1 position-absolute w-100 shadow-lg" id="sugestoesDocumentosOutro" style="display: none; z-index: 1050; max-height: 280px; overflow-y: auto;">
                            <!-- Sugestões aparecerão aqui dinamicamente -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. CARD: QUALIFICAÇÃO & DADOS PESSOAIS -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark fs-6">
                        <i class="bi bi-person-badge text-primary me-2"></i>Qualificação do Envolvido (Outros)
                    </span>
                    <span class="badge bg-light text-secondary border">Identificação Civil & Policial</span>
                </div>
                <div class="card-body p-3">
                    <div class="row">
                        <!-- Coluna da Foto de Perfil (Esquerda) -->
                        <div class="col-md-3 col-lg-2 text-center border-end pe-md-3 mb-3 mb-md-0">
                            <label class="form-label text-secondary fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 0.3px;">FOTO POLICIAL</label>
                            <div class="foto-perfil-wrapper position-relative mx-auto" style="width: 100%; max-width: 170px;">
                                <img id="previewFotoOutro" src="{{ asset('images/b_PCPE.png') }}" class="img-thumbnail rounded-3 shadow-sm border p-1" style="width: 100%; height: 200px; object-fit: contain; background: #f8fafc;">
                                
                                <button type="button" class="btn btn-sm btn-primary position-absolute bottom-0 end-0 rounded-circle m-2 shadow" id="btnUploadFotoOutro" title="Alterar Foto" style="width: 36px; height: 36px; padding: 0;">
                                    <i class="bi bi-camera-fill" style="line-height: 36px; font-size: 1.05rem;"></i>
                                </button>
                                <input type="file" id="inputFotoOutro" class="d-none" accept="image/*">
                            </div>
                            
                            <button type="button" class="btn btn-sm btn-outline-secondary mt-3 w-100 fw-semibold shadow-sm" id="btnGaleriaOutro" style="font-size: 0.78rem;">
                                <i class="bi bi-images me-1"></i> Galeria
                            </button>
                        </div>

                        <!-- Coluna dos Dados Pessoais (Direita) -->
                        <div class="col-md-9 col-lg-10 ps-md-3">
                            <!-- Linha 1: Nome e Alcunha -->
                            <div class="row g-2 mb-2">
                                <div class="col-md-7">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">NOME COMPLETO</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control fw-semibold" placeholder="Nome Completo do Envolvido" name="Nome" id="inputNomeOutro" required maxlength="100">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ALCUNHA / APELIDO (VULGO)</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                                        <input type="text" class="form-control" placeholder="Alcunha / Apelido" name="Alcunha" id="inputAlcunhaOutro" maxlength="100">
                                    </div>
                                </div>
                            </div>

                            <!-- Linha 2: Nascimento, Idade, Estado Civil, Naturalidade -->
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DATA DE NASCIMENTO</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-calendar3"></i></span>
                                        <input type="text" class="form-control date-mask" placeholder="DD/MM/AAAA" name="Nascimento" id="inputDataNascimentoOutro">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">IDADE</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-hourglass-split"></i></span>
                                        <input type="text" class="form-control bg-light fw-bold" placeholder="Idade" id="inputIdadeOutro" name="Idade" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ESTADO CIVIL</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-heart"></i></span>
                                        <select class="form-select form-select-sm" name="EstCivil" id="inputEstadoCivilOutro">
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
                                <div class="col-md-4">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">NATURALIDADE / UF</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-geo"></i></span>
                                        <input type="text" class="form-control" placeholder="Cidade / UF de Nascimento" name="Naturalidade" id="inputNaturalidadeOutro" maxlength="50">
                                    </div>
                                </div>
                            </div>

                            <!-- Linha 3: Escolaridade, RG, CPF, Telefone -->
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">GRAU DE INSTRUÇÃO</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-mortarboard"></i></span>
                                        <select class="form-select form-select-sm" name="Instrucao" id="inputInstrucaoOutro">
                                            <option value="">Selecione...</option>
                                            <option value="Fundamental Completo">FUNDAMENTAL COMPLETO</option>
                                            <option value="Fundamental Incompleto">FUNDAMENTAL INCOMPLETO</option>
                                            <option value="Médio Completo">MÉDIO COMPLETO</option>
                                            <option value="Médio Incompleto">MÉDIO INCOMPLETO</option>
                                            <option value="Superior Completo">SUPERIOR COMPLETO</option>
                                            <option value="Superior Incompleto">SUPERIOR INCOMPLETO</option>
                                            <option value="Pós-graduação">PÓS-GRADUAÇÃO</option>
                                            <option value="Analfabeto">ANALFABETO</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">RG / ÓRGÃO EXPEDIDOR</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-card-heading"></i></span>
                                        <input type="text" class="form-control rg-mask font-monospace" placeholder="Nº do RG" name="RG" id="inputRGOutro" maxlength="50">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">CPF</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-primary"><i class="bi bi-upc-scan"></i></span>
                                        <input type="text" class="form-control cpf-mask font-monospace fw-bold text-primary" placeholder="000.000.000-00" name="CPF" id="inputCPFOutro" required maxlength="15">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">TELEFONE / WHATSAPP</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-success"><i class="bi bi-whatsapp"></i></span>
                                        <input type="text" class="form-control phone-mask font-monospace" placeholder="(00) 00000-0000" name="Telefone" id="inputTelefoneOutro" maxlength="20">
                                    </div>
                                </div>
                            </div>

                            <!-- Linha 4: Profissão, Mãe, Pai -->
                            <div class="row g-2 mb-2">
                                <div class="col-md-3">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">PROFISSÃO / OCUPAÇÃO</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-briefcase"></i></span>
                                        <input type="text" class="form-control" placeholder="Profissão" name="Profissao" id="inputProfissaoOutro" maxlength="50">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">NOME DA MÃE</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-person-heart"></i></span>
                                        <input type="text" class="form-control" placeholder="Filiação Materna" name="Mae" id="inputMaeOutro" maxlength="100">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">NOME DO PAI</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control" placeholder="Filiação Paterna" name="Pai" id="inputPaiOutro" maxlength="100">
                                    </div>
                                </div>
                            </div>

                            <!-- Linha 5: Endereço -->
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ENDEREÇO RESIDENCIAL COMPLETO</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                                        <input type="text" class="form-control" placeholder="Rua, Número, Bairro, Cidade - UF, Ponto de Referência" name="Endereco" id="inputEnderecoOutro" maxlength="200">
                                    </div>
                                </div>
                            </div>
                        </div> <!-- fecha col-md-9 col-lg-10 -->
                    </div> <!-- fecha row foto+dados -->
                </div> <!-- fecha card-body -->
            </div> <!-- fecha card qualificação -->

            <!-- 3. CARD: PESQUISA E CONSULTA NA BASE -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark fs-6">
                        <i class="bi bi-search text-primary me-2"></i>Pesquisa na Base de Cadastros
                    </span>
                    <small class="text-muted" style="font-size: 0.78rem;">Localize e selecione cadastros existentes</small>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-3">
                            <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">FILTRAR POR</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="bi bi-funnel"></i></span>
                                <select class="form-select form-select-sm fw-semibold" id="filtroOutro">
                                    <option value="Nome">Nome</option>
                                    <option value="Alcunha">Alcunha</option>
                                    <option value="RG">RG</option>
                                    <option value="CPF">CPF</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">TERMO DE PESQUISA</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control form-control-sm" id="termoPesquisaOutro" placeholder="Digite para pesquisar...">
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-sm btn-primary w-100 fw-semibold shadow-sm" id="btnPesquisarOutro" style="height: 31px; margin-top: 1.45rem;">
                                <i class="bi bi-search me-1"></i> Pesquisar
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive mt-3 rounded-3 border bg-white shadow-xs">
                        <table class="table table-hover align-middle mb-0 tabela-pesquisa-cadastros" id="tabelaResultadosOutro">
                            <thead>
                                <tr>
                                    <th style="width: 38%;">NOME COMPLETO</th>
                                    <th style="width: 22%;">NOME DA MÃE</th>
                                    <th style="width: 14%;">NASC.</th>
                                    <th style="width: 14%;">CPF</th>
                                    <th style="width: 12%; text-align: center;">AÇÕES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-muted">
                                        <i class="bi bi-search text-primary fs-5 d-block mb-1"></i>
                                        <span style="font-size: 0.85rem;">Digite um termo acima e clique em <strong>Pesquisar</strong> para consultar a base de cadastros.</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
