<?php
declare(strict_types=1);

final class TokenSessao
{
    public const DURACAO = 300;
    private const CABECALHO = '{"alg":"HS256","typ":"JWT"}';

    private static function base64Url(string $valor): string
    {
        return rtrim(strtr(base64_encode($valor), '+/', '-_'), '=');
    }

    private static function assinar(string $conteudo, string $chave): string
    {
        return self::base64Url(hash_hmac('sha256', $conteudo, $chave, true));
    }

    public static function emitir(string $usuario, string $chave, int $expira): string
    {
        $dados = json_encode(['sub' => $usuario, 'exp' => $expira], JSON_THROW_ON_ERROR);
        $conteudo = self::base64Url(self::CABECALHO) . '.' . self::base64Url($dados);
        return $conteudo . '.' . self::assinar($conteudo, $chave);
    }

    public static function validar(string $token, string $usuario, string $chave, int $agora): ?int
    {
        $partes = explode('.', $token);
        if (count($partes) !== 3) {
            return null;
        }
        [$cabecalho, $dados, $assinatura] = $partes;
        if ($cabecalho !== self::base64Url(self::CABECALHO)
            || !hash_equals(self::assinar("$cabecalho.$dados", $chave), $assinatura)) {
            return null;
        }
        $json = base64_decode(strtr($dados, '-_', '+/'), true);
        $payload = $json === false ? null : json_decode($json, true);
        if (($payload['sub'] ?? null) !== $usuario
            || !is_int($payload['exp'] ?? null) || $payload['exp'] <= $agora) {
            return null;
        }
        return $payload['exp'];
    }
}

