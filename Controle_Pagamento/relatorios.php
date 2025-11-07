<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 3) redirect('dashboard.php');

$mes = $_GET['mes'] ?? date('Y-m');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatórios</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <h1>📊 Relatórios</h1>

            <div class="card mb-4">
                <form method="GET">
                    <div class="form-group" style="max-width:200px; margin-bottom:0;">
                        <label>Mês</label>
                        <input type="month" name="mes" value="<?php echo $mes; ?>" onchange="this.form.submit()">
                    </div>
                </form>
            </div>

            <div class="info-grid">
                <?php
                $stmt = $pdo->prepare("SELECT SUM(total_liquido) as total FROM tb_contracheques WHERE mes_referencia = ?");
                $stmt->execute([$mes]);
                $total = $stmt->fetch()['total'] ?? 0;
                ?>
                <div class="info-item"><strong>Total Líquido</strong><span style="font-size: 1.8rem;">R$ <?php echo number_format($total, 2, ',', '.'); ?></span></div>
            </div>
        </main>
    </div>
</body>
</html>