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

$categorias = array_values(array_unique(array_column($livros, 'categoria')));
sort($categorias);
$mapaLivros = [];
foreach ($livros as $livro) {
    $mapaLivros[(int) $livro['id']] = $livro;
}

$carrinho = [];
$totalCarrinho = 0.0;
$quantidadeCarrinho = 0;
foreach (($_SESSION['carrinho'] ?? []) as $idLivro => $quantidade) {
    if (!isset($mapaLivros[(int) $idLivro])) {
        continue;
    }
    $livro = $mapaLivros[(int) $idLivro];
    $quantidade = max(1, (int) $quantidade);
    $subtotal = (float) $livro['preco'] * $quantidade;
    $carrinho[] = ['livro' => $livro, 'quantidade' => $quantidade, 'subtotal' => $subtotal];
    $totalCarrinho += $subtotal;
    $quantidadeCarrinho += $quantidade;
}

function iniciaisLivro(string $titulo): string
{
    $palavras = preg_split('/\s+/u', trim($titulo));
    $iniciais = '';
    foreach (array_slice($palavras ?: [], 0, 2) as $palavra) {
        $iniciais .= mb_strtoupper(mb_substr($palavra, 0, 1));
    }
    return $iniciais ?: 'LA';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $ehAdmin ? 'Acervo' : 'Descobrir livros'; ?> | Livraria Aurora</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body class="app-page <?php echo $ehAdmin ? 'admin-view' : 'store-view'; ?>">
    <header class="app-header">
        <div class="app-header-inner">
            <a class="brand" href="home.php">
                <img src="../assets/logo-aurora.png" alt="Livraria Aurora">
                <span class="brand-copy"><strong>Livraria Aurora</strong><span><?php echo $ehAdmin ? 'Painel do acervo' : 'Sua livraria digital'; ?></span></span>
            </a>
            <div class="header-actions">
                <?php if (!$ehAdmin): ?>
                    <a class="nav-link" href="meusPedidos.php">Meus pedidos</a>
                    <a class="cart-shortcut" href="#carrinho" aria-label="Abrir carrinho">
                        <span aria-hidden="true">🛍</span> Carrinho
                        <strong><?php echo $quantidadeCarrinho; ?></strong>
                    </a>
                <?php endif; ?>
                <span class="user-pill"><?php echo htmlspecialchars($_SESSION['nome_usuario'] ?? ($ehAdmin ? 'Administrador' : 'Leitor')); ?></span>
                <a class="button button-secondary" href="../controladores/rota.php?acao=logout">Sair</a>
            </div>
        </div>
    </header>

    <?php if ($ehAdmin): ?>
        <main class="page-container">
            <section class="page-heading">
                <div>
                    <p class="eyebrow">Visão geral</p>
                    <h1>Nosso <span class="gradient-text">acervo</span></h1>
                    <p class="muted">Acompanhe títulos, categorias, preços e disponibilidade em um só lugar.</p>
                </div>
                <div class="action-row">
                    <a class="button button-secondary" href="usuarios.php">Usuários e cargos</a>
                    <a class="button button-secondary" href="categorias.php">Categorias</a>
                    <a class="button" href="cadastrarLivro.php">Adicionar livro</a>
                </div>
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
                        <thead><tr><th>ID</th><th>Título</th><th>Autor</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr></thead>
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
                                    <td><div class="table-actions">
                                        <a href="editarLivro.php?id=<?php echo (int) $livro['id']; ?>">Editar</a>
                                        <form action="../controladores/rota.php?acao=excluirLivro" method="POST">
                                            <input type="hidden" name="id" value="<?php echo (int) $livro['id']; ?>">
                                            <button class="button-danger" type="submit" onclick="return confirm('Excluir este livro?')">Excluir</button>
                                        </form>
                                    </div></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td class="empty-state" colspan="7">O acervo ainda está vazio. Cadastre o primeiro livro para começar.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    <?php else: ?>
        <main class="store-container">
            <section class="store-hero">
                <div class="store-hero-copy">
                    <p class="eyebrow">Uma curadoria para você</p>
                    <h1>Encontre histórias que fazem o mundo <span class="gradient-text">brilhar.</span></h1>
                    <p>Explore clássicos, tecnologia e grandes trajetórias. Seu próximo livro favorito pode estar logo abaixo.</p>
                    <a class="button" href="#catalogo">Explorar catálogo <span aria-hidden="true">↓</span></a>
                </div>
                <div class="aurora-orbit" aria-hidden="true">
                    <span class="orbit-book orbit-book-one">A</span>
                    <span class="orbit-book orbit-book-two">✦</span>
                    <span class="orbit-book orbit-book-three">L</span>
                    <div class="orbit-glow"></div>
                </div>
            </section>

            <?php if (isset($_GET['carrinho'])): ?>
                <div class="toast-message is-success">Livro adicionado ao seu carrinho.</div>
            <?php elseif (($_GET['erro'] ?? '') === 'limite-estoque'): ?>
                <div class="toast-message is-error">Você já adicionou todas as unidades disponíveis deste livro.</div>
            <?php elseif (($_GET['erro'] ?? '') === 'compra'): ?>
                <div class="toast-message is-error">Não foi possível concluir a compra. Revise o carrinho e tente novamente.</div>
            <?php elseif (isset($_GET['erro'])): ?>
                <div class="toast-message is-error">Este livro não está disponível no momento.</div>
            <?php endif; ?>

            <div class="store-layout">
                <section id="catalogo" class="catalog-section">
                    <div class="catalog-heading">
                        <div>
                            <p class="eyebrow">Prateleiras da Aurora</p>
                            <h2>Escolha sua próxima leitura</h2>
                        </div>
                        <span id="result-count" class="result-count"><?php echo $totalLivros; ?> livros</span>
                    </div>

                    <div class="catalog-tools">
                        <label class="search-box">
                            <span aria-hidden="true">⌕</span>
                            <input id="book-search" type="search" placeholder="Buscar por título ou autor..." autocomplete="off">
                        </label>
                        <div class="filter-chips" aria-label="Filtrar por categoria">
                            <button class="filter-chip is-active" type="button" data-category="todos">Todos</button>
                            <?php foreach ($categorias as $categoria): ?>
                                <button class="filter-chip" type="button" data-category="<?php echo htmlspecialchars(mb_strtolower($categoria)); ?>"><?php echo htmlspecialchars($categoria); ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div id="book-grid" class="book-grid">
                        <?php foreach ($livros as $indice => $livro): ?>
                            <?php $semEstoque = (int) $livro['quant_estoque'] <= 0; ?>
                            <article class="book-card" data-title="<?php echo htmlspecialchars(mb_strtolower($livro['titulo'] . ' ' . $livro['autor'])); ?>" data-category="<?php echo htmlspecialchars(mb_strtolower($livro['categoria'])); ?>">
                                <div class="book-cover cover-<?php echo ((int) $livro['id'] % 6) + 1; ?>">
                                    <span class="cover-brand">Aurora</span>
                                    <strong><?php echo htmlspecialchars(iniciaisLivro($livro['titulo'])); ?></strong>
                                    <small><?php echo htmlspecialchars($livro['categoria']); ?></small>
                                </div>
                                <div class="book-info">
                                    <span class="book-category"><?php echo htmlspecialchars($livro['categoria']); ?></span>
                                    <h3><?php echo htmlspecialchars($livro['titulo']); ?></h3>
                                    <p><?php echo htmlspecialchars($livro['autor']); ?></p>
                                    <div class="book-buy-row">
                                        <div><span>A partir de</span><strong>R$ <?php echo number_format($livro['preco'], 2, ',', '.'); ?></strong></div>
                                        <form action="../controladores/rota.php?acao=adicionarCarrinho" method="POST">
                                            <input type="hidden" name="id_livro" value="<?php echo (int) $livro['id']; ?>">
                                            <button class="add-book-button" type="submit" <?php echo $semEstoque ? 'disabled' : ''; ?> aria-label="Adicionar <?php echo htmlspecialchars($livro['titulo']); ?> ao carrinho">
                                                <?php echo $semEstoque ? 'Esgotado' : '+'; ?>
                                            </button>
                                        </form>
                                    </div>
                                    <span class="stock-note <?php echo $semEstoque ? 'is-out' : ''; ?>"><?php echo $semEstoque ? 'Temporariamente esgotado' : (int) $livro['quant_estoque'] . ' em estoque'; ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <div id="empty-filter" class="empty-catalog" hidden>
                        <span>☾</span>
                        <h3>Nenhum livro encontrado</h3>
                        <p>Tente outro título, autor ou categoria.</p>
                    </div>
                </section>

                <aside id="carrinho" class="cart-panel">
                    <div class="cart-heading">
                        <div><p class="eyebrow">Sua seleção</p><h2>Carrinho</h2></div>
                        <span class="cart-count"><?php echo $quantidadeCarrinho; ?></span>
                    </div>

                    <?php if ($carrinho): ?>
                        <div class="cart-items">
                            <?php foreach ($carrinho as $item): ?>
                                <article class="cart-item">
                                    <div class="mini-cover cover-<?php echo ((int) $item['livro']['id'] % 6) + 1; ?>"><?php echo htmlspecialchars(iniciaisLivro($item['livro']['titulo'])); ?></div>
                                    <div class="cart-item-copy">
                                        <strong><?php echo htmlspecialchars($item['livro']['titulo']); ?></strong>
                                        <span><?php echo $item['quantidade']; ?> × R$ <?php echo number_format($item['livro']['preco'], 2, ',', '.'); ?></span>
                                    </div>
                                    <form action="../controladores/rota.php?acao=removerCarrinho" method="POST">
                                        <input type="hidden" name="id_livro" value="<?php echo (int) $item['livro']['id']; ?>">
                                        <button class="remove-cart-item" type="submit" aria-label="Remover do carrinho">×</button>
                                    </form>
                                </article>
                            <?php endforeach; ?>
                        </div>
                        <div class="cart-summary">
                            <div><span>Itens</span><strong><?php echo $quantidadeCarrinho; ?></strong></div>
                            <div><span>Entrega digital</span><strong>Grátis</strong></div>
                            <div class="cart-total"><span>Total</span><strong>R$ <?php echo number_format($totalCarrinho, 2, ',', '.'); ?></strong></div>
                        </div>
                        <form action="../controladores/rota.php?acao=finalizarCompra" method="POST">
                            <button class="checkout-button" type="submit">Finalizar compra <span aria-hidden="true">→</span></button>
                        </form>
                        <p class="secure-note">✓ Compra segura e estoque reservado na confirmação</p>
                    <?php else: ?>
                        <div class="empty-cart">
                            <span class="empty-cart-icon">✦</span>
                            <h3>Seu carrinho espera por histórias</h3>
                            <p>Adicione livros do catálogo para começar sua coleção.</p>
                            <a href="#catalogo">Explorar livros</a>
                        </div>
                    <?php endif; ?>
                </aside>
            </div>
        </main>

        <script>
            const search = document.getElementById('book-search');
            const cards = [...document.querySelectorAll('.book-card')];
            const chips = [...document.querySelectorAll('.filter-chip')];
            const resultCount = document.getElementById('result-count');
            const emptyFilter = document.getElementById('empty-filter');
            let activeCategory = 'todos';

            function normalize(value) {
                return value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
            }

            function filterBooks() {
                const term = normalize(search.value.trim());
                let visible = 0;
                cards.forEach((card) => {
                    const matchesText = normalize(card.dataset.title).includes(term);
                    const matchesCategory = activeCategory === 'todos' || normalize(card.dataset.category) === normalize(activeCategory);
                    const show = matchesText && matchesCategory;
                    card.hidden = !show;
                    if (show) visible += 1;
                });
                resultCount.textContent = `${visible} ${visible === 1 ? 'livro' : 'livros'}`;
                emptyFilter.hidden = visible !== 0;
            }

            search.addEventListener('input', filterBooks);
            chips.forEach((chip) => chip.addEventListener('click', () => {
                chips.forEach((item) => item.classList.remove('is-active'));
                chip.classList.add('is-active');
                activeCategory = chip.dataset.category;
                filterBooks();
            }));
        </script>
    <?php endif; ?>
</body>
</html>
