<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario_id'];
$id_questionario = $_POST['questionario_id'];
$respostas = $_POST['respostas'] ?? [];

$total = 0;
$acertos = 0;

foreach ($respostas as $id_pergunta => $resposta_usuario) {

    $stmt = $pdo->prepare("
        SELECT correta FROM perguntas WHERE id=?
    ");
    $stmt->execute([$id_pergunta]);
    $pergunta = $stmt->fetch();

    if (!$pergunta) continue;

    $correta = $pergunta['correta'];
    $total++;

    if ($resposta_usuario === $correta) {
        $acertos++;
    }

    /* SALVAR RESPOSTA */
    $stmt = $pdo->prepare("
        INSERT INTO respostas (id_usuario, id_pergunta, resposta_usuario)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$id_usuario, $id_pergunta, $resposta_usuario]);
}

$percent = $total ? round(($acertos / $total) * 100) : 0;
/* IDENTIFICAR MÓDULO DO QUESTIONÁRIO */
$stmt = $pdo->prepare("
    SELECT id_modulo FROM questionarios WHERE id=?
");
$stmt->execute([$id_questionario]);
$id_modulo = $stmt->fetchColumn();

$concluido = ($percent >= 60) ? 1 : 0;

/* SALVAR PROGRESSO */
$stmt = $pdo->prepare("
    INSERT INTO progresso_modulos (id_usuario, id_modulo, nota, concluido)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
        nota = VALUES(nota),
        concluido = VALUES(concluido),
        data_conclusao = NOW()
");
$stmt->execute([$id_usuario, $id_modulo, $percent, $concluido]);

?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Resultado</title>
<style>
body{font-family:Arial;background:#f4f6f8;padding:40px;text-align:center}
.box{background:#fff;padding:40px;border-radius:12px;display:inline-block}
h1{color:#0b4f6c}
</style>
</head>
<body>

<div class="box">
<h1>Resultado</h1>

<p>Acertos: <strong><?= $acertos ?></strong> / <?= $total ?></p>
<p>Aproveitamento: <strong><?= $percent ?>%</strong></p>

<?php if ($percent >= 60): ?>
<p style="color:green">✔ Questionário concluído</p>
<?php else: ?>
<p style="color:red">✖ Precisa tentar novamente</p>
<?php endif; ?>

<a href="dashboard.php">Voltar ao dashboard</a>
</div>

</body>
</html>