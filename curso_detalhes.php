<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$curso = $_GET['curso'] ?? 'Informática';

// reset manual
if (isset($_GET['reset'])) {
    unset($_SESSION['progresso'][$curso]);
    unset($_SESSION['resultado'][$curso]);
    header("Location: curso_detalhes.php?curso=$curso");
    exit;
}
?>

<h2><?= $curso ?></h2>

<iframe width="100%" height="400"
src="https://www.youtube.com/embed/6JwEYamjXpA"
allowfullscreen></iframe>

<br><br>

<a href="questionarios.php?id_modulo=<?= $modulo['id'] ?>">
    <button>Fazer Questionário</button>
</a>

<?php if (isset($_SESSION['resultado'][$curso])): ?>
    <p><strong>Resultado:</strong> <?= $_SESSION['resultado'][$curso] ?></p>

    <a href="?curso=<?= $curso ?>&reset=1">
        <button style="background:#e67e22">Repor aula e questionário</button>
    </a>
<?php endif; ?>


<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($curso) ?> - Detalhes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* Layout moderno e responsivo */
*{margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif;}
body{
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
        url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f');
    background-size:cover; background-position:center;
    color:#fff; padding:20px;
}
.menu-btn{position:fixed; top:20px; left:20px; font-size:28px; cursor:pointer; background:rgba(255,255,255,0.15); padding:10px 14px; border-radius:50%; transition:0.3s;}
.menu-btn:hover{ background:rgba(255,255,255,0.3);}
.sidebar{position:fixed; top:0; left:-260px; width:260px; height:100%; background:rgba(15,23,42,0.95); padding:25px; transition:0.4s;}
.sidebar.active{ left:0; }
.sidebar h3{ margin-bottom:25px; text-align:center; color:#38bdf8; }
.sidebar a{ display:block; color:#fff; text-decoration:none; padding:12px; border-radius:6px; margin-bottom:8px; transition:0.3s; }
.sidebar a:hover{ background:#38bdf8; color:#000; }

.main{
    max-width:900px; margin:80px auto 0; background:rgba(255,255,255,0.12); padding:30px; border-radius:16px;
    backdrop-filter: blur(8px); box-shadow:0 15px 35px rgba(0,0,0,0.4);
}
.main h1{ margin-bottom:20px; color:#38bdf8; text-align:center; }

.progress-bar-container{ width:100%; background:rgba(255,255,255,0.2); border-radius:10px; overflow:hidden; margin-bottom:20px; height:25px;}
.progress-bar{ height:100%; width:0; background:#38bdf8; text-align:center; line-height:25px; font-weight:bold; transition:0.4s; }

.module{ background:rgba(0,0,0,0.3); padding:15px; border-radius:10px; margin-bottom:15px; transition:0.3s; position:relative;}
.module:hover{ background:rgba(0,0,0,0.5);}
.module h3{ margin-bottom:10px; }
.module iframe{ width:100%; height:250px; border-radius:10px; }
.progress-container{ position:absolute; top:15px; right:15px; font-size:20px; cursor:pointer; color:#fff; transition:0.3s; }
.progress-container.completed{ color:#22f238; }

.btn-questionario{
    display:block; text-align:center; padding:12px 20px; background:#38bdf8; color:#000; font-weight:bold; border-radius:10px; text-decoration:none; margin-top:15px; transition:0.3s;
}
.btn-questionario:hover{ background:#22c1f2; }

.back-btn{ display:inline-block; margin-top:20px; padding:10px 20px; background:#38bdf8; color:#000; font-weight:bold; border-radius:8px; text-decoration:none; transition:0.3s;}
.back-btn:hover{ background:#22c1f2; }
@media(max-width:600px){ .module iframe{ height:200px; } }
</style>
</head>
<body>

<div class="menu-btn" onclick="toggleMenu()">⋮</div>
<div class="sidebar" id="sidebar">
    <h3><?= htmlspecialchars($_SESSION['usuario_nome']); ?></h3>
    <a href="dashboard.php">Visão Geral</a>
    <a href="cursos.php">Cursos</a>
    <a href="questionarios.php">Questionários</a>
    <a href="logout.php">Sair</a>
</div>

<div class="main">
    <h1><?= htmlspecialchars($curso) ?></h1>

    <div class="progress-bar-container">
        <div class="progress-bar" id="progress-bar">0%</div>
    </div>

    <?php foreach($modulos as $index => $modulo): ?>
        <div class="module" data-index="<?= $index ?>">
            <h3><?= htmlspecialchars($modulo['titulo']); ?></h3>
            <iframe src="<?= $modulo['link']; ?>" frameborder="0" allowfullscreen></iframe>
            <div class="progress-container" onclick="toggleProgress(<?= $index ?>)">&#10003;</div>
        </div>
    <?php endforeach; ?>

    <!-- BOTÃO DE QUESTIONÁRIO APARECE APENAS QUANDO TODOS OS MODULOS SÃO CONCLUÍDOS -->
    <a href="questionarios.php?curso=<?= urlencode($curso) ?>" class="btn-questionario" id="btn-questionario" style="display:none;">Responder Questionário</a>

    <a class="back-btn" href="cursos.php">← Voltar para Cursos</a>
</div>

<script>
function toggleMenu(){ document.getElementById('sidebar').classList.toggle('active'); }

// PROGRESSO DOS MODULOS usando localStorage
const curso = "<?= $curso ?>";
const modulos = document.querySelectorAll('.module');
const progressBar = document.getElementById('progress-bar');
const btnQuestionario = document.getElementById('btn-questionario');

function carregarProgresso(){
    const progresso = JSON.parse(localStorage.getItem(curso)) || [];
    modulos.forEach((mod, i)=>{
        if(progresso.includes(i)) mod.querySelector('.progress-container').classList.add('completed');
    });
    atualizarBarra(progresso);
}

function toggleProgress(index){
    const progresso = JSON.parse(localStorage.getItem(curso)) || [];
    const container = modulos[index].querySelector('.progress-container');
    if(container.classList.contains('completed')){
        container.classList.remove('completed');
        const i = progresso.indexOf(index);
        if(i>-1) progresso.splice(i,1);
    } else {
        container.classList.add('completed');
        progresso.push(index);
    }
    localStorage.setItem(curso, JSON.stringify(progresso));
    atualizarBarra(progresso);
}

// ATUALIZA BARRA DE PROGRESSO E BOTÃO DE QUESTIONÁRIO
function atualizarBarra(progresso){
    const total = modulos.length;
    const concluido = progresso.length;
    const perc = Math.round((concluido/total)*100);
    progressBar.style.width = perc + "%";
    progressBar.textContent = perc + "% Concluído";

    // Mostra botão de questionário apenas se todos concluídos
    if(concluido === total && total>0){
        btnQuestionario.style.display = 'block';
    } else {
        btnQuestionario.style.display = 'none';
    }
}

carregarProgresso();
</script>
</body>
</html>
