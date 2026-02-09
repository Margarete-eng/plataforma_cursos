<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}


// Lista de cursos e imagens
$cursos = [
    'Informática' => 'img/informatica.jpg',
    'Inglês' => 'img/ingles.jpg',
    'Programação' => 'img/programacao.jpg',
    'Contabilidade' => 'img/contabilidade.jpg'
];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Cursos</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{margin:0; padding:0; box-sizing:border-box; font-family: Arial, Helvetica, sans-serif;}
body{
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
        url('https://images.unsplash.com/photo-1596496050598-6f0c2e02ce8c');
    background-size:cover;
    background-position:center;
    color:#fff;
}

/* MENU LATERAL */
.menu-btn{
    position:fixed; top:20px; left:20px; font-size:28px; cursor:pointer;
    background:rgba(255,255,255,0.15); padding:10px 14px; border-radius:50%; transition:0.3s;
}
.menu-btn:hover{ background:rgba(255,255,255,0.3); }
.sidebar{
    position:fixed; top:0; left:-260px; width:260px; height:100%; background:rgba(15,23,42,0.95); padding:25px; transition:0.4s;
}
.sidebar.active{ left:0; }
.sidebar h3{ margin-bottom:25px; text-align:center; color:#38bdf8; }
.sidebar a{ display:block; color:#fff; text-decoration:none; padding:12px; border-radius:6px; margin-bottom:8px; transition:0.3s; }
.sidebar a:hover{ background:#38bdf8; color:#000; }

/* CARDS DE CURSOS */
.container{
    margin-left:20px;
    padding:20px;
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:20px;
}

.course-card{
    background:rgba(255,255,255,0.12);
    width:250px;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    transition:0.3s;
    cursor:pointer;
    text-decoration:none;
    color:#fff;
}
.course-card:hover{
    transform:translateY(-10px);
    box-shadow:0 20px 40px rgba(0,0,0,0.5);
}
.course-card img{
    width:100%;
    height:150px;
    object-fit:cover;
}
.course-card .content{
    padding:15px;
}
.course-card h4{
    margin-bottom:8px;
    color:#38bdf8;
}
.course-card p{
    font-size:14px;
    opacity:0.85;
}

/* BOTOES */
.card-buttons{
    display:flex;
    justify-content:space-between;
    margin-top:10px;
}
.card-buttons a{
    flex:1;
    text-align:center;
    padding:8px 5px;
    margin:2px;
    border-radius:8px;
    background:#38bdf8;
    color:#000;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
}
.card-buttons a:hover{ background:#22c1f2; }

/* RESPONSIVO */
@media(max-width:600px){
    .course-card{ width:90%; }
}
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

<div class="container">
    <?php foreach($cursos as $nome => $imagem): ?>
        <div class="course-card">
            <img src="<?= $imagem ?>" alt="<?= htmlspecialchars($nome) ?>">
            <div class="content">
                <h4><?= htmlspecialchars($nome) ?></h4>
                <p>Clique para ver os módulos e videoaulas deste curso.</p>
                <div class="card-buttons">
                    <a href="curso_detalhes.php?curso=<?= urlencode($nome) ?>">Ver Curso</a>
                    <a href="questionarios.php?curso=<?= urlencode($nome) ?>">Questionários</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
function toggleMenu(){
    document.getElementById('sidebar').classList.toggle('active');
}
</script>

</body>
</html>
