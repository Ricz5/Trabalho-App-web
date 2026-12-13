<?php
require __DIR__ . "/inc/so-admin.php";

// O admin pode cancelar qualquer reserva paga, sem o limite das 48 h
if (isset($_POST['cancelar'])) {
    consulta("UPDATE reservas SET estado = 'cancelada' WHERE id = ? AND estado = 'paga'", [$_POST['cancelar']]);
    header('Location: reservas.php');
    exit;
}

$reservas = consulta('SELECT r.*, u.nome AS cliente, u.email FROM reservas r
    LEFT JOIN utilizadores u ON u.id = r.utilizador_id ORDER BY r.id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas - RentGo Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/menu.php";
?>

    <main class="container">
        <div class="titulo-admin">
            <h1>Reservas</h1>
        </div>

        <?php if ($reservas): ?>
            <div class="tabela-scroll">
                <table class="tabela-admin">
                    <tr><th>#</th><th>Cliente</th><th>Carro</th><th>Datas</th><th>Extras</th><th>Total</th><th>Estado</th><th></th></tr>
                    <?php foreach ($reservas as $r): ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= e($r['cliente'] ?? '—') ?><br><span class="texto-fraco"><?= e($r['email'] ?? '') ?></span></td>
                            <td><?= e($r['carro']) ?><br><span class="texto-fraco"><?= e($r['local']) ?></span></td>
                            <td><?= data_pt($r['levantamento']) ?> → <?= data_pt($r['devolucao']) ?><br><span class="texto-fraco"><?= $r['dias'] ?> <?= $r['dias'] == 1 ? 'dia' : 'dias' ?></span></td>
                            <td><?= $r['extras'] ? e($r['extras']) : '—' ?></td>
                            <td><?= euros($r['total']) ?></td>
                            <td><span class="estado estado-<?= $r['estado'] ?>"><?= $r['estado'] === 'paga' ? 'Paga' : 'Cancelada' ?></span></td>
                            <td class="acoes">
                                <?php if ($r['estado'] === 'paga'): ?>
                                    <form method="post" onsubmit="return confirm('Cancelar esta reserva?')">
                                        <button type="submit" name="cancelar" value="<?= $r['id'] ?>" class="btn-perigo">Cancelar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">Ainda não há reservas.</p>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>
