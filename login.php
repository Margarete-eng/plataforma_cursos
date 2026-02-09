<?php
session_start();
require 'conexao.php';

$erro = '';
$mensagem = '';

/* ===============================
   CRIAR ADMIN (APENAS 1 VEZ)
================================ */
if (isset($_GET['criar_admin'])) {

    $emailAdmin = 'admin@plataforma.com';

    $check = $pdo->prepare ("SELECT id FROM usuarios WHERE email = ?");
    $check->execute([$emailAdmin]);

    if (!$check->fetch()) {

        $senha = password_hash('12345678', PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO usuarios (nome, email, senha, tipo)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            'Administrador',
            $emailAdmin,
            $senha,
            'admin'
        ]);

        $mensagem = "Administrador criado com sucesso! 
        Email: admin@plataforma.com | Senha: 12345678";
    } else {
        $mensagem = "Administrador já existe.";
    }
}

/* ===============================
   LOGIN
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim(strtolower($_POST['email']));
    $senha = trim($_POST['senha']);

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    
    if ($usuario && password_verify($senha, $usuario['senha'])) {

        $_SESSION['usuario_id']   = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];

        if ($usuario['tipo'] === 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($usuario['tipo'] === 'instrutor') {
            header("Location: instrutor/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;

    } else {
        $erro = "Email ou senha inválidos";
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Login | Plataforma de Cursos</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,Helvetica,sans-serif;}
body{
    background:linear-gradient(120deg,#0b4f6c,#2ecc71);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}
.login-container{
    background:#fff;
    width:360px;
    padding:35px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}
.brand{
    text-align:center;
    font-size:22px;
    font-weight:bold;
    color:#2ecc71;
    margin-bottom:20px;
}
.login-container h2{
    text-align:center;
    color:#0b4f6c;
    margin-bottom:10px;
}
input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
}
button{
    width:100%;
    padding:12px;
    background:#2ecc71;
    border:none;
    color:#fff;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
}
button:hover{background:#27ae60;}
.msg{text-align:center;margin-bottom:15px;font-size:14px;}
.success{color:green;}
.error{color:red;}
.dev-link{
    text-align:center;
    margin-top:15px;
    font-size:12px;
}
.dev-link a{
    color:#999;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="login-container">
    <div class="brand">Fonte de Cursos</div>
    <h2>Bem-vindo de volta</h2>

    <?php if ($mensagem): ?>
        <div class="msg success"><?= $mensagem ?></div>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="msg error"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>
<a href="cadastro.php">Não tem uma conta? Cadastre-se</a>
    

</body>
</html>
