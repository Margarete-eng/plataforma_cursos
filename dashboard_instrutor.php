<?php
session_start();
require 'conexao.php';

/* Proteção */
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'instrutor') {
    header("Location: login.php");
    exit;
}

$id_instrutor = $_SESSION['usuario_id'];
$nome = $_SESSION['usuario_nome'];

/* Buscar cursos do instrutor */
$stmt = $pdo->prepare("
    SELECT id, titulo, descricao, criado_em
    FROM cursos
    WHERE id_instrutor = ?
    ORDER BY criado_em DESC
");
$stmt->execute([$id_instrutor]);
$cursos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Painel do Instrutor</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#f4f6f8;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:#0b4f6c;
    position:fixed;
    left:0;
    top:0;
    color:#fff;
}
.sidebar h2{
    background:#f26522;
    margin:0;
    padding:20px;
    text-align:center;
}
.sidebar a{
    display:block;
    padding:15px 20px;
    color:#fff;
    text-decoration:none;
    border-bottom:1px solid rgba(255,255,255,.1);
}
.sidebar a:hover{
    background:rgba(255,255,255,.15);
}

/* CONTEÚDO */
.content{
    margin-left:240px;
    padding:30px;
}

.header{
    margin-bottom:30px;
}
.header h1{
    margin:0;
    color:#0b4f6c;
}

/* BOTÃO */
.btn{
    display:inline-block;
    background:#f26522;
    color:#fff;
    padding:12px 18px;
    border-radius:8px;
    text-decoration:none;
    margin-bottom:20px;
}
.btn:hover{
    background:#d3541a;
}

/* CARD CURSO */
.course{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    margin-bottom:20px;
    position:relative;
}
.course h3{
    margin:0;
    color:#0b4f6c;
}
.course p{
    color:#555;
}

/* AÇÕES */
.actions{
    margin-top:15px;
}
.actions a{
    margin-right:10px;
    font-size:14px;
    text-decoration:none;
    color:#f26522;
}
.actions a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Instrutor</h2>
    <a href="dashboard_instrutor.php">📊 Painel</a>
    <a href="criar_curso.php">➕ Criar Curso</a>
    <a href="logout.php">🚪 Sair</a>
</div>

<!-- CONTEÚDO -->
<div class="content">

<div class="header">
    <h1>Bem-vindo, <?= htmlspecialchars($nome) ?></h1>
    <p>Gestão de cursos e conteúdos</p>
</div>

<a href="criar_curso.php" class="btn">+ Novo Curso</a>

<?php if(!$cursos): ?>
    <p>Nenhum curso criado ainda.</p>
<?php endif; ?>

<?php foreach($cursos as $curso): ?>

<div class="course">
    <h3><?= htmlspecialchars($curso['titulo']) ?></h3>
    <p><?= htmlspecialchars($curso['descricao']) ?></p>

    <div class="actions">
        <a href="modulos.php?curso=<?= $curso['id'] ?>">📚 Módulos</a>
        <a href="videoaulas.php?curso=<?= $curso['id'] ?>">🎥 Videoaulas</a>
        <a href="questionarios.php?curso=<?= $curso['id'] ?>">📝 Questionários</a>
        <a href="editar_curso.php?id=<?= $curso['id'] ?>">✏️ Editar</a>
    </div>
</div>

<?php endforeach; ?>

</div>
</body>
</html>
