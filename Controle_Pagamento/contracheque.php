<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 4) redirect('dashboard.php');

if (isset($_GET['gerar'])) {
    $stmt = $pdo->prepare("SELECT p.* FROM tb_pessoas p INNER JOIN tb_usuarios u ON p.nome = u.nome WHERE u.usuario_id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $pessoa = $stmt->fetch();

    if ($pessoa) {
        $mes_ref = date('Y-m');
        $salario = $pessoa['salario'];

        
        $stmt_contas = $pdo->prepare("
            SELECT COALESCE(SUM(valor), 0) as total_contas 
            FROM tb_contas_pagar 
            WHERE funcionario_id = ? AND DATE_FORMAT(data_vencimento, '%Y-%m') = ? AND status = 'Pendente'
        ");
        $stmt_contas->execute([$pessoa['pessoa_id'], $mes_ref]);
        $contas_resultado = $stmt_contas->fetch();
        $total_contas = $contas_resultado['total_contas'] ?? 0;

        
        $stmt_eventos = $pdo->prepare("
            SELECT COALESCE(SUM(valor), 0) as total_eventos
            FROM tb_eventos 
            WHERE colaborador_id = ? AND DATE_FORMAT(data_evento, '%Y-%m') = ?
        ");
        $stmt_eventos->execute([$pessoa['pessoa_id'], $mes_ref]);
        $eventos_resultado = $stmt_eventos->fetch();
        $total_eventos = $eventos_resultado['total_eventos'] ?? 0;

        
        $total_adicionais = $total_contas + $total_eventos;
        $total_proventos = $salario + $total_adicionais;

    
        $inss = $total_proventos * 0.11;
        $irrf = ($total_proventos > 2000) ? ($total_proventos * 0.075) : 0;
        $total_descontos = $inss + $irrf;
        $liquido = $total_proventos - $total_descontos;

        $check = $pdo->prepare("SELECT * FROM tb_contracheques WHERE colaborador_id = ? AND mes_referencia = ?");
        $check->execute([$pessoa['pessoa_id'], $mes_ref]);

        if (!$check->fetch()) {
            $pdo->prepare("INSERT INTO tb_contracheques (colaborador_id, mes_referencia, salario_bruto, total_proventos, total_descontos, salario_liquido) VALUES (?, ?, ?, ?, ?, ?)")->execute([$pessoa['pessoa_id'], $mes_ref, $salario, $total_proventos, $total_descontos, $liquido]);

            
            $pdo->prepare("UPDATE tb_contas_pagar SET status = 'Pago' WHERE funcionario_id = ? AND DATE_FORMAT(data_vencimento, '%Y-%m') = ? AND status = 'Pendente'")->execute([$pessoa['pessoa_id'], $mes_ref]);

            
            $pdo->prepare("UPDATE tb_eventos SET status = 'Processado' WHERE colaborador_id = ? AND DATE_FORMAT(data_evento, '%Y-%m') = ? AND status = 'Aprovado'")->execute([$pessoa['pessoa_id'], $mes_ref]);
        }
        header("Location: contracheque.php?sucesso=1");
        exit;
    }
}

$stmt = $pdo->prepare("SELECT c.* FROM tb_contracheques c INNER JOIN tb_pessoas p ON c.colaborador_id = p.pessoa_id INNER JOIN tb_usuarios u ON p.nome = u.nome WHERE u.usuario_id = ? ORDER BY c.mes_referencia DESC");
$stmt->execute([$_SESSION['usuario_id']]);
$contracheques = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contracheques</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="page-header">
                <h1>📄 Meus Contracheques</h1>
                <a href="?gerar=1" class="btn btn-success" onclick="return confirm('Gerar contracheque?\n\nIsso incluirá:\n• Salário base\n• Horas extras aprovadas\n• Comissões aprovadas\n• Contas a pagar')">➕ Gerar Contracheque</a>
            </div>

            <?php if (isset($_GET['sucesso'])): ?>
                <div class="alert alert-success">
                    ✅ Contracheque gerado com sucesso!<br>
                    <small>✓ Salário + ✓ Horas Extras + ✓ Comissões + ✓ Contas a Pagar</small>
                </div>
            <?php endif; ?>

            <?php if (empty($contracheques)): ?>
                <div class="card">
                    <p><strong>Nenhum contracheque disponível.</strong></p>
                    <p>Clique no botão "Gerar Contracheque" acima para criar um novo.</p>
                    <p style="margin-top: 15px; font-size: 13px; color: #7f8c8d;">
                        💡 O contracheque incluirá:
                    </p>
                    <ul style="margin-left: 20px; margin-top: 10px; font-size: 13px;">
                        <li>✓ Salário base</li>
                        <li>✓ Horas extras (eventos aprovados)</li>
                        <li>✓ Comissões (eventos aprovados)</li>
                        <li>✓ Contas a pagar pendentes</li>
                    </ul>
                </div>
            <?php else: ?>
                <?php foreach ($contracheques as $cc): ?>
                    <div class="card mb-3">
                        <h3>📄 Contracheque - <?php echo date('m/Y', strtotime($cc['mes_referencia'].'-01')); ?></h3>
                        <div class="contracheque-details">
                            <div class="contracheque-row">
                                <span>💵 Salário Base:</span>
                                <strong>R$ <?php echo number_format($cc['salario_bruto'], 2, ',', '.'); ?></strong>
                            </div>
                            <div class="contracheque-row">
                                <span>➕ Adicionais (Horas Extras + Comissões + Contas):</span>
                                <strong class="text-success">R$ <?php echo number_format($cc['total_proventos'] - $cc['salario_bruto'], 2, ',', '.'); ?></strong>
                            </div>
                            <div class="contracheque-row">
                                <span>═ Total Proventos:</span>
                                <strong>R$ <?php echo number_format($cc['total_proventos'], 2, ',', '.'); ?></strong>
                            </div>
                            <div class="contracheque-row">
                                <span>➖ Descontos (INSS + IRRF):</span>
                                <strong class="text-danger">R$ <?php echo number_format($cc['total_descontos'], 2, ',', '.'); ?></strong>
                            </div>
                            <div class="contracheque-row total">
                                <span>💰 Salário Líquido:</span>
                                <strong class="text-success">R$ <?php echo number_format($cc['salario_liquido'], 2, ',', '.'); ?></strong>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>