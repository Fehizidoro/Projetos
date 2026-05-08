<?php
session_start();

define('APP_NAME', 'Interclasse SESI 2026');
define('APP_URL', 'http://localhost:8080');
define('APP_VERSION', '1.0.0');

define('DATA_LIMITE_INSCRICAO', '2026-05-16 23:59:59');
define('DATA_JOGOS_8_9', '2026-05-19');
define('DATA_JOGOS_6_7', '2026-05-20');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_MODALIDADES', 2);

// Series/Turmas disponíveis
define('SERIES_TURMAS', [
    '6º A', '6º B', '6º C',
    '7º A', '7º B', '7º C',
    '8º A', '8º B', '8º C',
    '9º A', '9º B', '9º C'
]);

// Modalidades
define('MODALIDADES', [
    'Handebol Feminino',
    'Handebol Masculino',
    'Vôlei Misto'
]);

// Posições por modalidade
define('POSICOES', [
    'Handebol Feminino' => ['Goleiro', 'Armador', 'Ponta', 'Pivô', 'Qualquer posição'],
    'Handebol Masculino' => ['Goleiro', 'Armador', 'Ponta', 'Pivô', 'Qualquer posição'],
    'Vôlei Misto' => ['Levantador', 'Líbero', 'Ponteiro', 'Central', 'Oposto', 'Qualquer posição']
]);

// Funções auxiliares
function isInscricaoAberta() {
    return strtotime(DATA_LIMITE_INSCRICAO) > time();
}

function gerarNumeroInscricao() {
    return 'SESI-' . date('Y') . '-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function isLoggedInProfessor() {
    return isset($_SESSION['professor_id']);
}

function isLoggedInAluno() {
    return isset($_SESSION['inscricao_id']);
}

function tempoRestante() {
    $limite = strtotime(DATA_LIMITE_INSCRICAO);
    $agora = time();
    $diff = $limite - $agora;
    if ($diff <= 0) return ['dias' => 0, 'horas' => 0, 'minutos' => 0, 'segundos' => 0, 'encerrado' => true];
    return [
        'dias' => floor($diff / 86400),
        'horas' => floor(($diff % 86400) / 3600),
        'minutos' => floor(($diff % 3600) / 60),
        'segundos' => $diff % 60,
        'encerrado' => false
    ];
}

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
