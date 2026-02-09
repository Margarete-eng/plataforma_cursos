<?php
session_start();
session_destroy(); // encerra todas as sessões
header("Location: index.php");
exit;
?>
