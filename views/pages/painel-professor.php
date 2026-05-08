<?php
if (!isLoggedInProfessor()) {
    redirect('index.php?page=login-professor');
}

// Buscar dados
$inscritos = [];
$totalInscritos = 0;
$porTurma = [];
$porModalidade = ['handebol_f' => 0, 'handebol_m' => 0, 'volei' => 0];
$comSaude = 0;
$horarios = [];
$campeoes = [];

try {
    $stmt = $pdo->query("SELECT * FROM inscricoes WHERE status = 'ativa' ORDER BY serie_turma, nome_completo");
    $inscritos = $stmt->fetchAll();
    $totalInscritos = count($inscritos);

    // Stats por turma
    $stmt = $pdo->query("SELECT serie_turma, COUNT(*) as total FROM inscricoes WHERE status = 'ativa' GROUP BY serie_turma ORDER BY serie_turma");
    $porTurma = $stmt->fetchAll();

    // Stats por modalidade
    $stmt = $pdo->query("SELECT 
        SUM(CASE WHEN modalidade_1 = 'Handebol Feminino' OR modalidade_2 = 'Handebol Feminino' THEN 1 ELSE 0 END) as handebol_f,
        SUM(CASE WHEN modalidade_1 = 'Handebol Masculino' OR modalidade_2 = 'Handebol Masculino' THEN 1 ELSE 0 END) as handebol_m,
        SUM(CASE WHEN modalidade_1 = 'Vôlei Misto' OR modalidade_2 = 'Vôlei Misto' THEN 1 ELSE 0 END) as volei
        FROM inscricoes WHERE status = 'ativa'");
    $porModalidade = $stmt->fetch();

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM inscricoes WHERE status = 'ativa' AND possui_problema_saude = 1");
    $comSaude = $stmt->fetch()['total'];

    $stmt = $pdo->query("SELECT * FROM horarios_jogos ORDER BY data_jogo, horario");
    $horarios = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT * FROM campeoes WHERE ano = 2026 ORDER BY modalidade");
    $campeoes = $stmt->fetchAll();

    // Mensagens não lidas
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM mensagens_chat WHERE remetente = 'aluno' AND lida = 0");
    $msgNaoLidas = $stmt->fetch()['total'];
} catch (Exception $e) {
    $msgNaoLidas = 0;
}
?>

<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1><i class="bi bi-speedometer2 me-2"></i>Painel do Professor</h1>
                <p class="mb-0">Bem-vindo(a), <?= htmlspecialchars($_SESSION['professor_nome']) ?></p>
            </div>
            <div>
                <a href="index.php?page=logout" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right me-2"></i>Sair
                </a>
            </div>
        </div>
    </div>
</div>

<section class="section-page">
    <div class="container">
        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="stats-card">
                    <div class="stats-number"><?= $totalInscritos ?></div>
                    <div class="stats-label">Total de Inscritos</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="stats-card" style="border-left-color:#E91E63">
                    <div class="stats-number" style="color:#E91E63"><?= $porModalidade['handebol_f'] ?? 0 ?></div>
                    <div class="stats-label">Handebol Feminino</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="stats-card" style="border-left-color:#2196F3">
                    <div class="stats-number" style="color:#2196F3"><?= $porModalidade['handebol_m'] ?? 0 ?></div>
                    <div class="stats-label">Handebol Masculino</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="stats-card" style="border-left-color:#4CAF50">
                    <div class="stats-number" style="color:#4CAF50"><?= $porModalidade['volei'] ?? 0 ?></div>
                    <div class="stats-label">Vôlei Misto</div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item">
                <a class="nav-link active fw-bold" data-bs-toggle="tab" href="#tab-inscritos">
                    <i class="bi bi-people me-1"></i>Inscritos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold" data-bs-toggle="tab" href="#tab-turmas">
                    <i class="bi bi-bar-chart me-1"></i>Por Turma
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold" data-bs-toggle="tab" href="#tab-escalacao">
                    <i class="bi bi-clipboard me-1"></i>Escalação
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold" data-bs-toggle="tab" href="#tab-horarios">
                    <i class="bi bi-clock me-1"></i>Horários
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold" data-bs-toggle="tab" href="#tab-campeoes">
                    <i class="bi bi-trophy me-1"></i>Campeões
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold" data-bs-toggle="tab" href="#tab-chat">
                    <i class="bi bi-chat-dots me-1"></i>Chat
                    <?php if ($msgNaoLidas > 0): ?>
                    <span class="badge bg-danger ms-1"><?= $msgNaoLidas ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Tab: Inscritos -->
            <div class="tab-pane fade show active" id="tab-inscritos">
                <!-- Filtros -->
                <div class="card-modern p-3 mb-4">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Pesquisar</label>
                            <input type="text" class="form-control" id="search-aluno" placeholder="Nome do aluno...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Turma</label>
                            <select class="form-select" id="filter-turma">
                                <option value="">Todas</option>
                                <?php foreach (SERIES_TURMAS as $st): ?>
                                <option value="<?= $st ?>"><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Modalidade</label>
                            <select class="form-select" id="filter-modalidade">
                                <option value="">Todas</option>
                                <?php foreach (MODALIDADES as $m): ?>
                                <option value="<?= $m ?>"><?= $m ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-sesi btn-sm" onclick="exportarPDF()">
                                    <i class="bi bi-file-pdf me-1"></i>PDF
                                </button>
                                <button class="btn btn-outline-sesi btn-sm" onclick="exportarExcel()">
                                    <i class="bi bi-file-excel me-1"></i>Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabela -->
                <div class="table-responsive">
                    <table class="table table-modern" id="tabela-inscritos">
                        <thead>
                            <tr>
                                <th>Nº</th>
                                <th>Nome</th>
                                <th>Série</th>
                                <th>Modalidade 1</th>
                                <th>Modalidade 2</th>
                                <th>Saúde</th>
                                <th>Aceite</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inscritos as $i): ?>
                            <tr data-turma="<?= htmlspecialchars($i['serie_turma']) ?>" 
                                data-modalidade1="<?= htmlspecialchars($i['modalidade_1']) ?>" 
                                data-modalidade2="<?= htmlspecialchars($i['modalidade_2'] ?? '') ?>"
                                class="<?= $i['possui_problema_saude'] ? 'health-alert-row' : '' ?>">
                                <td><small class="text-muted"><?= htmlspecialchars($i['numero_inscricao']) ?></small></td>
                                <td class="fw-bold"><?= htmlspecialchars($i['nome_completo']) ?></td>
                                <td><span class="badge bg-dark"><?= htmlspecialchars($i['serie_turma']) ?></span></td>
                                <td>
                                    <?php
                                    $bc = 'badge-volei';
                                    if (strpos($i['modalidade_1'], 'Feminino') !== false) $bc = 'badge-handebol-f';
                                    elseif (strpos($i['modalidade_1'], 'Masculino') !== false) $bc = 'badge-handebol-m';
                                    ?>
                                    <span class="badge badge-modalidade <?= $bc ?>"><?= htmlspecialchars($i['modalidade_1']) ?></span>
                                </td>
                                <td>
                                    <?php if ($i['modalidade_2']): 
                                        $bc2 = 'badge-volei';
                                        if (strpos($i['modalidade_2'], 'Feminino') !== false) $bc2 = 'badge-handebol-f';
                                        elseif (strpos($i['modalidade_2'], 'Masculino') !== false) $bc2 = 'badge-handebol-m';
                                    ?>
                                    <span class="badge badge-modalidade <?= $bc2 ?>"><?= htmlspecialchars($i['modalidade_2']) ?></span>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($i['possui_problema_saude']): ?>
                                    <span class="badge badge-saude badge-saude-sim"><i class="bi bi-exclamation-triangle me-1"></i>Atenção</span>
                                    <?php else: ?>
                                    <span class="badge badge-saude badge-saude-nao">OK</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $i['aceite_responsabilidade'] ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-danger"></i>' ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" onclick="verDetalhes(<?= $i['id'] ?>)" title="Ver detalhes">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-info" onclick="openChat(<?= $i['id'] ?>, '<?= htmlspecialchars($i['nome_completo']) ?>')" title="Chat">
                                            <i class="bi bi-chat"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="excluirInscricao(<?= $i['id'] ?>)" title="Excluir">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($inscritos)): ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">Nenhuma inscrição encontrada</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-muted small mt-2">
                    Mostrando <span id="filtered-count"><?= $totalInscritos ?></span> de <?= $totalInscritos ?> inscritos
                </div>
            </div>

            <!-- Tab: Por Turma -->
            <div class="tab-pane fade" id="tab-turmas">
                <div class="row g-3">
                    <?php foreach ($porTurma as $t): ?>
                    <div class="col-md-3 col-sm-4 col-6">
                        <div class="card-modern p-3 text-center">
                            <h5 class="fw-bold text-danger mb-1"><?= htmlspecialchars($t['serie_turma']) ?></h5>
                            <h3 class="fw-bold"><?= $t['total'] ?></h3>
                            <small class="text-muted">inscritos</small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($porTurma)): ?>
                    <div class="col-12 text-center text-muted py-4">Nenhuma inscrição encontrada</div>
                    <?php endif; ?>
                </div>

                <div class="row g-4 mt-4">
                    <div class="col-md-6">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-bar-chart me-2"></i>Resumo por Modalidade</h6>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="small fw-bold">Handebol Feminino</span>
                                    <span class="small fw-bold"><?= $porModalidade['handebol_f'] ?? 0 ?></span>
                                </div>
                                <div class="progress" style="height:8px">
                                    <div class="progress-bar" style="width:<?= $totalInscritos > 0 ? (($porModalidade['handebol_f'] ?? 0) / $totalInscritos * 100) : 0 ?>%;background:#E91E63"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="small fw-bold">Handebol Masculino</span>
                                    <span class="small fw-bold"><?= $porModalidade['handebol_m'] ?? 0 ?></span>
                                </div>
                                <div class="progress" style="height:8px">
                                    <div class="progress-bar" style="width:<?= $totalInscritos > 0 ? (($porModalidade['handebol_m'] ?? 0) / $totalInscritos * 100) : 0 ?>%;background:#2196F3"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="small fw-bold">Vôlei Misto</span>
                                    <span class="small fw-bold"><?= $porModalidade['volei'] ?? 0 ?></span>
                                </div>
                                <div class="progress" style="height:8px">
                                    <div class="progress-bar" style="width:<?= $totalInscritos > 0 ? (($porModalidade['volei'] ?? 0) / $totalInscritos * 100) : 0 ?>%;background:#4CAF50"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-heart-pulse me-2"></i>Saúde</h6>
                            <div class="d-flex gap-4">
                                <div class="text-center">
                                    <h3 class="fw-bold text-warning"><?= $comSaude ?></h3>
                                    <small class="text-muted">Com atenção de saúde</small>
                                </div>
                                <div class="text-center">
                                    <h3 class="fw-bold text-success"><?= $totalInscritos - $comSaude ?></h3>
                                    <small class="text-muted">Sem problemas</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Escalação -->
            <div class="tab-pane fade" id="tab-escalacao">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-clipboard me-2"></i>Criar Escalação</h6>
                            <form id="form-escalacao">
                                <div class="mb-3">
                                    <label class="form-label">Jogador</label>
                                    <select class="form-select" name="inscricao_id" required>
                                        <option value="">Selecione o jogador</option>
                                        <?php foreach ($inscritos as $i): ?>
                                        <option value="<?= $i['id'] ?>"><?= htmlspecialchars($i['nome_completo']) ?> (<?= htmlspecialchars($i['serie_turma']) ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Modalidade</label>
                                    <select class="form-select" name="modalidade" required>
                                        <option value="">Selecione</option>
                                        <?php foreach (MODALIDADES as $m): ?>
                                        <option value="<?= $m ?>"><?= $m ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Posição Oficial</label>
                                    <input type="text" class="form-control" name="posicao_oficial" placeholder="Ex: Goleiro, Armador...">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tipo</label>
                                    <select class="form-select" name="tipo">
                                        <option value="titular">Titular</option>
                                        <option value="reserva">Reserva</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-sesi w-100" onclick="salvarEscalacao()">
                                    <i class="bi bi-save me-2"></i>Salvar Escalação
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-list-ol me-2"></i>Posições Sugeridas pelos Alunos</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr><th>Aluno</th><th>Turma</th><th>Modalidade</th><th>Posição Sugerida</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($inscritos as $i): ?>
                                        <tr>
                                            <td class="fw-bold small"><?= htmlspecialchars($i['nome_completo']) ?></td>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars($i['serie_turma']) ?></span></td>
                                            <td><small><?= htmlspecialchars($i['modalidade_1']) ?></small></td>
                                            <td><span class="player-position"><?= htmlspecialchars($i['posicao_preferida_1'] ?: 'Não informada') ?></span></td>
                                        </tr>
                                        <?php if ($i['modalidade_2']): ?>
                                        <tr>
                                            <td class="fw-bold small"><?= htmlspecialchars($i['nome_completo']) ?></td>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars($i['serie_turma']) ?></span></td>
                                            <td><small><?= htmlspecialchars($i['modalidade_2']) ?></small></td>
                                            <td><span class="player-position"><?= htmlspecialchars($i['posicao_preferida_2'] ?: 'Não informada') ?></span></td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Horários -->
            <div class="tab-pane fade" id="tab-horarios">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-plus-circle me-2"></i>Adicionar/Editar Horário</h6>
                            <form id="form-horario">
                                <input type="hidden" name="id" value="">
                                <div class="mb-2">
                                    <label class="form-label small">Data do Jogo</label>
                                    <input type="date" class="form-control" name="data_jogo" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small">Horário</label>
                                    <input type="time" class="form-control" name="horario" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small">Quadra</label>
                                    <input type="text" class="form-control" name="quadra" placeholder="Quadra 1" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small">Modalidade</label>
                                    <select class="form-select" name="modalidade" required>
                                        <option value="">Selecione</option>
                                        <?php foreach (MODALIDADES as $m): ?>
                                        <option value="<?= $m ?>"><?= $m ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small">Equipe 1</label>
                                        <select class="form-select" name="turma_1" required>
                                            <option value="">Turma</option>
                                            <?php foreach (SERIES_TURMAS as $st): ?>
                                            <option value="<?= $st ?>"><?= $st ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small">Equipe 2</label>
                                        <select class="form-select" name="turma_2" required>
                                            <option value="">Turma</option>
                                            <?php foreach (SERIES_TURMAS as $st): ?>
                                            <option value="<?= $st ?>"><?= $st ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">Observação</label>
                                    <input type="text" class="form-control" name="observacao" placeholder="Opcional">
                                </div>
                                <button type="button" class="btn btn-sesi w-100" onclick="salvarHorario()">
                                    <i class="bi bi-save me-2"></i>Salvar Horário
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-calendar3 me-2"></i>Horários Cadastrados</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr><th>Data</th><th>Hora</th><th>Quadra</th><th>Modalidade</th><th>Equipes</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($horarios as $h): ?>
                                        <tr>
                                            <td><?= date('d/m', strtotime($h['data_jogo'])) ?></td>
                                            <td><?= date('H:i', strtotime($h['horario'])) ?></td>
                                            <td><span class="badge bg-dark"><?= htmlspecialchars($h['quadra']) ?></span></td>
                                            <td><small><?= htmlspecialchars($h['modalidade']) ?></small></td>
                                            <td class="fw-bold small"><?= htmlspecialchars($h['turma_1']) ?> x <?= htmlspecialchars($h['turma_2']) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Campeões -->
            <div class="tab-pane fade" id="tab-campeoes">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-trophy me-2"></i>Registrar Campeão</h6>
                            <form id="form-campeao" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="">
                                <div class="mb-3">
                                    <label class="form-label">Modalidade</label>
                                    <select class="form-select" name="modalidade" required>
                                        <option value="">Selecione</option>
                                        <?php foreach (MODALIDADES as $m): ?>
                                        <option value="<?= $m ?>"><?= $m ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Equipe Campeã</label>
                                    <input type="text" class="form-control" name="equipe_campea" placeholder="Ex: 8º A" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Série</label>
                                    <input type="text" class="form-control" name="serie" placeholder="Ex: 8º Ano" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Foto da Equipe</label>
                                    <input type="file" class="form-control" name="foto_equipe" accept="image/*">
                                </div>
                                <button type="button" class="btn btn-sesi w-100" onclick="salvarCampeao()">
                                    <i class="bi bi-trophy me-2"></i>Registrar Campeão
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3">Campeões Registrados</h6>
                            <?php if (empty($campeoes)): ?>
                            <p class="text-muted text-center py-3">Nenhum campeão registrado ainda.</p>
                            <?php else: ?>
                            <div class="row g-3">
                                <?php foreach ($campeoes as $c): ?>
                                <div class="col-md-6">
                                    <div class="card-modern p-3 text-center">
                                        <i class="bi bi-trophy-fill text-warning" style="font-size:1.5rem"></i>
                                        <h6 class="fw-bold mt-2"><?= htmlspecialchars($c['equipe_campea']) ?></h6>
                                        <small class="text-muted"><?= htmlspecialchars($c['modalidade']) ?></small><br>
                                        <small class="text-muted"><?= htmlspecialchars($c['serie']) ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Chat -->
            <div class="tab-pane fade" id="tab-chat">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card-modern p-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-people me-2"></i>Alunos Inscritos</h6>
                            <div class="list-group list-group-flush" style="max-height:400px;overflow-y:auto">
                                <?php foreach ($inscritos as $i): ?>
                                <button class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" 
                                        onclick="openChat(<?= $i['id'] ?>, '<?= htmlspecialchars($i['nome_completo']) ?>')">
                                    <div>
                                        <div class="fw-bold small"><?= htmlspecialchars($i['nome_completo']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($i['serie_turma']) ?></small>
                                    </div>
                                    <i class="bi bi-chat text-muted"></i>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card-modern p-4 text-center text-muted py-5" id="chat-placeholder">
                            <i class="bi bi-chat-dots" style="font-size:3rem;opacity:.3"></i>
                            <p class="mt-2">Selecione um aluno para iniciar o chat</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal: Detalhes -->
<div class="modal fade" id="modalDetalhes" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-sesi text-white">
                <h5 class="modal-title"><i class="bi bi-person me-2"></i>Detalhes da Inscrição</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modal-detalhes-body">
                <div class="text-center py-3">
                    <span class="spinner-border text-danger"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Chat -->
<div class="modal fade" id="modalChat" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-sesi text-white">
                <h5 class="modal-title"><i class="bi bi-chat-dots me-2"></i>Chat com <span id="chat-aluno-nome">-</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="stopChatRefresh()"></button>
            </div>
            <div class="modal-body p-0">
                <input type="hidden" id="chat-inscricao-id" value="">
                <div class="chat-container">
                    <div class="chat-messages" id="chat-messages" style="height:350px">
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-chat-dots" style="font-size:2rem;opacity:.3"></i>
                            <p>Carregando...</p>
                        </div>
                    </div>
                    <div class="chat-input-area">
                        <input type="text" id="chat-input" placeholder="Responda ao aluno..." maxlength="1000"
                            onkeypress="if(event.key==='Enter') sendProfessorMessage()">
                        <button class="btn btn-sesi" onclick="sendProfessorMessage()">
                            <i class="bi bi-send"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
