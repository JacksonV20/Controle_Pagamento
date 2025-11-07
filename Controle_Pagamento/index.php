<?php
require_once 'config.php';
if (isLoggedIn()) redirect('dashboard.php');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container-center">
        <div class="login-box">
            <h1>💼 <?php echo SITE_NAME; ?></h1>
            <p>Bem-vindo! Faça login ou cadastre-se.</p>
            <div style="display:flex; gap:10px; margin-top:20px;">
                <a href="login.php" class="btn btn-primary" style="flex:1;">🔐 Login</a>
                <a href="cadastro.php" class="btn btn-secondary" style="flex:1;">📝 Cadastrar</a>
            </div>
        </div>
    </div>
</body>
</html>