<aside class="sidebar">
    <nav class="nav-menu">
        <a href="dashboard.php" class="nav-item"><span>🏠</span> Dashboard</a>
        <?php if (getUserRole() == 1): ?>
            <a href="colaboradores.php" class="nav-item"><span>👥</span> Colaboradores</a>
            <a href="eventos.php" class="nav-item"><span>📋</span> Eventos</a>
            <a href="gerar_folha.php" class="nav-item"><span>💵</span> Gerar Folha</a>
        <?php elseif (getUserRole() == 2): ?>
            <a href="contas_pagar.php" class="nav-item"><span>💰</span> Contas a Pagar</a>
        <?php elseif (getUserRole() == 3): ?>
            <a href="aprovacoes.php" class="nav-item"><span>✓</span> Aprovações</a>
            <a href="relatorios.php" class="nav-item"><span>📊</span> Relatórios</a>
        <?php elseif (getUserRole() == 4): ?>
            <a href="meus_dados.php" class="nav-item"><span>👤</span> Meus Dados</a>
            <a href="contracheque.php" class="nav-item"><span>📄</span> Contracheque</a>
        <?php endif; ?>
    </nav>
</aside>