<?php
require_once '../DAOs/UsuarioDAO.php';
require_once '../conexao/Conexao.php';
require_once '../modelos/Usuario.php';

class UsuarioServico {

    public function salvar($usuarioDTO) {
        if (!filter_var($usuarioDTO->email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("E-mail inválido: '" . $usuarioDTO->email . "'.");
        }
        if ((string) $usuarioDTO->senha === '') {
            throw new InvalidArgumentException("A senha é obrigatória.");
        }
        
        $statusFormatado = strtoupper($usuarioDTO->status);
        $senhaHash = password_hash($usuarioDTO->senha, PASSWORD_DEFAULT);

        $usuario = new Usuario();
        $usuario->setEmail($usuarioDTO->email);
        $usuario->setSenha($senhaHash);
        $usuario->setStatus($statusFormatado === 'ADM' ? 'adm' : 'comum');

        $conn = Conexao::criar();
        $usuarioDAO = new UsuarioDAO();
        $usuarioDAO->salvar($usuario, $conn);
    }


    public function autenticar($email, $senha) {
        $conn = Conexao::criar();
        $usuarioDAO = new UsuarioDAO();
        $usuario = $usuarioDAO->buscarPorEmail($email, $conn);

        if (!$usuario) {
            return null; 
        }
        if (password_verify($senha, $usuario->getSenha())) {
            return $usuario;
        }

        return null;
    }
}
?>