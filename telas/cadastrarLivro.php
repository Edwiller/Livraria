<?php
session_start();
require_once __DIR__ . '/../servicos/CategoriaServico.php';
$status = $_SESSION['status'] ?? '';
if (strcasecmp($status, 'adm') !== 0 && strcasecmp($status, 'admin') !== 0) {
    header('Location: home.php');
    exit;
}
$categorias = (new CategoriaServico())->listar();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registar Livro</title>
</head>

<body>

    <h2>Registar Novo Livro</h2>

    <form action="../controladores/rota.php?acao=salvarLivro" method="POST">

        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" required><br>

        <label for="autor">Autor:</label>
        <input type="text" id="autor" name="autor" required><br>

        <label for="preco">Preço ($):</label>
        <input type="number" step="0.01" id="preco" name="preco" required><br>

        <label for="quant_estoque">Quantidade em Estoque:</label>
        <input type="number" id="quant_estoque" name="quant_estoque" min="0" required><br>

        <label for="id_categoria">Categoria:</label>
        <select id="id_categoria" name="id_categoria" required>
            <option value="">Selecione</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?php echo (int) $categoria['id']; ?>"><?php echo htmlspecialchars($categoria['nome']); ?></option>
            <?php endforeach; ?>
        </select><br>

        <button type="submit">Registar Livro</button>

    </form>

    <a href="home.php">Voltar à Página Principal</a>

</body>

</html>
