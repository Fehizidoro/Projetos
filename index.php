<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';

$pages_validas = [
    'home', 'sobre', 'datas', 'regras', 'regulamento', 'condutas',
    'protagonismo', 'como-se-preparar', 'cadastro', 'minha-inscricao',
    'chat', 'login-professor', 'painel-professor', 'campeoes',
    'login-aluno', 'sucesso-inscricao', 'logout'
];

// Rotas de API
if (strpos($page, 'api/') === 0) {
    $api_route = str_replace('api/', '', $page);
    switch ($api_route) {
        case 'cadastro':
            require_once __DIR__ . '/controllers/InscricaoController.php';
            $controller = new InscricaoController($pdo);
            $controller->processar();
            break;
        case 'login-professor':
            require_once __DIR__ . '/controllers/ProfessorController.php';
            $controller = new ProfessorController($pdo);
            $controller->login();
            break;
        case 'login-aluno':
            require_once __DIR__ . '/controllers/InscricaoController.php';
            $controller = new InscricaoController($pdo);
            $controller->loginAluno();
            break;
        case 'chat':
            require_once __DIR__ . '/controllers/ChatController.php';
            $controller = new ChatController($pdo);
            $controller->processar();
            break;
        case 'campeoes':
            require_once __DIR__ . '/controllers/CampeoesController.php';
            $controller = new CampeoesController($pdo);
            $controller->processar();
            break;
        case 'painel':
            require_once __DIR__ . '/controllers/ProfessorController.php';
            $controller = new ProfessorController($pdo);
            $controller->processar();
            break;
        case 'escalacao':
            require_once __DIR__ . '/controllers/EscalacaoController.php';
            $controller = new EscalacaoController($pdo);
            $controller->processar();
            break;
        case 'horarios':
            require_once __DIR__ . '/controllers/HorariosController.php';
            $controller = new HorariosController($pdo);
            $controller->processar();
            break;
        case 'atualizar-inscricao':
            require_once __DIR__ . '/controllers/InscricaoController.php';
            $controller = new InscricaoController($pdo);
            $controller->atualizar();
            break;
        default:
            jsonResponse(['erro' => 'Rota não encontrada'], 404);
    }
    exit;
}

// Logout
if ($page === 'logout') {
    session_destroy();
    redirect('index.php?page=home');
}

// Verificar proteção do painel
if ($page === 'painel-professor' && !isLoggedInProfessor()) {
    redirect('index.php?page=login-professor');
}
if (in_array($page, ['minha-inscricao', 'chat']) && !isLoggedInAluno() && !isLoggedInProfessor()) {
    redirect('index.php?page=login-aluno');
}

if (!in_array($page, $pages_validas)) {
    $page = 'home';
}

$page_file = __DIR__ . '/views/pages/' . $page . '.php';
if (!file_exists($page_file)) {
    $page_file = __DIR__ . '/views/pages/home.php';
}

require_once __DIR__ . '/includes/header.php';
require_once $page_file;
require_once __DIR__ . '/includes/footer.php';
