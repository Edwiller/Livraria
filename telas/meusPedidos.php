<?php
require_once __DIR__ . '/../seguranca/Sessao.php';
Sessao::protegerPagina();

require_once __DIR__ . '/../servicos/PedidoServico.php';

$pedidos = (new PedidoServico())->listarDoUsuario((int) $_SESSION['id_usuario']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus pedidos | Livraria Aurora</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <script type="module" src="../assets/js/sessao.js"></script>
</head>
<body class="app-page store-view">
    <header class="app-header">
        <div class="app-header-inner">
            <a class="brand" href="home.php">
                <img src="../assets/logo-aurora.png" alt="Livraria Aurora">
                <span class="brand-copy"><strong>Livraria Aurora</strong><span>Sua livraria digital</span></span>
            </a>
            <div class="header-actions">
                <a class="nav-link" href="home.php">Descobrir livros</a>
                <span class="user-pill"><?php echo htmlspecialchars($_SESSION['nome_usuario'] ?? 'Leitor'); ?></span>
                <a class="button button-secondary" href="../controladores/rota.php?acao=logout">Sair</a>
            </div>
        </div>
    </header>

    <main class="orders-container">
        <a class="back-link" href="home.php">← Voltar para a livraria</a>
        <section class="orders-heading">
            <div>
                <p class="eyebrow">Sua estante cresce aqui</p>
                <h1>Meus <span class="gradient-text">pedidos</span></h1>
                <p class="muted">Revise as obras que você escolheu e acompanhe seu histórico na Aurora.</p>
            </div>
            <div class="orders-illustration" aria-hidden="true"><span>✦</span><span>▥</span><span>☾</span></div>
        </section>

        <?php if (($_GET['compra'] ?? '') === 'sucesso'): ?>
            <div class="purchase-success">
                <span class="purchase-success-icon">✓</span>
                <div>
                    <strong>Compra concluída com sucesso!</strong>
                    <p>O pedido #<?php echo (int) ($_GET['pedido'] ?? 0); ?> já faz parte da sua história.</p>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($pedidos): ?>
            <div class="orders-list">
                <?php foreach ($pedidos as $pedido): ?>
                    <article class="order-card card">
                        <header class="order-card-header">
                            <div>
                                <span>Pedido</span>
                                <strong>#<?php echo (int) $pedido['id']; ?></strong>
                            </div>
                            <div>
                                <span>Realizado em</span>
                                <strong><?php echo date('d/m/Y \à\s H:i', strtotime($pedido['criado_em'])); ?></strong>
                            </div>
                            <span class="order-status">✓ Concluído</span>
                        </header>
                        <div class="order-items">
                            <?php foreach ($pedido['itens'] as $item): ?>
                                <div class="order-item">
                                    <span class="order-book-mark">A</span>
                                    <div>
                                        <strong><?php echo htmlspecialchars($item['titulo_livro']); ?></strong>
                                        <span><?php echo (int) $item['quantidade']; ?> unidade<?php echo (int) $item['quantidade'] === 1 ? '' : 's'; ?> × R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></span>
                                    </div>
                                    <strong>R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <footer class="order-total">
                            <span>Total do pedido</span>
                            <strong>R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?></strong>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <section class="card no-orders">
                <span>☾</span>
                <h2>Sua primeira história está esperando</h2>
                <p>Você ainda não fez nenhum pedido. Explore a curadoria da Aurora e encontre sua próxima leitura.</p>
                <a class="button" href="home.php#catalogo">Conhecer o catálogo</a>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
