<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 2) redirect('dashboard.php');

$mensagem = '';
$erro = '';


if (isset($_GET['pagar'])) {
    try {
        $stmt = $pdo->prepare("UPDATE tb_contas_pagar SET status='Pago', data_pagamento=NOW() WHERE conta_pagar_id=?");
        if ($stmt->execute([$_GET['pagar']])) {
            $mensagem = '✅ Pagamento realizado com sucesso!';
        }
    } catch (Exception $e) {
        $erro = 'Erro ao pagar: ' . $e->getMessage();
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adicionar'])) {
    try {
        $funcionario_id = $_POST['funcionario_id'] ?? null;
        $tipo_titulo_id = $_POST['tipo_titulo_id'] ?? null;
        $valor = $_POST['valor'] ?? null;
        $data_vencimento = $_POST['data_vencimento'] ?? null;

        if (!$funcionario_id || !$tipo_titulo_id || !$valor || !$data_vencimento) {
            $erro = '❌ Preencha todos os campos obrigatórios!';
        } else {
            $stmt = $pdo->prepare("INSERT INTO tb_contas_pagar (funcionario_id, tipo_titulo_id, valor, data_vencimento, status) VALUES (?, ?, ?, ?, 'Pendente')");
            if ($stmt->execute([$funcionario_id, $tipo_titulo_id, $valor, $data_vencimento])) {
                $mensagem = '✅ Conta adicionada com sucesso! Valor: R$ ' . number_format($valor, 2, ',', '.');
            } else {
                $erro = '❌ Erro ao adicionar conta!';
            }
        }
    } catch (Exception $e) {
        $erro = '❌ Erro: ' . $e->getMessage();
    }
}

$colaboradores = $pdo->query("SELECT pessoa_id, nome FROM tb_pessoas ORDER BY nome")->fetchAll();
$tipos = $pdo->query("SELECT * FROM tb_tipo_titulo ORDER BY descricao")->fetchAll();
$contas = $pdo->query("SELECT cp.*, p.nome as funcionario_nome, tt.descricao as tipo_titulo FROM tb_contas_pagar cp LEFT JOIN tb_pessoas p ON cp.funcionario_id = p.pessoa_id LEFT JOIN tb_tipo_titulo tt ON cp.tipo_titulo_id = tt.tipo_titulo_id ORDER BY cp.status DESC, cp.data_vencimento")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contas a Pagar</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <h1>💰 Contas a Pagar</h1>

            <?php if ($mensagem): ?>
                <div class="alert alert-success">
                    <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>

            <?php if ($erro): ?>
                <div class="alert alert-error">
                    <?php echo $erro; ?>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <h3>➕ Adicionar Nova Conta a Pagar</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Funcionário *</label>
                            <select name="funcionario_id" required>
                                <option value="">-- Selecione um funcionário --</option>
                                <?php foreach ($colaboradores as $c): ?>
                                    <option value="<?php echo $c['pessoa_id']; ?>"><?php echo $c['nome']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tipo de Pagamento *</label>
                            <select name="tipo_titulo_id" required>
                                <option value="">-- Selecione um tipo --</option>
                                <?php foreach ($tipos as $t): ?>
                                    <option value="<?php echo $t['tipo_titulo_id']; ?>"><?php echo $t['descricao']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Valor (R\$) *</label>
                            <input type="number" name="valor" step="0.01" required placeholder="0.00">
                        </div>

                        <div class="form-group">
                            <label>Data de Vencimento *</label>
                            <input type="date" name="data_vencimento" required>
                        </div>
                    </div>

                    <button type="submit" name="adicionar" value="1" class="btn btn-primary">💾 Adicionar Conta</button>
                </form>
            </div>

            <h2>📋 Contas Cadastradas</h2>
            <?php if (empty($contas)): ?>
                <div class="card">
                    <p>Nenhuma conta cadastrada. Use o formulário acima para adicionar.</p>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Funcionário</th>
                            <th>Tipo</th>
                            <th>Valor</th>
                            <th>Vencimento</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contas as $c): ?>
                            <tr>
                                <td><?php echo $c['funcionario_nome'] ?? 'N/A'; ?></td>
                                <td><?php echo $c['tipo_titulo'] ?? 'N/A'; ?></td>
                                <td>R\$ <?php echo number_format($c['valor'], 2, ',', '.'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($c['data_vencimento'])); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $c['status']=='Pago' ? 'success' : 'pending'; ?>">
                                        <?php echo $c['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($c['status']=='Pendente'): ?>
                                        <a href="?pagar=<?php echo $c['conta_pagar_id']; ?>" 
                                           class="btn btn-sm btn-success" 
                                           onclick="return confirm('Confirmar pagamento de R\$ <?php echo number_format($c['valor'], 2, ',', '.'); ?>?')">
                                            ✓ Pagar
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #27ae60; font-weight: bold;">✓ Pago</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>