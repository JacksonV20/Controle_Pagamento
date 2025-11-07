<header class="header">
    <div class="header-content">
        <div class="logo">
            <a href="dashboard.php">💼 <?php echo SITE_NAME; ?></a>
        </div>
        <div class="user-menu">
            <span>👤 <?php echo $_SESSION['usuario_nome']; ?> (<?php echo $_SESSION['usuario_tipo_nome']; ?>)</span>
            <a href="logout.php" class="btn btn-danger" onclick="return confirm('Deseja sair?')">🚪 Sair</a>
        </div>
    </div>
</header>