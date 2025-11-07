<?php
require_once 'config.php';
if (isLoggedIn()) redirect('dashboard.php');

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($login) || empty($senha)) {
        $erro = 'Preencha todos os campos';
    } else {
        $stmt = $pdo->prepare("SELECT u.*, pt.nome as tipo_nome FROM tb_usuarios u LEFT JOIN tb_pessoa_tipo pt ON u.pessoa_tipo_id = pt.pessoa_tipo_id WHERE u.login = ?");
        $stmt->execute([$login]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['usuario_id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['pessoa_tipo_id'];
            $_SESSION['usuario_tipo_nome'] = $usuario['tipo_nome'];
            redirect('dashboard.php');
        } else {
            $erro = 'Login ou senha inválidos';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container-center">
        <div class="login-box">
            <h2>🔐 Login</h2>
            <?php if ($erro): ?><div class="alert alert-error">❌ <?php echo $erro; ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Login</label>
                    <input type="text" name="login" required autofocus>
                </div>
                <div class="form-group">
                    <label>Senha</label>
                    <input type="password" name="senha" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Entrar →</button>
            </form>
            <p class="text-center mt-3">Não tem conta? <a href="cadastro.php" style="color: #3498db;">Cadastre-se</a></p>
        </div>
    </div>
</body>
</html>