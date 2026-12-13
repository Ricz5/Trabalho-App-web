<?php
require __DIR__ . "/inc/sessao.php";
session_destroy();
header('Location: index.php');
