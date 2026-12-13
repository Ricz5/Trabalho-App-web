<?php
require __DIR__ . "/inc/so-admin.php";

// Apagar uma avaliação (por exemplo, um comentário ofensivo)
if (isset($_POST['apagar'])) {
    consulta('DELETE FROM avaliacoes WHERE id = ?', [$_POST['apagar']]);
    header('Location: avaliacoes.php');
    exit;
}

$avaliacoes = consulta('SELECT a.*, c.nome AS carro FROM avaliacoes a
    JOIN carros c ON c.id = a.carro_id ORDER BY a.data DESC, a.id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliações - RentGo Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/menu.php";
?>

    <main class="container">
        <div class="titulo-admin">
            <h1>Avaliações</h1>
        </div>

        <?php if ($avaliacoes): ?>
            <div class="tabela-scroll">
                <table class="tabela-admin">
                    <tr><th>Data</th><th>Carro</th><th>Cliente</th><th>Estrelas</th><th>Comentário</th><th></th></tr>
                    <?php foreach ($avaliacoes as $a): ?>
                        <tr>
                            <td><?= data_pt($a['data']) ?></td>
                            <td><a href="../detalhe.php?id=<?= $a['carro_id'] ?>" style="color: var(--accent);"><?= e($a['carro']) ?></a></td>
                            <td><?= e($a['nome']) ?><?= $a['utilizador_id'] ? '' : '<br><span class="texto-fraco">exemplo</span>' ?></td>
                            <td class="estrelas-tabela"><?= str_repeat('★', $a['estrelas']) . str_repeat('☆', 5 - $a['estrelas']) ?></td>
                            <td style="min-width: 260px;"><?= e($a['comentario']) ?></td>
                            <td class="acoes">
                                <form method="post" onsubmit="return confirm('Apagar esta avaliação?')">
                                    <button type="submit" name="apagar" value="<?= $a['id'] ?>" class="btn-perigo">Apagar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">Ainda não há avaliações.</p>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>
