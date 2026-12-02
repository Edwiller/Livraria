<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../seguranca/TokenSessao.php';

$inicio = 1000;
$chave = random_bytes(32);
$token = TokenSessao::emitir('42', $chave, $inicio + TokenSessao::DURACAO);
$renovado = TokenSessao::emitir('42', $chave, $inicio + 200 + TokenSessao::DURACAO);

$casos = [
    'antes de vencer' => TokenSessao::validar($token, '42', $chave, 1299) === 1300,
    'ao completar cinco minutos' => TokenSessao::validar($token, '42', $chave, 1300) === null,
    'prazo renovado' => TokenSessao::validar($renovado, '42', $chave, 1300) === 1500,
    'assinatura alterada' => TokenSessao::validar($token . 'x', '42', $chave, $inicio) === null,
    'outro usuario' => TokenSessao::validar($token, '43', $chave, $inicio) === null,
    'outra sessao' => TokenSessao::validar($token, '42', random_bytes(32), $inicio) === null,
    'token ausente' => TokenSessao::validar('', '42', $chave, $inicio) === null,
];
foreach ($casos as $nome => $passou) {
    if (!$passou) {
        throw new RuntimeException("Falha no teste: $nome");
    }
}
echo count($casos) . " testes de JWT passaram.\n";

