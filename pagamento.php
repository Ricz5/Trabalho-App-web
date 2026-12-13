<?php
require __DIR__ . "/inc/sessao.php";
if (!$utilizador) { header('Location: entrar.php'); exit; }

// Reserva escolhida no detalhe.php, ainda por pagar (guardada na sessão)
$reserva = $_SESSION['reserva'] ?? null;
if (!$reserva) { header('Location: frota.php'); exit; }

// Pagamento simulado: os dados do cartão só são validados, nunca são guardados
$nomeCartao = trim($_POST['nome'] ?? '');
$numero = str_replace(' ', '', $_POST['numero'] ?? '');   // aceita "4242 4242 4242 4242"
$validade = $_POST['validade'] ?? '';                       // MM/AA
$cvv = $_POST['cvv'] ?? '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . "/bd/ligacao.php";

    // A validade tem de ser este mês ou um mês futuro: compara "AAAAMM" com o mês atual
    $validadeOk = preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $validade, $partes)
        && '20' . $partes[2] . $partes[1] >= date('Ym');

    $erro = primeiro_erro([
        'Indica o nome que está no cartão.' => $nomeCartao === '',
        'O número do cartão tem de ter 16 dígitos.' => !preg_match('/^\d{16}$/', $numero),
        'A validade tem de estar no formato MM/AA e não pode ter passado.' => !$validadeOk,
        'O CVV tem de ter 3 dígitos.' => !preg_match('/^\d{3}$/', $cvv),
        'A data de levantamento já passou. Faz uma nova reserva.' => $reserva['levantamento'] < date('Y-m-d'),
        // Outro cliente pode ter pago o mesmo carro desde que esta reserva foi escolhida
        'Este carro acabou de ser reservado nestas datas. Escolhe outras datas.' =>
            carro_ocupado($reserva['carro_id'], $reserva['levantamento'], $reserva['dias']),
    ]);

    if (!$erro) {
        consulta("INSERT INTO reservas (utilizador_id, carro_id, carro, local, levantamento, devolucao, dias, extras, total, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'paga')",
            [$utilizador['id'], $reserva['carro_id'], $reserva['carro'], $reserva['local'], $reserva['levantamento'],
             $reserva['devolucao'], $reserva['dias'], $reserva['extras'], $reserva['total']]);
        unset($_SESSION['reserva']);
        header('Location: reservas.php?nova=1');
        exit;
    }
}

// Para voltar à página do carro com a mesma escolha
$alterar = 'detalhe.php?' . http_build_query(['id' => $reserva['carro_id'], 'local' => $reserva['local'],
    'levantamento' => $reserva['levantamento'], 'devolucao' => $reserva['devolucao']]);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container">
        <h1 style="color: var(--primary); margin-bottom: 20px;">Pagamento</h1>

        <div class="grid-2">
            <!-- Resumo da reserva -->
            <div class="detalhe-info">
                <h3 style="color: var(--primary); margin-bottom: 10px;">Resumo da reserva</h3>
                <ul class="resumo-reserva">
                    <li><span>Carro</span> <?= e($reserva['carro']) ?></li>
                    <li><span>Levantamento</span> <?= e($reserva['local']) ?></li>
                    <li><span>Datas</span> <?= data_pt($reserva['levantamento']) ?> → <?= data_pt($reserva['devolucao']) ?> (<?= $reserva['dias'] ?> <?= $reserva['dias'] == 1 ? 'dia' : 'dias' ?>)</li>
                    <li><span>Extras</span> <?= $reserva['extras'] ? e($reserva['extras']) : 'Sem extras' ?></li>
                    <li><span>Total</span> <strong><?= euros($reserva['total']) ?></strong></li>
                </ul>
                <a href="<?= e($alterar) ?>" style="display: inline-block; margin-top: 15px; color: var(--accent); font-weight: 600; text-decoration: none;">← Alterar reserva</a>
            </div>

            <!-- Dados do cartão (autocomplete="off": é uma simulação, o browser não deve sugerir cartões reais) -->
            <form method="post" class="search-box" autocomplete="off">
                <h3 style="color: var(--primary); margin-bottom: 10px;">Dados do cartão</h3>
                <p class="aviso-simulacao">
                    Pagamento simulado: não é cobrado nenhum valor e os dados do cartão não são guardados.
                    Podes usar o cartão de teste 4242 4242 4242 4242.
                </p>

                <div class="form-group">
                    <label for="nome-cartao">Nome no cartão</label>
                    <input type="text" id="nome-cartao" name="nome" value="<?= e($nomeCartao) ?>" required>
                </div>
                <div class="form-group">
                    <label for="numero-cartao">Número do cartão</label>
                    <input type="text" id="numero-cartao" name="numero" inputmode="numeric" maxlength="19" placeholder="0000 0000 0000 0000" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="validade">Validade</label>
                        <input type="text" id="validade" name="validade" maxlength="5" placeholder="MM/AA" required>
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" inputmode="numeric" maxlength="3" placeholder="123" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;">Pagar <?= euros($reserva['total']) ?></button>
                <?php if ($erro): ?>
                    <p role="alert" class="msg-form msg-erro"><?= $erro ?></p>
                <?php endif; ?>
            </form>
        </div>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>
    <script src="js/pagamento.js"></script>

</body>
</html>
