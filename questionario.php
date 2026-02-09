<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Recebe curso e questionário
$curso = isset($_GET['curso']) ? $_GET['curso'] : '';
$qNome = isset($_GET['q']) ? $_GET['q'] : '';

// Definir perguntas e respostas
$questionarios = [
    'Introdução à Informática' => [
        [
            'pergunta' => 'O que é um computador?',
            'opcoes' => ['Uma máquina de calcular', 'Um animal', 'Um programa de TV', 'Uma fruta'],
            'resposta' => 0
        ],
        [
            'pergunta' => 'Qual dispositivo é de entrada?',
            'opcoes' => ['Teclado', 'Monitor', 'Impressora', 'Alto-falante'],
            'resposta' => 0
        ]
    ],
    'Softwares Básicos' => [
        [
            'pergunta' => 'Qual é um software de edição de texto?',
            'opcoes' => ['Word', 'Excel', 'Chrome', 'Windows'],
            'resposta' => 0
        ]
    ]
];

// Seleciona perguntas do questionário atual
$perguntas = isset($questionarios[$qNome]) ? $questionarios[$qNome] : [];

$respostaCorreta = 0;
$respostaAluno = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $respostaAluno = $_POST['resposta'] ?? [];
    foreach($respostaAluno as $i => $r){
        if($perguntas[$i]['resposta'] == $r){
            $respostaCorreta++;
        }
    }
}
if (isset($_GET['reset'])) {
    $stmt = $pdo->prepare("
        DELETE r FROM respostas r
        JOIN perguntas p ON p.id = r.id_pergunta
        WHERE r.id_usuario = ? AND p.id_questionario = ?
    ");
    $stmt->execute([$id_usuario, $questionario['id']]);

    header("Location: questionarios.php?id_modulo=$id_modulo");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($qNome) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{font-family:Arial,sans-serif; background:linear-gradient(120deg,#0b4f6c,#2ecc71); color:#fff; padding:20px;}
.container{max-width:700px;margin:50px auto;background:rgba(0,0,0,0.3);padding:30px;border-radius:12px;}
h1{text-align:center;color:#38bdf8;margin-bottom:25px;}
h3{margin-bottom:10px;}
label{display:block;margin-bottom:8px;cursor:pointer;}
button{padding:10px 20px;background:#38bdf8;color:#000;border:none;border-radius:8px;font-weight:bold;cursor:pointer;transition:0.3s;}
button:hover{background:#22c1f2;}
.result{margin-top:20px;font-size:18px;color:#22f238;text-align:center;}
</style>
</head>
<body>
<div class="container">
<h1><?= htmlspecialchars($qNome) ?></h1>

<?php if($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <div class="result">
        Você acertou <?= $respostaCorreta ?> de <?= count($perguntas) ?> perguntas!
    </div>
    <a href="questionarios.php"><button>Voltar</button></a>
<?php else: ?>
<form method="post">
    <?php foreach($perguntas as $i => $p): ?>
        <h3><?= $i+1 ?>. <?= htmlspecialchars($p['pergunta']) ?></h3>
        <?php foreach($p['opcoes'] as $k => $op): ?>
            <label>
                <input type="radio" name="resposta[<?= $i ?>]" value="<?= $k ?>" required>
                <?= htmlspecialchars($op) ?>
            </label>
        <?php endforeach; ?>
    <?php endforeach; ?>
    <button type="submit">Enviar Respostas</button>
</form>
<?php endif; ?>
</div>
</body>
</html>
