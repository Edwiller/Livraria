<?php

require_once __DIR__ . '/../DTOs/CategoriaDTO.php';
require_once __DIR__ . '/../servicos/CategoriaServico.php';

class CategoriaControlador
{
    private function exigirAdmin()
    {
        $status = $_SESSION['status'] ?? '';
        if (strcasecmp($status, 'adm') !== 0 && strcasecmp($status, 'admin') !== 0) {
            http_response_code(403);
            throw new RuntimeException('Acesso negado: apenas administradores podem realizar esta ação.');
        }
    }

    private function campoPost($campo)
    {
        if (!isset($_POST[$campo]) || !is_string($_POST[$campo])) {
            throw new InvalidArgumentException("Campo obrigatório ausente ou inválido: '$campo'.");
        }
        return $_POST[$campo];
    }

    public function salvar()
    {
        $this->exigirAdmin();
        $dto = new CategoriaDTO();
        $dto->nome = $this->campoPost('nome');
        $dto->descricao = $_POST['descricao'] ?? '';
        (new CategoriaServico())->salvar($dto);
        header('Location: ../telas/categorias.php');
        exit;
    }

    public function editar()
    {
        $this->exigirAdmin();
        $id = $this->campoPost('id');
        if (!ctype_digit($id)) {
            throw new InvalidArgumentException('Id da categoria inválido.');
        }
        $dto = new CategoriaDTO();
        $dto->id = (int) $id;
        $dto->nome = $this->campoPost('nome');
        $dto->descricao = $_POST['descricao'] ?? '';
        (new CategoriaServico())->editar($dto);
        header('Location: ../telas/categorias.php');
        exit;
    }

    public function excluir()
    {
        $this->exigirAdmin();
        $id = $this->campoPost('id');
        if (!ctype_digit($id)) {
            throw new InvalidArgumentException('Id da categoria inválido.');
        }
        (new CategoriaServico())->excluir((int) $id);
        header('Location: ../telas/categorias.php');
        exit;
    }
}
