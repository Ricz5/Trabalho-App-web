<?php
// Abre no browser (bd/criar-bd.php) para criar ou atualizar as tabelas.
// Pode ser aberto outra vez sem perder dados: só acrescenta o que ainda não existe.
require __DIR__ . "/ligacao.php";
$pdo->exec(file_get_contents(__DIR__ . "/esquema.sql"));

// true se a tabela já tiver a coluna
$temColuna = fn($tabela, $coluna) => in_array($coluna, array_column(consulta("PRAGMA table_info($tabela)")->fetchAll(), 'name'));

// Bases de dados criadas por versões anteriores: acrescenta as colunas que faltam
$colunasNovas = [
    ['carros', 'portas', 'INTEGER NOT NULL DEFAULT 5'],
    ['carros', 'ar_condicionado', "TEXT NOT NULL DEFAULT ''"],
    ['carros', 'consumo', "TEXT NOT NULL DEFAULT ''"],
    ['carros', 'potencia', 'INTEGER NOT NULL DEFAULT 0'],
    ['reservas', 'local', "TEXT NOT NULL DEFAULT ''"],
];
foreach ($colunasNovas as [$tabela, $coluna, $tipo]) {
    if (!$temColuna($tabela, $coluna)) {
        $pdo->exec("ALTER TABLE $tabela ADD COLUMN $coluna $tipo");
    }
}

// Dados iniciais, só se as tabelas estiverem vazias: primeiro os locais (os carros dependem deles),
// depois os carros, os seus locais e as avaliações de exemplo
if (consulta('SELECT COUNT(*) FROM locais')->fetchColumn() == 0) {
    $pdo->exec(file_get_contents(__DIR__ . "/locais.sql"));
}
if (consulta('SELECT COUNT(*) FROM carros')->fetchColumn() == 0) {
    $pdo->exec(file_get_contents(__DIR__ . "/dados.sql"));
}
$pdo->exec(file_get_contents(__DIR__ . "/especificacoes.sql"));

// Versões anteriores guardavam os locais de cada carro como texto numa coluna carros.locais
// ("Lisboa - Aeroporto,Porto - Aeroporto"): passam para a tabela carro_local. A coluna antiga deixa de ser usada
if ($temColuna('carros', 'locais') && consulta('SELECT COUNT(*) FROM carro_local')->fetchColumn() == 0) {
    foreach (consulta('SELECT id, locais FROM carros')->fetchAll() as $c) {
        foreach (explode(',', $c['locais']) as $nome) {
            consulta('INSERT INTO carro_local (carro_id, local_id) SELECT ?, id FROM locais WHERE nome = ?', [$c['id'], $nome]);
        }
    }
}

// Reservas de versões anteriores: o carro era 'clio' (passa ao id do Clio, 1)
// e o estado era 'ativa' (passa a 'paga', o estado das reservas confirmadas desde que há pagamento)
consulta("UPDATE reservas SET carro_id = 1 WHERE carro_id = 'clio'");
consulta("UPDATE reservas SET estado = 'paga' WHERE estado = 'ativa'");

echo "Base de dados pronta.";
