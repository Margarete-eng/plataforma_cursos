<?php
// index.php – Página inicial da plataforma
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Fonte Cursos | Plataforma de Cursos Online</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    background:#f4f6f8;
}

/* TOPO */
header{
    background:#0b4f6c;
    color:#fff;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

header h1{
    font-size:22px;
}

nav a{
    color:#fff;
    margin-left:20px;
    text-decoration:none;
    font-size:14px;
}

nav a.login{
    background:#2ecc71;
    padding:8px 15px;
    border-radius:5px;
}

/* BANNER */
.banner{
    background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f');
    background-size:cover;
    background-position:center;
    padding:100px 40px;
    color:#fff;
}

.banner h2{
    font-size:40px;
    margin-bottom:15px;
}

.banner p{
    font-size:17px;
    max-width:650px;
    margin-bottom:30px;
    line-height:1.6;
}

.banner a{
    display:inline-block;
    padding:14px 32px;
    background:#2ecc71;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    font-size:16px;
}

/* CONTEXTUALIZAÇÃO */
.context{
    background:#fff;
    padding:60px 40px;
    text-align:center;
}

.context h3{
    color:#0b4f6c;
    font-size:28px;
    margin-bottom:15px;
}

.context p{
    max-width:800px;
    margin:0 auto;
    color:#555;
    font-size:15px;
    line-height:1.7;
}

/* FLYER DE CURSOS */
.courses{
    background:#f0f3f6;
    padding:60px 30px;
}

.courses h3{
    text-align:center;
    font-size:28px;
    color:#0b4f6c;
    margin-bottom:40px;
}

.course-list{
    display:flex;
    justify-content:center;
    gap:25px;
    flex-wrap:wrap;
}

.course-card{
    background:#fff;
    width:250px;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.12);
    transition:0.3s;
}

.course-card:hover{
    transform:translateY(-6px);
}

.course-card img{
    width:100%;
    height:150px;
    object-fit:cover;
}

.course-card div{
    padding:20px;
}

.course-card h4{
    color:#0b4f6c;
    margin-bottom:8px;
}

.course-card p{
    font-size:14px;
    color:#555;
}

/* BENEFÍCIOS */
.benefits{
    display:flex;
    justify-content:space-around;
    padding:60px 20px;
    background:#fff;
    flex-wrap:wrap;
}

.benefit{
    width:260px;
    text-align:center;
    margin:20px;
}

.benefit h3{
    color:#0b4f6c;
    margin-bottom:10px;
}

.benefit p{
    font-size:14px;
    color:#555;
}

/* ESTATÍSTICAS */
.stats{
    background:#0b4f6c;
    color:#fff;
    display:flex;
    justify-content:space-around;
    padding:45px 20px;
    flex-wrap:wrap;
}

.stat{
    text-align:center;
    margin:15px;
}

.stat h4{
    font-size:30px;
    color:#2ecc71;
}

/* RODAPÉ */
footer{
    background:#083a50;
    color:#fff;
    text-align:center;
    padding:15px;
    font-size:14px;
}

/* RESPONSIVO */
@media(max-width:768px){
    header{
        flex-direction:column;
    }
    nav{
        margin-top:10px;
    }
    .banner{
        text-align:center;
    }
}
</style>
</head>
<body>

<header>
    <h1>Fonte Cursos</h1>
    <nav>
        <a href="#">Início</a>
        <a href="#">Cursos</a>
        <a href="#">Questionários</a>
        <a href="login.php" class="login">Entrar</a>
    </nav>
</header>

<section class="banner">
    <h2>Aprenda Online, Evolua Sempre!</h2>
    <p>
        Uma plataforma completa de cursos online com videoaulas, questionários interativos
        e acompanhamento do seu progresso. Estude no seu ritmo e conquiste novas habilidades.
    </p>
    <a href="login.php">Acessar Plataforma</a>
</section>

<section class="context">
    <h3>Uma plataforma pensada para o seu crescimento</h3>
    <p>
        Na Fonte Cursos você encontra conteúdos organizados por módulos, videoaulas práticas,
        questionários avaliativos e uma experiência simples e intuitiva. Tudo para garantir
        aprendizado real e evolução contínua.
    </p>
</section>

<section class="courses">
    <h3>Cursos Disponíveis</h3>

    <div class="course-list">
        <div class="course-card">
            <img src="https://images.unsplash.com/photo-1581090700227-1e37b190418e">
            <div>
                <h4>Informática</h4>
                <p>Domine ferramentas essenciais para o dia a dia e o mercado de trabalho.</p>
            </div>
        </div>

        <div class="course-card">
            <img src="https://images.unsplash.com/photo-1518770660439-4636190af475">
            <div>
                <h4>Programação</h4>
                <p>Aprenda lógica, algoritmos e desenvolvimento de sistemas modernos.</p>
            </div>
        </div>

        <div class="course-card">
            <img src="https://images.unsplash.com/photo-1529070538774-1843cb3265df">
            <div>
                <h4>Inglês</h4>
                <p>Desenvolva leitura, escrita e conversação com aulas práticas.</p>
            </div>
        </div>

        <div class="course-card">
            <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f">
            <div>
                <h4>Contabilidade</h4>
                <p>Entenda fundamentos financeiros e contábeis de forma simples.</p>
            </div>
        </div>
    </div>
</section>

<section class="benefits">
    <div class="benefit">
        <h3>Videoaulas</h3>
        <p>Aulas online acessíveis a qualquer momento.</p>
    </div>

    <div class="benefit">
        <h3>Questionários</h3>
        <p>Avaliações para reforçar e testar seu conhecimento.</p>
    </div>

    <div class="benefit">
        <h3>Progresso</h3>
        <p>Acompanhe sua evolução em cada curso.</p>
    </div>
</section>

<section class="stats">
    <div class="stat">
        <h4>+20</h4>
        <p>Cursos</p>
    </div>

    <div class="stat">
        <h4>+300</h4>
        <p>Aulas</p>
    </div>

    <div class="stat">
        <h4>+1.000</h4>
        <p>Alunos</p>
    </div>
</section>

<footer>
    © <?php echo date('Y'); ?> Fonte Cursos — Todos os direitos reservados
</footer>

</body>
</html>
