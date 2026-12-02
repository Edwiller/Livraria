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
    $driver->findElement(WebDriverBy::name('nome'))->sendKeys('Admin');
    $driver->findElement(WebDriverBy::name('senha'))->sendKeys('123456');
    $driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();

    sleep(2);

    $urlAtual = $driver->getCurrentURL();
    if (strpos($urlAtual, 'home.php') !== false) {
        echo "\n[SUCESSO] Firefox abriu, realizou login e chegou na home.php!\n";
    } else {
        throw new RuntimeException('Login administrativo falhou: ' . $urlAtual);
    }

} finally {
    $driver->quit();
}
