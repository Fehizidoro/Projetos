<?php
require_once __DIR__ . '/../config/app.php';

class HorariosController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function processar() {
        $action = $_GET['action'] ?? $_POST['action'] ?? '';

        switch ($action) {
            case 'salvar':
                $this->salvar();
                break;
            case 'listar':
                $this->listar();
                break;
            case 'excluir':
                $this->excluir();
                break;
            default:
                jsonResponse(['erro' => 'Ação não reconhecida'], 400);
        }
    }

    private function salvar() {
        if (!isLoggedInProfessor()) {
            jsonResponse(['erro' => 'Não autorizado'], 401);
        }

        $dataJogo = sanitize($_POST['data_jogo'] ?? '');
        $horario = sanitize($_POST['horario'] ?? '');
        $quadra = sanitize($_POST['quadra'] ?? '');
        $modalidade = sanitize($_POST['modalidade'] ?? '');
        $turma1 = sanitize($_POST['turma_1'] ?? '');
        $turma2 = sanitize($_POST['turma_2'] ?? '');
        $observacao = sanitize($_POST['observacao'] ?? '');

        if (!$dataJogo || !$horario || !$quadra || !$modalidade || !$turma1 || !$turma2) {
            jsonResponse(['erro' => 'Preencha todos os campos obrigatórios'], 400);
        }

        $id = intval($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $this->pdo->prepare("UPDATE horarios_jogos SET data_jogo=?, horario=?, quadra=?, modalidade=?, turma_1=?, turma_2=?, observacao=? WHERE id=?");
            $stmt->execute([$dataJogo, $horario, $quadra, $modalidade, $turma1, $turma2, $observacao, $id]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO horarios_jogos (data_jogo, horario, quadra, modalidade, turma_1, turma_2, observacao) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$dataJogo, $horario, $quadra, $modalidade, $turma1, $turma2, $observacao]);
        }

        jsonResponse(['sucesso' => true]);
    }

    private function listar() {
        $stmt = $this->pdo->query("SELECT * FROM horarios_jogos ORDER BY data_jogo, horario");
        jsonResponse(['horarios' => $stmt->fetchAll()]);
    }

    private function excluir() {
        if (!isLoggedInProfessor()) {
            jsonResponse(['erro' => 'Não autorizado'], 401);
        }
        $id = intval($_POST['id'] ?? 0);
        if (!$id) jsonResponse(['erro' => 'ID inválido'], 400);

        $this->pdo->prepare("DELETE FROM horarios_jogos WHERE id = ?")->execute([$id]);
        jsonResponse(['sucesso' => true]);
    }
}
