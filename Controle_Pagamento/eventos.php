<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 1) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("INSERT INTO tb_eventos (colaborador_id, tipo_evento, descricao, valor, data_evento, atualizado_por) VALUES (?, ?, ?, ?, ?, ?)")->execute([$_POST['colaborador_id'], $_POST['tipo_evento'], $_POST['descricao'], $_POST['valor'], $_POST['data_evento'], $_SESSION['usuario_id']]);
}

$colaboradores = $pdo->prepare("SELECT pessoa_id, nome FROM tb_pessoas WHERE atualizado_por = ? ORDER BY nome");
$colaboradores->execute([$_SESSION['usuario_id']]);

$eventos = $pdo->prepare("SELECT e.*, p.nome FROM tb_eventos e INNER JOIN tb_pessoas p ON e.colaborador_id = p.pessoa_id WHERE e.atualizado_por = ? ORDER BY e.data_evento DESC");
$eventos->execute([$_SESSION['usuario_id']]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Eventos</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <h1>📋 Eventos</h1>
            <div class="card">
                <h3>Registrar</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Colaborador</label>
                            <select name="colaborador_id" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($colaboradores->fetchAll() as $c): ?>
                                    <option value="<?php echo $c['pessoa_id']; ?>"><?php echo $c['nome']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tipo</label>
                            <select name="tipo_evento" required>
                                <option>Hora Extra</option>
                                <option>Comissão</option>
                                <option>Falta</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Valor</label>
                            <input type="number" name="valor" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label>Data</label>
                            <input type="date" name="data_evento" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Descrição</label>
                        <textarea name="descricao" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Registrar</button>
                </form>
            </div>
            <table class="table">
                <thead><tr><th>Data</th><th>Colaborador</th><th>Tipo</th><th>Valor</th></tr></thead>
                <tbody>
                    <?php foreach ($eventos->fetchAll() as $e): ?>
                        <tr><td><?php echo date('d/m/Y', strtotime($e['data_evento'])); ?></td><td><?php echo $e['nome']; ?></td><td><?php echo $e['tipo_evento']; ?></td><td>R$ <?php echo number_format($e['valor'], 2, ',', '.'); ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>