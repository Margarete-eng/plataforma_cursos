<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario_id'];
$nome = $_SESSION['usuario_nome'];

$id_curso = $_GET['id'] ?? 0;

// Buscar dados do curso
$stmt = $pdo->prepare("
    SELECT c.*, u.nome AS instrutor
    FROM cursos c
    LEFT JOIN usuarios u ON u.id = c.id_instrutor
    WHERE c.id = ?
");
$stmt->execute([$id_curso]);
$curso = $stmt->fetch();

if (!$curso) {
    die("Curso não encontrado.");
}

// Buscar módulos do curso
$stmt = $pdo->prepare("SELECT * FROM modulos WHERE id_curso=? ORDER BY ordem ASC");
$stmt->execute([$id_curso]);
$modulos = $stmt->fetchAll();

// Buscar progresso do aluno
$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT q.id_modulo) as concluidos
    FROM respostas r
    JOIN perguntas p ON p.id = r.id_pergunta
    JOIN questionarios q ON q.id = p.id_questionario
    JOIN modulos m ON m.id = q.id_modulo
    WHERE r.id_usuario = ? AND m.id_curso = ?
");
$stmt->execute([$id_usuario, $id_curso]);
$concluidos = $stmt->fetchColumn();

$total_modulos = count($modulos);
$percent = $total_modulos ? round(($concluidos/$total_modulos)*100) : 0;
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($curso['titulo']) ?> | Plataforma de Cursos</title>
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

.sidebar a:hover { background:rgba(255,255,255,.1); }

/* CONTEÚDO */
.content {
    margin-left:240px;
    padding:30px;
}

.header h1 { color:#0b4f6c; font-size:28px; }
.header p { margin-top:5px; color:#555; }

/* PROGRESSO */
.progress {
    background:#ddd;
    border-radius:8px;
    height:25px;
    margin:10px 0 20px;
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

/* MÓDULOS */
.module {
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    margin-bottom:20px;
    position:relative;
}

.module h3 { color:#0b4f6c; }

.module ul { list-style:none; margin-top:10px; }
.module li { padding:8px 0; border-bottom:1px solid #eee; }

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

.details a { display:block; text-decoration:none; color:#0b4f6c; margin:5px 0; }
.details a:hover { color:#27ae60; }
</style>
<script>
function toggleDetails(id){
    const el = document.getElementById('details-' + id);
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
    <h1><?= htmlspecialchars($curso['titulo']) ?></h1>
    <p><?= htmlspecialchars($curso['descricao']) ?></p>
    <p><strong>Instrutor:</strong> <?= htmlspecialchars($curso['instrutor'] ?? 'Não informado') ?></p>
</div>

<!-- Progresso -->
<div class="progress">
    <span style="width:<?= $percent ?>%"><?= $percent ?>% Concluído</span>
</div>

<!-- Módulos -->
<?php foreach($modulos as $mod): 
    // Video aulas deste módulo
    $stmt = $pdo->prepare("SELECT * FROM videoaulas WHERE id_modulo=? ORDER BY ordem ASC");
    $stmt->execute([$mod['id']]);
    $videos = $stmt->fetchAll();

    // Questionário deste módulo
    $stmt = $pdo->prepare("SELECT * FROM questionarios WHERE id_modulo=?");
    $stmt->execute([$mod['id']]);
    $questionario = $stmt->fetch();
?>
<div class="module">
    <h3><?= htmlspecialchars($mod['titulo']) ?></h3>
    <p><?= htmlspecialchars($mod['descricao']) ?></p>

    <ul>
    <?php foreach($videos as $v): ?>
        <li>🎥 <a href="<?= htmlspecialchars($v['video_url']) ?>" target="_blank"><?= htmlspecialchars($v['titulo']) ?></a></li>
    <?php endforeach; ?>
    </ul>

    <?php if($questionario): ?>
        <div style="margin-top:10px;">
            <a href="questionarios.php?modulo=<?= $mod['id'] ?>">📝 Acessar Questionário</a>
        </div>
    <?php endif; ?>

    <div class="more-btn" onclick="toggleDetails(<?= $mod['id'] ?>)">&#x22EE;</div>
    <div class="details" id="details-<?= $mod['id'] ?>">
        <?php foreach($videos as $v): ?>
            <a href="<?= htmlspecialchars($v['video_url']) ?>" target="_blank"><?= htmlspecialchars($v['titulo']) ?></a>
        <?php endforeach; ?>
        <?php if($questionario): ?>
            <a href="questionarios.php?modulo=<?= $mod['id'] ?>">Questionário</a>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>

</div>
</body>
</html>
