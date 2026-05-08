<?php
require_once __DIR__ . '/../config/app.php';

class ChatController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function processar() {
        $action = $_GET['action'] ?? $_POST['action'] ?? '';

        switch ($action) {
            case 'enviar':
                $this->enviar();
                break;
            case 'listar':
                $this->listar();
                break;
            default:
                jsonResponse(['erro' => 'Ação não reconhecida'], 400);
        }
    }

    private function enviar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['erro' => 'Método não permitido'], 405);
        }

        $inscricaoId = intval($_POST['inscricao_id'] ?? 0);
        $mensagem = sanitize($_POST['mensagem'] ?? '');
        $remetente = sanitize($_POST['remetente'] ?? '');

        if (!$inscricaoId || !$mensagem || !in_array($remetente, ['aluno', 'professor'])) {
            jsonResponse(['erro' => 'Dados inválidos'], 400);
        }

        if (strlen($mensagem) > 1000) {
            jsonResponse(['erro' => 'Mensagem muito longa (máximo 1000 caracteres)'], 400);
        }

        $professorId = null;
        if ($remetente === 'professor' && isLoggedInProfessor()) {
            $professorId = $_SESSION['professor_id'];
        }

        $stmt = $this->pdo->prepare("INSERT INTO mensagens_chat (inscricao_id, professor_id, remetente, mensagem) VALUES (?, ?, ?, ?)");
        $stmt->execute([$inscricaoId, $professorId, $remetente, $mensagem]);

        jsonResponse(['sucesso' => true]);
    }

    private function listar() {
        $inscricaoId = intval($_GET['inscricao_id'] ?? 0);
        if (!$inscricaoId) jsonResponse(['erro' => 'ID inválido'], 400);

        $stmt = $this->pdo->prepare("SELECT m.*, p.nome as professor_nome FROM mensagens_chat m LEFT JOIN professores p ON m.professor_id = p.id WHERE m.inscricao_id = ? ORDER BY m.criado_em ASC");
        $stmt->execute([$inscricaoId]);
        $mensagens = $stmt->fetchAll();

        // Marcar como lidas
        if (isLoggedInProfessor()) {
            $this->pdo->prepare("UPDATE mensagens_chat SET lida = 1 WHERE inscricao_id = ? AND remetente = 'aluno'")->execute([$inscricaoId]);
        } elseif (isLoggedInAluno()) {
            $this->pdo->prepare("UPDATE mensagens_chat SET lida = 1 WHERE inscricao_id = ? AND remetente = 'professor'")->execute([$inscricaoId]);
        }

        jsonResponse(['mensagens' => $mensagens]);
    }
}
