<?php
session_start();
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
    <title>Categorias</title>
</head>
<body>
    <h1>Gerenciar categorias</h1>
    <form action="../controladores/rota.php?acao=<?php echo $categoriaEdicao ? 'editarCategoria' : 'salvarCategoria'; ?>" method="POST">
        <?php if ($categoriaEdicao): ?>
            <input type="hidden" name="id" value="<?php echo (int) $categoriaEdicao['id']; ?>">
        <?php endif; ?>
        <label for="nome">Nome:</label>
        <input id="nome" name="nome" maxlength="100" required value="<?php echo htmlspecialchars($categoriaEdicao['nome'] ?? ''); ?>">
        <label for="descricao">Descrição:</label>
        <input id="descricao" name="descricao" maxlength="255" value="<?php echo htmlspecialchars($categoriaEdicao['descricao'] ?? ''); ?>">
        <button type="submit"><?php echo $categoriaEdicao ? 'Salvar alterações' : 'Cadastrar'; ?></button>
        <?php if ($categoriaEdicao): ?><a href="categorias.php">Cancelar</a><?php endif; ?>
    </form>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead><tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Ações</th></tr></thead>
        <tbody>
        <?php foreach ($categorias as $categoria): ?>
            <tr>
                <td><?php echo (int) $categoria['id']; ?></td>
                <td><?php echo htmlspecialchars($categoria['nome']); ?></td>
                <td><?php echo htmlspecialchars($categoria['descricao'] ?? ''); ?></td>
                <td>
                    <a href="categorias.php?editar=<?php echo (int) $categoria['id']; ?>">Editar</a>
                    <form action="../controladores/rota.php?acao=excluirCategoria" method="POST" style="display:inline">
                        <input type="hidden" name="id" value="<?php echo (int) $categoria['id']; ?>">
                        <button type="submit" onclick="return confirm('Excluir esta categoria?')">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="home.php">Voltar para a página inicial</a></p>
</body>
</html>
