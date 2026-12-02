<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';

use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\WebDriverBy;

$serverUrl = getenv('SELENIUM_URL') ?: 'http://localhost:4444';
$appUrl = rtrim(getenv('APP_URL') ?: 'http://localhost:8000', '/');
$capabilities = DesiredCapabilities::firefox();
$driver = RemoteWebDriver::create($serverUrl, $capabilities);

try {
    $driver->get($appUrl . '/telas/autentificar.html');
    $driver->findElement(WebDriverBy::name('nome'))->sendKeys('Leitor Aurora');
    $driver->findElement(WebDriverBy::name('senha'))->sendKeys('123456');
    $driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();

    sleep(1);
    $driver->get($appUrl . '/telas/editarLivro.php?id=1');
    sleep(1);
    $urlEdicao = $driver->getCurrentURL();

    $bloqueouEdicao = (strpos($urlEdicao, 'home.php') !== false && strpos($urlEdicao, 'editarLivro.php') === false);
    // A exclusão agora aceita somente POST; acesso direto por GET não remove dados.
    $driver->get($appUrl . '/controladores/rota.php?acao=excluirLivro&id=1');
    sleep(1);
    $bloqueouExclusao = (strpos($driver->getPageSource(), 'Acesso negado') !== false);
    if ($bloqueouEdicao && $bloqueouExclusao) {
        echo "\n[SUCESSO] Segurança confirmada: Usuário comum foi bloqueado na edição e na exclusão!\n";
    } else {
        throw new RuntimeException('Falha nas restrições do leitor. Edição: ' . $urlEdicao . ', exclusão bloqueada: ' . (int) $bloqueouExclusao);
    }

} finally {
    $driver->quit();
}
