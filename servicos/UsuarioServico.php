<?php

require_once __DIR__ . '/../DAOs/UsuarioDAO.php';
require_once __DIR__ . '/../conexao/Conexao.php';
require_once __DIR__ . '/../modelos/Usuario.php';

class UsuarioServico
{
    public function salvar($usuarioDTO)
    {
        $this->salvarComStatus($usuarioDTO, 'comum');
    }

    public function salvarPorAdmin($usuarioDTO)
    {
        $status = $this->normalizarStatus($usuarioDTO->status);
        $this->salvarComStatus($usuarioDTO, $status);
    }

    private function salvarComStatus($usuarioDTO, string $status)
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
        $usuario->setStatus($status);

        $conn = Conexao::criar();
        $dao = new UsuarioDAO();
        if ($dao->buscarPorNome($nome, $conn)) {
            throw new InvalidArgumentException('Este nome já está em uso. Escolha outro nome.');
        }
        if ($dao->buscarPorEmail($usuario->getEmail(), $conn)) {
            throw new InvalidArgumentException('Este e-mail já está cadastrado.');
        }
        $dao->salvar($usuario, $conn);
    }

    public function listar(): array
    {
        return (new UsuarioDAO())->listar(Conexao::criar());
    }

    public function alterarCargo(int $idUsuario, string $status, int $idAdministradorLogado): void
    {
        if ($idUsuario <= 0) {
            throw new InvalidArgumentException('Usuário inválido.');
        }

        $status = $this->normalizarStatus($status);
        if ($idUsuario === $idAdministradorLogado && $status !== 'adm') {
            throw new InvalidArgumentException('Você não pode remover o próprio acesso administrativo.');
        }

        $conn = Conexao::criar();
        $dao = new UsuarioDAO();
        if (!$dao->buscarPorId($idUsuario, $conn)) {
            throw new InvalidArgumentException('Usuário não encontrado.');
        }
        $dao->alterarStatus($idUsuario, $status, $conn);
    }

    private function normalizarStatus($status): string
    {
        $status = mb_strtolower(trim((string) $status));
        if ($status === 'admin') {
            $status = 'adm';
        }
        if (!in_array($status, ['adm', 'comum'], true)) {
            throw new InvalidArgumentException('Cargo de usuário inválido.');
        }
        return $status;
    }

    public function autenticar($nome, $senha)
    {
        $nome = trim((string) $nome);
        if ($nome === '' || (string) $senha === '') {
            return null;
        }

        $usuario = (new UsuarioDAO())->buscarPorNome($nome, Conexao::criar());
        if ($usuario && password_verify($senha, $usuario->getSenha())) {
            return $usuario;
        }

        return null;
    }
}
