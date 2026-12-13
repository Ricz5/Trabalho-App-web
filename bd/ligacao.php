<?php
// Ligação à base de dados SQLite (o ficheiro rentgo.sqlite é criado pelo criar-bd.php)
$pdo = new PDO('sqlite:' . __DIR__ . '/rentgo.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// O SQLite só faz cumprir as chaves estrangeiras (REFERENCES) com esta opção ligada.
// Assim, por exemplo, nunca fica uma reserva a apontar para um carro que já não existe
$pdo->exec('PRAGMA foreign_keys = ON');

// Executa uma consulta e devolve o resultado. Os valores entram pelos "?" do SQL
// (prepared statement), por isso não há risco de SQL injection.
// Ex.: $carro = consulta('SELECT * FROM carros WHERE id = ?', [3])->fetch();
function consulta($sql, $valores = []) {
    global $pdo;
    $st = $pdo->prepare($sql);
    $st->execute($valores);
    return $st;
}
