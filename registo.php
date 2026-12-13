<?php
require __DIR__ . "/inc/sessao.php";
if ($utilizador) { header('Location: index.php'); exit; }

$nome = trim($_POST['nome'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));   // "Ana@x.pt" e "ana@x.pt" são o mesmo email
$pass = $_POST['password'] ?? '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . "/bd/ligacao.php";
    $emailUsado = consulta('SELECT COUNT(*) FROM utilizadores WHERE email = ?', [$email])->fetchColumn() > 0;

    // O browser já valida, mas o servidor tem de validar outra vez (o HTML pode ser contornado)
    $erro = primeiro_erro([
        'Indica o nome e um email válido.' => $nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL),
        'A palavra-passe deve ter pelo menos 6 caracteres.' => strlen($pass) < 6,
        'As palavras-passe não coincidem.' => $pass !== ($_POST['confirmar-password'] ?? ''),
        'Já existe uma conta com este email.' => $emailUsado,
    ]);

    if (!$erro) {
        consulta('INSERT INTO utilizadores (nome, email, password) VALUES (?, ?, ?)', [$nome, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        header('Location: entrar.php?registado=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container" style="display: flex; align-items: center; justify-content: center;">
        <div class="search-box" style="width: 100%; max-width: 400px;">
            <h1 style="color: var(--primary); margin-bottom: 6px; text-align: center;">Criar conta</h1>
            <p style="color: var(--text-muted); font-size: 13px; text-align: center; margin-bottom: 20px;">Regista-te para reservar e gerir as tuas reservas.</p>

            <form method="post">
                <div class="form-group">
                    <label for="nome-registo">Nome completo</label>
                    <input type="text" id="nome-registo" name="nome" value="<?= htmlspecialchars($nome) ?>" autocomplete="name" placeholder="O teu nome" required>
                </div>

                <div class="form-group">
                    <label for="email-registo">Email</label>
                    <input type="email" id="email-registo" name="email" value="<?= htmlspecialchars($email) ?>" autocomplete="email" placeholder="exemplo@email.pt" required>
                </div>

                <div class="form-group">
                    <label for="password-registo">Palavra-passe</label>
                    <input type="password" id="password-registo" name="password" autocomplete="new-password" minlength="6" placeholder="Mínimo 6 caracteres" required>
                </div>

                <div class="form-group">
                    <label for="confirmar-password">Confirmar palavra-passe</label>
                    <input type="password" id="confirmar-password" name="confirmar-password" autocomplete="new-password" minlength="6" placeholder="Repete a palavra-passe" required>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;">Criar conta</button>

                <?php if ($erro): ?>
                    <p role="alert" class="msg-form msg-erro"><?= $erro ?></p>
                <?php endif; ?>
            </form>

            <p style="font-size: 12px; text-align: center; margin-top: 15px; color: var(--text-muted);">
                Já tens conta? <a href="entrar.php" style="color: var(--accent); font-weight: 600;">Entra aqui</a>
            </p>
        </div>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>

</body>
</html>
