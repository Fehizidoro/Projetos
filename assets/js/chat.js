// ============================================
// INTERCLASSE SESI 2026 - Chat
// ============================================

function sendMessage(inscricaoId, remetente) {
    const input = document.getElementById('chat-input');
    const msg = input.value.trim();
    if (!msg) return;

    const formData = new FormData();
    formData.append('action', 'enviar');
    formData.append('inscricao_id', inscricaoId);
    formData.append('mensagem', msg);
    formData.append('remetente', remetente);

    fetch('index.php?page=api/chat', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.sucesso) {
            input.value = '';
            loadMessages(inscricaoId);
        } else {
            showToast(data.erro || 'Erro ao enviar mensagem', 'error');
        }
    })
    .catch(() => showToast('Erro de conexão', 'error'));
}

function loadMessages(inscricaoId) {
    fetch('index.php?page=api/chat&action=listar&inscricao_id=' + inscricaoId)
    .then(r => r.json())
    .then(data => {
        if (data.mensagens) {
            renderMessages(data.mensagens);
        }
    })
    .catch(() => {});
}

function renderMessages(mensagens) {
    const container = document.getElementById('chat-messages');
    if (!container) return;

    container.innerHTML = '';
    mensagens.forEach(m => {
        const bubble = document.createElement('div');
        bubble.className = 'chat-bubble ' + m.remetente;
        bubble.innerHTML = `
            <div>${escapeHtml(m.mensagem)}</div>
            <div class="chat-time">${formatChatTime(m.criado_em)}</div>
        `;
        container.appendChild(bubble);
    });

    container.scrollTop = container.scrollHeight;
}

function formatChatTime(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('pt-BR') + ' ' + d.toLocaleTimeString('pt-BR', {hour:'2-digit', minute:'2-digit'});
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Auto-refresh chat
let chatInterval = null;
function startChatRefresh(inscricaoId) {
    loadMessages(inscricaoId);
    chatInterval = setInterval(() => loadMessages(inscricaoId), 5000);
}

function stopChatRefresh() {
    if (chatInterval) clearInterval(chatInterval);
}
