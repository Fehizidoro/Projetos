<?php
$inscricao = null;
if (isLoggedInAluno()) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM inscricoes WHERE id = ?");
        $stmt->execute([$_SESSION['inscricao_id']]);
        $inscricao = $stmt->fetch();
    } catch (Exception $e) {}
}
if (!$inscricao) {
    redirect('index.php?page=login-aluno');
}
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-person-badge me-2"></i>Minha Inscrição</h1>
        <p>Bem-vindo(a), <?= htmlspecialchars($inscricao['nome_completo']) ?>!</p>
    </div>
</div>

<section class="section-page">
    <div class="container">
        <div class="row g-4">
            <!-- Dados da Inscrição -->
            <div class="col-lg-8 fade-in">
                <div class="card-modern">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-file-person me-2"></i>Dados da Inscrição</span>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i><?= ucfirst($inscricao['status']) ?></span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small">Nº Inscrição</label>
                                <p class="fw-bold text-danger fs-5"><?= htmlspecialchars($inscricao['numero_inscricao']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small">Data da Inscrição</label>
                                <p class="fw-bold"><?= date('d/m/Y H:i', strtotime($inscricao['criado_em'])) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small">Nome Completo</label>
                                <p class="fw-bold"><?= htmlspecialchars($inscricao['nome_completo']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small">Série/Turma</label>
                                <p class="fw-bold"><?= htmlspecialchars($inscricao['serie_turma']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small">E-mail</label>
                                <p class="fw-bold"><?= htmlspecialchars($inscricao['email']) ?></p>
                            </div>
                            <div class="col-12"><hr></div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small">Modalidade 1</label>
                                <?php
                                $bc1 = 'badge-volei';
                                if (strpos($inscricao['modalidade_1'], 'Feminino') !== false) $bc1 = 'badge-handebol-f';
                                elseif (strpos($inscricao['modalidade_1'], 'Masculino') !== false) $bc1 = 'badge-handebol-m';
                                ?>
                                <p><span class="badge badge-modalidade <?= $bc1 ?>"><?= htmlspecialchars($inscricao['modalidade_1']) ?></span></p>
                                <?php if ($inscricao['posicao_preferida_1']): ?>
                                <small class="text-muted">Posição sugerida: <?= htmlspecialchars($inscricao['posicao_preferida_1']) ?></small>
                                <?php endif; ?>
                            </div>
                            <?php if ($inscricao['modalidade_2']): ?>
                            <div class="col-md-6">
                                <label class="form-label text-muted small">Modalidade 2</label>
                                <?php
                                $bc2 = 'badge-volei';
                                if (strpos($inscricao['modalidade_2'], 'Feminino') !== false) $bc2 = 'badge-handebol-f';
                                elseif (strpos($inscricao['modalidade_2'], 'Masculino') !== false) $bc2 = 'badge-handebol-m';
                                ?>
                                <p><span class="badge badge-modalidade <?= $bc2 ?>"><?= htmlspecialchars($inscricao['modalidade_2']) ?></span></p>
                                <?php if ($inscricao['posicao_preferida_2']): ?>
                                <small class="text-muted">Posição sugerida: <?= htmlspecialchars($inscricao['posicao_preferida_2']) ?></small>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($inscricao['possui_problema_saude']): ?>
                        <hr>
                        <h6 class="fw-bold text-danger"><i class="bi bi-heart-pulse me-2"></i>Informações de Saúde</h6>
                        <div class="row g-2 mt-2">
                            <div class="col-md-6">
                                <small class="text-muted">Problema:</small>
                                <p class="fw-bold"><?= htmlspecialchars($inscricao['problema_saude']) ?></p>
                            </div>
                            <?php if ($inscricao['usa_medicamentos']): ?>
                            <div class="col-md-6">
                                <small class="text-muted">Medicamentos:</small>
                                <p class="fw-bold"><?= htmlspecialchars($inscricao['medicamentos']) ?></p>
                            </div>
                            <?php endif; ?>
                            <div class="col-md-6">
                                <small class="text-muted">Contato Emergência:</small>
                                <p class="fw-bold"><?= htmlspecialchars($inscricao['contato_emergencia']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Telefone:</small>
                                <p class="fw-bold"><?= htmlspecialchars($inscricao['telefone_emergencia']) ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Atualizar Informações -->
                <div class="card-modern mt-4">
                    <div class="card-header">
                        <i class="bi bi-pencil me-2"></i>Atualizar Informações
                    </div>
                    <div class="card-body">
                        <form id="form-atualizar" onsubmit="return atualizarInscricao(event)">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="upd-contato" class="form-label">Contato de Emergência</label>
                                    <input type="text" class="form-control" id="upd-contato" name="contato_emergencia" value="<?= htmlspecialchars($inscricao['contato_emergencia'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="upd-telefone" class="form-label">Telefone de Emergência</label>
                                    <input type="tel" class="form-control" id="upd-telefone" name="telefone_emergencia" value="<?= htmlspecialchars($inscricao['telefone_emergencia'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label for="upd-obs" class="form-label">Observações de Saúde</label>
                                    <textarea class="form-control" id="upd-obs" name="observacoes_saude" rows="2"><?= htmlspecialchars($inscricao['observacoes_saude'] ?? '') ?></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-sesi mt-3" id="btn-atualizar">
                                <i class="bi bi-save me-2"></i>Salvar Alterações
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 fade-in">
                <div class="card-modern p-4 mb-4">
                    <h6 class="fw-bold text-danger mb-3"><i class="bi bi-calendar me-2"></i>Data do Seu Jogo</h6>
                    <?php
                    $serie_num = intval($inscricao['serie_turma']);
                    $dataJogo = ($serie_num >= 8) ? '19/05/2026 (Segunda)' : '20/05/2026 (Terça)';
                    $seriesJogo = ($serie_num >= 8) ? '8º e 9º Ano' : '6º e 7º Ano';
                    ?>
                    <div class="text-center">
                        <h4 class="fw-bold text-danger"><?= $dataJogo ?></h4>
                        <span class="badge bg-dark px-3 py-2"><?= $seriesJogo ?></span>
                    </div>
                </div>

                <div class="card-modern p-4 mb-4">
                    <h6 class="fw-bold text-danger mb-3"><i class="bi bi-check-circle me-2"></i>Status</h6>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-success">Inscrição Ativa</span>
                    </div>
                    <small class="text-muted">Aceite de responsabilidade: <?= $inscricao['aceite_responsabilidade'] ? '<span class="text-success fw-bold">Confirmado</span>' : '<span class="text-danger">Pendente</span>' ?></small>
                </div>

                <div class="d-grid gap-2">
                    <button onclick="window.print()" class="btn btn-outline-sesi">
                        <i class="bi bi-printer me-2"></i>Imprimir Comprovante
                    </button>
                    <a href="index.php?page=chat" class="btn btn-outline-sesi">
                        <i class="bi bi-chat-dots me-2"></i>Chat com Professor
                    </a>
                    <a href="index.php?page=regras" class="btn btn-outline-sesi">
                        <i class="bi bi-book me-2"></i>Ver Regras
                    </a>
                    <a href="index.php?page=logout" class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-2"></i>Sair
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function atualizarInscricao(e) {
    e.preventDefault();
    const btn = document.getElementById('btn-atualizar');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Salvando...';

    const formData = new FormData(document.getElementById('form-atualizar'));

    fetch('index.php?page=api/atualizar-inscricao', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.sucesso) {
            showToast('Informações atualizadas com sucesso!');
        } else {
            showToast(data.erro || 'Erro ao atualizar', 'error');
        }
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save me-2"></i>Salvar Alterações';
    })
    .catch(() => {
        showToast('Erro de conexão', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save me-2"></i>Salvar Alterações';
    });
    return false;
}
</script>
