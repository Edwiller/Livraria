<?php
require_once __DIR__ . '/../seguranca/Sessao.php';
Sessao::protegerPagina();
require_once __DIR__ . '/../servicos/CategoriaServico.php';

$status = $_SESSION['status'] ?? '';
if (strcasecmp($status, 'adm') !== 0 && strcasecmp($status, 'admin') !== 0) {
    header('Location: home.php');
    exit;
}

$servico = new CategoriaServico();
$categorias = $servico->listar();
$categoriaEdicao = null;
if (isset($_GET['editar']) && is_string($_GET['editar']) && ctype_digit($_GET['editar'])) {
    $categoriaEdicao = $servico->buscarPorId((int) $_GET['editar']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias | Livraria Aurora</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <script type="module" src="../assets/js/sessao.js"></script>
    <script type="module" src="../assets/js/confirmacao.js"></script>
</head>
<body class="app-page">
    <header class="app-header">
        <div class="app-header-inner">
            <a class="brand" href="home.php">
                <img src="../assets/logo-aurora.png" alt="Livraria Aurora">
                <span class="brand-copy"><strong>Livraria Aurora</strong><span>Painel do acervo</span></span>
            </a>
            <a class="button button-secondary" href="home.php">Voltar ao acervo</a>
        </div>
    </header>

    <main class="page-container">
        <section class="page-heading">
            <div>
                <p class="eyebrow">Organização do catálogo</p>
                <h1>Nossas <span class="gradient-text">categorias</span></h1>
                <p class="muted">Crie e organize os caminhos que ajudam leitores a encontrar novas histórias.</p>
            </div>
        </section>

        <div class="content-grid">
            <section class="card form-card">
                <p class="eyebrow"><?php echo $categoriaEdicao ? 'Editando categoria' : 'Nova categoria'; ?></p>
                <h2><?php echo $categoriaEdicao ? 'Atualizar dados' : 'Adicionar ao catálogo'; ?></h2>
                <form action="../controladores/rota.php?acao=<?php echo $categoriaEdicao ? 'editarCategoria' : 'salvarCategoria'; ?>" method="POST">
                    <?php if ($categoriaEdicao): ?>
                        <input type="hidden" name="id" value="<?php echo (int) $categoriaEdicao['id']; ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input id="nome" name="nome" maxlength="100" placeholder="Ex.: Literatura brasileira" required value="<?php echo htmlspecialchars($categoriaEdicao['nome'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao" maxlength="255" rows="3" placeholder="Uma breve descrição da categoria"><?php echo htmlspecialchars($categoriaEdicao['descricao'] ?? ''); ?></textarea>
                    </div>
                    <button class="primary-submit" type="submit"><?php echo $categoriaEdicao ? 'Salvar alterações' : 'Cadastrar categoria'; ?></button>
                    <?php if ($categoriaEdicao): ?><p class="form-footer"><a href="categorias.php">Cancelar edição</a></p><?php endif; ?>
                </form>
            </section>

            <section class="card table-card">
                <div class="table-header">
                    <h2>Categorias cadastradas</h2>
                    <span class="muted"><?php echo count($categorias); ?> no total</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Ações</th></tr></thead>
                        <tbody>
                        <?php if ($categorias): ?>
                            <?php foreach ($categorias as $categoria): ?>
                                <tr>
                                    <td>#<?php echo (int) $categoria['id']; ?></td>
                                    <td><span class="badge"><?php echo htmlspecialchars($categoria['nome']); ?></span></td>
                                    <td><?php echo htmlspecialchars($categoria['descricao'] ?: 'Sem descrição'); ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="categorias.php?editar=<?php echo (int) $categoria['id']; ?>">Editar</a>
                                            <form action="../controladores/rota.php?acao=excluirCategoria" method="POST">
                                                <input type="hidden" name="id" value="<?php echo (int) $categoria['id']; ?>">
                                                <button class="button-danger" type="submit" data-confirmar="Excluir esta categoria?">Excluir</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td class="empty-state" colspan="4">Nenhuma categoria cadastrada.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
