<?php
require_once __DIR__ . '/../DAOs/LivroDAO.php';
require_once __DIR__ . '/../conexao/Conexao.php';
require_once __DIR__ . '/../modelos/Livro.php';
require_once __DIR__ . '/../DTOs/LivroDTO.php';

class LivroServico {

    public function salvar($livroDTO) {
        if (trim((string) $livroDTO->titulo) === '') {
            throw new InvalidArgumentException("O título do livro é obrigatório.");
        }
        if (trim((string) $livroDTO->autor) === '') {
            throw new InvalidArgumentException("O autor do livro é obrigatório.");
        }
        if (!is_numeric($livroDTO->preco) || $livroDTO->preco < 0) {
            throw new InvalidArgumentException("Preço inválido: informe um número maior ou igual a zero.");
        }
        if (filter_var($livroDTO->quant_estoque, FILTER_VALIDATE_INT) === false || $livroDTO->quant_estoque < 0) {
            throw new InvalidArgumentException("Quantidade em estoque inválida: informe um inteiro maior ou igual a zero.");
        }
        if (empty($livroDTO->id_usuario)) {
            throw new InvalidArgumentException("O livro precisa estar associado a um usuário.");
        }
        if (filter_var($livroDTO->id_categoria, FILTER_VALIDATE_INT) === false || $livroDTO->id_categoria <= 0) {
            throw new InvalidArgumentException("Selecione uma categoria válida.");
        }

        $livro = new Livro();
        $livro->setTitulo($livroDTO->titulo);
        $livro->setAutor($livroDTO->autor);
        $livro->setPreco($livroDTO->preco);
        $livro->setQuant_estoque($livroDTO->quant_estoque);
        $livro->setIdUsuario($livroDTO->id_usuario);
        $livro->setIdCategoria($livroDTO->id_categoria);

        $conn = Conexao::criar();
        $livroDAO = new LivroDAO();
        $livroDAO->salvar($livro, $conn);
    }

    public function listar() {
        $conn = Conexao::criar();
        $livroDAO = new LivroDAO();
        return $livroDAO->listar($conn);
    }

    public function buscarPorId($id) {
        $conn = Conexao::criar();
        $livroDAO = new LivroDAO();
        return $livroDAO->buscarPorId($id, $conn);
    }

    public function editar(LivroDTO $livroDTO) {
        if (!$livroDTO->id) {
            throw new InvalidArgumentException("Id do livro inválido.");
        }
        if (trim((string) $livroDTO->titulo) === '' || trim((string) $livroDTO->autor) === '') {
            throw new InvalidArgumentException("Título e autor são obrigatórios.");
        }
        if (!is_numeric($livroDTO->preco) || $livroDTO->preco < 0) {
            throw new InvalidArgumentException("Preço inválido.");
        }
        if (filter_var($livroDTO->quant_estoque, FILTER_VALIDATE_INT) === false || $livroDTO->quant_estoque < 0) {
            throw new InvalidArgumentException("Quantidade em estoque inválida.");
        }
        if (filter_var($livroDTO->id_categoria, FILTER_VALIDATE_INT) === false || $livroDTO->id_categoria <= 0) {
            throw new InvalidArgumentException("Selecione uma categoria válida.");
        }
        $conn = Conexao::criar();

        $livro = new Livro();
        $livro->setId($livroDTO->id);
        $livro->setTitulo($livroDTO->titulo);
        $livro->setAutor($livroDTO->autor);
        $livro->setPreco($livroDTO->preco);
        $livro->setQuant_estoque($livroDTO->quant_estoque);
        $livro->setIdCategoria($livroDTO->id_categoria);

        $livroDAO = new LivroDAO();
        $livroDAO->atualizar($livro, $conn);
    }

    public function excluir($id) {
        $conn = Conexao::criar();
        $livroDAO = new LivroDAO();
        $livroDAO->excluir($id, $conn);
    }
}
?>
