<?php
session_start();
require 'conexao.php';

/* Segurança */
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'aluno') {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario_id'];

if (!isset($_GET['id'])) {
    die("Questionário inválido.");
}

$id_questionario = (int) $_GET['id'];

/* Buscar questionário */
$stmt = $pdo->prepare("
    SELECT titulo
    FROM questionarios
    WHERE id = ?
");
$stmt->execute([$id_questionario]);
$questionario = $stmt->fetch();

if (!$questionario) {
    die("Questionário não encontrado.");
}

/* Buscar respostas + gabarito */
$stmt = $pdo->prepare("
    SELECT 
        p.pergunta,
        p.opcao_a,
        p.opcao_b,
        p.opcao_c,
        p.opcao_d,
        p.correta,
        r.resposta_usuario
    FROM perguntas p
    JOIN respostas r ON r.id_pergunta = p.id
    WHERE r.id_usuario = ?
      AND p.id_questionario = ?
");
$stmt->execute([$id_usuario, $id_questionario]);
$respostas = $stmt->fetchAll();

$total = count($respostas);
$acertos = 0;

foreach ($respostas as $r) {
    if ($r['resposta_usuario'] === $r['correta']) {
        $acertos++;
    }
}

$percentual = $total ? round(($acertos / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Resultado do Questionário</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f8;
}
.container{
    max-width:800px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}
h1{
    color:#0b4f6c;
}
.resultado{
    background:#0b4f6c;
    color:#fff;
    padding:20px;
    border-radius:10px;
    text-align:center;
    margin:20px 0;
}
.correta{
    color:#27ae60;
    font-weight:bold;
}
.errada{
    color:#e74c3c;
    font-weight:bold;
}
.pergunta{
    margin-top:25px;
}
.btn{
    display:block;
    margin-top:30px;
    background:#f26522;
    color:#fff;
    padding:15px;
    text-align:center;
    text-decoration:none;
    border-radius:8px;
}
</style>
</head>

<body>

<div class="container">
    <h1><?= htmlspecialchars($questionario['titulo']) ?></h1>

    <div class="resultado">
        <h2><?= $percentual ?>%</h2>
        <p><?= $acertos ?> acertos de <?= $total ?> perguntas</p>
    </div>

    <?php foreach ($respostas as $index => $r): ?>
        <div class="pergunta">
            <p><strong><?= ($index+1) ?>.</strong> <?= htmlspecialchars($r['pergunta']) ?></p>

            <p>
                Sua resposta:
                <span class="<?= $r['resposta_usuario'] === $r['correta'] ? 'correta' : 'errada' ?>">
                    <?= $r['resposta_usuario'] ?>
                </span>
            </p>

            <?php if ($r['resposta_usuario'] !== $r['correta']): ?>
                <p>Resposta correta: <strong><?= $r['correta'] ?></strong></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <a class="btn" href="dashboard.php">Voltar ao Dashboard</a>
</div>

</body>
</html>








