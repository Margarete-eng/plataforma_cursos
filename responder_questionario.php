<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario_id'];
$id_questionario = $_GET['q'] ?? null;

if (!$id_questionario) {
    die("Questionário inválido");
}

/* QUESTIONÁRIO */
$stmt = $pdo->prepare("SELECT titulo FROM questionarios WHERE id=?");
$stmt->execute([$id_questionario]);
$questionario = $stmt->fetch();

if (!$questionario) {
    die("Questionário não encontrado");
}

/* PERGUNTAS */
$stmt = $pdo->prepare("
    SELECT * FROM perguntas 
    WHERE id_questionario=?
");
$stmt->execute([$id_questionario]);
$perguntas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($questionario['titulo']) ?></title>
<style>
body{font-family:Arial;background:#f4f6f8;padding:30px}
.box{background:#fff;padding:30px;max-width:800px;margin:auto;border-radius:12px}
.pergunta{margin-bottom:25px}
button{padding:12px 20px;background:#2ecc71;color:#fff;border:none;border-radius:6px}
</style>
</head>
<body>

<div class="box">
<h2><?= htmlspecialchars($questionario['titulo']) ?></h2>

<form method="POST" action="corrigir_questionario.php">

<input type="hidden" name="questionario_id" value="<?= $id_questionario ?>">

<?php foreach ($perguntas as $p): ?>
<div class="pergunta">
    <p><strong><?= htmlspecialchars($p['enunciado']) ?></strong></p>

    <?php foreach (['A','B','C','D'] as $letra): 
        $campo = "alternativa_" . strtolower($letra);
        if (!$p[$campo]) continue;
    ?>
    <label>
        <input type="radio" 
               name="respostas[<?= $p['id'] ?>]" 
               value="<?= $letra ?>" required>
        <?= htmlspecialchars($p[$campo]) ?>
    </label><br>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>

<button>Enviar respostas</button>
</form>

</div>

</body>
</html>