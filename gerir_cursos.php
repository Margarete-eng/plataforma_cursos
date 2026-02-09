<?php
session_start();
require 'conexao.php';

/* Proteção */
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'instrutor') {
    header("Location: login.php");
    exit;
}

$id_instrutor = $_SESSION['usuario_id'];
$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $thumbnail = trim($_POST['thumbnail']);

    if (empty($titulo) || empty($descricao)) {
        $erro = "Preencha todos os campos obrigatórios.";
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO cursos (titulo, descricao, id_instrutor, thumbnail)
            VALUES (?, ?, ?, ?)
        ");

        $inseriu = $stmt->execute([$titulo, $descricao, $id_instrutor, $thumbnail]);

        if ($inseriu) {
            $sucesso = "Curso criado com sucesso!";
        } else {
            $erro = "Erro ao criar curso. Tente novamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Criar Curso</title>

<style>
*{ box-sizing:border-box; }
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

.header h1{
    margin:0;
    color:#0b4f6c;
}

/* FORMULÁRIO */
.form{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    max-width:600px;
}

.form label{
    display:block;
    margin-top:10px;
    color:#0b4f6c;
}
.form input, .form textarea{
    width:100%;
    padding:10px;
    margin-top:8px;
    border:1px solid #ccc;
    border-radius:8px;
}
.form button{
    margin-top:15px;
    padding:12px 18px;
    background:#f26522;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
.form button:hover{
    background:#d3541a;
}

.msg{
    margin-top:15px;
    padding:10px;
    border-radius:8px;
}
.erro{ background:#ffdddd; color:#a00; }
.sucesso{ background:#ddffdd; color:#0a0; }
</style>
</head>

<body>

<div class="sidebar">
    <h2>Instrutor</h2>
    <a href="dashboard_instrutor.php">📊 Painel</a>
    <a href="criar_curso.php">➕ Criar Curso</a>
    <a href="logout.php">🚪 Sair</a>
</div>

<div class="content">
    <div class="header">
        <h1>Criar Curso</h1>
        <p>Adicione um novo curso para seus alunos</p>
    </div>

    <div class="form">
        <?php if($erro): ?>
            <div class="msg erro"><?= $erro ?></div>
        <?php endif; ?>

        <?php if($sucesso): ?>
            <div class="msg sucesso"><?= $sucesso ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Título</label>
            <input type="text" name="titulo" required>

            <label>Descrição</label>
            <textarea name="descricao" rows="5" required></textarea>

            <label>Thumbnail (link da imagem)</label>
            <input type="text" name="thumbnail" placeholder="https://...">

            <button type="submit">Criar Curso</button>
        </form>
    </div>
</div>

</body>
</html>
