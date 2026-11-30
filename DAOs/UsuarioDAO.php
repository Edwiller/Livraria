<?php
require_once __DIR__ . '/../modelos/Usuario.php';

class UsuarioDAO {
    public function salvar($usuario, $conn) {
        $sql = "INSERT INTO usuarios (nome, email, senha, status) VALUES (:nome, :email, :senha, :status)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':nome', $usuario->getNome());
        $stmt->bindValue(':email', $usuario->getEmail());
        $stmt->bindValue(':senha', $usuario->getSenha());
        $stmt->bindValue(':status', $usuario->getStatus());
        $stmt->execute();
    }

    public function listar($conn) {
        $sql = "SELECT id, nome, email, status FROM usuarios ORDER BY nome";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function excluir($id, $conn) {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            throw new RuntimeException("Nenhum usuário foi excluído: id $id não existe.");
        }
    }
    public function buscarPorEmail($email, $conn) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dados) {
            $usuario = new Usuario();
            $usuario->setId($dados['id']);
            $usuario->setNome($dados['nome']);
            $usuario->setEmail($dados['email']);
            $usuario->setSenha($dados['senha']);
            $usuario->setStatus($dados['status']);
            return $usuario;
        }

        return null;
    }

    public function buscarPorId($id, $conn) {
        $sql = "SELECT id, nome, email, status FROM usuarios WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        return $usuario ?: null;
    }

    public function alterarStatus($id, $status, $conn) {
        $sql = "UPDATE usuarios SET status = :status WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 0 && !$this->buscarPorId($id, $conn)) {
            throw new RuntimeException('Usuário não encontrado.');
        }
    }

    public function buscarPorNome($nome, $conn) {
        $sql = "SELECT * FROM usuarios WHERE nome = :nome";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$dados) {
            return null;
        }

        $usuario = new Usuario();
        $usuario->setId($dados['id']);
        $usuario->setNome($dados['nome']);
        $usuario->setEmail($dados['email']);
        $usuario->setSenha($dados['senha']);
        $usuario->setStatus($dados['status']);
        return $usuario;
    }
}
?>
