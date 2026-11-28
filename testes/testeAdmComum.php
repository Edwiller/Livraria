<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\WebDriverBy;

$serverUrl = 'http://localhost:4444';
$appUrl = rtrim(getenv('APP_URL') ?: 'http://localhost:8000', '/');
$caminhoFirefox = 'C:\\Program Files\\Mozilla Firefox\\firefox.exe';

$capabilities = DesiredCapabilities::firefox();
$capabilities->setCapability('moz:firefoxOptions', ['binary' => $caminhoFirefox]);

$driver = RemoteWebDriver::create($serverUrl, $capabilities);

try {
    $driver->get($appUrl . '/telas/autentificar.html');
    $driver->findElement(WebDriverBy::name('email'))->sendKeys('comum@email.com');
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
        echo "\n[FALHA] Falha na restrição de segurança:\n";
        echo " - Bloqueou tela de edição? " . ($bloqueouEdicao ? 'Sim' : 'Não') . "\n";
        echo " - Bloqueou rota de exclusão? " . ($bloqueouExclusao ? 'Sim' : 'Não') . "\n";
    }

} catch (Exception $e) {
    echo "\n[ERRO]: " . $e->getMessage() . "\n";
} finally {
    $driver->quit();
}
