<?php
session_start();

require_once '../controladores/livroControlador.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: autentificar.html");
    exit;
}

$statusUsuario = $_SESSION['status'] ?? 'Comum';
$ehAdmin = (strcasecmp($statusUsuario, 'adm') === 0 || strcasecmp($statusUsuario, 'admin') === 0);

$ctrl = new LivroControlador();
$livros = $ctrl->listar();
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel da Livraria</title>

    <style>
        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 5px;
        }
    </style>
</head>

<body>

    <h2>Painel da Livraria</h2>

    <p>
        Sessão iniciada como:
        <strong>ID: <?php echo htmlspecialchars($_SESSION['id_usuario']); ?> (<?php echo htmlspecialchars($statusUsuario); ?>)</strong>
    </p>

    <a href="../controladores/rota.php?acao=logout">Sair</a>

    <br><br>

    <?php if ($ehAdmin): ?>
        <a href="cadastrarLivro.html">Registar Novo Livro</a>
        <br><br>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Preço</th>
                <th>Estoque</th>

                <?php if ($ehAdmin): ?>
                    <th>Edição</th>
                    <th>Exclusão</th>

                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($livros)): ?>
                <?php foreach ($livros as $livro): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($livro['id']); ?></td>
                        <td><?php echo htmlspecialchars($livro['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($livro['autor']); ?></td>
                        <td>$ <?php echo number_format($livro['preco'], 2, ',', '.'); ?></td>
                        <td><?php echo number_format($livro['quant_estoque']); ?></td>

                        <?php if ($ehAdmin): ?>
                            <td>
                                <a href="editarLivro.php?id=<?php echo htmlspecialchars($livro['id']); ?>">Editar</a>
                                </td>
                                <td> <a href="../controladores/rota.php?acao=excluirLivro&id=<?php echo htmlspecialchars($livro['id']); ?>">Eliminar</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?php echo $ehAdmin ? '6' : '5'; ?>">
                        Nenhum livro registado até ao momento.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>