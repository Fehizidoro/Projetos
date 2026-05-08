<?php
require_once __DIR__ . '/../config/app.php';

class EscalacaoController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function processar() {
        if (!isLoggedInProfessor()) {
            jsonResponse(['erro' => 'Não autorizado'], 401);
        }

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
        $inscricaoId = intval($_POST['inscricao_id'] ?? 0);
        $modalidade = sanitize($_POST['modalidade'] ?? '');
        $posicaoOficial = sanitize($_POST['posicao_oficial'] ?? '');
        $tipo = sanitize($_POST['tipo'] ?? 'reserva');

        if (!$inscricaoId || !$modalidade) {
            jsonResponse(['erro' => 'Dados inválidos'], 400);
        }

        // Verificar se já existe
        $stmt = $this->pdo->prepare("SELECT id FROM escalacoes WHERE inscricao_id = ? AND modalidade = ?");
        $stmt->execute([$inscricaoId, $modalidade]);
        $existing = $stmt->fetch();

        if ($existing) {
            $stmt = $this->pdo->prepare("UPDATE escalacoes SET posicao_oficial = ?, tipo = ?, professor_id = ? WHERE id = ?");
            $stmt->execute([$posicaoOficial, $tipo, $_SESSION['professor_id'], $existing['id']]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO escalacoes (inscricao_id, modalidade, posicao_oficial, tipo, professor_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$inscricaoId, $modalidade, $posicaoOficial, $tipo, $_SESSION['professor_id']]);
        }

        jsonResponse(['sucesso' => true]);
    }

    private function listar() {
        $modalidade = sanitize($_GET['modalidade'] ?? '');
        $turma = sanitize($_GET['turma'] ?? '');

        $sql = "SELECT e.*, i.nome_completo, i.serie_turma, i.posicao_preferida_1, i.posicao_preferida_2 
                FROM escalacoes e 
                JOIN inscricoes i ON e.inscricao_id = i.id 
                WHERE i.status = 'ativa'";
        $params = [];

        if ($modalidade) {
            $sql .= " AND e.modalidade = ?";
            $params[] = $modalidade;
        }
        if ($turma) {
            $sql .= " AND i.serie_turma = ?";
            $params[] = $turma;
        }

        $sql .= " ORDER BY e.tipo ASC, i.nome_completo";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        jsonResponse(['escalacoes' => $stmt->fetchAll()]);
    }

    private function excluir() {
        $id = intval($_POST['id'] ?? 0);
        if (!$id) jsonResponse(['erro' => 'ID inválido'], 400);

        $this->pdo->prepare("DELETE FROM escalacoes WHERE id = ?")->execute([$id]);
        jsonResponse(['sucesso' => true]);
    }
}
