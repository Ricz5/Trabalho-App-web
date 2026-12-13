<?php
require __DIR__ . "/inc/so-admin.php";

// Números para o resumo
$num = fn($sql) => consulta($sql)->fetchColumn();
$resumo = [
    ['carros.php', 'Carros na frota', $num('SELECT COUNT(*) FROM carros')],
    ['reservas.php', 'Reservas pagas', $num("SELECT COUNT(*) FROM reservas WHERE estado = 'paga'")],
    ['utilizadores.php', 'Clientes registados', $num('SELECT COUNT(*) FROM utilizadores')],
    ['avaliacoes.php', 'Avaliações', $num('SELECT COUNT(*) FROM avaliacoes')],
    ['mensagens.php', 'Mensagens recebidas', $num('SELECT COUNT(*) FROM mensagens')],
];

// Últimas 5 reservas
$ultimas = consulta('SELECT r.*, u.nome AS cliente FROM reservas r LEFT JOIN utilizadores u ON u.id = r.utilizador_id
    ORDER BY r.id DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - RentGo Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/menu.php";
?>

    <main class="container">
        <h1 style="color: var(--primary); margin-bottom: 8px;">Painel de administração</h1>
        <p style="color: var(--text-muted); margin-bottom: 10px;">Resumo da RentGo.</p>

        <div class="grid-4" style="grid-template-columns: repeat(auto-fit, minmax(min(180px, 100%), 1fr));">
            <?php foreach ($resumo as [$link, $texto, $valor]): ?>
                <a href="<?= $link ?>" class="card-vantagem cartao-numero">
                    <strong><?= $valor ?></strong>
                    <span><?= $texto ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <h2 style="font-size: 20px; color: var(--primary); margin: 40px 0 15px;">Últimas reservas</h2>
        <?php if ($ultimas): ?>
            <div class="tabela-scroll">
                <table class="tabela-admin">
                    <tr><th>Cliente</th><th>Carro</th><th>Datas</th><th>Total</th><th>Estado</th></tr>
                    <?php foreach ($ultimas as $r): ?>
                        <tr>
                            <td><?= e($r['cliente'] ?? '—') ?></td>
                            <td><?= e($r['carro']) ?></td>
                            <td><?= data_pt($r['levantamento']) ?> → <?= data_pt($r['devolucao']) ?></td>
                            <td><?= euros($r['total']) ?></td>
                            <td><span class="estado estado-<?= $r['estado'] ?>"><?= $r['estado'] === 'paga' ? 'Paga' : 'Cancelada' ?></span></td>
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
