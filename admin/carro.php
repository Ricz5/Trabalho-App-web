<?php
require __DIR__ . "/inc/so-admin.php";
$ativo = 'carros.php';

// Editar (carro.php?id=3) ou adicionar (carro.php)
$id = (int) ($_GET['id'] ?? 0);
$carro = ['nome' => '', 'categoria' => '', 'preco' => '', 'imagem' => '', 'descricao' => '', 'combustivel' => '', 'caixa' => '',
          'ar_condicionado' => '', 'consumo' => '', 'potencia' => '', 'lugares' => 5, 'malas' => 2, 'portas' => 5];

if ($id) {
    $carro = consulta('SELECT * FROM carros WHERE id = ?', [$id])->fetch();
    if (!$carro) { header('Location: carros.php'); exit; }
}

// Todos os locais (para as caixas de escolha) e os ids dos locais deste carro
$todosLocais = consulta('SELECT id, nome FROM locais ORDER BY id')->fetchAll();
$locaisCarro = consulta('SELECT local_id FROM carro_local WHERE carro_id = ?', [$id])->fetchAll(PDO::FETCH_COLUMN);

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Valores do formulário (ficam no formulário se houver erro)
    foreach (['nome', 'categoria', 'preco', 'descricao', 'combustivel', 'caixa', 'ar_condicionado', 'consumo',
              'potencia', 'lugares', 'malas', 'portas'] as $campo) {
        $carro[$campo] = trim($_POST[$campo] ?? '');
    }
    $locaisCarro = array_intersect(array_column($todosLocais, 'id'), (array) ($_POST['locais'] ?? []));   // só locais que existem

    $foto = $_FILES['imagem'] ?? null;
    $temFoto = $foto && $foto['error'] !== UPLOAD_ERR_NO_FILE;
    $extensao = $temFoto ? strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION)) : '';

    $fotoOk = $temFoto && $foto['error'] === UPLOAD_ERR_OK;
    $numerosOk = ctype_digit($carro['potencia']) && ctype_digit($carro['lugares'])
              && ctype_digit($carro['malas']) && ctype_digit($carro['portas']);

    $erro = primeiro_erro([
        'Preenche o nome e as especificações.' => in_array('', [$carro['nome'], $carro['combustivel'], $carro['caixa'], $carro['ar_condicionado'], $carro['consumo']]),
        'Escolhe uma categoria.' => !in_array($carro['categoria'], CATEGORIAS),
        'O preço tem de ser um número maior que 0.' => !is_numeric($carro['preco']) || $carro['preco'] <= 0,
        'Indica números válidos na potência, lugares, malas e portas.' => !$numerosOk || $carro['potencia'] < 1 || $carro['lugares'] < 1 || $carro['portas'] < 1,
        'Escolhe pelo menos um local de levantamento.' => !$locaisCarro,
        'Escolhe uma imagem para o carro.' => !$id && !$temFoto,
        'Não foi possível enviar a imagem (máximo 2 MB).' => $temFoto && !$fotoOk,
        'A imagem tem de ser JPG, PNG ou WEBP.' => $temFoto && !in_array($extensao, ['jpg', 'jpeg', 'png', 'webp']),
        'A imagem pode ter no máximo 2 MB.' => $temFoto && $foto['size'] > 2 * 1024 * 1024,
        // O @ esconde o aviso do PHP quando o ficheiro não é imagem (o erro já é mostrado por nós)
        'O ficheiro escolhido não é uma imagem.' => $fotoOk && !@getimagesize($foto['tmp_name']),
    ]);

    if (!$erro) {
        // Guarda a imagem nova em img/carros/ com um nome único e apaga a antiga
        if ($temFoto) {
            $pasta = __DIR__ . '/../img/carros';
            if (!is_dir($pasta)) mkdir($pasta);
            $ficheiro = uniqid('carro_') . '.' . $extensao;
            move_uploaded_file($foto['tmp_name'], "$pasta/$ficheiro");
            apagar_imagem($carro['imagem']);
            $carro['imagem'] = "img/carros/$ficheiro";
        }

        $valores = [$carro['nome'], $carro['categoria'], round($carro['preco'], 2), $carro['imagem'], $carro['descricao'],
                    $carro['combustivel'], $carro['caixa'], $carro['ar_condicionado'], $carro['consumo'],
                    (int) $carro['potencia'], (int) $carro['lugares'], (int) $carro['malas'], (int) $carro['portas']];

        if ($id) {
            consulta('UPDATE carros SET nome = ?, categoria = ?, preco = ?, imagem = ?, descricao = ?, combustivel = ?, caixa = ?,
                ar_condicionado = ?, consumo = ?, potencia = ?, lugares = ?, malas = ?, portas = ? WHERE id = ?', [...$valores, $id]);
        } else {
            consulta('INSERT INTO carros (nome, categoria, preco, imagem, descricao, combustivel, caixa,
                ar_condicionado, consumo, potencia, lugares, malas, portas)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', $valores);
            $id = $pdo->lastInsertId();
        }

        // Locais do carro: apaga os que tinha e grava os escolhidos
        consulta('DELETE FROM carro_local WHERE carro_id = ?', [$id]);
        foreach ($locaisCarro as $localId) {
            consulta('INSERT INTO carro_local (carro_id, local_id) VALUES (?, ?)', [$id, $localId]);
        }
        header('Location: carros.php?guardado=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Editar carro' : 'Adicionar carro' ?> - RentGo Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
require __DIR__ . "/inc/menu.php";
?>

    <main class="container">
        <a href="carros.php" style="text-decoration: none; color: var(--accent); font-weight: 600;">← Carros</a>
        <h1 style="color: var(--primary); margin: 10px 0 20px;"><?= $id ? 'Editar ' . e($carro['nome']) : 'Adicionar carro' ?></h1>

        <!-- enctype multipart/form-data: obrigatório para enviar ficheiros -->
        <form method="post" enctype="multipart/form-data" class="search-box" style="max-width: 720px;">
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" value="<?= e($carro['nome']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="categoria">Categoria</label>
                    <select id="categoria" name="categoria" required>
                        <option value="">Escolhe</option>
                        <?php foreach (CATEGORIAS as $cat): ?>
                            <option<?= $carro['categoria'] === $cat ? ' selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="preco">Preço por dia, época baixa (€)</label>
                    <input type="number" id="preco" name="preco" value="<?= e($carro['preco']) ?>" min="1" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="combustivel">Combustível</label>
                    <input type="text" id="combustivel" name="combustivel" value="<?= e($carro['combustivel']) ?>" placeholder="Gasolina" required>
                </div>
                <div class="form-group">
                    <label for="caixa">Caixa</label>
                    <input type="text" id="caixa" name="caixa" value="<?= e($carro['caixa']) ?>" placeholder="Manual (5 vel.)" required>
                </div>
                <div class="form-group">
                    <label for="ar_condicionado">Ar condicionado</label>
                    <input type="text" id="ar_condicionado" name="ar_condicionado" value="<?= e($carro['ar_condicionado']) ?>" placeholder="Automático bi-zona" required>
                </div>
                <div class="form-group">
                    <label for="consumo">Consumo médio</label>
                    <input type="text" id="consumo" name="consumo" value="<?= e($carro['consumo']) ?>" placeholder="5,3 L/100 km" required>
                </div>
                <div class="form-group">
                    <label for="potencia">Potência (cv)</label>
                    <input type="number" id="potencia" name="potencia" value="<?= e($carro['potencia']) ?>" min="1" required>
                </div>
            </div>

            <div class="form-grid-3">
                <div class="form-group">
                    <label for="lugares">Lugares</label>
                    <input type="number" id="lugares" name="lugares" value="<?= e($carro['lugares']) ?>" min="1" max="9" required>
                </div>
                <div class="form-group">
                    <label for="malas">Malas</label>
                    <input type="number" id="malas" name="malas" value="<?= e($carro['malas']) ?>" min="0" max="10" required>
                </div>
                <div class="form-group">
                    <label for="portas">Portas</label>
                    <input type="number" id="portas" name="portas" value="<?= e($carro['portas']) ?>" min="1" max="5" required>
                </div>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="3"><?= e($carro['descricao']) ?></textarea>
            </div>

            <span class="rotulo-campo">Locais de levantamento</span>
            <div style="display: flex; flex-wrap: wrap; gap: 8px 20px; margin-bottom: 16px;">
                <?php foreach ($todosLocais as $l): ?>
                    <label class="check-linha">
                        <input type="checkbox" name="locais[]" value="<?= $l['id'] ?>"<?= in_array($l['id'], $locaisCarro) ? ' checked' : '' ?>> <?= e($l['nome']) ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="form-group">
                <label for="imagem">Imagem (JPG, PNG ou WEBP, até 2 MB)</label>
                <?php if ($carro['imagem']): ?>
                    <img src="../<?= e($carro['imagem']) ?>" alt="" class="miniatura" style="width: 120px; height: 80px; margin-bottom: 8px;">
                    <p class="texto-fraco" style="margin-bottom: 6px;">Escolhe um ficheiro só se quiseres trocar a imagem.</p>
                <?php endif; ?>
                <input type="file" id="imagem" name="imagem" accept=".jpg,.jpeg,.png,.webp"<?= $id ? '' : ' required' ?>>
            </div>

            <button type="submit" class="btn-primary">Guardar</button>
            <?php if ($erro): ?>
                <p role="alert" class="msg-form msg-erro"><?= $erro ?></p>
            <?php endif; ?>
        </form>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>
