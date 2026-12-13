<?php
// Incluído no topo de todas as páginas, antes de qualquer HTML
date_default_timezone_set('Europe/Lisbon');      // para "hoje" e as 48 h de cancelamento
require __DIR__ . "/funcoes.php";

// O servidor guarda as sessões até 30 dias (por omissão são só 24 minutos), para o "Manter sessão iniciada"
// funcionar. Sem essa opção, o cookie da sessão apaga-se ao fechar o browser e a sessão acaba na mesma
ini_set('session.gc_maxlifetime', 30 * 24 * 3600);
session_start();
$utilizador = $_SESSION['utilizador'] ?? null;   // utilizador com sessão iniciada, ou null
