<?php
$senha_digitada = '12345678';

$hash_do_banco = '$2y$10$e0NRFf1EHD1nFQ7YHBd/eeYBfZQxZ2g2aNR3CwL67J5gRQF2vC5Fi';

var_dump(password_verify($senha_digitada, $hash_do_banco));
