<?php
require __DIR__ . "/inc/sessao.php";
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Como Funciona - RentGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/cabecalho.php";
?>

    <main class="container">
        <h1 style="color: var(--primary); margin-bottom: 10px;">Como alugar o teu carro</h1>
        <p style="color: var(--text-muted); margin-bottom: 40px;">O processo é simples, rápido e transparente.</p>

        <!-- Passos da reserva (as setas entre cartões vêm do CSS) -->
        <div class="passos">
            <div class="card-vantagem passo">
                <span class="passo-num">1</span>
                <h2>Escolhe datas e local</h2>
                <p>Define onde e quando pretendes levantar e entregar a tua viatura.</p>
                <a href="index.php" class="passo-link">Pesquisar →</a>
            </div>
            <div class="card-vantagem passo">
                <span class="passo-num">2</span>
                <h2>Seleciona o teu carro</h2>
                <p>Vê a lista com preços finais claros, com seguro básico e km ilimitados incluídos.</p>
                <a href="frota.php" class="passo-link">Ver a frota →</a>
            </div>
            <div class="card-vantagem passo">
                <span class="passo-num">3</span>
                <h2>Levanta as chaves</h2>
                <p>Apresenta a carta de condução na estação e inicia a tua viagem sem demoras.</p>
            </div>
        </div>

        <!-- Condições de aluguer -->
        <section style="margin-top: 50px;">
            <h2 style="font-size: 22px; color: var(--primary);">Condições de aluguer</h2>
            <ul class="lista-condicoes">
                <li>Ter pelo menos 21 anos</li>
                <li>Carta de condução válida há pelo menos 1 ano, apresentada na estação no levantamento</li>
                <li>Seguro básico e quilómetros ilimitados incluídos, sem taxas adicionais ao balcão</li>
            </ul>
        </section>

        <!-- Cancelamento -->
        <div class="faixa-cancelamento">
            <h2>Cancelamento gratuito</h2>
            <p>Podes cancelar a reserva sem custos até 48 horas antes do dia de levantamento.</p>
        </div>

        <!-- Chamada à ação final (mesmo estilo da página inicial) -->
        <section class="cta-banner">
            <h2>Pronto para partir?</h2>
            <p>Encontra o carro ideal ou envia-nos as tuas dúvidas.</p>
            <div class="cta-botoes">
                <a href="frota.php" class="btn-primary">Ver a frota</a>
                <a href="apoio.php" class="btn-claro">Falar connosco</a>
            </div>
        </section>
    </main>

<?php include __DIR__ . "/inc/rodape.php" ?>

</body>
</html>
