<?php
// Incluído no topo de todas as páginas do painel, antes de qualquer HTML.
// Usa a mesma sessão do site (inc/sessao.php), mais as credenciais do admin
require __DIR__ . "/../../inc/sessao.php";
require __DIR__ . "/../config.php";
$admin = $_SESSION['admin'] ?? false;   // true depois do login do admin
