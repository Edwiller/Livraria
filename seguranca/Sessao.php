<?php
declare(strict_types=1);

require_once __DIR__ . '/TokenSessao.php';

final class Sessao
{
    private const COOKIE = 'aurora_jwt';

    private static function opcoesCookie(): array
    {
        return [
            'path' => '/',
            'httponly' => true,
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
        ];
    }

    public static function abrir(): void
    {
        session_start([
            'use_strict_mode' => 1,
            'cookie_httponly' => true,
            'cookie_secure' => self::opcoesCookie()['secure'],
            'cookie_samesite' => 'Lax',
        ]);
    }

    public static function iniciar(): void
    {
        session_regenerate_id(true);
        $_SESSION['chave_jwt'] = random_bytes(32);
        self::renovar();
    }

    public static function renovar(): int
    {
        $expira = time() + TokenSessao::DURACAO;
        $token = TokenSessao::emitir((string) $_SESSION['id_usuario'], $_SESSION['chave_jwt'], $expira);
        setcookie(self::COOKIE, $token, self::opcoesCookie());
        return $expira;
    }

    private static function expiracao(): ?int
    {
        $token = $_COOKIE[self::COOKIE] ?? null;
        if (!is_string($token) || empty($_SESSION['id_usuario']) || empty($_SESSION['chave_jwt'])) {
            return null;
        }
        return TokenSessao::validar($token, (string) $_SESSION['id_usuario'], $_SESSION['chave_jwt'], time());
    }

    public static function exigir(bool $json = false): int
    {
        $expira = self::expiracao();
        if ($expira !== null) {
            return $expira;
        }
        $expirada = isset($_SESSION['id_usuario']);
        self::encerrar();
        if ($json) {
            http_response_code(401);
        } else {
            header('Location: ../telas/autentificar.html' . ($expirada ? '?erro=inatividade' : ''));
        }
        exit;
    }

    public static function protegerPagina(): void
    {
        self::abrir();
        self::exigir();
        self::renovar();
    }

    public static function encerrar(): void
    {
        $_SESSION = [];
        session_destroy();
        $opcoes = self::opcoesCookie() + ['expires' => 1];
        setcookie(self::COOKIE, '', $opcoes);
        setcookie(session_name(), '', $opcoes);
    }
}

