<?php

class PedidoDAO
{
    public function garantirEstrutura(PDO $conn): void
    {
        $conn->exec(
            "CREATE TABLE IF NOT EXISTS pedidos (
                id INT NOT NULL AUTO_INCREMENT,
                id_usuario INT NOT NULL,
                valor_total DECIMAL(10,2) NOT NULL,
                status VARCHAR(30) NOT NULL DEFAULT 'concluido',
                criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY idx_pedidos_usuario (id_usuario),
                CONSTRAINT fk_pedidos_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $conn->exec(
            "CREATE TABLE IF NOT EXISTS itens_pedido (
                id INT NOT NULL AUTO_INCREMENT,
                id_pedido INT NOT NULL,
                id_livro INT NULL,
                titulo_livro VARCHAR(255) NOT NULL,
                preco_unitario DECIMAL(10,2) NOT NULL,
                quantidade INT NOT NULL,
                subtotal DECIMAL(10,2) NOT NULL,
                PRIMARY KEY (id),
                KEY idx_itens_pedido (id_pedido),
                KEY idx_itens_livro (id_livro),
                CONSTRAINT fk_itens_pedido FOREIGN KEY (id_pedido) REFERENCES pedidos(id) ON DELETE CASCADE,
                CONSTRAINT fk_itens_livro FOREIGN KEY (id_livro) REFERENCES livros(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }

    public function buscarLivroParaCompra(int $idLivro, PDO $conn): ?array
    {
        $stmt = $conn->prepare(
            "SELECT livros.id, livros.titulo, livros.autor, livros.preco, livros.quant_estoque,
                    categorias.nome AS categoria
             FROM livros
             INNER JOIN categorias ON categorias.id = livros.id_categoria
             WHERE livros.id = :id
             FOR UPDATE"
        );
        $stmt->bindValue(':id', $idLivro, PDO::PARAM_INT);
        $stmt->execute();
        $livro = $stmt->fetch(PDO::FETCH_ASSOC);
        return $livro ?: null;
    }

    public function criarPedido(int $idUsuario, float $valorTotal, PDO $conn): int
    {
        $stmt = $conn->prepare(
            "INSERT INTO pedidos (id_usuario, valor_total, status)
             VALUES (:id_usuario, :valor_total, 'concluido')"
        );
        $stmt->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);
        $stmt->bindValue(':valor_total', number_format($valorTotal, 2, '.', ''));
        $stmt->execute();
        return (int) $conn->lastInsertId();
    }

    public function adicionarItem(int $idPedido, array $livro, int $quantidade, PDO $conn): void
    {
        $subtotal = (float) $livro['preco'] * $quantidade;
        $stmt = $conn->prepare(
            "INSERT INTO itens_pedido
                (id_pedido, id_livro, titulo_livro, preco_unitario, quantidade, subtotal)
             VALUES
                (:id_pedido, :id_livro, :titulo, :preco, :quantidade, :subtotal)"
        );
        $stmt->bindValue(':id_pedido', $idPedido, PDO::PARAM_INT);
        $stmt->bindValue(':id_livro', (int) $livro['id'], PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $livro['titulo']);
        $stmt->bindValue(':preco', $livro['preco']);
        $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);
        $stmt->bindValue(':subtotal', number_format($subtotal, 2, '.', ''));
        $stmt->execute();
    }

    public function reduzirEstoque(int $idLivro, int $quantidade, PDO $conn): void
    {
        $stmt = $conn->prepare(
            "UPDATE livros
             SET quant_estoque = quant_estoque - :quantidade
             WHERE id = :id AND quant_estoque >= :quantidade"
        );
        $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);
        $stmt->bindValue(':id', $idLivro, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('O estoque mudou durante a compra. Revise o carrinho e tente novamente.');
        }
    }

    public function listarPorUsuario(int $idUsuario, PDO $conn): array
    {
        $stmt = $conn->prepare(
            "SELECT pedidos.id, pedidos.valor_total, pedidos.status, pedidos.criado_em,
                    itens_pedido.titulo_livro, itens_pedido.preco_unitario,
                    itens_pedido.quantidade, itens_pedido.subtotal
             FROM pedidos
             INNER JOIN itens_pedido ON itens_pedido.id_pedido = pedidos.id
             WHERE pedidos.id_usuario = :id_usuario
             ORDER BY pedidos.criado_em DESC, pedidos.id DESC, itens_pedido.id ASC"
        );
        $stmt->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);
        $stmt->execute();

        $pedidos = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $linha) {
            $id = (int) $linha['id'];
            if (!isset($pedidos[$id])) {
                $pedidos[$id] = [
                    'id' => $id,
                    'valor_total' => $linha['valor_total'],
                    'status' => $linha['status'],
                    'criado_em' => $linha['criado_em'],
                    'itens' => [],
                ];
            }
            $pedidos[$id]['itens'][] = [
                'titulo_livro' => $linha['titulo_livro'],
                'preco_unitario' => $linha['preco_unitario'],
                'quantidade' => $linha['quantidade'],
                'subtotal' => $linha['subtotal'],
            ];
        }

        return array_values($pedidos);
    }
}

