<?php require 'config.php'; require 'auth.php';
foreach ($_POST['resposta'] as $id_pergunta => $resposta_usuario) {

    $stmt = $pdo->prepare("
        INSERT INTO respostas (id_usuario, id_pergunta, resposta_usuario)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([
        $_SESSION['usuario_id'],
        $id_pergunta,
        $resposta_usuario
    ]);
}
 ?>
<!DOCTYPE html>
<html>
<head>
<title>Resposta</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    {margin:0;font-family:Arial;background:#f4f6f8}
a{text-decoration:none}
.container{max-width:1100px;margin:auto;padding:30px}
.btn{background:#2ecc71;color:#fff;padding:10px 15px;border-radius:6px}
</style>
</head>
<body>
<div class="container">
<h2>Resposta correta 🎉</h2>
<p>PHP é uma linguagem de programação.</p>
<a class="btn" href="dashboard.php">Voltar</a>
</div>
</body>
</html>