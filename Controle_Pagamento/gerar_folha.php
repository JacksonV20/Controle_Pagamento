<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 1) redirect('dashboard.php');

$mensagem = '';
$mes_selecionado = $_GET['mes'] ?? date('Y-m');

if (isset($_POST['gerar_folha'])) {
    $mes_ref = $_POST['mes_referencia'];
    $collaboradores = $pdo->query("SELECT * FROM tb_pessoas WHERE atualizado_por = " . $_SESSION['usuario_id'])->fetchAll();

    $count = 0;
    foreach ($collaboradores as $pessoa) {
        $stmt = $pdo->prepare("SELECT SUM(valor) as total_contas FROM tb_contas_pagar WHERE funcionario_id = ? AND DATE_FORMAT(data_vencimento, '%Y-%m') = ? AND status = 'Pendente'");
        $stmt->execute([$pessoa['pessoa_id'], $mes_ref]);
        $contas = $stmt->fetch();
        $total_contas = $contas['total_contas'] ?? 0;

        $total_proventos = $pessoa['salario'] + $total_contas;
        $inss = $total_proventos * 0.11;
        $irrf = ($total_proventos > 2000) ? ($total_proventos * 0.075) : 0;
        $total_descontos = $inss + $irrf;
        $liquido = $total_proventos - $total_descontos;

        $check = $pdo->prepare("SELECT * FROM tb_contracheques WHERE colaborador_id = ? AND mes_referencia = ?");
        $check->execute([$pessoa['pessoa_id'], $mes_ref]);

        if (!$check->fetch()) {
            $pdo->prepare("INSERT INTO tb_contracheques (colaborador_id, mes_referencia, salario_bruto, total_proventos, total_descontos, salario_liquido) VALUES (?, ?, ?, ?, ?, ?)")->execute([$pessoa['pessoa_id'], $mes_ref, $pessoa['salario'], $total_proventos, $total_descontos, $liquido]);
            $pdo->prepare("UPDATE tb_contas_pagar SET status = 'Pago' WHERE funcionario_id = ? AND DATE_FORMAT(data_vencimento, '%Y-%m') = ?")->execute([$pessoa['pessoa_id'], $mes_ref]);
            $count++;
        }
    }
    $mensagem = "✅ Folha de pagamento gerada para $count colaborador(es)!";
}

$stmt = $pdo->prepare("SELECT c.*, p.nome, p.salario FROM tb_contracheques c INNER JOIN tb_pessoas p ON c.colaborador_id = p.pessoa_id WHERE p.atualizado_por = ? AND c.mes_referencia = ? ORDER BY p.nome");
$stmt->execute([$_SESSION['usuario_id'], $mes_selecionado]);
$contracheques = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerar Folha</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <h1>💵 Gerar Folha</h1>
            <?php if ($mensagem): ?><div class="alert alert-success"><?php echo $mensagem; ?></div><?php endif; ?>

            <div class="card">
                <h3>Gerar Folha</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Mês</label>
                            <input type="month" name="mes_referencia" required value="<?php echo date('Y-m'); ?>">
                        </div>
                    </div>
                    <button type="submit" name="gerar_folha" class="btn btn-success" onclick="return confirm('Gerar para todos?')">Gerar</button>
                </form>
            </div>

            <div class="card">
                <form method="GET" style="display:flex; gap:10px;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Mês</label>
                        <input type="month" name="mes" value="<?php echo $mes_selecionado; ?>" onchange="this.form.submit()">
                    </div>
                </form>
            </div>

            <h2>Folha - <?php echo date('m/Y', strtotime($mes_selecionado.'-01')); ?></h2>
            <table class="table">
                <thead><tr><th>Colaborador</th><th>Base</th><th>Adicionais</th><th>Proventos</th><th>Descontos</th><th>Líquido</th></tr></thead>
                <tbody>
                    <?php
                    $total_base = 0;
                    $total_proventos = 0;
                    $total_desconto = 0;
                    $total_liquido = 0;

                    foreach ($contracheques as $c):
                        $adicionais = $c['total_proventos'] - $c['salario_bruto'];
                        $total_base += $c['salario_bruto'];
                        $total_proventos += $c['total_proventos'];
                        $total_desconto += $c['total_descontos'];
                        $total_liquido += $c['salario_liquido'];
                    ?>
                        <tr>
                            <td><?php echo $c['nome']; ?></td>
                            <td>R$ <?php echo number_format($c['salario_bruto'], 2, ',', '.'); ?></td>
                            <td class="text-success">R$ <?php echo number_format($adicionais, 2, ',', '.'); ?></td>
                            <td>R$ <?php echo number_format($c['total_proventos'], 2, ',', '.'); ?></td>
                            <td class="text-danger">R$ <?php echo number_format($c['total_descontos'], 2, ',', '.'); ?></td>
                            <td class="text-success">R$ <?php echo number_format($c['salario_liquido'], 2, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background-color: #f8f9fa; font-weight: bold;">
                        <td>TOTAL</td>
                        <td>R$ <?php echo number_format($total_base, 2, ',', '.'); ?></td>
                        <td class="text-success">R$ <?php echo number_format($total_proventos - $total_base, 2, ',', '.'); ?></td>
                        <td>R$ <?php echo number_format($total_proventos, 2, ',', '.'); ?></td>
                        <td class="text-danger">R$ <?php echo number_format($total_desconto, 2, ',', '.'); ?></td>
                        <td class="text-success">R$ <?php echo number_format($total_liquido, 2, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>