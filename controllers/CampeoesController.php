<?php
require_once __DIR__ . '/../config/app.php';

class CampeoesController {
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

        $modalidade = sanitize($_POST['modalidade'] ?? '');
        $equipe = sanitize($_POST['equipe_campea'] ?? '');
        $serie = sanitize($_POST['serie'] ?? '');

        if (!$modalidade || !$equipe || !$serie) {
            jsonResponse(['erro' => 'Preencha todos os campos'], 400);
        }

        $fotoPath = null;
        if (isset($_FILES['foto_equipe']) && $_FILES['foto_equipe']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['foto_equipe']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array(strtolower($ext), $allowed)) {
                $fotoPath = 'uploads/campeoes_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['foto_equipe']['tmp_name'], __DIR__ . '/../' . $fotoPath);
            }
        }

        $id = intval($_POST['id'] ?? 0);
        if ($id) {
            $sql = "UPDATE campeoes SET modalidade = ?, equipe_campea = ?, serie = ?";
            $params = [$modalidade, $equipe, $serie];
            if ($fotoPath) {
                $sql .= ", foto_equipe = ?";
                $params[] = $fotoPath;
            }
            $sql .= " WHERE id = ?";
            $params[] = $id;
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO campeoes (modalidade, equipe_campea, serie, foto_equipe) VALUES (?, ?, ?, ?)");
            $stmt->execute([$modalidade, $equipe, $serie, $fotoPath]);
        }

        jsonResponse(['sucesso' => true]);
    }

    private function listar() {
        $stmt = $this->pdo->query("SELECT * FROM campeoes WHERE ano = 2026 ORDER BY modalidade");
        jsonResponse(['campeoes' => $stmt->fetchAll()]);
    }

    private function excluir() {
        if (!isLoggedInProfessor()) {
            jsonResponse(['erro' => 'Não autorizado'], 401);
        }
        $id = intval($_POST['id'] ?? 0);
        if (!$id) jsonResponse(['erro' => 'ID inválido'], 400);

        $this->pdo->prepare("DELETE FROM campeoes WHERE id = ?")->execute([$id]);
        jsonResponse(['sucesso' => true]);
    }
}
