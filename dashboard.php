<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario_id'];
$nome = $_SESSION['usuario_nome'];

// Buscar cursos em que o aluno está inscrito
// Para simplificação: todos os cursos
$cursos = $pdo->query("SELECT id, titulo, descricao FROM cursos ORDER BY criado_em DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Dashboard do Aluno</title>
<style>
* { box-sizing:border-box; margin:0; padding:0; font-family: Arial, Helvetica, sans-serif; }

body {
    background:#f4f6f8;
}

/* SIDEBAR */
.sidebar {
    width:240px;
    height:100vh;
    background:#0b4f6c;
    position:fixed;
    top:0;
    left:0;
    color:#fff;
}

.sidebar h2 {
    background:#2ecc71;
    margin:0;
    padding:20px;
    text-align:center;
    font-size:22px;
}

.sidebar a {
    display:block;
    padding:15px 20px;
    color:#fff;
    text-decoration:none;
    border-bottom:1px solid rgba(255,255,255,.1);
}

.sidebar a:hover {
    background:rgba(255,255,255,.1);
}

/* CONTEÚDO */
.content {
    margin-left:240px;
    padding:30px;
}

.header h1 {
    color:#0b4f6c;
    font-size:28px;
}

.header p {
    margin-top:5px;
    color:#555;
}

/* CARDS RESUMO */
.cards {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
    margin-bottom:40px;
}

.card {
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
}

.card h3 { color:#0b4f6c; margin-bottom:10px; }
.card p { font-size:24px; color:#2ecc71; }

/* CURSOS */
.course {
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    margin-bottom:20px;
    position:relative;
}

.course h3 {
    color:#0b4f6c;
}

/* PROGRESSO */
.progress {
    background:#ddd;
    border-radius:8px;
    height:25px;
    margin-top:10px;
}

.progress span {
    display:block;
    height:100%;
    background:#2ecc71;
    border-radius:8px;
    color:#fff;
    text-align:center;
    line-height:25px;
}

/* TRÊS PONTOS */
.more-btn {
    position:absolute;
    top:20px;
    right:20px;
    cursor:pointer;
    font-size:22px;
    user-select:none;
}

.details {
    display:none;
    position:absolute;
    top:50px;
    right:20px;
    background:#fff;
    border-radius:8px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
    padding:10px;
    z-index:10;
}

.details a {
    display:block;
    text-decoration:none;
    color:#0b4f6c;
    margin:5px 0;
}

.details a:hover { color:#27ae60; }
</style>
<script>
function toggleDetails(id){
    const el = document.getElementById ('details-' + id);
    el.style.display = (el.style.display === 'block') ? 'none' : 'block';
}
</script>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>FonteCursos</h2>
    <a href="dashboard.php">🏠 Início</a>
    <a href="cursos.php">📚 Meus Cursos</a>
    <a href="videoaulas.php">🎥 Videoaulas</a>
    <a href="questionarios.php">📝 Questionários</a>
    <a href="progresso.php">📊 Progresso</a>
    <a href="logout.php">🚪 Sair</a>
</div>

<!-- CONTEÚDO -->
<div class="content">

<div class="header">
    <h1>Bem-vinda, <?= htmlspecialchars($nome) ?></h1>
    <p>Seu painel de aprendizagem</p>
</div>

<!-- CARDS RESUMO -->
<div class="cards">
    <div class="card">
        <h3>Cursos</h3>
        <p><?= count($cursos) ?></p>
    </div>
    <div class="card">
        <h3>Concluídos</h3>
        <p>
        <?php
        $stmt = $pdo->prepare("
            SELECT COUNT(DISTINCT m.id) 
            FROM modulos m
            JOIN questionarios q ON q.id_modulo = m.id
            JOIN perguntas p ON p.id_questionario = q.id
            JOIN respostas r ON r.id_pergunta = p.id
            WHERE r.id_usuario = ?
        ");
        $stmt->execute([$id_usuario]);
        echo $stmt->fetchColumn();
        ?>
        </p>
    </div>
    <div class="card">
        <h3>Questionários</h3>
        <p>
        <?php
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM questionarios
        ");
        $stmt->execute();
        echo $stmt->fetchColumn();
        ?>
        </p>
    </div>
</div>

<!-- LISTA DE CURSOS -->
<?php foreach($cursos as $curso): 
    // total módulos
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM modulos WHERE id_curso=?");
    $stmt->execute([$curso['id']]);
    $total = $stmt->fetchColumn();

    // módulos concluídos pelo aluno
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT q.id_modulo)
        FROM respostas r
        JOIN perguntas p ON p.id = r.id_pergunta
        JOIN questionarios q ON q.id = p.id_questionario
        JOIN modulos m ON m.id = q.id_modulo
        WHERE r.id_usuario = ? AND m.id_curso = ?
    ");
    $stmt->execute([$id_usuario, $curso['id']]);
    $concluidos = $stmt->fetchColumn();

    $percent = $total ? round(($concluidos/$total)*100) : 0;
?>
<div class="course">
    <h3><?= htmlspecialchars($curso['titulo']) ?></h3>
    <p><?= htmlspecialchars($curso['descricao']) ?></p>
    <?php if($total): ?>
    <div class="progress">
        <span style="width:<?= $percent ?>%"><?= $percent ?>%</span>
    </div>
    <?php else: ?>
        <p>Nenhum módulo disponível neste curso.</p>
    <?php endif; ?>

    <!-- TRÊS PONTOS -->
    <div class="more-btn" onclick="toggleDetails(<?= $curso['id'] ?>)">&#x22EE;</div>
    <div class="details" id="details-<?= $curso['id'] ?>">
        <a href="curso.php?id=<?= $curso['id'] ?>">Acessar Curso</a>
        <a href="videoaulas.php?curso=<?= $curso['id'] ?>">Videoaulas</a>
        <a href="questionarios.php?curso=<?= $curso['id'] ?>">Questionário</a>
        
        
    </div>
</div>
<?php endforeach; ?>

</div>
</body>
</html>
