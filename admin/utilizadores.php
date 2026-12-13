<?php
require __DIR__ . "/inc/so-admin.php";

// Apagar um cliente: só se não tiver reservas, para não se perder o histórico de pagamentos
// (a base de dados também o impede, com as chaves estrangeiras). As avaliações vão com a conta
if (isset($_POST['apagar'])) {
    $temReservas = consulta('SELECT COUNT(*) FROM reservas WHERE utilizador_id = ?', [$_POST['apagar']])->fetchColumn() > 0;

    if (!$temReservas) {
        consulta('DELETE FROM avaliacoes WHERE utilizador_id = ?', [$_POST['apagar']]);
        consulta('DELETE FROM utilizadores WHERE id = ?', [$_POST['apagar']]);
    }
    header('Location: utilizadores.php' . ($temReservas ? '?com-reservas=1' : ''));
    exit;
}

$utilizadores = consulta('SELECT u.*, (SELECT COUNT(*) FROM reservas r WHERE r.utilizador_id = u.id) AS num_reservas
    FROM utilizadores u ORDER BY u.id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilizadores - RentGo Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/menu.php";
?>

    <main class="container">
        <div class="titulo-admin">
            <h1>Utilizadores</h1>
        </div>

        <?php if (isset($_GET['com-reservas'])): ?>
            <p role="alert" class="msg-form msg-erro" style="margin-bottom: 15px;">Este cliente tem reservas e não pode ser apagado (são o histórico de pagamentos).</p>
        <?php endif; ?>

        <?php if ($utilizadores): ?>
            <div class="tabela-scroll">
                <table class="tabela-admin">
                    <tr><th>Nome</th><th>Email</th><th>Registado em</th><th>Reservas</th><th></th></tr>
                    <?php foreach ($utilizadores as $u): ?>
                        <tr>
                            <td><strong><?= e($u['nome']) ?></strong></td>
                            <td><?= e($u['email']) ?></td>
                            <td><?= data_pt($u['criado_em']) ?></td>
                            <td><?= $u['num_reservas'] ?></td>
                            <td class="acoes">
                                <form method="post" onsubmit="return confirm(<?= e(json_encode('Apagar a conta de ' . $u['nome'] . '? As avaliações desta pessoa também são apagadas.')) ?>)">
                                    <button type="submit" name="apagar" value="<?= $u['id'] ?>" class="btn-perigo">Apagar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">Ainda não há clientes registados.</p>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>
