// ============================================
// INTERCLASSE SESI 2026 - JavaScript Principal
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Hide loading screen
    setTimeout(function() {
        const loading = document.getElementById('loading-screen');
        if (loading) {
            loading.classList.add('hidden');
            setTimeout(() => loading.remove(), 500);
        }
    }, 800);

    // Fade-in animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

    // Countdown
    initCountdown();

    // Active nav
    highlightActiveNav();
});

function initCountdown() {
    const countdownEl = document.getElementById('countdown');
    if (!countdownEl) return;

    const deadline = new Date('2026-05-16T23:59:59').getTime();

    function update() {
        const now = new Date().getTime();
        const diff = deadline - now;

        if (diff <= 0) {
            const dias = document.getElementById('cd-dias');
            const horas = document.getElementById('cd-horas');
            const minutos = document.getElementById('cd-minutos');
            const segundos = document.getElementById('cd-segundos');
            if (dias) dias.textContent = '0';
            if (horas) horas.textContent = '0';
            if (minutos) minutos.textContent = '0';
            if (segundos) segundos.textContent = '0';

            const msgEl = document.getElementById('countdown-msg');
            if (msgEl) msgEl.textContent = 'As inscrições foram encerradas.';
            return;
        }

        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
        const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((diff % (1000 * 60)) / 1000);

        const dias = document.getElementById('cd-dias');
        const horas = document.getElementById('cd-horas');
        const minutos = document.getElementById('cd-minutos');
        const segundos = document.getElementById('cd-segundos');

        if (dias) dias.textContent = d;
        if (horas) horas.textContent = h;
        if (minutos) minutos.textContent = m;
        if (segundos) segundos.textContent = s;

        if (d <= 3) {
            const msgEl = document.getElementById('countdown-msg');
            if (msgEl) msgEl.textContent = 'Últimos dias para se inscrever!';
        }

        setTimeout(update, 1000);
    }
    update();
}

function highlightActiveNav() {
    const params = new URLSearchParams(window.location.search);
    const currentPage = params.get('page') || 'home';
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && href.includes('page=' + currentPage)) {
            link.classList.add('active');
        }
    });
}

// Utility: Show toast notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed shadow-lg`;
    toast.style.cssText = 'top:80px;right:20px;z-index:9999;min-width:300px;animation:fadeIn .3s ease';
    toast.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${message}`;
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// Utility: Format date
function formatDate(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('pt-BR') + ' ' + d.toLocaleTimeString('pt-BR', {hour:'2-digit', minute:'2-digit'});
}
