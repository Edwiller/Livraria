<?php
session_start();

require_once __DIR__ . '/../controladores/livroControlador.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: autentificar.html');
    exit;
}

$statusUsuario = $_SESSION['status'] ?? 'comum';
$ehAdmin = strcasecmp($statusUsuario, 'adm') === 0 || strcasecmp($statusUsuario, 'admin') === 0;
$livros = (new LivroControlador())->listar();
$totalLivros = count($livros);
$totalEstoque = array_sum(array_column($livros, 'quant_estoque'));
$valorAcervo = array_reduce($livros, function ($total, $livro) {
    return $total + ((float) $livro['preco'] * (int) $livro['quant_estoque']);
}, 0.0);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acervo | Livraria Aurora</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body class="app-page">
    <header class="app-header">
        <div class="app-header-inner">
            <a class="brand" href="home.php">
                <img src="../assets/logo-aurora.png" alt="Livraria Aurora">
                <span class="brand-copy"><strong>Livraria Aurora</strong><span>Painel do acervo</span></span>
            </a>
            <div class="header-actions">
                <span class="user-pill"><?php echo htmlspecialchars($_SESSION['nome_usuario'] ?? ($ehAdmin ? 'Administrador' : 'Leitor')); ?></span>
                <a class="button button-secondary" href="../controladores/rota.php?acao=logout">Sair</a>
            </div>
        </div>
    </header>

    <main class="page-container">
        <section class="page-heading">
            <div>
                <p class="eyebrow">Visão geral</p>
                <h1>Nosso <span class="gradient-text">acervo</span></h1>
                <p class="muted">Acompanhe títulos, categorias, preços e disponibilidade em um só lugar.</p>
            </div>
            <?php if ($ehAdmin): ?>
                <div class="action-row">
                    <a class="button button-secondary" href="categorias.php">Categorias</a>
                    <a class="button" href="cadastrarLivro.php">Adicionar livro</a>
                </div>
            <?php endif; ?>
        </section>

        <section class="stats-grid" aria-label="Resumo do acervo">
            <article class="card stat-card" style="--accent: var(--teal)">
                <span class="stat-label">Títulos cadastrados</span>
                <strong class="stat-value"><?php echo number_format($totalLivros, 0, ',', '.'); ?></strong>
            </article>
            <article class="card stat-card" style="--accent: var(--cyan)">
                <span class="stat-label">Exemplares em estoque</span>
                <strong class="stat-value"><?php echo number_format($totalEstoque, 0, ',', '.'); ?></strong>
            </article>
            <article class="card stat-card" style="--accent: var(--rose)">
                <span class="stat-label">Valor estimado do acervo</span>
                <strong class="stat-value">R$ <?php echo number_format($valorAcervo, 2, ',', '.'); ?></strong>
            </article>
        </section>

        <section class="card table-card">
            <div class="table-header">
                <h2>Catálogo de livros</h2>
                <span class="muted"><?php echo $totalLivros; ?> <?php echo $totalLivros === 1 ? 'título' : 'títulos'; ?></span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <?php if ($ehAdmin): ?><th>Ações</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($livros): ?>
                        <?php foreach ($livros as $livro): ?>
                            <tr>
                                <td>#<?php echo (int) $livro['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($livro['titulo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($livro['autor']); ?></td>
                                <td><span class="badge"><?php echo htmlspecialchars($livro['categoria']); ?></span></td>
                                <td>R$ <?php echo number_format($livro['preco'], 2, ',', '.'); ?></td>
                                <td><?php echo number_format($livro['quant_estoque'], 0, ',', '.'); ?></td>
                                <?php if ($ehAdmin): ?>
                                    <td>
                                        <div class="table-actions">
                                            <a href="editarLivro.php?id=<?php echo (int) $livro['id']; ?>">Editar</a>
                                            <form action="../controladores/rota.php?acao=excluirLivro" method="POST">
                                                <input type="hidden" name="id" value="<?php echo (int) $livro['id']; ?>">
                                                <button class="button-danger" type="submit" onclick="return confirm('Excluir este livro?')">Excluir</button>
                                            </form>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td class="empty-state" colspan="<?php echo $ehAdmin ? 7 : 6; ?>">O acervo ainda está vazio. Cadastre o primeiro livro para começar.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
