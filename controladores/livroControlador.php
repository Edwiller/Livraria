<?php
require_once __DIR__ . '/../DTOs/LivroDTO.php';
require_once __DIR__ . '/../servicos/LivroServico.php';

class LivroControlador {

    private function exigirAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $status = $_SESSION['status'] ?? '';
        $ehAdmin = (strcasecmp($status, 'adm') === 0 || strcasecmp($status, 'admin') === 0);

        if (!$ehAdmin) {
            http_response_code(403);
            die("Acesso negado: apenas administradores podem realizar esta ação.");
        }
    }

    private function usuarioLogado() {
        if (!isset($_SESSION['id_usuario'])) {
            throw new RuntimeException("Usuário não autenticado: faça login para continuar.");
        }
        return $_SESSION['id_usuario'];
    }

    private function campoPost($campo) {
        if (!isset($_POST[$campo])) {
            throw new InvalidArgumentException("Campo obrigatório ausente no formulário: '$campo'.");
        }
        return $_POST[$campo];
    }

    public function salvar() {
        $this->exigirAdmin();

        $livroDTO = new LivroDTO();
        $livroDTO->titulo = $this->campoPost('titulo');
        $livroDTO->autor = $this->campoPost('autor');
        $livroDTO->preco = $this->campoPost('preco');
        $livroDTO->quant_estoque = $this->campoPost('quant_estoque');
        $livroDTO->id_usuario = $this->usuarioLogado();
        $livroDTO->id_categoria = $this->campoPost('id_categoria');

        $servico = new LivroServico();
        $servico->salvar($livroDTO);

        header("Location: ../telas/home.php");
        exit;
    }

    public function listar() {
        $servico = new LivroServico();
        return $servico->listar();
    }

    public function editar() {
        $this->exigirAdmin();

        $livroDTO = new LivroDTO();
        $livroDTO->id = (int) $this->campoPost('id');
        $livroDTO->titulo = $this->campoPost('titulo');
        $livroDTO->autor = $this->campoPost('autor');
        $livroDTO->preco = $this->campoPost('preco');
        $livroDTO->quant_estoque = $this->campoPost('quant_estoque');
        $livroDTO->id_categoria = $this->campoPost('id_categoria');

        $servico = new LivroServico();
        $servico->editar($livroDTO);

        header("Location: ../telas/home.php");
        exit;
    }

    public function excluir() {
        $this->exigirAdmin();

        $id = $_POST['id'] ?? null;
        if (!is_string($id) || !ctype_digit($id)) {
            throw new InvalidArgumentException("Id do livro inválido ou ausente na requisição.");
        }

        $servico = new LivroServico();
        $servico->excluir((int) $id);

        header("Location: ../telas/home.php");
        exit;
    }
}
?>
