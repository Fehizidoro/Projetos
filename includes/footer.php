    </main>

    <!-- Footer -->
    <footer class="footer-sesi">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <div class="brand-logos mb-3">
                            <span class="brand-sesi">SESI</span>
                            <span class="brand-x">&#10005;</span>
                            <span class="brand-sport">SPORT</span>
                        </div>
                        <p class="text-light opacity-75">Interclasse SESI 2026 — Parceria Oficial SPORT</p>
                        <p class="text-light opacity-50 small">Promovendo o esporte, a integração e o protagonismo estudantil.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Links Rápidos</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="index.php?page=home"><i class="bi bi-chevron-right"></i> Home</a></li>
                        <li><a href="index.php?page=cadastro"><i class="bi bi-chevron-right"></i> Inscrição</a></li>
                        <li><a href="index.php?page=regras"><i class="bi bi-chevron-right"></i> Regras</a></li>
                        <li><a href="index.php?page=datas"><i class="bi bi-chevron-right"></i> Datas e Horários</a></li>
                        <li><a href="index.php?page=campeoes"><i class="bi bi-chevron-right"></i> Campeões</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h6 class="text-white fw-bold mb-3">Contato</h6>
                    <ul class="list-unstyled footer-links">
                        <li><i class="bi bi-geo-alt text-danger"></i> SESI Ferraz de Vasconcelos - CE 240</li>
                        <li><i class="bi bi-envelope text-danger"></i> professor@sesi.com</li>
                    </ul>
                    <div class="mt-3">
                        <h6 class="text-white fw-bold mb-2">Datas dos Jogos</h6>
                        <span class="badge bg-danger me-1"><i class="bi bi-calendar3"></i> 19/05 - 8º e 9º ano</span>
                        <span class="badge bg-danger"><i class="bi bi-calendar3"></i> 20/05 - 6º e 7º ano</span>
                    </div>
                </div>
            </div>
            <hr class="border-light opacity-25 my-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-light opacity-50 small mb-0">
                        &copy; 2026 <?= APP_NAME ?>. Todos os direitos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="text-light opacity-50 small mb-0">
                        Desenvolvido por: <strong class="text-light">Fernanda Oliveira Izidoro</strong>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <?php if ($page === 'cadastro'): ?>
    <script src="assets/js/cadastro.js"></script>
    <?php endif; ?>
    <?php if ($page === 'painel-professor'): ?>
    <script src="assets/js/painel.js"></script>
    <?php endif; ?>
    <?php if ($page === 'chat' || $page === 'painel-professor'): ?>
    <script src="assets/js/chat.js"></script>
    <?php endif; ?>
</body>
</html>
