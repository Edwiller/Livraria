<?php

class CategoriaDAO
{
    public function salvar($categoria, $conn)
    {
        $sql = 'INSERT INTO categorias (nome, descricao) VALUES (:nome, :descricao)';
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':nome', $categoria->getNome());
        $stmt->bindValue(':descricao', $categoria->getDescricao());
        $stmt->execute();
    }

    public function listar($conn)
    {
        $stmt = $conn->query('SELECT id, nome, descricao FROM categorias ORDER BY nome');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id, $conn)
    {
        $stmt = $conn->prepare('SELECT id, nome, descricao FROM categorias WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($categoria, $conn)
    {
        $sql = 'UPDATE categorias SET nome = :nome, descricao = :descricao WHERE id = :id';
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':nome', $categoria->getNome());
        $stmt->bindValue(':descricao', $categoria->getDescricao());
        $stmt->bindValue(':id', $categoria->getId(), PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 0 && !$this->buscarPorId($categoria->getId(), $conn)) {
            throw new RuntimeException('Categoria não encontrada.');
        }
    }

    public function excluir($id, $conn)
    {
        $stmt = $conn->prepare('DELETE FROM categorias WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            throw new RuntimeException('Categoria não encontrada.');
        }
    }
}
