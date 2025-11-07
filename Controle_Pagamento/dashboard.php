<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <h1>📊 Dashboard</h1>
            <p>Bem-vindo, <strong><?php echo $_SESSION['usuario_nome']; ?></strong>!</p>
            <div class="dashboard-cards">
                <?php if (getUserRole() == 1): ?>
                    <div class="card">
                        <h3>👥 Colaboradores</h3>
                        <?php $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tb_pessoas WHERE atualizado_por = ?"); $stmt->execute([$_SESSION['usuario_id']]); echo '<p class="card-number">' . $stmt->fetch()['total'] . '</p>'; ?>
                        <a href="colaboradores.php" class="btn btn-primary">Ver Todos</a>
                    </div>
                    <div class="card">
                        <h3>📋 Eventos</h3>
                        <?php $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tb_eventos WHERE atualizado_por = ?"); $stmt->execute([$_SESSION['usuario_id']]); echo '<p class="card-number">' . $stmt->fetch()['total'] . '</p>'; ?>
                        <a href="eventos.php" class="btn btn-primary">Ver Todos</a>
                    </div>
                    <div class="card">
                        <h3>💵 Gerar Folha</h3>
                        <p style="margin-top:20px;">Calcule folhas de pagamento</p>
                        <a href="gerar_folha.php" class="btn btn-success" style="margin-top:20px;">Ir para Folha</a>
                    </div>
                <?php elseif (getUserRole() == 2): ?>
                    <div class="card">
                        <h3>💰 Contas Pendentes</h3>
                        <?php $stmt = $pdo->query("SELECT COUNT(*) as total FROM tb_contas_pagar WHERE status = 'Pendente'"); echo '<p class="card-number">' . $stmt->fetch()['total'] . '</p>'; ?>
                        <a href="contas_pagar.php" class="btn btn-primary">Gerenciar</a>
                    </div>
                <?php elseif (getUserRole() == 3): ?>
                    <div class="card">
                        <h3>✓ Aprovações</h3>
                        <?php $stmt = $pdo->query("SELECT COUNT(*) as total FROM tb_eventos WHERE status = 'Pendente'"); echo '<p class="card-number">' . $stmt->fetch()['total'] . '</p>'; ?>
                        <a href="aprovacoes.php" class="btn btn-primary">Aprovar</a>
                    </div>
                    <div class="card">
                        <h3>📊 Relatórios</h3>
                        <p style="margin-top:20px;">Ver relatórios</p>
                        <a href="relatorios.php" class="btn btn-info" style="margin-top:20px;">Ver</a>
                    </div>
                <?php elseif (getUserRole() == 4): ?>
                    <div class="card">
                        <h3>👤 Meus Dados</h3>
                        <p style="margin-top:20px;">Consulte seus dados</p>
                        <a href="meus_dados.php" class="btn btn-primary" style="margin-top:20px;">Ver</a>
                    </div>
                    <div class="card">
                        <h3>📄 Contracheque</h3>
                        <p style="margin-top:20px;">Visualize seu contracheque</p>
                        <a href="contracheque.php" class="btn btn-primary" style="margin-top:20px;">Ver</a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>