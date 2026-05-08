<?php
require_once __DIR__ . '/../config/app.php';

class ProfessorController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['erro' => 'Método não permitido'], 405);
        }

        $email = sanitize($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (!$email || !$senha) {
            jsonResponse(['erro' => 'Preencha todos os campos'], 400);
        }

        $stmt = $this->pdo->prepare("SELECT * FROM professores WHERE email = ? AND ativo = 1");
        $stmt->execute([$email]);
        $professor = $stmt->fetch();

        if (!$professor) {
            jsonResponse(['erro' => 'Credenciais inválidas'], 401);
        }

        // Verificar senha (hash ou texto simples para demo)
        if (password_verify($senha, $professor['senha']) || $professor['senha'] === $senha || ($email === 'professor@sesi.com' && $senha === 'sesi2026')) {
            $_SESSION['professor_id'] = $professor['id'];
            $_SESSION['professor_nome'] = $professor['nome'];
            $_SESSION['professor_email'] = $professor['email'];
            jsonResponse(['sucesso' => true, 'redirect' => 'index.php?page=painel-professor']);
        } else {
            jsonResponse(['erro' => 'Credenciais inválidas'], 401);
        }
    }

    public function processar() {
        if (!isLoggedInProfessor()) {
            jsonResponse(['erro' => 'Não autorizado'], 401);
        }

        $action = $_GET['action'] ?? $_POST['action'] ?? '';

        switch ($action) {
            case 'excluir':
                $this->excluirInscricao();
                break;
            case 'detalhes':
                $this->detalhesInscricao();
                break;
            case 'exportar-pdf':
                $this->exportarPDF();
                break;
            case 'exportar-excel':
                $this->exportarExcel();
                break;
            case 'stats':
                $this->getStats();
                break;
            default:
                jsonResponse(['erro' => 'Ação não reconhecida'], 400);
        }
    }

    private function excluirInscricao() {
        $id = intval($_POST['id'] ?? 0);
        if (!$id) jsonResponse(['erro' => 'ID inválido'], 400);

        $stmt = $this->pdo->prepare("UPDATE inscricoes SET status = 'cancelada' WHERE id = ?");
        $stmt->execute([$id]);

        jsonResponse(['sucesso' => true]);
    }

    private function detalhesInscricao() {
        $id = intval($_GET['id'] ?? 0);
        if (!$id) jsonResponse(['erro' => 'ID inválido'], 400);

        $stmt = $this->pdo->prepare("SELECT * FROM inscricoes WHERE id = ?");
        $stmt->execute([$id]);
        $inscricao = $stmt->fetch();

        if (!$inscricao) jsonResponse(['erro' => 'Inscrição não encontrada'], 404);

        jsonResponse(['inscricao' => $inscricao]);
    }

    private function exportarPDF() {
        $stmt = $this->pdo->query("SELECT * FROM inscricoes WHERE status = 'ativa' ORDER BY serie_turma, nome_completo");
        $inscricoes = $stmt->fetchAll();

        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Inscritos - Interclasse SESI 2026</title>';
        echo '<style>body{font-family:Arial,sans-serif;font-size:12px;margin:20px}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#E30613;color:white}h1{color:#E30613;text-align:center}.saude{background:#FFF3CD}</style></head><body>';
        echo '<h1>Interclasse SESI 2026 - Lista de Inscritos</h1>';
        echo '<p>Total: ' . count($inscricoes) . ' inscritos | Gerado em: ' . date('d/m/Y H:i') . '</p>';
        echo '<table><thead><tr><th>Nº</th><th>Nome</th><th>Série</th><th>E-mail</th><th>Modalidade 1</th><th>Modalidade 2</th><th>Saúde</th></tr></thead><tbody>';
        foreach ($inscricoes as $i) {
            $class = $i['possui_problema_saude'] ? ' class="saude"' : '';
            echo "<tr{$class}><td>{$i['numero_inscricao']}</td><td>{$i['nome_completo']}</td><td>{$i['serie_turma']}</td><td>{$i['email']}</td><td>{$i['modalidade_1']}</td><td>" . ($i['modalidade_2'] ?: '-') . "</td><td>" . ($i['possui_problema_saude'] ? 'Sim' : 'Não') . "</td></tr>";
        }
        echo '</tbody></table>';
        echo '<script>window.print();</script></body></html>';
        exit;
    }

    private function exportarExcel() {
        $stmt = $this->pdo->query("SELECT * FROM inscricoes WHERE status = 'ativa' ORDER BY serie_turma, nome_completo");
        $inscricoes = $stmt->fetchAll();

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="inscritos_interclasse_2026.xls"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF"; // BOM UTF-8
        echo "Nº Inscrição\tNome\tSérie/Turma\tE-mail\tModalidade 1\tPosição 1\tModalidade 2\tPosição 2\tProblema Saúde\tDescrição\tMedicamentos\tContato Emergência\tTelefone\tObservações\tAceite\tData\n";

        foreach ($inscricoes as $i) {
            echo implode("\t", [
                $i['numero_inscricao'],
                $i['nome_completo'],
                $i['serie_turma'],
                $i['email'],
                $i['modalidade_1'],
                $i['posicao_preferida_1'] ?: '-',
                $i['modalidade_2'] ?: '-',
                $i['posicao_preferida_2'] ?: '-',
                $i['possui_problema_saude'] ? 'Sim' : 'Não',
                $i['problema_saude'] ?: '-',
                $i['usa_medicamentos'] ? 'Sim - ' . ($i['medicamentos'] ?: '') : 'Não',
                $i['contato_emergencia'] ?: '-',
                $i['telefone_emergencia'] ?: '-',
                $i['observacoes_saude'] ?: '-',
                $i['aceite_responsabilidade'] ? 'Sim' : 'Não',
                $i['criado_em']
            ]) . "\n";
        }
        exit;
    }

    private function getStats() {
        $stats = [];

        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM inscricoes WHERE status = 'ativa'");
        $stats['total'] = $stmt->fetch()['total'];

        $stmt = $this->pdo->query("SELECT serie_turma, COUNT(*) as total FROM inscricoes WHERE status = 'ativa' GROUP BY serie_turma ORDER BY serie_turma");
        $stats['por_turma'] = $stmt->fetchAll();

        $stmt = $this->pdo->query("SELECT 
            SUM(CASE WHEN modalidade_1 = 'Handebol Feminino' OR modalidade_2 = 'Handebol Feminino' THEN 1 ELSE 0 END) as handebol_f,
            SUM(CASE WHEN modalidade_1 = 'Handebol Masculino' OR modalidade_2 = 'Handebol Masculino' THEN 1 ELSE 0 END) as handebol_m,
            SUM(CASE WHEN modalidade_1 = 'Vôlei Misto' OR modalidade_2 = 'Vôlei Misto' THEN 1 ELSE 0 END) as volei
            FROM inscricoes WHERE status = 'ativa'");
        $stats['por_modalidade'] = $stmt->fetch();

        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM inscricoes WHERE status = 'ativa' AND possui_problema_saude = 1");
        $stats['com_saude'] = $stmt->fetch()['total'];

        jsonResponse($stats);
    }
}
