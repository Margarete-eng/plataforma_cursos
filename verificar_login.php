<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$curso = $_GET['curso'] ?? '';
header("Location: curso_detalhes.php?curso=" . urlencode($curso));
exit;
?>