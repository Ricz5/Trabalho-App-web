<?php
require __DIR__ . "/inc/sessao.php";
require __DIR__ . "/bd/ligacao.php";

// Critérios da pesquisa: vêm da página inicial ou do formulário desta página (frota.php?local=...&levantamento=...)
$local = $_GET['local'] ?? '';
$categoria = $_GET['categoria'] ?? '';
$precoMax = (int) ($_GET['preco'] ?? 0);    // 0 = qualquer preço
$levantamento = data_valida($_GET['levantamento'] ?? '') ? $_GET['levantamento'] : '';
$devolucao = data_valida($_GET['devolucao'] ?? '') ? $_GET['devolucao'] : '';

// Datas trocadas: avisa e pesquisa sem datas
$erroDatas = $levantamento && $devolucao && $devolucao < $levantamento ? 'A devolução não pode ser antes do levantamento.' : '';

// Com as duas datas, os carros já reservados nesse período deixam de aparecer
$dias = ($levantamento && $devolucao && !$erroDatas) ? dias_aluguer($levantamento, $devolucao) : 0;

// Os carros que cumprem os critérios, com a média e o número de avaliações de cada um.
// Um critério vazio ('') não filtra nada
$carros = consulta("SELECT c.*, COUNT(a.id) AS num_avaliacoes, AVG(a.estrelas) AS media
    FROM carros c LEFT JOIN avaliacoes a ON a.carro_id = c.id
    WHERE (:local = '' OR c.id IN (SELECT cl.carro_id FROM carro_local cl JOIN locais l ON l.id = cl.local_id WHERE l.nome = :local))
      AND (:categoria = '' OR c.categoria = :categoria)
      AND (:preco = '' OR c.preco <= :preco)
      AND (:inicio = '' OR NOT EXISTS (SELECT 1 FROM reservas r WHERE r.carro_id = c.id AND " . RESERVA_SOBREPOSTA . "))
    GROUP BY c.id ORDER BY c.id", [
    'local' => $local,
    'categoria' => $categoria,
    'preco' => $precoMax ?: '',
    'inicio' => $dias ? $levantamento : '',
    'fim' => $dias ? fim_aluguer($levantamento, $dias) : '',
])->fetchAll();

// Locais para o filtro
$locais = consulta('SELECT nome FROM locais ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);

// Resumo por cima dos carros, ex.: "3 carros disponíveis em Lisboa - Aeroporto · 10/01/2027 → 12/01/2027"
$resumo = '';
if ($_GET) {
    $resumo = count($carros) . (count($carros) === 1 ? ' carro disponível' : ' carros disponíveis');
    if ($local) $resumo .= " em $local";
    if ($dias) $resumo .= ' · ' . data_pt($levantamento) . ' → ' . data_pt($devolucao);
}

// O local e as datas da pesquisa seguem para a página de cada carro (só os que estiverem preenchidos)
$pesquisa = http_build_query(array_filter(['local' => $local, 'levantamento' => $levantamento, 'devolucao' => $devolucao]));
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frota de Carros - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: var(--primary);">A nossa frota</h1>
            <p style="color: var(--text-muted);">Escolhe o carro perfeito para a tua viagem.</p>
        </div>

        <!-- Filtros de pesquisa: os mesmos nomes do formulário da página inicial -->
        <form method="get" class="search-box filtros-frota" style="margin-bottom: 20px;">
            <div class="form-group">
                <label for="filtro-localizacao">Localização</label>
                <select id="filtro-localizacao" name="local">
                    <option value="">Todas as localizações</option>
                    <?php foreach ($locais as $l): ?>
                        <option<?= $l === $local ? ' selected' : '' ?>><?= e($l) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="data-levantamento">Levantamento</label>
                <input type="date" id="data-levantamento" name="levantamento" value="<?= e($levantamento) ?>">
            </div>
            <div class="form-group">
                <label for="data-devolucao">Devolução</label>
                <input type="date" id="data-devolucao" name="devolucao" value="<?= e($devolucao) ?>">
            </div>
            <div class="form-group">
                <label for="filtro-categoria">Categoria</label>
                <select id="filtro-categoria" name="categoria">
                    <option value="">Todas as categorias</option>
                    <?php foreach (CATEGORIAS as $cat): ?>
                        <option<?= $cat === $categoria ? ' selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="filtro-preco">Preço</label>
                <select id="filtro-preco" name="preco">
                    <option value="">Qualquer preço</option>
                    <option value="30"<?= $precoMax === 30 ? ' selected' : '' ?>>Até 30€/dia</option>
                    <option value="60"<?= $precoMax === 60 ? ' selected' : '' ?>>Até 60€/dia</option>
                </select>
            </div>
            <button type="submit" class="btn-primary">Filtrar</button>
        </form>

        <?php if ($erroDatas): ?>
            <p role="alert" class="msg-form msg-erro" style="margin: 0 0 20px;"><?= $erroDatas ?></p>
        <?php endif; ?>
        <?php if ($resumo): ?>
            <p style="margin-bottom: 20px; font-weight: 600; color: var(--primary);"><?= e($resumo) ?></p>
        <?php endif; ?>

        <!-- Lista de Carros -->
        <div class="grid-3">
            <?php foreach ($carros as $c): ?>
                <div class="card-carro">
                    <div class="carro-img">
                        <img src="<?= e($c['imagem']) ?>" alt="<?= e($c['nome']) ?>">
                    </div>
                    <div class="carro-header">
                        <h3><?= e($c['nome']) ?></h3>
                        <span class="badge-tag"><?= e($c['categoria']) ?></span>
                    </div>
                    <div class="carro-preco"><?= euros($c['preco']) ?> <span>/ dia</span></div>
                    <p class="carro-avaliacao">
                        <?php if ($c['num_avaliacoes']): ?>
                            ★ <?= number_format($c['media'], 1, ',', '') ?> <span>(<?= $c['num_avaliacoes'] ?> <?= $c['num_avaliacoes'] == 1 ? 'avaliação' : 'avaliações' ?>)</span>
                        <?php else: ?>
                            <span>Ainda sem avaliações</span>
                        <?php endif; ?>
                    </p>
                    <ul class="vantagens-lista">
                        <li>Seguro básico incluído</li>
                        <li>Quilómetros ilimitados</li>
                    </ul>
                    <a href="detalhe.php?id=<?= $c['id'] ?><?= $pesquisa ? '&amp;' . e($pesquisa) : '' ?>" class="btn-primary">Ver carro</a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!$carros): ?>
            <p style="text-align: center; margin-top: 30px; color: var(--text-muted);">
                Não há carros disponíveis com estes critérios. Tenta outro local ou outra categoria.
            </p>
        <?php endif; ?>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>
    <script src="js/pesquisa.js"></script>

</body>
</html>
