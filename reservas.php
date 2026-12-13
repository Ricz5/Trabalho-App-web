<?php
require __DIR__ . "/inc/sessao.php";
// Só com sessão iniciada
if (!$utilizador) { header('Location: entrar.php'); exit; }

require __DIR__ . "/bd/ligacao.php";

// Regra do FAQ: cancelamento grátis até 48 h antes do levantamento (às 00:00 desse dia)
function podeCancelar($r) {
    return $r['estado'] === 'paga' && strtotime($r['levantamento']) - time() >= 48 * 3600;
}

// Cancelar: muda o estado, não apaga. Só reservas do próprio utilizador.
$erro = '';
if (isset($_POST['cancelar'])) {
    $r = consulta('SELECT * FROM reservas WHERE id = ? AND utilizador_id = ?', [$_POST['cancelar'], $utilizador['id']])->fetch();

    $erro = primeiro_erro([
        'Reserva não encontrada.' => !$r,
        'Já não é possível cancelar gratuitamente esta reserva.' => $r && !podeCancelar($r),
    ]);

    if (!$erro) {
        consulta("UPDATE reservas SET estado = 'cancelada' WHERE id = ?", [$r['id']]);
        header('Location: reservas.php');
        exit;
    }
}

// Reservas deste utilizador, mais recentes primeiro
$reservas = consulta('SELECT * FROM reservas WHERE utilizador_id = ? ORDER BY id DESC', [$utilizador['id']])->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>As minhas reservas - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container">
        <h1 style="color: var(--primary); margin-bottom: 8px;">As minhas reservas</h1>
        <p style="color: var(--text-muted); margin-bottom: 30px;">Consulta e cancela as tuas reservas. O cancelamento é gratuito até 48 horas antes do levantamento.</p>

        <?php if (isset($_GET['nova'])): ?>
            <p role="alert" class="msg-form msg-ok" style="margin: 0 0 20px;">Pagamento aceite. A tua reserva está confirmada!</p>
        <?php elseif ($erro): ?>
            <p role="alert" class="msg-form msg-erro" style="margin: 0 0 20px;"><?= $erro ?></p>
        <?php endif; ?>

        <div class="grid-3">
            <?php foreach ($reservas as $r): ?>
                <article class="card-vantagem reserva-cartao">
                    <div class="reserva-topo">
                        <h3><?= e($r['carro']) ?></h3>
                        <span class="estado estado-<?= $r['estado'] ?>"><?= $r['estado'] === 'paga' ? 'Paga' : 'Cancelada' ?></span>
                    </div>
                    <?php if ($r['local']): ?>
                        <p>Levantamento em <?= e($r['local']) ?></p>
                    <?php endif; ?>
                    <p><?= data_pt($r['levantamento']) ?> → <?= data_pt($r['devolucao']) ?> (<?= $r['dias'] ?> <?= $r['dias'] == 1 ? 'dia' : 'dias' ?>)</p>
                    <p><?= $r['extras'] ? 'Extras: ' . e($r['extras']) : 'Sem extras' ?></p>
                    <p class="reserva-total">Total: <?= euros($r['total']) ?></p>

                    <?php if (podeCancelar($r)): ?>
                        <form method="post" onsubmit="return confirm('Queres mesmo cancelar esta reserva? O valor pago é devolvido.')">
                            <button type="submit" name="cancelar" value="<?= $r['id'] ?>" class="btn-outline">Cancelar reserva</button>
                        </form>
                    <?php elseif ($r['estado'] === 'paga'): ?>
                        <p class="reserva-aviso">Já não é possível cancelar gratuitamente (faltam menos de 48 horas para o levantamento).</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (!$reservas): ?>
            <p style="color: var(--text-muted);">
                Ainda não tens reservas. <a href="frota.php" style="color: var(--accent); font-weight: 600;">Ver a frota</a>
            </p>
        <?php endif; ?>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>

</body>
</html>
