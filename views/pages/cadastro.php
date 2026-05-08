<?php if (!isInscricaoAberta()): ?>
<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-lock me-2"></i>Inscrições Encerradas</h1>
        <p>O prazo para inscrições se encerrou em 16/05/2026</p>
    </div>
</div>
<section class="section-page">
    <div class="container text-center">
        <div class="alert alert-inscricao-fechada p-5">
            <i class="bi bi-calendar-x" style="font-size:3rem;color:var(--sesi-red)"></i>
            <h4 class="fw-bold text-danger mt-3">As inscrições foram encerradas.</h4>
            <p class="text-muted">O prazo para inscrições no Interclasse SESI 2026 se encerrou em 16/05/2026.</p>
            <a href="index.php?page=home" class="btn btn-sesi mt-3">Voltar para Home</a>
        </div>
    </div>
</section>
<?php else: ?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-pencil-square me-2"></i>Inscrição</h1>
        <p>Inscreva-se no Interclasse SESI 2026 — Inscrições abertas até 16/05/2026</p>
    </div>
</div>

<section class="section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Aviso -->
                <div class="alert alert-inscricao mb-4">
                    <i class="bi bi-clock me-2"></i>
                    <strong>Inscrições abertas até 16/05/2026.</strong> Preencha todos os campos corretamente.
                </div>

                <!-- Progress Steps -->
                <div class="progress-steps">
                    <div class="progress-step active">
                        <div class="step-circle">1</div>
                        <div class="step-label">Dados</div>
                    </div>
                    <div class="progress-step">
                        <div class="step-circle">2</div>
                        <div class="step-label">Modalidades</div>
                    </div>
                    <div class="progress-step">
                        <div class="step-circle">3</div>
                        <div class="step-label">Saúde</div>
                    </div>
                    <div class="progress-step">
                        <div class="step-circle">4</div>
                        <div class="step-label">Confirmar</div>
                    </div>
                    <div class="progress-step">
                        <div class="step-circle">5</div>
                        <div class="step-label">Sucesso</div>
                    </div>
                </div>

                <form id="form-cadastro" class="form-modern" onsubmit="return false;">
                    <!-- Step 1: Dados Pessoais -->
                    <div class="step-content active" id="step-1">
                        <h4 class="fw-bold text-danger mb-4"><i class="bi bi-person me-2"></i>Dados Pessoais</h4>
                        
                        <div class="mb-3">
                            <label for="nome_completo" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control" id="nome_completo" name="nome_completo" placeholder="Digite seu nome completo" maxlength="150" required>
                        </div>

                        <div class="mb-3">
                            <label for="serie_turma" class="form-label">Série/Turma *</label>
                            <select class="form-select" id="serie_turma" name="serie_turma" required>
                                <option value="">Selecione sua série/turma</option>
                                <?php foreach (SERIES_TURMAS as $st): ?>
                                <option value="<?= $st ?>"><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label">E-mail *</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="seu.email@exemplo.com" required>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-sesi" onclick="nextStep()">
                                Próximo <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Modalidades e Posições -->
                    <div class="step-content" id="step-2">
                        <h4 class="fw-bold text-danger mb-4"><i class="bi bi-trophy me-2"></i>Modalidades e Posições</h4>
                        <p class="text-muted mb-4">Escolha no máximo 2 modalidades. A posição indicada é apenas uma sugestão — o professor define a posição final.</p>

                        <div class="mb-3">
                            <label for="modalidade_1" class="form-label">Modalidade 1 * (obrigatória)</label>
                            <select class="form-select" id="modalidade_1" name="modalidade_1" required>
                                <option value="">Selecione a modalidade</option>
                                <?php foreach (MODALIDADES as $m): ?>
                                <option value="<?= $m ?>"><?= $m ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="posicao_1_container" style="display:none" class="mb-4">
                            <label for="posicao_preferida_1" class="form-label">Posição Preferida (sugestão)</label>
                            <select class="form-select" id="posicao_preferida_1" name="posicao_preferida_1">
                                <option value="">Selecione a posição</option>
                            </select>
                            <small class="text-muted">O professor definirá a posição final.</small>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label for="modalidade_2" class="form-label">Modalidade 2 (opcional)</label>
                            <select class="form-select" id="modalidade_2" name="modalidade_2">
                                <option value="">Nenhuma (apenas 1 modalidade)</option>
                                <?php foreach (MODALIDADES as $m): ?>
                                <option value="<?= $m ?>"><?= $m ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="posicao_2_container" style="display:none" class="mb-4">
                            <label for="posicao_preferida_2" class="form-label">Posição Preferida (sugestão)</label>
                            <select class="form-select" id="posicao_preferida_2" name="posicao_preferida_2">
                                <option value="">Selecione a posição</option>
                            </select>
                            <small class="text-muted">O professor definirá a posição final.</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-sesi" onclick="prevStep()">
                                <i class="bi bi-arrow-left me-2"></i>Anterior
                            </button>
                            <button type="button" class="btn btn-sesi" onclick="nextStep()">
                                Próximo <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Saúde -->
                    <div class="step-content" id="step-3">
                        <h4 class="fw-bold text-danger mb-4"><i class="bi bi-heart-pulse me-2"></i>Informações de Saúde</h4>
                        
                        <div class="alert alert-info mb-4">
                            <i class="bi bi-shield-check me-2"></i>
                            <strong>Aviso:</strong> Essas informações serão usadas apenas para garantir a segurança dos alunos durante os jogos.
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Possui algum problema de saúde? *</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="possui_problema_saude" id="saude_sim" value="1">
                                    <label class="form-check-label" for="saude_sim">Sim</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="possui_problema_saude" id="saude_nao" value="0" checked>
                                    <label class="form-check-label" for="saude_nao">Não</label>
                                </div>
                            </div>
                        </div>

                        <div id="saude-detalhes" style="display:none">
                            <div class="mb-3">
                                <label for="problema_saude" class="form-label">Descreva o problema de saúde *</label>
                                <textarea class="form-control" id="problema_saude" name="problema_saude" rows="3" maxlength="500" placeholder="Descreva seu problema de saúde..."></textarea>
                                <small class="char-counter text-muted">0/500</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Usa medicamentos?</label>
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="usa_medicamentos" id="med_sim" value="1">
                                        <label class="form-check-label" for="med_sim">Sim</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="usa_medicamentos" id="med_nao" value="0" checked>
                                        <label class="form-check-label" for="med_nao">Não</label>
                                    </div>
                                </div>
                            </div>

                            <div id="medicamentos-detalhes" style="display:none" class="mb-3">
                                <label for="medicamentos" class="form-label">Quais medicamentos?</label>
                                <textarea class="form-control" id="medicamentos" name="medicamentos" rows="2" maxlength="300" placeholder="Liste os medicamentos..."></textarea>
                                <small class="char-counter text-muted">0/300</small>
                            </div>

                            <div class="mb-3">
                                <label for="contato_emergencia" class="form-label">Contato de Emergência *</label>
                                <input type="text" class="form-control" id="contato_emergencia" name="contato_emergencia" placeholder="Nome do responsável" maxlength="100">
                            </div>

                            <div class="mb-3">
                                <label for="telefone_emergencia" class="form-label">Telefone de Emergência *</label>
                                <input type="tel" class="form-control" id="telefone_emergencia" name="telefone_emergencia" placeholder="(11) 99999-9999" maxlength="20">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="observacoes_saude" class="form-label">Observações importantes (opcional)</label>
                            <textarea class="form-control" id="observacoes_saude" name="observacoes_saude" rows="2" maxlength="500" placeholder="Alguma observação adicional sobre saúde..."></textarea>
                            <small class="char-counter text-muted">0/500</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-sesi" onclick="prevStep()">
                                <i class="bi bi-arrow-left me-2"></i>Anterior
                            </button>
                            <button type="button" class="btn btn-sesi" onclick="nextStep()">
                                Próximo <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Confirmação -->
                    <div class="step-content" id="step-4">
                        <h4 class="fw-bold text-danger mb-4"><i class="bi bi-clipboard-check me-2"></i>Confirmação e Responsabilidade</h4>
                        
                        <div class="card-modern p-4 mb-4" style="background:#FFF8F8;border-left:4px solid var(--sesi-red)">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-shield-exclamation me-2"></i>Declaração de Responsabilidade</h6>
                            <p class="mb-0">Declaro que as informações fornecidas são verdadeiras e que estou ciente das regras e responsabilidades do Interclasse SESI 2026.</p>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="aceite_responsabilidade" name="aceite_responsabilidade" value="1">
                            <label class="form-check-label fw-bold" for="aceite_responsabilidade">
                                Li e concordo com as regras do Interclasse SESI 2026.
                            </label>
                        </div>

                        <div class="alert alert-info mb-4">
                            <h6 class="fw-bold mb-2"><i class="bi bi-calendar me-2"></i>Datas dos Jogos</h6>
                            <p class="mb-1"><strong>19/05/2026</strong> — 8º e 9º ano</p>
                            <p class="mb-0"><strong>20/05/2026</strong> — 6º e 7º ano</p>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-sesi" onclick="prevStep()">
                                <i class="bi bi-arrow-left me-2"></i>Anterior
                            </button>
                            <button type="button" class="btn btn-sesi btn-lg" id="btn-submit" onclick="submitCadastro()">
                                <i class="bi bi-check-circle me-2"></i>Finalizar Inscrição
                            </button>
                        </div>
                    </div>

                    <!-- Step 5: Sucesso -->
                    <div class="step-content" id="step-5">
                        <div class="success-container">
                            <div class="success-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h3 class="fw-bold text-success mb-3">Inscrição Realizada com Sucesso!</h3>
                            <p class="text-muted mb-4">Você foi inscrito com sucesso no Interclasse SESI 2026!</p>

                            <div class="card-modern p-4 mb-4 d-inline-block">
                                <h6 class="fw-bold text-danger mb-2">Número da Inscrição</h6>
                                <h3 class="fw-bold" id="resultado-numero" style="color:var(--sesi-red);letter-spacing:2px">-</h3>
                                <hr>
                                <p class="mb-1"><strong>Nome:</strong> <span id="resultado-nome">-</span></p>
                                <p class="mb-0"><strong>Modalidades:</strong> <span id="resultado-modalidades">-</span></p>
                            </div>

                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Guarde seu número de inscrição!</strong> Você precisará dele para acessar a área "Minha Inscrição".
                            </div>

                            <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
                                <a href="index.php?page=login-aluno" class="btn btn-sesi">
                                    <i class="bi bi-person-badge me-2"></i>Acessar Minha Inscrição
                                </a>
                                <a href="index.php?page=home" class="btn btn-outline-sesi">
                                    <i class="bi bi-house me-2"></i>Voltar para Home
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
