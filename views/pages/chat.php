<?php
$inscricao = null;
if (isLoggedInAluno()) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM inscricoes WHERE id = ?");
        $stmt->execute([$_SESSION['inscricao_id']]);
        $inscricao = $stmt->fetch();
    } catch (Exception $e) {}
}
if (!$inscricao && !isLoggedInProfessor()) {
    redirect('index.php?page=login-aluno');
}
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-chat-dots me-2"></i>Chat com Professor</h1>
        <p><?= $inscricao ? 'Envie mensagens para seu professor' : 'Responda as mensagens dos alunos' ?></p>
    </div>
</div>

<section class="section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card-modern overflow-hidden">
                    <!-- Chat Header -->
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bi bi-chat-dots me-2"></i>
                            <?php if ($inscricao): ?>
                                Conversa com Professor
                            <?php else: ?>
                                Chat - Painel Professor
                            <?php endif; ?>
                        </span>
                        <?php if ($inscricao): ?>
                        <span class="badge bg-light text-dark"><?= htmlspecialchars($inscricao['nome_completo']) ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Chat Body -->
                    <div class="chat-container">
                        <div class="chat-messages" id="chat-messages">
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-chat-dots" style="font-size:3rem;opacity:.3"></i>
                                <p class="mt-2">Carregando mensagens...</p>
                            </div>
                        </div>

                        <div class="chat-input-area">
                            <input type="text" id="chat-input" placeholder="Digite sua mensagem..." maxlength="1000"
                                onkeypress="if(event.key==='Enter') <?= $inscricao ? "sendMessage({$inscricao['id']}, 'aluno')" : '' ?>">
                            <?php if ($inscricao): ?>
                            <button class="btn btn-sesi" onclick="sendMessage(<?= $inscricao['id'] ?>, 'aluno')">
                                <i class="bi bi-send"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if ($inscricao): ?>
                <div class="text-center mt-3">
                    <a href="index.php?page=minha-inscricao" class="btn btn-outline-sesi">
                        <i class="bi bi-arrow-left me-2"></i>Voltar para Minha Inscrição
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if ($inscricao): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    startChatRefresh(<?= $inscricao['id'] ?>);
});
window.addEventListener('beforeunload', stopChatRefresh);
</script>
<?php endif; ?>
