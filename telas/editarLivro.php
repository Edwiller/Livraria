<?php
session_start();
require_once __DIR__ . '/../servicos/LivroServico.php';
require_once __DIR__ . '/../servicos/CategoriaServico.php';

    $status = $_SESSION['status'] ?? '';
    $ehAdmin = (strcasecmp($status, 'adm') === 0 || strcasecmp($status, 'admin') === 0);

    if (!$ehAdmin) {
        header("Location: home.php");
        exit;
    }
    $id = $_GET['id'] ?? null;

    if (!$id || !ctype_digit((string) $id)) {
        header("Location: home.php");
        exit;
    }
    $servico = new LivroServico();
    $livro = $servico->buscarPorId((int) $id);
    $categorias = (new CategoriaServico())->listar();

    if (!$livro) {
        echo "Livro não encontrado.<br>";
        echo "<a href='home.php'>Voltar à Home</a>";
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Livro</title>
</head>
<body>

    <h2>Editar Livro</h2>
    <form action="../controladores/rota.php?acao=editarLivro" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($livro['id']); ?>">

        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($livro['titulo']); ?>"required><br>

        <label for="autor">Autor:</label>
        <input type="text" id="autor" name="autor" value="<?php echo htmlspecialchars($livro['autor']); ?>"required><br>

        <label for="preco">Preço:</label>
        <input type="number" step="0.01" id="preco" name="preco"value="<?php echo htmlspecialchars($livro['preco']); ?>" required><br>

        <label for="quant_estoque">Quantidade em Estoque:</label>
        <input type="number" id="quant_estoque" name="quant_estoque"value="<?php echo htmlspecialchars($livro['quant_estoque']); ?>" required><br>

        <label for="id_categoria">Categoria:</label>
        <select id="id_categoria" name="id_categoria" required>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?php echo (int) $categoria['id']; ?>" <?php echo (int) $categoria['id'] === (int) $livro['id_categoria'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($categoria['nome']); ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <button type="submit">Gravar Alterações</button>
        <br href="home.php">

    </form>
</body>
</html>
