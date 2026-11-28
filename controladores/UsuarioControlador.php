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
        $usuarioDTO->email = $this->campoPost('email');
        $usuarioDTO->senha = $this->campoPost('senha');
        // O cadastro público nunca pode conceder privilégios administrativos.
        $usuarioDTO->status = 'comum';

        $servico = new UsuarioServico();
        $servico->salvar($usuarioDTO);

        header("Location: ../telas/autentificar.html");
        exit;
    }

    public function login() {
        $email = $this->campoPost('email');
        $senha = $this->campoPost('senha');

        $servico = new UsuarioServico();
        $usuario = $servico->autenticar($email, $senha);

        if ($usuario) {
            $_SESSION['id_usuario'] = $usuario->getId();
            $_SESSION['status'] = $usuario->getStatus();
            header("Location: ../telas/home.php");
            exit;
        } else {
            header("Location: ../telas/autentificar.html?erro=1");
            exit;
        }
    }
}
?>
