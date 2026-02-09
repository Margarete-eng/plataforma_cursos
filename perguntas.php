<?php require 'config.php'; require 'auth.php'; 
?>
<!DOCTYPE html>
<html>
<head>
<title>Pergunta</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    {margin:0;font-family:Arial;background:#f4f6f8}
a{text-decoration:none}
.container{max-width:1100px;margin:auto;padding:30px}
.btn{background:#2ecc71;color:#fff;padding:10px 15px;border-radius:6px}
</style>
</head>
<body>
<div class="container">
<h3>O que é PHP?</h3>
<ul>
<li><a href="respostas.php">Linguagem de programação</a></li>
<li>Sistema operativo</li>
<li>Navegador</li>
</ul>
</div>
<div>
    <?php foreach ($perguntas as $p): ?>
    <p><strong><?= $p['enunciado'] ?></strong></p>

    <?php foreach (['a','b','c','d'] as $alt): ?>
        <?php if ($p['alternativa_'.$alt]): ?>
            <label>
                <input type="radio"
                       name="resposta[<?= $p['id'] ?>]"
                       value="<?= $alt ?>" required>
                <?= $p['alternativa_'.$alt] ?>
            </label><br>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endforeach; ?>

</div>
</body>
</html>