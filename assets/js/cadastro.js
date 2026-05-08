// ============================================
// INTERCLASSE SESI 2026 - Sistema de Cadastro
// ============================================

let currentStep = 1;
const totalSteps = 5;

document.addEventListener('DOMContentLoaded', function() {
    showStep(1);
    setupModalidadeListeners();
    setupSaudeListeners();
    setupFormValidation();
});

function showStep(step) {
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    const target = document.getElementById('step-' + step);
    if (target) target.classList.add('active');

    document.querySelectorAll('.progress-step').forEach((el, i) => {
        el.classList.remove('active', 'completed');
        if (i + 1 < step) el.classList.add('completed');
        if (i + 1 === step) el.classList.add('active');
    });

    currentStep = step;
    window.scrollTo({ top: 200, behavior: 'smooth' });
}

function nextStep() {
    if (!validateStep(currentStep)) return;
    if (currentStep < totalSteps) showStep(currentStep + 1);
}

function prevStep() {
    if (currentStep > 1) showStep(currentStep - 1);
}

function validateStep(step) {
    let valid = true;
    const stepEl = document.getElementById('step-' + step);
    if (!stepEl) return true;

    // Clear previous errors
    stepEl.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    stepEl.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

    if (step === 1) {
        const nome = document.getElementById('nome_completo');
        const serie = document.getElementById('serie_turma');
        const email = document.getElementById('email');

        if (!nome.value.trim() || nome.value.trim().length < 5) {
            showFieldError(nome, 'Informe seu nome completo (mínimo 5 caracteres)');
            valid = false;
        }
        if (!serie.value) {
            showFieldError(serie, 'Selecione sua série/turma');
            valid = false;
        }
        if (!email.value.trim() || !isValidEmail(email.value)) {
            showFieldError(email, 'Informe um e-mail válido');
            valid = false;
        }
    }

    if (step === 2) {
        const m1 = document.getElementById('modalidade_1');
        if (!m1.value) {
            showFieldError(m1, 'Selecione pelo menos uma modalidade');
            valid = false;
        }
    }

    if (step === 3) {
        const hasSaude = document.querySelector('input[name="possui_problema_saude"]:checked');
        if (!hasSaude) {
            showToast('Informe se possui problema de saúde', 'error');
            valid = false;
        }
        if (hasSaude && hasSaude.value === '1') {
            const problema = document.getElementById('problema_saude');
            const contato = document.getElementById('contato_emergencia');
            const telefone = document.getElementById('telefone_emergencia');
            if (!problema.value.trim()) {
                showFieldError(problema, 'Descreva o problema de saúde');
                valid = false;
            }
            if (!contato.value.trim()) {
                showFieldError(contato, 'Informe o contato de emergência');
                valid = false;
            }
            if (!telefone.value.trim()) {
                showFieldError(telefone, 'Informe o telefone de emergência');
                valid = false;
            }
        }
    }

    if (step === 4) {
        const aceite = document.getElementById('aceite_responsabilidade');
        if (!aceite.checked) {
            showToast('Você precisa aceitar os termos para continuar', 'error');
            valid = false;
        }
    }

    return valid;
}

function showFieldError(field, message) {
    field.classList.add('is-invalid');
    const feedback = document.createElement('div');
    feedback.className = 'invalid-feedback';
    feedback.textContent = message;
    field.parentNode.appendChild(feedback);
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function setupModalidadeListeners() {
    const m1 = document.getElementById('modalidade_1');
    const m2 = document.getElementById('modalidade_2');
    const pos1Container = document.getElementById('posicao_1_container');
    const pos2Container = document.getElementById('posicao_2_container');

    if (m1) {
        m1.addEventListener('change', function() {
            updatePosicoes('posicao_preferida_1', this.value);
            if (pos1Container) pos1Container.style.display = this.value ? 'block' : 'none';
            // Prevent same modality
            if (m2) {
                Array.from(m2.options).forEach(opt => {
                    opt.disabled = (opt.value === this.value && opt.value !== '');
                });
            }
        });
    }
    if (m2) {
        m2.addEventListener('change', function() {
            updatePosicoes('posicao_preferida_2', this.value);
            if (pos2Container) pos2Container.style.display = this.value ? 'block' : 'none';
        });
    }
}

function updatePosicoes(selectId, modalidade) {
    const select = document.getElementById(selectId);
    if (!select) return;

    select.innerHTML = '<option value="">Selecione a posição</option>';

    const posicoes = {
        'Handebol Feminino': ['Goleiro', 'Armador', 'Ponta', 'Pivô', 'Qualquer posição'],
        'Handebol Masculino': ['Goleiro', 'Armador', 'Ponta', 'Pivô', 'Qualquer posição'],
        'Vôlei Misto': ['Levantador', 'Líbero', 'Ponteiro', 'Central', 'Oposto', 'Qualquer posição']
    };

    if (posicoes[modalidade]) {
        posicoes[modalidade].forEach(p => {
            const opt = document.createElement('option');
            opt.value = p;
            opt.textContent = p;
            select.appendChild(opt);
        });
    }
}

function setupSaudeListeners() {
    const radios = document.querySelectorAll('input[name="possui_problema_saude"]');
    const detalhes = document.getElementById('saude-detalhes');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (detalhes) {
                detalhes.style.display = this.value === '1' ? 'block' : 'none';
            }
        });
    });

    const medRadios = document.querySelectorAll('input[name="usa_medicamentos"]');
    const medDetalhes = document.getElementById('medicamentos-detalhes');

    medRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (medDetalhes) {
                medDetalhes.style.display = this.value === '1' ? 'block' : 'none';
            }
        });
    });
}

function setupFormValidation() {
    // Character limits
    const limitFields = {
        'problema_saude': 500,
        'medicamentos': 300,
        'observacoes_saude': 500,
        'nome_completo': 150
    };

    Object.keys(limitFields).forEach(id => {
        const field = document.getElementById(id);
        if (field) {
            field.setAttribute('maxlength', limitFields[id]);
            field.addEventListener('input', function() {
                const counter = this.parentNode.querySelector('.char-counter');
                if (counter) {
                    counter.textContent = this.value.length + '/' + limitFields[id];
                }
            });
        }
    });
}

function submitCadastro() {
    if (!validateStep(4)) return;

    const form = document.getElementById('form-cadastro');
    const formData = new FormData(form);

    const submitBtn = document.getElementById('btn-submit');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processando...';
    }

    fetch('index.php?page=api/cadastro', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            showStep(5);
            document.getElementById('resultado-numero').textContent = data.numero_inscricao;
            document.getElementById('resultado-nome').textContent = data.nome;
            document.getElementById('resultado-modalidades').textContent = data.modalidades;
            showToast('Inscrição realizada com sucesso!');
        } else {
            showToast(data.erro || 'Erro ao processar inscrição', 'error');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Finalizar Inscrição';
            }
        }
    })
    .catch(err => {
        showToast('Erro de conexão. Tente novamente.', 'error');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Finalizar Inscrição';
        }
    });
}
