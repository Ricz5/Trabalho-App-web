<?php
require __DIR__ . "/inc/sessao.php";
unset($_SESSION['admin']);   // só sai do painel; a sessão de cliente (se houver) continua
header('Location: entrar.php');
