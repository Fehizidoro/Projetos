<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Loading Screen -->
    <div id="loading-screen">
        <div class="loading-content">
            <div class="spinner-border text-danger" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="mt-3 fw-bold text-danger">Carregando Interclasse SESI 2026...</p>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-sesi sticky-top shadow">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php?page=home">
                <div class="brand-logos">
                    <span class="brand-sesi">SESI</span>
                    <span class="brand-x">&#10005;</span>
                    <span class="brand-sport">SPORT</span>
                </div>
                <span class="brand-title d-none d-md-inline">Interclasse 2026</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link <?= $page === 'home' ? 'active' : '' ?>" href="index.php?page=home"><i class="bi bi-house-door"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= $page === 'sobre' ? 'active' : '' ?>" href="index.php?page=sobre"><i class="bi bi-info-circle"></i> Sobre</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= in_array($page, ['regras','regulamento','condutas','protagonismo']) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-book"></i> Documentos
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="index.php?page=regras">Regras</a></li>
                            <li><a class="dropdown-item" href="index.php?page=regulamento">Regulamento</a></li>
                            <li><a class="dropdown-item" href="index.php?page=condutas">Condutas</a></li>
                            <li><a class="dropdown-item" href="index.php?page=protagonismo">Protagonismo</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link <?= $page === 'datas' ? 'active' : '' ?>" href="index.php?page=datas"><i class="bi bi-calendar-event"></i> Datas</a></li>
                    <li class="nav-item"><a class="nav-link <?= $page === 'como-se-preparar' ? 'active' : '' ?>" href="index.php?page=como-se-preparar"><i class="bi bi-lightning"></i> Preparação</a></li>
                    <li class="nav-item"><a class="nav-link <?= $page === 'campeoes' ? 'active' : '' ?>" href="index.php?page=campeoes"><i class="bi bi-trophy"></i> Campeões</a></li>
                    <?php if (isInscricaoAberta()): ?>
                    <li class="nav-item">
                        <a class="nav-link btn-cadastro-nav <?= $page === 'cadastro' ? 'active' : '' ?>" href="index.php?page=cadastro">
                            <i class="bi bi-pencil-square"></i> Inscreva-se
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (isLoggedInAluno()): ?>
                    <li class="nav-item"><a class="nav-link <?= $page === 'minha-inscricao' ? 'active' : '' ?>" href="index.php?page=minha-inscricao"><i class="bi bi-person-badge"></i> Minha Inscrição</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=logout"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    <?php elseif (isLoggedInProfessor()): ?>
                    <li class="nav-item"><a class="nav-link <?= $page === 'painel-professor' ? 'active' : '' ?>" href="index.php?page=painel-professor"><i class="bi bi-speedometer2"></i> Painel</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=logout"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> Login
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?page=login-aluno"><i class="bi bi-mortarboard"></i> Aluno</a></li>
                            <li><a class="dropdown-item" href="index.php?page=login-professor"><i class="bi bi-person-workspace"></i> Professor</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main>
