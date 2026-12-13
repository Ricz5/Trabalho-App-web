<?php
// Menu do painel (usa as mesmas classes do cabeçalho do site)
$ativo = $ativo ?? basename($_SERVER['PHP_SELF']);
function link_admin($ficheiro, $texto) {
    global $ativo;
    $classe = $ficheiro === $ativo ? ' class="active"' : '';
    echo "<a href=\"$ficheiro\"$classe>$texto</a>\n";
}
?>
    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">
                <img src="../img/logo-rentgo.png" alt="RentGo">
                <span class="badge-admin">Admin</span>
            </a>
            <button class="menu-toggle" aria-label="Abrir menu" aria-expanded="false">☰</button>
            <nav id="menu">
                <?php
                link_admin('index.php', 'Painel');
                link_admin('carros.php', 'Carros');
                link_admin('reservas.php', 'Reservas');
                link_admin('utilizadores.php', 'Utilizadores');
                link_admin('avaliacoes.php', 'Avaliações');
                link_admin('mensagens.php', 'Mensagens');
                ?>
                <a href="../index.php">Ver o site</a>
            </nav>
            <a href="sair.php" class="btn-entrar">Sair</a>
        </div>
    </header>
