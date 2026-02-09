<?php
require 'conexao.php';

$email = 'admin@plataforma.com';
$senha = '12345678';

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<pre>";
var_dump($usuario);

if ($usuario) {
    echo "<br>Teste password_verify: ";
    var_dump(password_verify($senha, $usuario['senha_hash']));
}
