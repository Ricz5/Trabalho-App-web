<?php
// Página atual, para marcar o link do menu (uma página pode definir $ativo antes)
$ativo = $ativo ?? basename($_SERVER['PHP_SELF']);
function link_menu($ficheiro, $texto) {
    global $ativo;
    $classe = $ficheiro === $ativo ? ' class="active"' : '';
    echo "<a href=\"$ficheiro\"$classe>$texto</a>\n";
}
?>
    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">
                <img src="img/logo-rentgo.png" alt="RentGo">
            </a>
            <button class="menu-toggle" aria-label="Abrir menu" aria-expanded="false">☰</button>
            <nav id="menu">
                <?php
                link_menu('index.php', 'Início');
                link_menu('frota.php', 'Frota');
                link_menu('locais.php', 'Locais');
                link_menu('como-funciona.php', 'Como funciona');
                link_menu('apoio.php', 'Apoio');
                ?>
                <?php if ($utilizador): ?>
                    <!-- Só aparecem no menu do telemóvel (no computador estão à direita do menu) -->
                    <a href="reservas.php" class="so-mobile<?= $ativo === 'reservas.php' ? ' active' : '' ?>">As minhas reservas</a>
                    <a href="sair.php" class="so-mobile">Sair</a>
                <?php endif; ?>
            </nav>
            <?php if ($utilizador): ?>
                <div class="conta">
                    <a href="reservas.php" class="link-reservas">As minhas reservas</a>
                    <span class="saudacao">Olá, <?= htmlspecialchars(explode(' ', $utilizador['nome'])[0]) ?></span>
                    <a href="sair.php" class="btn-entrar">Sair</a>
                </div>
            <?php else: ?>
                <a href="entrar.php" class="btn-entrar">Entrar</a>
            <?php endif; ?>
        </div>
    </header>
