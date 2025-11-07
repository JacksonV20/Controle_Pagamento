<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 3) redirect('dashboard.php');

$mensagem = '';

if (isset($_GET['aprovar'])) {
    $pdo->prepare("UPDATE tb_eventos SET status = 'Aprovado', aprovado_por = ? WHERE evento_id = ?")->execute([$_SESSION['usuario_id'], $_GET['aprovar']]);
    $mensagem = 'Aprovado!';
}

if (isset($_GET['rejeitar'])) {
    $pdo->prepare("UPDATE tb_eventos SET status = 'Cancelado' WHERE evento_id = ?")->execute([$_GET['rejeitar']]);
    $mensagem = 'Rejeitado!';
}

$eventos_pendentes = $pdo->query("SELECT e.*, p.nome as colaborador_nome, u.nome as registrado_por FROM tb_eventos e INNER JOIN tb_pessoas p ON e.colaborador_id = p.pessoa_id INNER JOIN tb_usuarios u ON e.atualizado_por = u.usuario_id WHERE e.status = 'Pendente' ORDER BY e.data_evento DESC")->fetchAll();

$eventos_processados = $pdo->query("SELECT e.*, p.nome as colaborador_nome FROM tb_eventos e INNER JOIN tb_pessoas p ON e.colaborador_id = p.pessoa_id WHERE e.status IN ('Aprovado', 'Cancelado') ORDER BY e.data_evento DESC LIMIT 20")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Aprovações</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <h1>✓ Aprovações</h1>
            <?php if ($mensagem): ?><div class="alert alert-success">✅ <?php echo $mensagem; ?></div><?php endif; ?>

            <h2>Pendentes</h2>
            <?php if (empty($eventos_pendentes)): ?>
                <p>Nenhum evento pendente</p>
            <?php else: ?>
                <?php foreach ($eventos_pendentes as $e): ?>
                    <div class="card mb-3">
                        <div style="display:flex; justify-content:space-between;">
                            <div>
                                <h3><?php echo $e['tipo_evento']; ?> - <?php echo $e['colaborador_nome']; ?></h3>
                                <p><strong>Valor:</strong> R$ <?php echo number_format($e['valor'], 2, ',', '.'); ?></p>
                            </div>
                            <div style="display:flex; gap:10px;">
                                <a href="?aprovar=<?php echo $e['evento_id']; ?>" class="btn btn-success" onclick="return confirm('Aprovar?')">✓ Aprovar</a>
                                <a href="?rejeitar=<?php echo $e['evento_id']; ?>" class="btn btn-danger" onclick="return confirm('Rejeitar?')">✗ Rejeitar</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <h2 class="mt-4">Histórico</h2>
            <table class="table">
                <thead><tr><th>Data</th><th>Colaborador</th><th>Tipo</th><th>Valor</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($eventos_processados as $e): ?>
                        <tr><td><?php echo date('d/m/Y', strtotime($e['data_evento'])); ?></td><td><?php echo $e['colaborador_nome']; ?></td><td><?php echo $e['tipo_evento']; ?></td><td>R$ <?php echo number_format($e['valor'], 2, ',', '.'); ?></td><td><?php echo $e['status']; ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>