<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['curso'])) {
    die("Curso não informado.");
}

$id_curso = (int) $_GET['curso'];

/* Buscar dados do curso */
$stmt = $pdo->prepare("SELECT titulo FROM cursos WHERE id = ?");
$stmt->execute([$id_curso]);
$curso = $stmt->fetch();

if (!$curso) {
    die("Curso não encontrado.");
}

/* Buscar módulos do curso */
$stmt = $pdo->prepare("
    SELECT id, titulo, descricao
    FROM modulos
    WHERE id_curso = ?
    ORDER BY ordem ASC
");
$stmt->execute([$id_curso]);
$modulos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Módulos | <?= htmlspecialchars($curso['titulo']) ?></title>

<style>
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background:#f4f6f8;
}
.container {
    max-width:900px;
    margin:40px auto;
}
h1 {
    color:#0b4f6c;
    margin-bottom:30px;
}
.modulo {
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    margin-bottom:20px;
}
.modulo h3 {
    margin:0 0 10px;
    color:#f26522;
}
.modulo p {
    color:#555;
}
.actions {
    margin-top:15px;
}
.actions a {
    display:inline-block;
    padding:10px 15px;
    margin-right:10px;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
    color:#fff;
}
.video {
    background:#0b4f6c;
}
.quiz {
    background:#2ecc71;
}
.voltar {
    display:inline-block;
    margin-bottom:20px;
    text-decoration:none;
    color:#0b4f6c;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">

<a href="dashboard.php" class="voltar">← Voltar ao Dashboard</a>

<h1><?= htmlspecialchars($curso['titulo']) ?> — Módulos</h1>

<?php if (!$modulos): ?>
    <p>Nenhum módulo disponível neste curso.</p>
<?php endif; ?>

<?php foreach ($modulos as $modulo): ?>

<div class="modulo">
    <h3><?= htmlspecialchars($modulo['titulo']) ?></h3>
    <p><?= htmlspecialchars($modulo['descricao']) ?></p>

    <div class="actions">
        <a class="video" href="videoaula.php?modulo=<?= $modulo['id'] ?>">🎥 Assistir Aula</a>
        <a class="quiz" href="questionarios.php?modulo=<?= $modulo['id'] ?>">📝 Questionário</a>
    </div>
</div>

<?php endforeach; ?>

</div>

</body>
</html>
