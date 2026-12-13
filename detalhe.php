<?php
require __DIR__ . "/inc/sessao.php";
require __DIR__ . "/bd/ligacao.php";
$ativo = 'frota.php';   // o detalhe pertence à secção Frota

// Carro escolhido na frota (detalhe.php?id=3). Se não existir, volta à frota
$carro = consulta('SELECT * FROM carros WHERE id = ?', [$_GET['id'] ?? 0])->fetch();
if (!$carro) { header('Location: frota.php'); exit; }

$precoBaixa = $carro['preco'];            // €/dia
$precoAlta = preco_alta($carro['preco']); // €/dia de junho a setembro (+10%)
$precosExtras = ['Cadeirinha' => 5, 'Segundo condutor' => 4, 'GPS' => 6];   // €/dia
$nomesExtras = ['Cadeirinha' => 'Cadeirinha de criança', 'Segundo condutor' => 'Segundo condutor', 'GPS' => 'GPS'];

$acao = $_POST['acao'] ?? '';   // "reservar" ou "avaliar" (há dois formulários nesta página)

// Especificações mostradas na página (as vazias não aparecem)
$especificacoes = [
    '⛽ Combustível' => $carro['combustivel'],
    '🕹️ Caixa' => $carro['caixa'],
    '👥 Lotação' => $carro['lugares'] . ' Passageiros',
    '🧳 Bagagem' => $carro['malas'] . ($carro['malas'] == 1 ? ' Mala' : ' Malas'),
    '🚪 Portas' => $carro['portas'],
    '❄️ Ar condicionado' => $carro['ar_condicionado'],
    '📊 Consumo médio' => $carro['consumo'],
    '⚡ Potência' => $carro['potencia'] ? $carro['potencia'] . ' cv' : '',
];

// ===== Reserva =====
// Os dados vêm do formulário de reserva ou, ao chegar da frota, da pesquisa (detalhe.php?id=1&local=...&levantamento=...)
$locaisCarro = consulta('SELECT l.nome FROM locais l JOIN carro_local cl ON cl.local_id = l.id
    WHERE cl.carro_id = ? ORDER BY l.id', [$carro['id']])->fetchAll(PDO::FETCH_COLUMN);
$local = $_POST['local'] ?? $_GET['local'] ?? (count($locaisCarro) === 1 ? $locaisCarro[0] : '');
$levantamento = $_POST['levantamento'] ?? (data_valida($_GET['levantamento'] ?? '') ? $_GET['levantamento'] : '');
$devolucao = $_POST['devolucao'] ?? (data_valida($_GET['devolucao'] ?? '') ? $_GET['devolucao'] : '');
$extras = array_intersect(array_keys($precosExtras), (array) ($_POST['extras'] ?? []));   // só extras que existem
$erro = '';

if ($acao === 'reservar') {
    $datasOk = data_valida($levantamento) && data_valida($devolucao);
    $dias = $datasOk ? dias_aluguer($levantamento, $devolucao) : 0;

    $erro = $utilizador ? primeiro_erro([
        'Escolhe as datas de levantamento e devolução.' => !$datasOk,
        'A data de levantamento não pode ser anterior a hoje.' => $levantamento < date('Y-m-d'),
        'A devolução não pode ser antes do levantamento.' => $devolucao < $levantamento,
        'Cada reserva pode ter no máximo 30 dias.' => $dias > 30,
        'Escolhe o local de levantamento.' => !in_array($local, $locaisCarro),
        'Este carro já está reservado nestas datas. Escolhe outras datas.' => $datasOk && carro_ocupado($carro['id'], $levantamento, $dias),
    ]) : 'login';

    if (!$erro) {
        // O total é calculado aqui no servidor: o valor do JS podia ser alterado no browser.
        // Cada dia paga o preço da sua época; os extras pagam-se em todos os dias
        $total = 0;
        $dia = new DateTime($levantamento);
        for ($i = 0; $i < $dias; $i++, $dia->modify('+1 day')) {
            $mes = (int) $dia->format('n');
            $total += ($mes >= 6 && $mes <= 9) ? $precoAlta : $precoBaixa;
        }
        foreach ($extras as $e) {
            $total += $dias * $precosExtras[$e];
        }

        // A reserva só é gravada depois do pagamento: até lá fica guardada na sessão
        $_SESSION['reserva'] = [
            'carro_id' => $carro['id'], 'carro' => $carro['nome'], 'local' => $local,
            'levantamento' => $levantamento, 'devolucao' => $devolucao, 'dias' => $dias,
            'extras' => implode(', ', $extras), 'total' => round($total, 2),
        ];
        header('Location: pagamento.php');
        exit;
    }
}

// ===== Avaliações =====
// Só avalia quem reservou este carro (reserva paga), e só uma vez
$reservou = $utilizador && consulta("SELECT COUNT(*) FROM reservas WHERE carro_id = ? AND utilizador_id = ? AND estado = 'paga'",
    [$carro['id'], $utilizador['id']])->fetchColumn() > 0;
$jaAvaliou = $utilizador && consulta('SELECT COUNT(*) FROM avaliacoes WHERE carro_id = ? AND utilizador_id = ?',
    [$carro['id'], $utilizador['id']])->fetchColumn() > 0;

$comentario = trim($_POST['comentario'] ?? '');
$estrelas = (int) ($_POST['estrelas'] ?? 0);
$erroAv = '';

if ($acao === 'avaliar' && $reservou && !$jaAvaliou) {
    $erroAv = primeiro_erro([
        'Escolhe de 1 a 5 estrelas.' => $estrelas < 1 || $estrelas > 5,
        'O comentário deve ter entre 10 e 300 caracteres.' => num_caracteres($comentario) < 10 || num_caracteres($comentario) > 300,
    ]);

    if (!$erroAv) {
        consulta('INSERT INTO avaliacoes (carro_id, utilizador_id, nome, estrelas, comentario, data) VALUES (?, ?, ?, ?, ?, ?)',
            [$carro['id'], $utilizador['id'], $utilizador['nome'], $estrelas, $comentario, date('Y-m-d')]);
        header('Location: detalhe.php?id=' . $carro['id'] . '#avaliacoes-detalhe');
        exit;
    }
}

// Avaliações deste carro, mais recentes primeiro
$avaliacoes = consulta('SELECT a.*, c.nome AS carro FROM avaliacoes a JOIN carros c ON c.id = a.carro_id
    WHERE a.carro_id = ? ORDER BY a.data DESC, a.id DESC', [$carro['id']])->fetchAll();
$media = $avaliacoes ? array_sum(array_column($avaliacoes, 'estrelas')) / count($avaliacoes) : 0;
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($carro['nome']) ?> - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container">
        <div class="detalhe-grid">
            <!-- Informações Técnicas -->
            <div class="detalhe-info">
                <div class="carro-img" style="height: 250px;">
                    <img src="<?= e($carro['imagem']) ?>" alt="<?= e($carro['nome']) ?>">
                </div>
                <h1 style="color: var(--primary); margin-bottom: 5px;"><?= e($carro['nome']) ?></h1>
                <p style="color: var(--text-muted); margin-bottom: 20px;"><?= e($carro['descricao']) ?></p>

                <h3 style="margin-bottom: 10px;">Especificações</h3>
                <ul class="specs-lista">
                    <?php foreach ($especificacoes as $nome => $valor): ?>
                        <?php if ($valor !== ''): ?>
                            <li><?= $nome ?>: <?= e($valor) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Resumo e Confirmação de Reserva -->
            <div class="search-box">
                <h3 style="color: var(--primary); margin-bottom: 15px;">Reserva online</h3>
                <div style="font-size: 28px; font-weight: 800; color: var(--accent); margin-bottom: 15px;">
                    <?= euros($precoBaixa) ?> <span style="font-size: 14px; color: var(--text-muted); font-weight: normal;">/ dia</span>
                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 15px;">Época baixa: <?= euros($precoBaixa) ?>/dia · Época alta (1 jun - 30 set): <?= euros($precoAlta) ?>/dia</p>
                </div>

                <!-- Mesmos ids da página inicial: o pesquisa.js bloqueia as datas passadas.
                     Os preços vão nos data-* para o detalhe.js mostrar o total antes de reservar -->
                <form method="post" id="form-reserva" data-preco-baixa="<?= $precoBaixa ?>" data-preco-alta="<?= $precoAlta ?>">
                <input type="hidden" name="acao" value="reservar">
                <div class="form-group">
                    <label for="local">Local de levantamento</label>
                    <select id="local" name="local">
                        <option value="">Escolhe o local</option>
                        <?php foreach ($locaisCarro as $l): ?>
                            <option<?= $l === $local ? ' selected' : '' ?>><?= e($l) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="data-levantamento">Data de levantamento</label>
                    <input type="date" id="data-levantamento" name="levantamento" value="<?= e($levantamento) ?>">
                </div>
                <div class="form-group">
                    <label for="data-devolucao">Data de devolução</label>
                    <input type="date" id="data-devolucao" name="devolucao" value="<?= e($devolucao) ?>">
                </div>

                <!-- Extras opcionais: o preço por dia está em data-preco -->
                <h3 style="font-size: 14px; color: var(--primary); margin-bottom: 10px;">Extras opcionais</h3>
                <div style="margin-bottom: 16px;">
                    <?php foreach ($precosExtras as $extra => $preco): ?>
                        <div style="margin-bottom: 8px;">
                            <label class="check-linha">
                                <input type="checkbox" class="extra" name="extras[]" value="<?= $extra ?>"<?= in_array($extra, $extras) ? ' checked' : '' ?> data-preco="<?= $preco ?>"> <?= $nomesExtras[$extra] ?> (+<?= $preco ?>€/dia)
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Total: escondido até haver as duas datas -->
                <div id="total-reserva" style="display: none; background: var(--bg-body); border: 1px solid var(--border-color); border-radius: 8px; padding: 12px; margin-bottom: 15px;">
                    <p id="total-detalhe" style="font-size: 13px; color: var(--text-muted);"></p>
                    <p style="font-size: 20px; font-weight: 800; color: var(--primary);">Total: <span id="total-valor"></span>€</p>
                </div>

                <p style="font-size: 13px; color: #10b981; margin-bottom: 15px;">✓ Sem caução abusiva · Cancelamento grátis</p>
                <button type="submit" id="btn-reservar" class="btn-primary" style="width: 100%;">Reservar agora</button>

                <?php if ($erro === 'login'): ?>
                    <p role="alert" class="msg-form msg-erro">Inicia sessão para reservar. <a href="entrar.php" style="color: inherit; text-decoration: underline;">Entrar</a></p>
                <?php elseif ($erro): ?>
                    <p role="alert" class="msg-form msg-erro"><?= $erro ?></p>
                <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Avaliações dos clientes -->
        <section id="avaliacoes-detalhe" style="margin-top: 40px;">
            <h2 style="font-size: 22px; color: var(--primary);">Avaliações dos clientes</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">
                <?php if ($avaliacoes): ?>
                    ★ <?= number_format($media, 1, ',', '') ?> de 5 · <?= count($avaliacoes) ?> <?= count($avaliacoes) == 1 ? 'avaliação' : 'avaliações' ?>
                <?php else: ?>
                    Ainda não há avaliações.
                <?php endif; ?>
            </p>

            <div class="grid-3">
                <?php foreach ($avaliacoes as $a) cartao_avaliacao($a); ?>
            </div>

            <div class="search-box" style="margin-top: 30px; max-width: 520px;">
                <h3 style="color: var(--primary); margin-bottom: 15px;">Deixa a tua avaliação</h3>

                <?php if (!$utilizador): ?>
                    <p style="font-size: 14px; color: var(--text-muted);">
                        Inicia sessão para deixares uma avaliação.
                        <a href="entrar.php" style="color: var(--accent); font-weight: 600;">Entrar</a>
                    </p>
                <?php elseif ($jaAvaliou): ?>
                    <p style="font-size: 14px; color: #10b981; font-weight: 600;">Já avaliaste este carro. Obrigado!</p>
                <?php elseif (!$reservou): ?>
                    <p style="font-size: 14px; color: var(--text-muted);">Só quem reservou este carro pode deixar uma avaliação.</p>
                <?php else: ?>
                    <form method="post" action="#avaliacoes-detalhe">
                        <input type="hidden" name="acao" value="avaliar">
                        <!-- Estrelas: cinco botões de rádio escondidos, com a ★ como label.
                             Estão pela ordem 5 a 1 porque o CSS inverte a linha (row-reverse) -->
                        <span id="label-estrelas" class="rotulo-campo">Classificação</span>
                        <div class="estrelas-escolha" role="radiogroup" aria-labelledby="label-estrelas">
                            <?php for ($n = 5; $n >= 1; $n--): ?>
                                <input type="radio" id="estrela-<?= $n ?>" name="estrelas" value="<?= $n ?>"<?= $estrelas === $n ? ' checked' : '' ?><?= $n === 5 ? ' required' : '' ?>><label for="estrela-<?= $n ?>" title="<?= $n ?> <?= $n === 1 ? 'estrela' : 'estrelas' ?>">★</label>
                            <?php endfor; ?>
                        </div>

                        <div class="form-group">
                            <label for="comentario-avaliacao">Comentário</label>
                            <textarea id="comentario-avaliacao" name="comentario" rows="4" minlength="10" maxlength="300" placeholder="Conta como foi a tua experiência (mínimo 10 caracteres)" required><?= e($comentario) ?></textarea>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%;">Publicar avaliação</button>
                        <?php if ($erroAv): ?>
                            <p role="alert" class="msg-form msg-erro"><?= $erroAv ?></p>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>
    <script src="js/pesquisa.js"></script>
    <script src="js/detalhe.js"></script>

</body>
</html>
