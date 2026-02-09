<?php
session_start();
require 'conexao.php';

/* Apenas instrutor */
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'instrutor') {
    header("Location: login.php");
    exit;
}

$id_instrutor = $_SESSION['usuario_id'];
$erro = '';
$sucesso = '';

/* Buscar cursos do instrutor */
$stmt = $pdo->prepare("SELECT id, titulo FROM cursos WHERE id_instrutor = ?");
$stmt->execute([$id_instrutor]);
$cursos = $stmt->fetchAll();

/* Buscar módulos do curso */
$modulos = [];
if (isset($_GET['curso'])) {
    $stmt = $pdo->prepare("SELECT id, titulo FROM modulos WHERE id_curso = ?");
    $stmt->execute([$_GET['curso']]);
    $modulos = $stmt->fetchAll();
}

/* Criar questionário */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['criar_questionario'])) {
    $id_modulo = $_POST['id_modulo'];
    $titulo = trim($_POST['titulo']);

    if (!$id_modulo || !$titulo) {
        $erro = "Preencha todos os campos.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO questionarios (id_modulo, titulo) VALUES (?, ?)"
        );
        $stmt->execute([$id_modulo, $titulo]);
        $id_questionario = $pdo->lastInsertId();
        $sucesso = "Questionário criado! Agora adicione perguntas.";
    }
}

/* Adicionar pergunta */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_pergunta'])) {
    $stmt = $pdo->prepare("
        INSERT INTO perguntas
        (id_questionario, pergunta, opcao_a, opcao_b, opcao_c, opcao_d, resposta_correta)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['id_questionario'],
        $_POST['pergunta'],
        $_POST['a'],
        $_POST['b'],
        $_POST['c'],
        $_POST['d'],
        $_POST['correta']
    ]);

    $sucesso = "Pergunta adicionada com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Criar Questionário</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f8;
}
.sidebar{
    width:240px;
    height:100vh;
    background:#0b4f6c;
    position:fixed;
    color:#fff;
}
.sidebar h2{
    background:#f26522;
    padding:20px;
    margin:0;
    text-align:center;
}
.sidebar a{
    display:block;
    padding:15px 20px;
    color:#fff;
    text-decoration:none;
}
.sidebar a:hover{
    background:rgba(255,255,255,.1);
}
.content{
    margin-left:240px;
    padding:30px;
}
.card{
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    margin-bottom:20px;
}
input, select, textarea{
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:15px;
}
button{
    background:#f26522;
    border:none;
    padding:12px 20px;
    color:#fff;
    cursor:pointer;
    border-radius:6px;
}
.msg{
    margin-bottom:15px;
    color:green;
}
.error{
    color:red;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Instrutor</h2>
    <a href="dashboard_instrutor.php">🏠 Dashboard</a>
    <a href="criar_curso.php">📚 Criar Curso</a>
    <a href="criar_modulo.php">📦 Criar Módulo</a>
    <a href="criar_videoaula.php">🎥 Criar Videoaula</a>
    <a href="criar_questionario.php">📝 Criar Questionário</a>
    <a href="logout.php">🚪 Sair</a>
</div>

<div class="content">

<h1>Criar Questionário</h1>

<?php if($erro): ?><p class="error"><?= $erro ?></p><?php endif; ?>
<?php if($sucesso): ?><p class="msg"><?= $sucesso ?></p><?php endif; ?>

<!-- Selecionar curso -->
<form method="GET">
    <label>Curso</label>
    <select name="curso" onchange="this.form.submit()">
        <option value="">Selecione</option>
        <?php foreach($cursos as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($_GET['curso'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                <?= $c['titulo'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php if($modulos): ?>
<div class="card">
<form method="POST">
    <label>Módulo</label>
    <select name="id_modulo" required>
        <?php foreach($modulos as $m): ?>
            <option value="<?= $m['id'] ?>"><?= $m['titulo'] ?></option>
        <?php endforeach; ?>
    </select>

    <label>Título do Questionário</label>
    <input type="text" name="titulo" required>

    <button name="criar_questionario">Criar Questionário</button>
</form>
</div>
<?php endif; ?>

<?php if(isset($id_questionario)): ?>
<div class="card">
<h3>Adicionar Pergunta</h3>
<form method="POST">
    <input type="hidden" name="id_questionario" value="<?= $id_questionario ?>">

    <textarea name="pergunta" placeholder="Pergunta" required></textarea>
    <input type="text" name="a" placeholder="Opção A" required>
    <input type="text" name="b" placeholder="Opção B" required>
    <input type="text" name="c" placeholder="Opção C">
    <input type="text" name="d" placeholder="Opção D">

    <label>Resposta correta</label>
    <select name="correta">
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
        <option value="D">D</option>
    </select>

    <button name="add_pergunta">Adicionar Pergunta</button>
</form>
</div>
<?php endif; ?>

</div>
</body>
</html>
