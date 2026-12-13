<?php
require __DIR__ . "/inc/so-admin.php";

if (isset($_POST['apagar'])) {
    consulta('DELETE FROM mensagens WHERE id = ?', [$_POST['apagar']]);
    header('Location: mensagens.php');
    exit;
}

$mensagens = consulta('SELECT * FROM mensagens ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagens - RentGo Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/menu.php";
?>

    <main class="container">
        <div class="titulo-admin">
            <h1>Mensagens</h1>
        </div>

        <?php if ($mensagens): ?>
            <div class="lista-mensagens">
                <?php foreach ($mensagens as $m): ?>
                    <article class="card-vantagem">
                        <div class="reserva-topo">
                            <h3><?= e($m['nome']) ?> <a href="mailto:<?= e($m['email']) ?>" class="texto-fraco"><?= e($m['email']) ?></a></h3>
                            <span class="texto-fraco"><?= date('d/m/Y H:i', strtotime($m['enviada_em'] . ' UTC')) ?></span>
                        </div>
                        <!-- nl2br mantém as mudanças de linha que a pessoa escreveu -->
                        <p class="texto-mensagem"><?= nl2br(e($m['mensagem'])) ?></p>
                        <form method="post" onsubmit="return confirm('Apagar esta mensagem?')">
                            <button type="submit" name="apagar" value="<?= $m['id'] ?>" class="btn-perigo">Apagar</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">Ainda não há mensagens.</p>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>
