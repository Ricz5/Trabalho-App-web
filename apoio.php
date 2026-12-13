<?php
require __DIR__ . "/inc/sessao.php";

// Com sessão iniciada, o nome e o email já vêm preenchidos
$nome = trim($_POST['nome'] ?? ($utilizador['nome'] ?? ''));
$email = trim($_POST['email'] ?? ($utilizador['email'] ?? ''));
$mensagem = trim($_POST['mensagem'] ?? '');
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erro = primeiro_erro([
        'Indica o nome e um email válido.' => $nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL),
        'Escreve a tua mensagem.' => num_caracteres($mensagem) < 5,
    ]);

    if (!$erro) {
        require __DIR__ . "/bd/ligacao.php";
        consulta('INSERT INTO mensagens (nome, email, mensagem) VALUES (?, ?, ?)', [$nome, $email, $mensagem]);
        header('Location: apoio.php?enviada=1');   // evita reenviar a mensagem ao atualizar a página
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apoio ao Cliente - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container">
        <h1 style="color: var(--primary); margin-bottom: 30px;">Apoio e Contactos</h1>

        <div class="grid-2">
            <!-- Formulário de contacto -->
            <div class="search-box">
                <h2 style="color: var(--primary); margin-bottom: 15px;">Envia-nos uma mensagem</h2>
                <form method="post">
                    <div class="form-group">
                        <label for="nome">Nome Completo</label>
                        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>" autocomplete="name" placeholder="O teu nome" required>
                    </div>
                    <div class="form-group">
                        <label for="email-apoio">Email</label>
                        <input type="email" id="email-apoio" name="email" value="<?= e($email) ?>" autocomplete="email" placeholder="teu@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="mensagem">Mensagem</label>
                        <textarea id="mensagem" name="mensagem" rows="4" placeholder="Como te podemos ajudar?" required><?= e($mensagem) ?></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">Enviar Mensagem</button>

                    <?php if ($erro): ?>
                        <p role="alert" class="msg-form msg-erro"><?= $erro ?></p>
                    <?php elseif (isset($_GET['enviada'])): ?>
                        <p role="status" class="msg-form msg-ok">Mensagem enviada! Responderemos em breve.</p>
                    <?php endif; ?>
                </form>
            </div>

            <!-- FAQ com a tag semântica HTML5 details -->
            <div>
                <h2 style="color: var(--primary); margin-bottom: 15px;">Perguntas Frequentes</h2>

                <details style="background: #fff; padding: 15px; border-radius: 8px; margin-bottom: 10px; border: 1px solid var(--border-color); cursor: pointer;">
                    <summary style="font-weight: 600;">Qual é a idade mínima para alugar?</summary>
                    <p style="margin-top: 8px; font-size: 13px; color: var(--text-muted);">A idade mínima é de 21 anos com pelo menos 1 ano de carta de condução válida.</p>
                </details>

                <details style="background: #fff; padding: 15px; border-radius: 8px; margin-bottom: 10px; border: 1px solid var(--border-color); cursor: pointer;">
                    <summary style="font-weight: 600;">Posso cancelar a reserva gratuitamente?</summary>
                    <p style="margin-top: 8px; font-size: 13px; color: var(--text-muted);">Sim, o cancelamento é gratuito até 48 horas antes do dia de levantamento.</p>
                </details>
            </div>
        </div>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>

</body>
</html>
