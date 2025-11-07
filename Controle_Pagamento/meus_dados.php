<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 4) redirect('dashboard.php');

$stmt = $pdo->prepare("SELECT p.* FROM tb_pessoas p INNER JOIN tb_usuarios u ON p.nome = u.nome WHERE u.usuario_id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$dados = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meus Dados</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <h1>👤 Meus Dados</h1>
            <?php if ($dados): ?>
                <div class="card">
                    <div class="info-grid">
                        <div class="info-item"><strong>Nome</strong><span><?php echo $dados['nome']; ?></span></div>
                        <div class="info-item"><strong>CPF</strong><span><?php echo $dados['cpf']; ?></span></div>
                        <div class="info-item"><strong>Cargo</strong><span><?php echo $dados['cargo']; ?></span></div>
                        <div class="info-item"><strong>Salário</strong><span>R$ <?php echo number_format($dados['salario'], 2, ',', '.'); ?></span></div>
                        <div class="info-item"><strong>Admissão</strong><span><?php echo date('d/m/Y', strtotime($dados['data_admissao'])); ?></span></div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>