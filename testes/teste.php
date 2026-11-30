<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\WebDriverBy;

$serverUrl = 'http://localhost:4444';
$appUrl = rtrim(getenv('APP_URL') ?: 'http://localhost:8000', '/');

$caminhoFirefox = 'C:\\Program Files\\Mozilla Firefox\\firefox.exe';
$capabilities = DesiredCapabilities::firefox();
$capabilities->setCapability('moz:firefoxOptions', [
    'binary' => $caminhoFirefox
]);
$driver = RemoteWebDriver::create($serverUrl, $capabilities);

try {
    $driver->get($appUrl . '/telas/autentificar.html');
    $driver->findElement(WebDriverBy::name('nome'))->sendKeys('Administrador Aurora');
    $driver->findElement(WebDriverBy::name('senha'))->sendKeys('123456');
    $driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();

    sleep(2);

    $urlAtual = $driver->getCurrentURL();
    if (strpos($urlAtual, 'home.php') !== false) {
        echo "\n[SUCESSO] Firefox abriu, realizou login e chegou na home.php!\n";
    } else {
        echo "\n[FALHA] Não foi para home.php. URL atual: " . $urlAtual . "\n";
    }

} catch (Exception $e) {
    echo "\n[ERRO]: " . $e->getMessage() . "\n";
} finally {
sleep(3);
$driver->quit();
}
