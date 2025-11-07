<?php
require_once 'config.php';
requireLogin();
if (getUserRole() != 1) redirect('dashboard.php');

$is_edit = false;
$colaborador = null;
$erro = '';
$sucesso = '';

if (isset($_GET['id'])) {
    $is_edit = true;
    $stmt = $pdo->prepare("SELECT * FROM tb_pessoas WHERE pessoa_id = ? AND atualizado_por = ?");
    $stmt->execute([$_GET['id'], $_SESSION['usuario_id']]);
    $colaborador = $stmt->fetch();
    if (!$colaborador) redirect('colaboradores.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $cargo = $_POST['cargo'] ?? '';
    $salario = $_POST['salario'] ?? '';
    $data_admissao = $_POST['data_admissao'] ?? date('Y-m-d');

    if (empty($nome) || empty($cpf) || empty($cargo) || empty($salario) || empty($data_admissao)) {
        $erro = 'Preencha todos os campos obrigatórios';
    } else {
        if ($is_edit) {
            $stmt = $pdo->prepare("UPDATE tb_pessoas SET nome=?, cpf=?, cargo=?, salario=?, data_admissao=? WHERE pessoa_id=? AND atualizado_por=?");
            if ($stmt->execute([$nome, $cpf, $cargo, $salario, $data_admissao, $_GET['id'], $_SESSION['usuario_id']])) {
                $sucesso = 'Colaborador atualizado com sucesso!';
            } else {
                $erro = 'Erro ao atualizar';
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO tb_pessoas (nome, cpf, cargo, salario, data_admissao, atualizado_por) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$nome, $cpf, $cargo, $salario, $data_admissao, $_SESSION['usuario_id']])) {
                $sucesso = 'Colaborador cadastrado com sucesso! Redirecionando...';
                header("refresh:2;url=colaboradores.php");
            } else {
                $erro = 'Erro ao cadastrar';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_edit ? 'Editar' : 'Novo'; ?> Colaborador</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <h1><?php echo $is_edit ? '✏️ Editar Colaborador' : '➕ Novo Colaborador'; ?></h1>

            <?php if ($erro): ?>
                <div class="alert alert-error">❌ <?php echo $erro; ?></div>
            <?php endif; ?>

            <?php if ($sucesso): ?>
                <div class="alert alert-success">✅ <?php echo $sucesso; ?></div>
            <?php endif; ?>

            <form method="POST" class="form">
                <div class="card">
                    <h3>📋 Informações Pessoais</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nome">Nome Completo *</label>
                            <input type="text" id="nome" name="nome" required value="<?php echo $colaborador['nome'] ?? ''; ?>" placeholder="Digite o nome completo">
                        </div>

                        <div class="form-group">
                            <label for="cpf">CPF *</label>
                            <input type="text" id="cpf" name="cpf" required value="<?php echo $colaborador['cpf'] ?? ''; ?>" placeholder="000.000.000-00">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3>💼 Informações Profissionais</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="cargo">Cargo *</label>
                            <input type="text" id="cargo" name="cargo" required value="<?php echo $colaborador['cargo'] ?? ''; ?>" placeholder="Digite o cargo">
                        </div>

                        <div class="form-group">
                            <label for="salario">Salário (R$) *</label>
                            <input type="number" id="salario" name="salario" step="0.01" required value="<?php echo $colaborador['salario'] ?? ''; ?>" placeholder="0.00">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="data_admissao">📅 Data de Admissão *</label>
                            <input type="date" id="data_admissao" name="data_admissao" required value="<?php echo $colaborador['data_admissao'] ?? date('Y-m-d'); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $is_edit ? '💾 Atualizar Colaborador' : '💾 Cadastrar Colaborador'; ?>
                    </button>
                    <a href="colaboradores.php" class="btn btn-secondary">❌ Cancelar</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>