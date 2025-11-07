<?php
require_once 'config.php';
if (isLoggedIn()) redirect('dashboard.php');

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $login = $_POST['login'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $tipo = $_POST['tipo'] ?? '';

    if (empty($nome) || empty($login) || empty($senha) || empty($tipo)) {
        $erro = 'Preencha todos os campos';
    } else {
        $stmt = $pdo->prepare("SELECT usuario_id FROM tb_usuarios WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $erro = 'Login já existe';
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO tb_usuarios (nome, login, senha, pessoa_tipo_id) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$nome, $login, $senha_hash, $tipo])) {
                $sucesso = 'Cadastro realizado! Redirecionando...';
                header("refresh:2;url=login.php");
            }
        }
    }
}

$tipos = $pdo->query("SELECT * FROM tb_pessoa_tipo")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container-center">
        <div class="login-box">
            <h2>📝 Cadastro</h2>
            <?php if ($erro): ?><div class="alert alert-error">❌ <?php echo $erro; ?></div><?php endif; ?>
            <?php if ($sucesso): ?><div class="alert alert-success">✅ <?php echo $sucesso; ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" name="nome" required>
                </div>
                <div class="form-group">
                    <label>Login</label>
                    <input type="text" name="login" required>
                </div>
                <div class="form-group">
                    <label>Tipo</label>
                    <select name="tipo" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($tipos as $t): ?>
                            <option value="<?php echo $t['pessoa_tipo_id']; ?>"><?php echo $t['nome']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Senha</label>
                    <input type="password" name="senha" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
            </form>
            <p class="text-center mt-3">Já tem conta? <a href="login.php" style="color: #3498db;">Fazer login</a></p>
        </div>
    </div>
</body>
</html>