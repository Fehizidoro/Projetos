// ============================================
// INTERCLASSE SESI 2026 - Painel do Professor
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    setupFilters();
    setupSearch();
});

function setupFilters() {
    const filterTurma = document.getElementById('filter-turma');
    const filterModalidade = document.getElementById('filter-modalidade');

    if (filterTurma) filterTurma.addEventListener('change', applyFilters);
    if (filterModalidade) filterModalidade.addEventListener('change', applyFilters);
}

function setupSearch() {
    const search = document.getElementById('search-aluno');
    if (search) {
        search.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('#tabela-inscritos tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }
}

function applyFilters() {
    const turma = document.getElementById('filter-turma').value;
    const modalidade = document.getElementById('filter-modalidade').value;

    document.querySelectorAll('#tabela-inscritos tbody tr').forEach(row => {
        const rowTurma = row.dataset.turma || '';
        const rowMod1 = row.dataset.modalidade1 || '';
        const rowMod2 = row.dataset.modalidade2 || '';

        let show = true;
        if (turma && rowTurma !== turma) show = false;
        if (modalidade && rowMod1 !== modalidade && rowMod2 !== modalidade) show = false;

        row.style.display = show ? '' : 'none';
    });

    updateStats();
}

function updateStats() {
    const visible = document.querySelectorAll('#tabela-inscritos tbody tr:not([style*="display: none"])').length;
    const statsEl = document.getElementById('filtered-count');
    if (statsEl) statsEl.textContent = visible;
}

function excluirInscricao(id) {
    if (!confirm('Tem certeza que deseja excluir esta inscrição?')) return;

    const formData = new FormData();
    formData.append('action', 'excluir');
    formData.append('id', id);

    fetch('index.php?page=api/painel', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.sucesso) {
            showToast('Inscrição excluída com sucesso');
            location.reload();
        } else {
            showToast(data.erro || 'Erro ao excluir', 'error');
        }
    })
    .catch(() => showToast('Erro de conexão', 'error'));
}

function exportarPDF() {
    window.open('index.php?page=api/painel&action=exportar-pdf', '_blank');
}

function exportarExcel() {
    window.open('index.php?page=api/painel&action=exportar-excel', '_blank');
}

function verDetalhes(id) {
    fetch('index.php?page=api/painel&action=detalhes&id=' + id)
    .then(r => r.json())
    .then(data => {
        if (data.inscricao) {
            const i = data.inscricao;
            let html = `
                <div class="mb-3"><strong>Nome:</strong> ${i.nome_completo}</div>
                <div class="mb-3"><strong>Série/Turma:</strong> ${i.serie_turma}</div>
                <div class="mb-3"><strong>E-mail:</strong> ${i.email}</div>
                <div class="mb-3"><strong>Nº Inscrição:</strong> ${i.numero_inscricao}</div>
                <div class="mb-3"><strong>Modalidade 1:</strong> ${i.modalidade_1 || '-'}</div>
                <div class="mb-3"><strong>Posição 1:</strong> ${i.posicao_preferida_1 || '-'}</div>
                <div class="mb-3"><strong>Modalidade 2:</strong> ${i.modalidade_2 || '-'}</div>
                <div class="mb-3"><strong>Posição 2:</strong> ${i.posicao_preferida_2 || '-'}</div>
                <hr>
                <h6 class="text-danger fw-bold">Informações de Saúde</h6>
                <div class="mb-2"><strong>Problema de saúde:</strong> ${i.possui_problema_saude ? 'Sim' : 'Não'}</div>
            `;
            if (i.possui_problema_saude) {
                html += `
                    <div class="mb-2"><strong>Descrição:</strong> ${i.problema_saude || '-'}</div>
                    <div class="mb-2"><strong>Medicamentos:</strong> ${i.usa_medicamentos ? 'Sim - ' + (i.medicamentos || '') : 'Não'}</div>
                    <div class="mb-2"><strong>Contato emergência:</strong> ${i.contato_emergencia || '-'}</div>
                    <div class="mb-2"><strong>Telefone:</strong> ${i.telefone_emergencia || '-'}</div>
                    <div class="mb-2"><strong>Observações:</strong> ${i.observacoes_saude || '-'}</div>
                `;
            }
            html += `<hr><div class="mb-2"><strong>Aceite:</strong> ${i.aceite_responsabilidade ? '<span class="text-success">Confirmado</span>' : '<span class="text-danger">Não confirmado</span>'}</div>`;
            html += `<div class="mb-2"><strong>Data inscrição:</strong> ${i.criado_em}</div>`;

            document.getElementById('modal-detalhes-body').innerHTML = html;
            new bootstrap.Modal(document.getElementById('modalDetalhes')).show();
        }
    })
    .catch(() => showToast('Erro ao carregar detalhes', 'error'));
}

// Escalação
function salvarEscalacao() {
    const form = document.getElementById('form-escalacao');
    if (!form) return;

    const formData = new FormData(form);
    formData.append('action', 'salvar');

    fetch('index.php?page=api/escalacao', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.sucesso) {
            showToast('Escalação salva com sucesso!');
        } else {
            showToast(data.erro || 'Erro ao salvar escalação', 'error');
        }
    })
    .catch(() => showToast('Erro de conexão', 'error'));
}

// Horários
function salvarHorario() {
    const form = document.getElementById('form-horario');
    if (!form) return;

    const formData = new FormData(form);
    formData.append('action', 'salvar');

    fetch('index.php?page=api/horarios', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.sucesso) {
            showToast('Horário salvo com sucesso!');
            location.reload();
        } else {
            showToast(data.erro || 'Erro ao salvar horário', 'error');
        }
    })
    .catch(() => showToast('Erro de conexão', 'error'));
}

// Campeões
function salvarCampeao() {
    const form = document.getElementById('form-campeao');
    if (!form) return;

    const formData = new FormData(form);
    formData.append('action', 'salvar');

    fetch('index.php?page=api/campeoes', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.sucesso) {
            showToast('Campeão registrado com sucesso!');
            location.reload();
        } else {
            showToast(data.erro || 'Erro ao salvar campeão', 'error');
        }
    })
    .catch(() => showToast('Erro de conexão', 'error'));
}

// Chat professor
function openChat(inscricaoId, nomeAluno) {
    document.getElementById('chat-aluno-nome').textContent = nomeAluno;
    document.getElementById('chat-inscricao-id').value = inscricaoId;
    startChatRefresh(inscricaoId);
    new bootstrap.Modal(document.getElementById('modalChat')).show();
}

function sendProfessorMessage() {
    const inscricaoId = document.getElementById('chat-inscricao-id').value;
    sendMessage(inscricaoId, 'professor');
}
