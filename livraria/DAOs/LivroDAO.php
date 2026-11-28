<?php

class LivroDAO {
    public function salvar($livro, $conn) {
        $sql = "INSERT INTO livros (titulo, autor, preco, quant_estoque, id_usuario) 
                VALUES (:titulo, :autor, :preco, :quant_estoque, :id_usuario)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':titulo', $livro->getTitulo());
        $stmt->bindValue(':autor', $livro->getAutor());
        $stmt->bindValue(':preco', $livro->getPreco());
        $stmt->bindValue(':quant_estoque', $livro->getQuant_estoque());
        $stmt->bindValue(':id_usuario', $livro->getIdUsuario());
        $stmt->execute();
    }


   public function listar($conn) {
        $sql = "SELECT * FROM livros";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id, $conn) {
        $sql = "SELECT * FROM livros WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($livro, $conn) {
        $sql = "UPDATE livros 
                SET titulo = :titulo, autor = :autor, preco = :preco, quant_estoque = :quant_estoque 
                WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':titulo', $livro->getTitulo());
        $stmt->bindValue(':autor', $livro->getAutor());
        $stmt->bindValue(':preco', $livro->getPreco());
        $stmt->bindValue(':quant_estoque', $livro->getQuant_estoque());
        $stmt->bindValue(':id', $livro->getId());
        $stmt->execute();
    }

    public function excluir($id, $conn) {
    $sql = "DELETE FROM livros WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}
}
?>
