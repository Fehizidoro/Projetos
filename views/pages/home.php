<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 hero-content">
                <div class="hero-badge mb-3">
                    <i class="bi bi-calendar-event me-2"></i>19 e 20 de Maio de 2026
                </div>
                <h1 class="hero-title mb-3">
                    Interclasse<br>
                    <span style="color: var(--sport-gold);">SESI 2026</span>
                </h1>
                <p class="hero-subtitle mb-4">
                    Parceria Oficial SPORT — O maior evento esportivo estudantil! 
                    Inscreva-se e mostre seu talento nas quadras.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <?php if (isInscricaoAberta()): ?>
                    <a href="index.php?page=cadastro" class="btn btn-light btn-lg fw-bold px-4">
                        <i class="bi bi-pencil-square me-2"></i>Inscreva-se Agora
                    </a>
                    <?php else: ?>
                    <span class="btn btn-secondary btn-lg fw-bold px-4 disabled">
                        <i class="bi bi-lock me-2"></i>Inscrições Encerradas
                    </span>
                    <?php endif; ?>
                    <a href="index.php?page=regras" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-book me-2"></i>Ver Regras
                    </a>
                </div>
                <div class="mt-4 d-flex flex-wrap gap-3">
                    <div class="hero-badge"><i class="bi bi-trophy me-1"></i> Handebol Feminino</div>
                    <div class="hero-badge"><i class="bi bi-trophy me-1"></i> Handebol Masculino</div>
                    <div class="hero-badge"><i class="bi bi-trophy me-1"></i> Vôlei Misto</div>
                </div>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0 hero-content">
                <div class="brand-logos-hero">
                    <div style="background:rgba(255,255,255,.1);backdrop-filter:blur(15px);border-radius:20px;padding:30px;border:1px solid rgba(255,255,255,.2)">
                        <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
                            <span style="font-size:2.5rem;font-weight:900;color:#fff;letter-spacing:3px">SESI</span>
                            <span style="font-size:1.5rem;color:var(--sport-gold);font-weight:700">&#10005;</span>
                            <span style="font-size:2.2rem;font-weight:800;color:var(--sport-gold);letter-spacing:2px">SPORT</span>
                        </div>
                        <p class="mb-0 small opacity-75">Parceria Oficial</p>
                        <hr class="border-light opacity-25 my-3">
                        <p class="mb-0 fw-bold" style="font-size:1.1rem">Ferraz de Vasconcelos - CE 240</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Countdown -->
<?php if (isInscricaoAberta()): ?>
<section class="py-4">
    <div class="container">
        <div class="countdown-container" id="countdown">
            <div class="text-center mb-3">
                <h5 class="fw-bold mb-1"><i class="bi bi-clock me-2"></i>Inscrições abertas até 16/05/2026</h5>
                <p class="mb-0 opacity-75" id="countdown-msg">Garanta sua vaga!</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-3 col-md-2 countdown-box">
                    <div class="countdown-number" id="cd-dias">0</div>
                    <div class="countdown-label">Dias</div>
                </div>
                <div class="col-3 col-md-2 countdown-box">
                    <div class="countdown-number" id="cd-horas">0</div>
                    <div class="countdown-label">Horas</div>
                </div>
                <div class="col-3 col-md-2 countdown-box">
                    <div class="countdown-number" id="cd-minutos">0</div>
                    <div class="countdown-label">Minutos</div>
                </div>
                <div class="col-3 col-md-2 countdown-box">
                    <div class="countdown-number" id="cd-segundos">0</div>
                    <div class="countdown-label">Segundos</div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php else: ?>
<section class="py-4">
    <div class="container">
        <div class="alert alert-inscricao-fechada p-4 text-center">
            <h5 class="fw-bold text-danger mb-2"><i class="bi bi-lock me-2"></i>As inscrições foram encerradas</h5>
            <p class="mb-0">O prazo para inscrições no Interclasse SESI 2026 se encerrou em 16/05/2026.</p>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Modalidades -->
<section class="section-page">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title d-inline-block">Modalidades</h2>
            <p class="text-muted mt-3">Escolha até 2 modalidades para competir</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 fade-in">
                <div class="card-modern text-center p-4">
                    <div class="card-icon mx-auto mb-3" style="background:linear-gradient(135deg,#E91E63,#C2185B)">
                        <i class="bi bi-trophy"></i>
                    </div>
                    <h5 class="fw-bold">Handebol Feminino</h5>
                    <p class="text-muted small mb-3">Goleiro, Armador, Ponta, Pivô</p>
                    <span class="badge badge-modalidade badge-handebol-f">Feminino</span>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="card-modern text-center p-4">
                    <div class="card-icon mx-auto mb-3" style="background:linear-gradient(135deg,#2196F3,#1565C0)">
                        <i class="bi bi-trophy"></i>
                    </div>
                    <h5 class="fw-bold">Handebol Masculino</h5>
                    <p class="text-muted small mb-3">Goleiro, Armador, Ponta, Pivô</p>
                    <span class="badge badge-modalidade badge-handebol-m">Masculino</span>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="card-modern text-center p-4">
                    <div class="card-icon mx-auto mb-3" style="background:linear-gradient(135deg,#4CAF50,#2E7D32)">
                        <i class="bi bi-trophy"></i>
                    </div>
                    <h5 class="fw-bold">Vôlei Misto</h5>
                    <p class="text-muted small mb-3">Levantador, Líbero, Ponteiro, Central, Oposto</p>
                    <span class="badge badge-modalidade badge-volei">Misto</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Datas -->
<section class="section-page bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title d-inline-block">Datas dos Jogos</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5 fade-in">
                <div class="card-modern p-4 text-center">
                    <div class="card-icon mx-auto mb-3">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <h4 class="fw-bold text-danger">19 de Maio</h4>
                    <p class="text-muted mb-2">Segunda-feira</p>
                    <span class="badge bg-dark px-3 py-2">8º e 9º Ano</span>
                </div>
            </div>
            <div class="col-md-5 fade-in">
                <div class="card-modern p-4 text-center">
                    <div class="card-icon mx-auto mb-3">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <h4 class="fw-bold text-danger">20 de Maio</h4>
                    <p class="text-muted mb-2">Terça-feira</p>
                    <span class="badge bg-dark px-3 py-2">6º e 7º Ano</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<?php if (isInscricaoAberta()): ?>
<section class="section-page">
    <div class="container">
        <div class="card-modern p-5 text-center" style="background:linear-gradient(135deg,var(--sesi-red),var(--sesi-red-dark));color:white">
            <h3 class="fw-bold mb-3">Pronto para competir?</h3>
            <p class="opacity-75 mb-4">Inscreva-se agora e faça parte do Interclasse SESI 2026!</p>
            <a href="index.php?page=cadastro" class="btn btn-light btn-lg fw-bold px-5">
                <i class="bi bi-pencil-square me-2"></i>Fazer Inscrição
            </a>
        </div>
    </div>
</section>
<?php endif; ?>
