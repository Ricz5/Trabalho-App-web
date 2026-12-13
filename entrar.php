<?php
require __DIR__ . "/inc/sessao.php";
if ($utilizador) { header('Location: index.php'); exit; }

$email = strtolower(trim($_POST['email'] ?? ''));
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . "/bd/ligacao.php";
    $u = consulta('SELECT id, nome, email, password FROM utilizadores WHERE email = ?', [$email])->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);   // novo id de sessão após o login (segurança)
        unset($u['password']);         // a sessão nunca guarda a palavra-passe
        $_SESSION['utilizador'] = $u;

        // "Manter sessão": o cookie da sessão passa a durar 30 dias em vez de acabar ao fechar o browser
        if (isset($_POST['manter-sessao'])) {
            setcookie(session_name(), session_id(), time() + 30 * 24 * 3600, '/');
        }
        header('Location: index.php');
        exit;
    }
    $erro = 'Email ou palavra-passe incorretos.';
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container" style="display: flex; align-items: center; justify-content: center;">
        <div class="search-box" style="width: 100%; max-width: 400px;">
            <h2 style="color: var(--primary); margin-bottom: 6px; text-align: center;">Bem-vindo à RentGo</h2>
            <p style="color: var(--text-muted); font-size: 13px; text-align: center; margin-bottom: 20px;">Acede à tua área para gerir reservas.</p>

            <form method="post">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" autocomplete="email" placeholder="exemplo@email.pt" required>
                </div>

                <div class="form-group">
                    <label for="password">Palavra-passe</label>
                    <div class="campo-password">
                        <input type="password" id="password" name="password" autocomplete="current-password" placeholder="••••••••" required>
                        <button type="button" id="mostrar-password" class="btn-mostrar">Mostrar</button>
                    </div>
                </div>

                <label class="check-linha">
                    <input type="checkbox" id="manter-sessao" name="manter-sessao"> Manter sessão iniciada
                </label>

                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 16px;">Entrar</button>

                <?php if ($erro): ?>
                    <p role="alert" class="msg-form msg-erro"><?= $erro ?></p>
                <?php elseif (isset($_GET['registado'])): ?>
                    <p role="alert" class="msg-form msg-ok">Conta criada! Já podes entrar.</p>
                <?php endif; ?>
            </form>

            <p style="font-size: 12px; text-align: center; margin-top: 15px; color: var(--text-muted);">
                Ainda não tens conta? <a href="registo.php" style="color: var(--accent); font-weight: 600;">Regista-te aqui</a>
            </p>
        </div>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>

</body>
</html>
