<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Cursos e questionários disponíveis
$questionarios = [
    'Informática' => ['Introdução à Informática', 'Softwares Básicos'],
    'Programação' => ['Lógica de Programação', 'Algoritmos'],
    'Inglês' => ['Gramática Básica', 'Conversação'],
    'Contabilidade' => ['Noções de Contabilidade', 'Demonstrações Financeiras']
];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Questionários</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif;}
body{background:linear-gradient(120deg,#0b4f6c,#2ecc71); color:#fff; padding:20px;}
h1{text-align:center; margin-bottom:30px; color:#fff;}
.container{display:flex; flex-wrap:wrap; justify-content:center; gap:20px;}
.card{
    background:rgba(255,255,255,0.15); padding:20px; border-radius:12px;
    width:250px; text-align:center; cursor:pointer; transition:0.3s; text-decoration:none; color:#fff;
}
.card:hover{background:rgba(255,255,255,0.3);}
.card h3{margin-bottom:15px; color:#38bdf8;}
.card p{font-size:14px; opacity:0.9;}
</style>
</head>
<body>
<h1>Questionários</h1>
<div class="container">
<?php foreach($questionarios as $curso => $qList): ?>
    <?php foreach($qList as $q): ?>
        <a class="card" href="questionario.php?curso=<?= urlencode($curso) ?>&q=<?= urlencode($q) ?>">
            <h3><?= htmlspecialchars($q) ?></h3>
            <p>Curso: <?= htmlspecialchars($curso) ?></p>
        </a>
    <?php endforeach; ?>
<?php endforeach; ?>
</div>
</body>
</html>
