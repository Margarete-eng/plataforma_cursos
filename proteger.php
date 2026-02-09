<?php

// proteger.php - arquivo para incluir no topo das páginas privadas
session_start();

if (!isset($_SESSION['aluno_id'])) {
    // redireciona para login se não estiver logado
    header("Location: index.php");
    exit;
}
?>
