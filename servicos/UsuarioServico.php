<?php

require_once __DIR__ . '/../DAOs/UsuarioDAO.php';
require_once __DIR__ . '/../conexao/Conexao.php';
require_once __DIR__ . '/../modelos/Usuario.php';

class UsuarioServico
{
    public function salvar($usuarioDTO)
    {
        $nome = trim((string) $usuarioDTO->nome);
        if (mb_strlen($nome) < 2 || mb_strlen($nome) > 120) {
            throw new InvalidArgumentException('O nome deve ter entre 2 e 120 caracteres.');
        }
        if (!filter_var($usuarioDTO->email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Informe um e-mail válido.');
        }
        if (mb_strlen((string) $usuarioDTO->senha) < 6) {
            throw new InvalidArgumentException('A senha deve ter pelo menos 6 caracteres.');
        }

        $usuario = new Usuario();
        $usuario->setNome($nome);
        $usuario->setEmail(mb_strtolower(trim($usuarioDTO->email)));
        $usuario->setSenha(password_hash($usuarioDTO->senha, PASSWORD_DEFAULT));
        $usuario->setStatus('comum');

        (new UsuarioDAO())->salvar($usuario, Conexao::criar());
    }

    public function autenticar($email, $senha)
    {
        $email = mb_strtolower(trim((string) $email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || (string) $senha === '') {
            return null;
        }

        $usuario = (new UsuarioDAO())->buscarPorEmail($email, Conexao::criar());
        if ($usuario && password_verify($senha, $usuario->getSenha())) {
            return $usuario;
        }

        return null;
    }
}
