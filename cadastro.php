<?php
require 'conexao.php';
session_start();

$erro = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar = $_POST['confirmar'];

    if ($senha !== $confirmar) {
        $erro = "As senhas não coincidem";
    } elseif (strlen($senha) < 8) {
        $erro = "A senha deve ter pelo menos 8 caracteres";
    } else {
        // verifica se email já existe
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $erro = "Este email já está cadastrado";
        } else {
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

           $stmt = $pdo->prepare(
    "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)"
);
$stmt->execute([$nome, $email, $senha]);

            $sucesso = true;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Criar Conta Grátis</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{background:linear-gradient(120deg,#0b4f6c,#2ecc71);font-family:Arial;height:100vh;display:flex;align-items:center;justify-content:center}
.box{background:#fff;width:420px;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.25)}
h2{text-align:center;color:#0b4f6c}
input{width:100%;padding:12px;margin:10px 0;border:1px solid #ccc;border-radius:6px}
button{width:100%;padding:12px;background:#2ecc71;border:none;color:#fff;font-size:16px;border-radius:6px;cursor:pointer}
button:hover{background:#27ae60}
.msg{margin-bottom:10px;font-size:14px;text-align:center}
.sucesso{color:green}
.erro{color:red}
</style>
</head>
<body>
<div class="box">
<h2>Criar conta grátis</h2>

<?php if($erro): ?>
<div class="msg erro"><?= $erro ?></div>
<?php endif; ?>

<?php if($sucesso): ?>
<div class="msg sucesso">Conta criada com sucesso!<br>Esta janela será fechada.</div>
 <a href="login.php">Fazer login</a>
<script>
    setTimeout(function(){
        window.opener.location.href = 'login.php';
        window.close();
    }, 2000);
</script>
<?php else: ?>
<form method="post" onsubmit="return validar()">
<input type="text" name="nome" placeholder="Nome completo" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" id="senha" name="senha" placeholder="Senha" required>
<input type="password" id="confirmar" name="confirmar" placeholder="Confirmar senha" required>
<button type="submit">Criar conta</button>
</form>
<?php endif; ?>
</div>

<script>
function validar(){
    let s1 = document.getElementById('senha').value;
    let s2 = document.getElementById('confirmar').value;
    if(s1 !== s2){
        alert('As senhas não coincidem');
        return false;
    }
    if(s1.length < 8){
        alert('A senha deve ter pelo menos 8 caracteres');
        return false;
    }
    return true;
   
}
</script>
</body>
</html>
