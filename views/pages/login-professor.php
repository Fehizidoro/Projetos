<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-person-workspace me-2"></i>Área do Professor</h1>
        <p>Acesso exclusivo para professores</p>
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
                <h4><i class="bi bi-shield-lock me-2"></i>Login do Professor</h4>
            </div>
            <div class="login-body">
                <div id="login-prof-error" class="alert alert-danger d-none"></div>
                <form id="form-login-professor" onsubmit="return loginProfessor(event)">
                    <div class="mb-3">
                        <label for="prof-email" class="form-label">E-mail</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="prof-email" name="email" placeholder="professor@sesi.com" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="prof-senha" class="form-label">Senha</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control" id="prof-senha" name="senha" placeholder="Digite sua senha" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sesi w-100" id="btn-login-prof">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                    </button>
                </form>
                <hr>
                <div class="text-center">
                    <small class="text-muted">Acesso exclusivo para professores do SESI.</small>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function loginProfessor(e) {
    e.preventDefault();
    const btn = document.getElementById('btn-login-prof');
    const errorDiv = document.getElementById('login-prof-error');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Entrando...';
    errorDiv.classList.add('d-none');

    const formData = new FormData(document.getElementById('form-login-professor'));

    fetch('index.php?page=api/login-professor', {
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
            btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Entrar';
        }
    })
    .catch(() => {
        errorDiv.textContent = 'Erro de conexão. Tente novamente.';
        errorDiv.classList.remove('d-none');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Entrar';
    });
    return false;
}
</script>
