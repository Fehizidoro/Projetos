<?php
require_once __DIR__ . '/../config/app.php';

class InscricaoController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function processar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['erro' => 'Método não permitido'], 405);
        }

        if (!isInscricaoAberta()) {
            jsonResponse(['erro' => 'As inscrições foram encerradas.'], 400);
        }

        $nome = sanitize($_POST['nome_completo'] ?? '');
        $serie = sanitize($_POST['serie_turma'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $mod1 = sanitize($_POST['modalidade_1'] ?? '');
        $mod2 = sanitize($_POST['modalidade_2'] ?? '');
        $pos1 = sanitize($_POST['posicao_preferida_1'] ?? '');
        $pos2 = sanitize($_POST['posicao_preferida_2'] ?? '');
        $temSaude = intval($_POST['possui_problema_saude'] ?? 0);
        $problema = sanitize($_POST['problema_saude'] ?? '');
        $usaMed = intval($_POST['usa_medicamentos'] ?? 0);
        $medicamentos = sanitize($_POST['medicamentos'] ?? '');
        $contatoEmerg = sanitize($_POST['contato_emergencia'] ?? '');
        $telEmerg = sanitize($_POST['telefone_emergencia'] ?? '');
        $obsServacoes = sanitize($_POST['observacoes_saude'] ?? '');
        $aceite = intval($_POST['aceite_responsabilidade'] ?? 0);

        // Validações
        if (strlen($nome) < 5) jsonResponse(['erro' => 'Nome completo inválido'], 400);
        if (!in_array($serie, SERIES_TURMAS)) jsonResponse(['erro' => 'Série/turma inválida'], 400);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(['erro' => 'E-mail inválido'], 400);
        if (!in_array($mod1, MODALIDADES)) jsonResponse(['erro' => 'Modalidade 1 inválida'], 400);
        if ($mod2 && !in_array($mod2, MODALIDADES)) jsonResponse(['erro' => 'Modalidade 2 inválida'], 400);
        if ($mod1 === $mod2) $mod2 = '';
        if (!$aceite) jsonResponse(['erro' => 'Aceite de responsabilidade obrigatório'], 400);

        // Verificar duplicidade
        $stmt = $this->pdo->prepare("SELECT id FROM inscricoes WHERE email = ? AND status = 'ativa'");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            jsonResponse(['erro' => 'Este e-mail já possui uma inscrição ativa.'], 400);
        }

        $numero = gerarNumeroInscricao();
        // Garantir unicidade
        $stmt = $this->pdo->prepare("SELECT id FROM inscricoes WHERE numero_inscricao = ?");
        $stmt->execute([$numero]);
        while ($stmt->fetch()) {
            $numero = gerarNumeroInscricao();
            $stmt->execute([$numero]);
        }

        $sql = "INSERT INTO inscricoes (numero_inscricao, nome_completo, serie_turma, email, 
                modalidade_1, modalidade_2, posicao_preferida_1, posicao_preferida_2,
                possui_problema_saude, problema_saude, usa_medicamentos, medicamentos,
                contato_emergencia, telefone_emergencia, observacoes_saude, aceite_responsabilidade)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $numero, $nome, $serie, $email,
            $mod1, $mod2 ?: null, $pos1 ?: null, $pos2 ?: null,
            $temSaude, $problema ?: null, $usaMed, $medicamentos ?: null,
            $contatoEmerg ?: null, $telEmerg ?: null, $obsServacoes ?: null, $aceite
        ]);

        $modalidades = $mod1;
        if ($mod2) $modalidades .= ', ' . $mod2;

        jsonResponse([
            'sucesso' => true,
            'numero_inscricao' => $numero,
            'nome' => $nome,
            'modalidades' => $modalidades,
            'mensagem' => 'Você foi inscrito com sucesso no Interclasse SESI 2026!'
        ]);
    }

    public function loginAluno() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['erro' => 'Método não permitido'], 405);
        }

        $email = sanitize($_POST['email'] ?? '');
        $numero = sanitize($_POST['numero_inscricao'] ?? '');

        if (!$email || !$numero) {
            jsonResponse(['erro' => 'Preencha todos os campos'], 400);
        }

        $stmt = $this->pdo->prepare("SELECT * FROM inscricoes WHERE email = ? AND numero_inscricao = ? AND status = 'ativa'");
        $stmt->execute([$email, $numero]);
        $inscricao = $stmt->fetch();

        if (!$inscricao) {
            jsonResponse(['erro' => 'Dados não encontrados. Verifique o e-mail e número da inscrição.'], 400);
        }

        $_SESSION['inscricao_id'] = $inscricao['id'];
        $_SESSION['inscricao_nome'] = $inscricao['nome_completo'];
        $_SESSION['inscricao_numero'] = $inscricao['numero_inscricao'];

        jsonResponse(['sucesso' => true, 'redirect' => 'index.php?page=minha-inscricao']);
    }

    public function atualizar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['erro' => 'Método não permitido'], 405);
        }

        if (!isLoggedInAluno()) {
            jsonResponse(['erro' => 'Não autorizado'], 401);
        }

        $id = $_SESSION['inscricao_id'];
        $contatoEmerg = sanitize($_POST['contato_emergencia'] ?? '');
        $telEmerg = sanitize($_POST['telefone_emergencia'] ?? '');
        $obsServacoes = sanitize($_POST['observacoes_saude'] ?? '');

        $stmt = $this->pdo->prepare("UPDATE inscricoes SET contato_emergencia = ?, telefone_emergencia = ?, observacoes_saude = ?, atualizado_em = NOW() WHERE id = ?");
        $stmt->execute([$contatoEmerg, $telEmerg, $obsServacoes, $id]);

        jsonResponse(['sucesso' => true, 'mensagem' => 'Informações atualizadas com sucesso!']);
    }
}
