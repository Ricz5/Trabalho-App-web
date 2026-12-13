<?php
require __DIR__ . "/inc/sessao.php";
require __DIR__ . "/bd/ligacao.php";

$locais = consulta('SELECT * FROM locais ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locais de Levantamento - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container">
        <h1 style="color: var(--primary); margin-bottom: 8px;">Estações de Levantamento</h1>
        <p style="color: var(--text-muted); margin-bottom: 30px;">Encontra a estação RentGo mais próxima de ti em Portugal.</p>

        <div class="grid-3">
            <?php foreach ($locais as $l): ?>
                <div class="card-vantagem">
                    <h3>📍 <?= e($l['nome']) ?></h3>
                    <p><strong>Morada:</strong> <?= e($l['morada']) ?></p>
                    <p style="margin-top: 6px;"><strong>Horário:</strong> <?= e($l['horario']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>

</body>
</html>
