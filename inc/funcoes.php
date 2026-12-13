<?php
// Valores e funções usados em várias páginas (site e painel de admin)

const AUMENTO_EPOCA_ALTA = 1.10;   // época alta (junho a setembro): +10% sobre o preço base
const CATEGORIAS = ['Citadino', 'Compacto', 'SUV', 'Carrinha'];

// Validação de formulários: recebe pares "mensagem de erro => condição que indica erro"
// e devolve a mensagem da primeira condição verdadeira, ou '' se estiver tudo certo.
function primeiro_erro($regras) {
    foreach ($regras as $mensagem => $falhou) {
        if ($falhou) return $mensagem;
    }
    return '';
}

// Preço por dia na época alta, arredondado ao cêntimo
function preco_alta($preco) {
    return round($preco * AUMENTO_EPOCA_ALTA, 2);
}

// 29 → "29€" · 31.9 → "31,90€"
function euros($valor) {
    $casas = floor($valor) == $valor ? 0 : 2;
    return number_format($valor, $casas, ',', ' ') . '€';
}

// true se o texto for uma data AAAA-MM-DD (o formato dos campos <input type="date">)
function data_valida($data) {
    return is_string($data) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) === 1;
}

// Dias de aluguer entre duas datas AAAA-MM-DD (levantar e devolver no mesmo dia conta como 1 dia)
function dias_aluguer($levantamento, $devolucao) {
    return max(1, (new DateTime($levantamento))->diff(new DateTime($devolucao))->days);
}

// Último dia ocupado por um aluguer + 1, ex.: 3 dias a partir de 2027-03-10 → 2027-03-13
function fim_aluguer($levantamento, $dias) {
    return date('Y-m-d', strtotime("$levantamento +$dias days"));
}

// Condição SQL "a reserva r está paga e cruza o período [:inicio, :fim)".
// Uma reserva ocupa o carro desde o levantamento até levantamento + dias (exclusive).
// Usada aqui em carro_ocupado() e na pesquisa da frota (frota.php)
const RESERVA_SOBREPOSTA = "r.estado = 'paga'
    AND :inicio < date(r.levantamento, '+' || r.dias || ' days') AND :fim > r.levantamento";

// true se o carro já tiver uma reserva paga que se cruze com o período pedido.
// Precisa do bd/ligacao.php (função consulta)
function carro_ocupado($carroId, $levantamento, $dias) {
    return consulta('SELECT COUNT(*) FROM reservas r WHERE r.carro_id = :carro AND ' . RESERVA_SOBREPOSTA,
        ['carro' => $carroId, 'inicio' => $levantamento, 'fim' => fim_aluguer($levantamento, $dias)])->fetchColumn() > 0;
}

// 2026-11-14 → 14/11/2026
function data_pt($iso) {
    return date('d/m/Y', strtotime($iso));
}

// Número de caracteres de um texto (conta "ç" ou "ã" como 1).
// Não usa mb_strlen() porque a extensão mbstring nem sempre está ativa no PHP
function num_caracteres($texto) {
    return preg_match_all('/./su', $texto);
}

// Apaga do disco uma imagem de carro, só se tiver sido enviada pelo painel (img/carros/).
// As imagens originais da pasta img/ nunca são apagadas
function apagar_imagem($imagem) {
    $caminho = __DIR__ . '/../' . $imagem;
    if (strpos($imagem, 'img/carros/') === 0 && is_file($caminho)) {
        unlink($caminho);
    }
}

// Atalho para escrever texto no HTML em segurança
function e($texto) {
    return htmlspecialchars($texto);
}

// Cartão de uma avaliação (página inicial e detalhe). $a precisa de: nome, carro, estrelas, comentario, data
function cartao_avaliacao($a) {
    $estrelas = str_repeat('★', $a['estrelas']) . str_repeat('☆', 5 - $a['estrelas']);
    ?>
    <article class="card-avaliacao">
        <div class="estrelas" role="img" aria-label="<?= $a['estrelas'] ?> estrelas em 5"><?= $estrelas ?></div>
        <h3>Avaliação de <?= e($a['nome']) ?> sobre o <?= e($a['carro']) ?></h3>
        <p class="avaliacao-texto">"<?= e($a['comentario']) ?>"</p>
        <div class="avaliacao-autor">
            <strong><?= e($a['nome']) ?></strong>
            <span><?= date('d/m/y', strtotime($a['data'])) ?></span>
        </div>
    </article>
    <?php
}
