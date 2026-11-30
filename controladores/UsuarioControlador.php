<?php
require_once __DIR__ . '/../DTOs/UsuarioDTO.php';
require_once __DIR__ . '/../servicos/UsuarioServico.php';

class UsuarioControlador {

    private function exigirAdmin(): int {
        $status = $_SESSION['status'] ?? '';
        $ehAdmin = strcasecmp($status, 'adm') === 0 || strcasecmp($status, 'admin') === 0;
        if (!$ehAdmin || empty($_SESSION['id_usuario'])) {
            http_response_code(403);
            die('Acesso negado: apenas administradores podem gerenciar usuários.');
        }
        return (int) $_SESSION['id_usuario'];
    }

    private function campoPost($campo) {
        if (!isset($_POST[$campo])) {
            throw new InvalidArgumentException("Campo obrigatório ausente no formulário: '$campo'.");
        }
        return $_POST[$campo];
    }

    public function salvar() {
        $usuarioDTO = new UsuarioDTO();
        $usuarioDTO->nome = $this->campoPost('nome');
        $usuarioDTO->email = $this->campoPost('email');
        $usuarioDTO->senha = $this->campoPost('senha');
        // O cadastro público nunca pode conceder privilégios administrativos.
        $usuarioDTO->status = 'comum';

        $servico = new UsuarioServico();
        $servico->salvar($usuarioDTO);

        header("Location: ../telas/autentificar.html?cadastro=sucesso");
        exit;
    }

    public function login() {
        $nome = $this->campoPost('nome');
        $senha = $this->campoPost('senha');

        $servico = new UsuarioServico();
        $usuario = $servico->autenticar($nome, $senha);

        if ($usuario) {
            session_regenerate_id(true);
            $_SESSION['id_usuario'] = $usuario->getId();
            $_SESSION['nome_usuario'] = $usuario->getNome();
            $_SESSION['status'] = $usuario->getStatus();
            header("Location: ../telas/home.php");
            exit;
        } else {
            header("Location: ../telas/autentificar.html?erro=login");
            exit;
        }
    }

    public function salvarPorAdmin() {
        $this->exigirAdmin();

        $usuarioDTO = new UsuarioDTO();
        $usuarioDTO->nome = $this->campoPost('nome');
        $usuarioDTO->email = $this->campoPost('email');
        $usuarioDTO->senha = $this->campoPost('senha');
        $usuarioDTO->status = $this->campoPost('status');

        (new UsuarioServico())->salvarPorAdmin($usuarioDTO);
        header('Location: ../telas/usuarios.php?sucesso=cadastro');
        exit;
    }

    public function alterarCargo() {
        $idAdministrador = $this->exigirAdmin();
        $idUsuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);
        if (!$idUsuario) {
            throw new InvalidArgumentException('Usuário inválido.');
        }

        (new UsuarioServico())->alterarCargo(
            (int) $idUsuario,
            $this->campoPost('status'),
            $idAdministrador
        );
        header('Location: ../telas/usuarios.php?sucesso=cargo');
        exit;
    }
}
?>
