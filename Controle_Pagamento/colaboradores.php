<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 1) redirect('dashboard.php');

$mensagem = '';
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM tb_pessoas WHERE pessoa_id = ? AND atualizado_por = ?")->execute([$_GET['delete'], $_SESSION['usuario_id']]);
    $mensagem = 'Excluído!';
}

$stmt = $pdo->prepare("SELECT * FROM tb_pessoas WHERE atualizado_por = ? ORDER BY nome");
$stmt->execute([$_SESSION['usuario_id']]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Colaboradores</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="page-header">
                <h1>👥 Colaboradores</h1>
                <a href="colaborador_form.php" class="btn btn-primary">+ Novo</a>
            </div>
            <?php if ($mensagem): ?><div class="alert alert-success">✅ <?php echo $mensagem; ?></div><?php endif; ?>
            <table class="table">
                <thead><tr><th>Nome</th><th>CPF</th><th>Cargo</th><th>Salário</th><th>Admissão</th><th>Ações</th></tr></thead>
                <tbody>
                    <?php foreach ($stmt->fetchAll() as $c): ?>
                        <tr>
                            <td><?php echo $c['nome']; ?></td>
                            <td><?php echo $c['cpf']; ?></td>
                            <td><?php echo $c['cargo']; ?></td>
                            <td>R$ <?php echo number_format($c['salario'], 2, ',', '.'); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($c['data_admissao'])); ?></td>
                            <td><a href="colaborador_form.php?id=<?php echo $c['pessoa_id']; ?>" class="btn btn-sm btn-info">Editar</a> <a href="?delete=<?php echo $c['pessoa_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>