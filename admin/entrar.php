<?php
require __DIR__ . "/inc/sessao.php";
if ($admin) { header('Location: index.php'); exit; }

$erro = '';
$nome = trim($_POST['utilizador'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nome === ADMIN_UTILIZADOR && password_verify($_POST['password'] ?? '', ADMIN_PASSWORD)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    }
    $erro = 'Utilizador ou palavra-passe incorretos.';
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar no painel - RentGo</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <main class="container" style="display: flex; align-items: center; justify-content: center;">
        <div class="search-box" style="width: 100%; max-width: 400px;">
            <img src="../img/logo-rentgo.png" alt="RentGo" style="display: block; height: 44px; margin: 0 auto 16px;">
            <h2 style="color: var(--primary); margin-bottom: 6px; text-align: center;">Painel de administração</h2>
            <p style="color: var(--text-muted); font-size: 13px; text-align: center; margin-bottom: 20px;">Acesso reservado à equipa RentGo.</p>

            <form method="post">
                <div class="form-group">
                    <label for="utilizador">Utilizador</label>
                    <input type="text" id="utilizador" name="utilizador" value="<?= e($nome) ?>" autocomplete="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Palavra-passe</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%;">Entrar</button>

                <?php if ($erro): ?>
                    <p role="alert" class="msg-form msg-erro"><?= $erro ?></p>
                <?php endif; ?>
            </form>

            <p style="font-size: 12px; text-align: center; margin-top: 15px;">
                <a href="../index.php" style="color: var(--accent); font-weight: 600;">← Voltar ao site</a>
            </p>
        </div>
    </main>

</body>
</html>
