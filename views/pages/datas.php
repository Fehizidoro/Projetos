<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-calendar-event me-2"></i>Datas e Horários</h1>
        <p>Confira os horários dos jogos do Interclasse SESI 2026</p>
    </div>
</div>

<section class="section-page">
    <div class="container">
        <!-- Datas Principais -->
        <div class="row g-4 mb-5">
            <div class="col-md-4 fade-in">
                <div class="card-modern p-4 text-center">
                    <div class="card-icon mx-auto mb-3" style="background:linear-gradient(135deg,#FF9800,#F57C00)">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h5 class="fw-bold">Inscrições</h5>
                    <p class="text-muted mb-1">Até</p>
                    <h4 class="text-danger fw-bold">16/05/2026</h4>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="card-modern p-4 text-center">
                    <div class="card-icon mx-auto mb-3">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <h5 class="fw-bold">8º e 9º Ano</h5>
                    <p class="text-muted mb-1">Segunda-feira</p>
                    <h4 class="text-danger fw-bold">19/05/2026</h4>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="card-modern p-4 text-center">
                    <div class="card-icon mx-auto mb-3">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <h5 class="fw-bold">6º e 7º Ano</h5>
                    <p class="text-muted mb-1">Terça-feira</p>
                    <h4 class="text-danger fw-bold">20/05/2026</h4>
                </div>
            </div>
        </div>

        <!-- Tabela de Horários -->
        <div class="fade-in">
            <h3 class="section-title">Horários dos Jogos</h3>

            <!-- 19/05 - 8º e 9º -->
            <div class="card-modern mt-4 mb-4">
                <div class="card-header">
                    <i class="bi bi-calendar3 me-2"></i>19 de Maio de 2026 — 8º e 9º Ano
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>Horário</th>
                                    <th>Quadra</th>
                                    <th>Modalidade</th>
                                    <th>Equipe 1</th>
                                    <th>VS</th>
                                    <th>Equipe 2</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                try {
                                    $stmt = $pdo->prepare("SELECT * FROM horarios_jogos WHERE data_jogo = '2026-05-19' ORDER BY horario");
                                    $stmt->execute();
                                    $horarios89 = $stmt->fetchAll();
                                    foreach ($horarios89 as $h):
                                        $badgeClass = 'badge-volei';
                                        if (strpos($h['modalidade'], 'Feminino') !== false) $badgeClass = 'badge-handebol-f';
                                        elseif (strpos($h['modalidade'], 'Masculino') !== false) $badgeClass = 'badge-handebol-m';
                                ?>
                                <tr>
                                    <td><strong><?= date('H:i', strtotime($h['horario'])) ?></strong></td>
                                    <td><span class="badge bg-dark"><?= htmlspecialchars($h['quadra']) ?></span></td>
                                    <td><span class="badge badge-modalidade <?= $badgeClass ?>"><?= htmlspecialchars($h['modalidade']) ?></span></td>
                                    <td class="fw-bold"><?= htmlspecialchars($h['turma_1']) ?></td>
                                    <td class="text-center"><span class="badge bg-danger">VS</span></td>
                                    <td class="fw-bold"><?= htmlspecialchars($h['turma_2']) ?></td>
                                </tr>
                                <?php endforeach; } catch(Exception $e) { ?>
                                <tr><td colspan="6" class="text-center text-muted">Horários serão divulgados em breve</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 20/05 - 6º e 7º -->
            <div class="card-modern mb-4">
                <div class="card-header">
                    <i class="bi bi-calendar3 me-2"></i>20 de Maio de 2026 — 6º e 7º Ano
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>Horário</th>
                                    <th>Quadra</th>
                                    <th>Modalidade</th>
                                    <th>Equipe 1</th>
                                    <th>VS</th>
                                    <th>Equipe 2</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                try {
                                    $stmt = $pdo->prepare("SELECT * FROM horarios_jogos WHERE data_jogo = '2026-05-20' ORDER BY horario");
                                    $stmt->execute();
                                    $horarios67 = $stmt->fetchAll();
                                    foreach ($horarios67 as $h):
                                        $badgeClass = 'badge-volei';
                                        if (strpos($h['modalidade'], 'Feminino') !== false) $badgeClass = 'badge-handebol-f';
                                        elseif (strpos($h['modalidade'], 'Masculino') !== false) $badgeClass = 'badge-handebol-m';
                                ?>
                                <tr>
                                    <td><strong><?= date('H:i', strtotime($h['horario'])) ?></strong></td>
                                    <td><span class="badge bg-dark"><?= htmlspecialchars($h['quadra']) ?></span></td>
                                    <td><span class="badge badge-modalidade <?= $badgeClass ?>"><?= htmlspecialchars($h['modalidade']) ?></span></td>
                                    <td class="fw-bold"><?= htmlspecialchars($h['turma_1']) ?></td>
                                    <td class="text-center"><span class="badge bg-danger">VS</span></td>
                                    <td class="fw-bold"><?= htmlspecialchars($h['turma_2']) ?></td>
                                </tr>
                                <?php endforeach; } catch(Exception $e) { ?>
                                <tr><td colspan="6" class="text-center text-muted">Horários serão divulgados em breve</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
