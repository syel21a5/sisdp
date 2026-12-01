{{-- Componente de Tabela Sanfonada (Acordeom por Empresa / Alvo) --}}
@php
    $accordionId = $accordionId ?? 'accordion-' . Str::random(6);
@endphp

<div class="card card-cyber-form">
    <div class="card-cyber-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi {{ $iconeSecao ?? 'bi-folder2' }} text-primary fs-5"></i>
            <span class="text-dark fw-bold">{{ $tituloSecao ?? 'Modelos de Documentos' }}</span>
        </div>
        <div style="width: 280px;">
            <input type="text" class="form-control form-control-sm" placeholder="🔍 Filtrar nesta aba..." onkeyup="filtrarAcordeomAba(this, '{{ $accordionId }}')">
        </div>
    </div>
    <div class="card-body p-3">
        <div class="accordion accordion-cyber" id="{{ $accordionId }}">
            @foreach($grupos as $nomeGrupo => $itens)
                @php
                    $grupoId = $accordionId . '-' . Str::slug($nomeGrupo);
                    $icone = $itens[0]['grupo_icone'] ?? 'bi-folder2-open';
                    $cor = $itens[0]['grupo_cor'] ?? 'primary';
                    $qtd = count($itens);
                @endphp
                <div class="accordion-item mb-2 border rounded overflow-hidden">
                    <h2 class="accordion-header" id="heading-{{ $grupoId }}">
                        <button class="accordion-button collapsed py-2 px-3 bg-light text-dark fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $grupoId }}" aria-expanded="false" aria-controls="collapse-{{ $grupoId }}">
                            <div class="d-flex align-items-center justify-content-between w-100 me-2 flex-wrap gap-2">
                                <div class="d-flex align-items-center">
                                    <i class="bi {{ $icone }} text-primary me-2 fs-5"></i>
                                    <span class="text-dark">{{ $nomeGrupo }}</span>
                                    <span class="badge bg-secondary ms-2">{{ $qtd }} {{ $qtd > 1 ? 'modelos' : 'modelo' }}</span>
                                </div>
                                <span class="text-muted small fw-normal d-none d-md-inline">Clique para expandir</span>
                            </div>
                        </button>
                    </h2>
                    <div id="collapse-{{ $grupoId }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $grupoId }}" data-bs-parent="#{{ $accordionId }}">
                        <div class="accordion-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped table-bordered align-middle table-cyber mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 52%;">Documento / Finalidade</th>
                                            <th style="width: 25%;">Destinatário / Alvo</th>
                                            <th style="width: 8%; text-align: center;">Tipo</th>
                                            <th style="width: 15%; text-align: end;">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($itens as $item)
                                            <tr>
                                                <td>
                                                    <span class="doc-title"><i class="bi bi-file-earmark-text text-primary me-1"></i> {{ $item['titulo'] }}</span>
                                                    <span class="doc-desc">{{ $item['descricao'] }}</span>
                                                </td>
                                                <td><span class="badge bg-secondary">{{ $item['alvo'] ?? $nomeGrupo }}</span></td>
                                                <td class="text-center">
                                                    @if(($item['tipo'] ?? '') === 'pdf')
                                                        <span class="badge bg-danger"><i class="bi bi-file-earmark-pdf me-1"></i> PDF</span>
                                                    @else
                                                        <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i> Nativo</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @if(($item['tipo'] ?? '') === 'pdf')
                                                        <a href="{{ route('ciberneticos.pop', $item['slug']) }}" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold">
                                                            <i class="bi bi-file-earmark-pdf me-1"></i> Visualizar (PDF)
                                                        </a>
                                                    @else
                                                        <button type="button" class="btn btn-primary btn-sm fw-semibold" onclick="abrirModeloAcervo('{{ $item['slug'] }}')">
                                                            <i class="bi bi-pencil-square me-1"></i> Abrir no Editor
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
