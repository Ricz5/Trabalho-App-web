<?php
require __DIR__ . "/inc/sessao.php";
require __DIR__ . "/bd/ligacao.php";

$locais = consulta('SELECT nome FROM locais ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);

// As 4 avaliações mais recentes, de qualquer carro
$avaliacoes = consulta('SELECT a.*, c.nome AS carro FROM avaliacoes a JOIN carros c ON c.id = a.carro_id
    ORDER BY a.data DESC, a.id DESC LIMIT 4')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentGo - Aluguer de Carros</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container">
        <!-- Hero Section -->
        <section class="hero">
            <!-- Imagem de fundo carregada diretamente pelo HTML (src + alt) -->
            <img
                class="hero-background-image"
                src="img/background.png"
                alt="Estrada costeira junto ao mar, com um automóvel"
            >

            <div class="hero-copy">
                <h1>Aluga o teu carro.<br>Simples e transparente.</h1>
                <p>Viaja ao teu ritmo com preços claros e uma frota pronta para partir. Sem taxas escondidas.</p>
            </div>

            <!-- Caixa de Pesquisa rápida -->
            <div class="search-box">
                <h2 style="margin-bottom: 15px; color: var(--primary);">Encontrar um carro</h2>
                <form action="frota.php" method="get">
                    <div class="form-group">
                        <label for="local">Local de levantamento</label>
                        <select id="local" name="local" required>
                            <option value="" disabled selected>Escolhe o local</option>
                            <?php foreach ($locais as $l): ?>
                                <option><?= e($l) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="data-levantamento">Data de levantamento</label>
                        <input type="date" id="data-levantamento" name="levantamento" required>
                    </div>
                    <div class="form-group">
                        <label for="data-devolucao">Data de devolução</label>
                        <input type="date" id="data-devolucao" name="devolucao" required>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">Pesquisar carros</button>
                </form>
            </div>
        </section>

        <!-- Vantagens -->
        <section style="margin-top: 40px;">
            <h2 style="font-size: 22px; color: var(--primary);">Tudo incluído, sem surpresas</h2>
            <div class="grid-3">
                <div class="card-vantagem">
                    <h3>Preço transparente</h3>
                    <p>O valor que vês é o valor final. Sem taxas adicionais ao balcão.</p>
                </div>
                <div class="card-vantagem">
                    <h3>Seguro incluído</h3>
                    <p>Seguro básico e proteção contra danos já incluídos em todas as reservas.</p>
                </div>
                <div class="card-vantagem">
                    <h3>Quilómetros Ilimitados</h3>
                    <p>Conduz o quanto precisares sem qualquer cobrança por quilómetro extra.</p>
                </div>
            </div>
        </section>

        <!-- Avaliações dos clientes -->
        <section style="margin-top: 40px;">
            <h2 style="font-size: 22px; color: var(--primary);">O que dizem os clientes</h2>
            <div class="grid-4">
                <?php foreach ($avaliacoes as $a) cartao_avaliacao($a); ?>
            </div>
        </section>

        <!-- CTA Final -->
        <section class="cta-banner">
            <h2>Pronto para partir?</h2>
            <p>Encontra o carro ideal para a tua próxima viagem.</p>
            <a href="frota.php" class="btn-primary">Ver todos os carros</a>
        </section>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>
    <script src="js/pesquisa.js"></script>

</body>
</html>
