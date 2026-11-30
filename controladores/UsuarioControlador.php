<?php
require_once __DIR__ . '/../DTOs/UsuarioDTO.php';
require_once __DIR__ . '/../servicos/UsuarioServico.php';

class UsuarioControlador {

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
        $email = $this->campoPost('email');
        $senha = $this->campoPost('senha');

        $servico = new UsuarioServico();
        $usuario = $servico->autenticar($email, $senha);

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
}
?>
