<?php
require_once __DIR__ . '/../seguranca/Sessao.php';
Sessao::protegerPagina();
require_once __DIR__ . '/../servicos/CategoriaServico.php';

$status = $_SESSION['status'] ?? '';
if (strcasecmp($status, 'adm') !== 0 && strcasecmp($status, 'admin') !== 0) {
    header('Location: home.php');
    exit;
}

$categorias = (new CategoriaServico())->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo livro | Livraria Aurora</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <script type="module" src="../assets/js/sessao.js"></script>
</head>
<body>
    <main class="form-page">
        <a class="back-link" href="home.php">← Voltar para o acervo</a>
        <header class="form-page-header">
            <p class="eyebrow">Expandir o acervo</p>
            <h1>Novo <span class="gradient-text">livro</span></h1>
            <p class="muted">Registre os dados da nova obra e sua disponibilidade inicial.</p>
        </header>

        <section class="card form-card">
            <form action="../controladores/rota.php?acao=salvarLivro" method="POST">
                <div class="form-grid">
                    <div class="form-group full">
                        <label for="titulo">Título</label>
                        <input type="text" id="titulo" name="titulo" placeholder="Ex.: A hora da estrela" maxlength="255" required>
                    </div>
                    <div class="form-group full">
                        <label for="autor">Autor</label>
                        <input type="text" id="autor" name="autor" placeholder="Nome do autor" maxlength="255" required>
                    </div>
                    <div class="form-group">
                        <label for="preco">Preço</label>
                        <input type="number" step="0.01" min="0" id="preco" name="preco" placeholder="0,00" required>
                    </div>
                    <div class="form-group">
                        <label for="quant_estoque">Quantidade em estoque</label>
                        <input type="number" min="0" id="quant_estoque" name="quant_estoque" placeholder="0" required>
                    </div>
                    <div class="form-group full">
                        <label for="id_categoria">Categoria</label>
                        <select id="id_categoria" name="id_categoria" required>
                            <option value="">Selecione uma categoria</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo (int) $categoria['id']; ?>"><?php echo htmlspecialchars($categoria['nome']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button class="primary-submit" type="submit">Cadastrar livro</button>
            </form>
        </section>
    </main>
</body>
</html>
