<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-mortarboard me-2"></i>Minha Inscrição</h1>
        <p>Acesse seus dados de inscrição</p>
    </div>
</div>

<section class="section-page">
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                    <span style="font-weight:900;letter-spacing:2px">SESI</span>
                    <span style="color:var(--sport-gold);font-weight:700">&#10005;</span>
                    <span style="color:var(--sport-gold);font-weight:800">SPORT</span>
                </div>
                <h4><i class="bi bi-person-badge me-2"></i>Login do Aluno</h4>
            </div>
            <div class="login-body">
                <div id="login-error" class="alert alert-danger d-none"></div>
                <form id="form-login-aluno" onsubmit="return loginAluno(event)">
                    <div class="mb-3">
                        <label for="login-email" class="form-label">E-mail</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="login-email" name="email" placeholder="seu.email@exemplo.com" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="login-numero" class="form-label">Número da Inscrição</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-hash"></i></span>
                            <input type="text" class="form-control" id="login-numero" name="numero_inscricao" placeholder="SESI-2026-XXXXX" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sesi w-100" id="btn-login-aluno">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Acessar
                    </button>
                </form>
                <hr>
                <div class="text-center">
                    <small class="text-muted">Ainda não se inscreveu?</small><br>
                    <a href="index.php?page=cadastro" class="btn btn-outline-sesi btn-sm mt-2">
                        <i class="bi bi-pencil-square me-2"></i>Fazer Inscrição
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function loginAluno(e) {
    e.preventDefault();
    const btn = document.getElementById('btn-login-aluno');
    const errorDiv = document.getElementById('login-error');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Entrando...';
    errorDiv.classList.add('d-none');

    const formData = new FormData(document.getElementById('form-login-aluno'));

    fetch('index.php?page=api/login-aluno', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.sucesso) {
            window.location.href = data.redirect;
        } else {
            errorDiv.textContent = data.erro;
            errorDiv.classList.remove('d-none');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Acessar';
        }
    })
    .catch(() => {
        errorDiv.textContent = 'Erro de conexão. Tente novamente.';
        errorDiv.classList.remove('d-none');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Acessar';
    });
    return false;
}
</script>
