<?php

require_once __DIR__ . '/../DAOs/CategoriaDAO.php';
require_once __DIR__ . '/../conexao/Conexao.php';
require_once __DIR__ . '/../modelos/Categoria.php';
require_once __DIR__ . '/../DTOs/CategoriaDTO.php';

class CategoriaServico
{
    private function validar(CategoriaDTO $dto)
    {
        $nome = trim((string) $dto->nome);
        if ($nome === '') {
            throw new InvalidArgumentException('O nome da categoria é obrigatório.');
        }
        if (mb_strlen($nome) > 100) {
            throw new InvalidArgumentException('O nome da categoria deve ter no máximo 100 caracteres.');
        }
        if (mb_strlen(trim((string) $dto->descricao)) > 255) {
            throw new InvalidArgumentException('A descrição deve ter no máximo 255 caracteres.');
        }
    }

    private function criarModelo(CategoriaDTO $dto)
    {
        $categoria = new Categoria();
        $categoria->setId($dto->id);
        $categoria->setNome(trim($dto->nome));
        $categoria->setDescricao(trim((string) $dto->descricao));
        return $categoria;
    }

    public function salvar(CategoriaDTO $dto)
    {
        $this->validar($dto);
        (new CategoriaDAO())->salvar($this->criarModelo($dto), Conexao::criar());
    }

    public function listar()
    {
        return (new CategoriaDAO())->listar(Conexao::criar());
    }

    public function buscarPorId($id)
    {
        return (new CategoriaDAO())->buscarPorId($id, Conexao::criar());
    }

    public function editar(CategoriaDTO $dto)
    {
        if (!$dto->id) {
            throw new InvalidArgumentException('Id da categoria inválido.');
        }
        $this->validar($dto);
        (new CategoriaDAO())->atualizar($this->criarModelo($dto), Conexao::criar());
    }

    public function excluir($id)
    {
        try {
            (new CategoriaDAO())->excluir($id, Conexao::criar());
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Não é possível excluir uma categoria associada a livros.');
            }
            throw $e;
        }
    }
}
