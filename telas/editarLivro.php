<?php
require_once __DIR__ . '/../seguranca/Sessao.php';
Sessao::protegerPagina();
require_once __DIR__ . '/../servicos/LivroServico.php';
require_once __DIR__ . '/../servicos/CategoriaServico.php';

$status = $_SESSION['status'] ?? '';
$ehAdmin = strcasecmp($status, 'adm') === 0 || strcasecmp($status, 'admin') === 0;
if (!$ehAdmin) {
    header('Location: home.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit((string) $id)) {
    header('Location: home.php');
    exit;
}

$livro = (new LivroServico())->buscarPorId((int) $id);
$categorias = (new CategoriaServico())->listar();
if (!$livro) {
    http_response_code(404);
    echo 'Livro não encontrado.';
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar livro | Livraria Aurora</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <script type="module" src="../assets/js/sessao.js"></script>
</head>
<body>
    <main class="form-page">
        <a class="back-link" href="home.php">← Voltar para o acervo</a>
        <header class="form-page-header">
            <p class="eyebrow">Atualizar registro #<?php echo (int) $livro['id']; ?></p>
            <h1>Editar <span class="gradient-text">livro</span></h1>
            <p class="muted">Revise as informações da obra antes de salvar.</p>
        </header>

        <section class="card form-card">
            <form action="../controladores/rota.php?acao=editarLivro" method="POST">
                <input type="hidden" name="id" value="<?php echo (int) $livro['id']; ?>">
                <div class="form-grid">
                    <div class="form-group full">
                        <label for="titulo">Título</label>
                        <input type="text" id="titulo" name="titulo" maxlength="255" value="<?php echo htmlspecialchars($livro['titulo']); ?>" required>
                    </div>
                    <div class="form-group full">
                        <label for="autor">Autor</label>
                        <input type="text" id="autor" name="autor" maxlength="255" value="<?php echo htmlspecialchars($livro['autor']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="preco">Preço</label>
                        <input type="number" step="0.01" min="0" id="preco" name="preco" value="<?php echo htmlspecialchars($livro['preco']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="quant_estoque">Quantidade em estoque</label>
                        <input type="number" min="0" id="quant_estoque" name="quant_estoque" value="<?php echo htmlspecialchars($livro['quant_estoque']); ?>" required>
                    </div>
                    <div class="form-group full">
                        <label for="id_categoria">Categoria</label>
                        <select id="id_categoria" name="id_categoria" required>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo (int) $categoria['id']; ?>" <?php echo (int) $categoria['id'] === (int) $livro['id_categoria'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($categoria['nome']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button class="primary-submit" type="submit">Salvar alterações</button>
            </form>
        </section>
    </main>
</body>
</html>
