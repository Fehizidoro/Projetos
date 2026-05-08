<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-trophy me-2"></i>Campeões</h1>
        <p>Interclasse SESI 2026</p>
    </div>
</div>

<section class="section-page">
    <div class="container">
        <?php
        $temCampeoes = false;
        try {
            $stmt = $pdo->query("SELECT * FROM campeoes WHERE ano = 2026 ORDER BY modalidade");
            $campeoes = $stmt->fetchAll();
            $temCampeoes = count($campeoes) > 0;
        } catch (Exception $e) {
            $campeoes = [];
        }
        ?>

        <?php if (!$temCampeoes): ?>
        <!-- Antes dos Jogos -->
        <div class="trophy-container fade-in">
            <div class="trophy-icon mb-4">
                <i class="bi bi-trophy"></i>
            </div>
            <div class="mystery-text mb-4">?</div>
            <h3 class="fw-bold text-danger mb-3">Os campeões serão revelados após os jogos.</h3>
            <p class="text-muted">Aguarde os dias 19 e 20 de maio de 2026 para conhecer os vencedores!</p>

            <div class="row g-4 mt-5 justify-content-center">
                <div class="col-md-4">
                    <div class="card-modern p-4 text-center">
                        <i class="bi bi-trophy text-warning" style="font-size:2.5rem"></i>
                        <h5 class="fw-bold mt-3">Handebol Feminino</h5>
                        <p class="text-muted mb-0"><i class="bi bi-question-circle"></i> A definir</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-modern p-4 text-center">
                        <i class="bi bi-trophy text-warning" style="font-size:2.5rem"></i>
                        <h5 class="fw-bold mt-3">Handebol Masculino</h5>
                        <p class="text-muted mb-0"><i class="bi bi-question-circle"></i> A definir</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-modern p-4 text-center">
                        <i class="bi bi-trophy text-warning" style="font-size:2.5rem"></i>
                        <h5 class="fw-bold mt-3">Vôlei Misto</h5>
                        <p class="text-muted mb-0"><i class="bi bi-question-circle"></i> A definir</p>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <!-- Depois dos Jogos -->
        <div class="text-center mb-5">
            <div class="trophy-icon mb-3" style="animation:none">
                <i class="bi bi-trophy"></i>
            </div>
            <h2 class="section-title d-inline-block">Campeões do Interclasse 2026</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($campeoes as $c): ?>
            <div class="col-md-4 fade-in">
                <div class="card-modern text-center overflow-hidden">
                    <?php if ($c['foto_equipe']): ?>
                    <img src="<?= htmlspecialchars($c['foto_equipe']) ?>" alt="Equipe campeã" class="img-fluid" style="max-height:250px;object-fit:cover;width:100%">
                    <?php endif; ?>
                    <div class="p-4">
                        <i class="bi bi-trophy-fill text-warning" style="font-size:2rem"></i>
                        <h5 class="fw-bold mt-2"><?= htmlspecialchars($c['equipe_campea']) ?></h5>
                        <?php
                        $badgeClass = 'badge-volei';
                        if (strpos($c['modalidade'], 'Feminino') !== false) $badgeClass = 'badge-handebol-f';
                        elseif (strpos($c['modalidade'], 'Masculino') !== false) $badgeClass = 'badge-handebol-m';
                        ?>
                        <span class="badge badge-modalidade <?= $badgeClass ?> mb-2"><?= htmlspecialchars($c['modalidade']) ?></span>
                        <p class="text-muted small mb-0"><?= htmlspecialchars($c['serie']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Parceria -->
        <div class="mt-5 text-center fade-in">
            <div class="d-flex align-items-center justify-content-center gap-3">
                <span style="font-size:1.5rem;font-weight:900;color:var(--sesi-red);letter-spacing:3px">SESI</span>
                <span style="font-size:1rem;color:var(--sport-gold);font-weight:700">&#10005;</span>
                <span style="font-size:1.3rem;font-weight:800;color:var(--sport-gold);letter-spacing:2px">SPORT</span>
            </div>
            <p class="text-muted small mt-1">Interclasse SESI 2026 — Parceria Oficial SPORT</p>
        </div>
    </div>
</section>
