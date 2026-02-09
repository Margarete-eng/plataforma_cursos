<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario_id'];
$id_curso = $_GET['curso'] ?? null;

if (!$id_curso) {
    die("Curso inválido");
}

/* CURSO */
$stmt = $pdo->prepare("SELECT titulo FROM cursos WHERE id=?");
$stmt->execute([$id_curso]);
$curso = $stmt->fetch();

if (!$curso) {
    die("Curso não encontrado");
}

/* MÓDULOS + VÍDEOS */
$stmt = $pdo->prepare("
    SELECT 
        m.id AS modulo_id,
        m.titulo AS modulo,
        v.titulo AS video,
        v.url_video
    FROM modulos m
    LEFT JOIN videoaulas v ON v.modulo_id = m.id
    WHERE m.curso_id = ?
    ORDER BY m.ordem
");
$stmt->execute([$id_curso]);
$dados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Vídeo-aulas</title>
<style>
body{font-family:Arial;background:#f4f6f8;padding:30px}
h1{color:#0b4f6c}
.modulo{background:#fff;padding:20px;margin-bottom:20px;border-radius:10px}
.video{margin-top:10px}
iframe{width:100%;height:360px;border-radius:10px}
</style>
</head>
<body>

<h1><?= htmlspecialchars($curso['titulo']) ?> – Vídeo-aulas</h1>

<?php
$moduloAtual = null;
foreach ($dados as $d):

    if ($moduloAtual !== $d['modulo_id']):
        if ($moduloAtual !== null) echo "</div>";
        $moduloAtual = $d['modulo_id'];
        echo "<div class='modulo'><h3>{$d['modulo']}</h3>";
    endif;

    if ($d['video']):
?>
    <div class="video">
        <p><?= htmlspecialchars($d['video']) ?></p>
        <iframe src="<?= htmlspecialchars($d['url_video']) ?>" allowfullscreen></iframe>
    </div>
<?php
    else:
        echo "<p>Sem vídeo neste módulo</p>";
    endif;

endforeach;
if ($moduloAtual !== null) echo "</div>";
?>

</body>
</html>