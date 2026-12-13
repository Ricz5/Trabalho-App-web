<?php
require __DIR__ . "/inc/so-admin.php";

// Apagar um carro: só se não tiver reservas, para não se perder o histórico de pagamentos
// (a base de dados também o impede, com as chaves estrangeiras)
if (isset($_POST['apagar'])) {
    $temReservas = consulta('SELECT COUNT(*) FROM reservas WHERE carro_id = ?', [$_POST['apagar']])->fetchColumn() > 0;

    if (!$temReservas) {
        $imagem = consulta('SELECT imagem FROM carros WHERE id = ?', [$_POST['apagar']])->fetchColumn();
        consulta('DELETE FROM avaliacoes WHERE carro_id = ?', [$_POST['apagar']]);
        consulta('DELETE FROM carros WHERE id = ?', [$_POST['apagar']]);   // os locais do carro (carro_local) vão em cascata
        if ($imagem) apagar_imagem($imagem);
    }
    header('Location: carros.php?' . ($temReservas ? 'com-reservas=1' : 'apagado=1'));
    exit;
}

$carros = consulta("SELECT c.*,
        (SELECT COUNT(*) FROM reservas r WHERE r.carro_id = c.id) AS num_reservas,
        (SELECT GROUP_CONCAT(l.nome, ', ') FROM carro_local cl JOIN locais l ON l.id = cl.local_id WHERE cl.carro_id = c.id) AS locais
    FROM carros c ORDER BY c.nome")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carros - RentGo Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/menu.php";
?>

    <main class="container">
        <div class="titulo-admin">
            <h1>Carros</h1>
            <a href="carro.php" class="btn-primary">+ Adicionar carro</a>
        </div>

        <?php if (isset($_GET['guardado'])): ?>
            <p role="status" class="msg-form msg-ok" style="margin-bottom: 15px;">Carro guardado.</p>
        <?php elseif (isset($_GET['apagado'])): ?>
            <p role="status" class="msg-form msg-ok" style="margin-bottom: 15px;">Carro apagado.</p>
        <?php elseif (isset($_GET['com-reservas'])): ?>
            <p role="alert" class="msg-form msg-erro" style="margin-bottom: 15px;">Este carro tem reservas e não pode ser apagado (são o histórico de pagamentos).</p>
        <?php endif; ?>

        <div class="tabela-scroll">
            <table class="tabela-admin">
                <tr><th></th><th>Carro</th><th>Categoria</th><th>Preço/dia</th><th>Locais</th><th>Reservas</th><th></th></tr>
                <?php foreach ($carros as $c): ?>
                    <tr>
                        <td><img src="../<?= e($c['imagem']) ?>" alt="" class="miniatura"></td>
                        <td><strong><?= e($c['nome']) ?></strong></td>
                        <td><?= e($c['categoria']) ?></td>
                        <td><?= euros($c['preco']) ?><br><span class="texto-fraco">alta <?= euros(preco_alta($c['preco'])) ?></span></td>
                        <td><?= e($c['locais']) ?></td>
                        <td><?= $c['num_reservas'] ?></td>
                        <td class="acoes">
                            <a href="carro.php?id=<?= $c['id'] ?>" class="btn-outline">Editar</a>
                            <form method="post" onsubmit="return confirm(<?= e(json_encode('Apagar o ' . $c['nome'] . ' e as suas avaliações?')) ?>)">
                                <button type="submit" name="apagar" value="<?= $c['id'] ?>" class="btn-perigo">Apagar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>
