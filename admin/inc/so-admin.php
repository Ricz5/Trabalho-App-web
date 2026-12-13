<?php
// Páginas só para o admin: sem login de admin, vai para o entrar.php do painel
require __DIR__ . "/sessao.php";
if (!$admin) { header('Location: entrar.php'); exit; }
require __DIR__ . "/../../bd/ligacao.php";
