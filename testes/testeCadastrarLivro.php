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
    $driver->findElement(WebDriverBy::name('nome'))->sendKeys('Administrador Aurora');
    $driver->findElement(WebDriverBy::name('senha'))->sendKeys('123456');
    $driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();

    sleep(1);
    $driver->get($appUrl . '/telas/cadastrarLivro.php');

    $tituloUnico = 'Livro Teste Automação ' . time();
    $driver->findElement(WebDriverBy::name('titulo'))->sendKeys($tituloUnico);
    $driver->findElement(WebDriverBy::name('autor'))->sendKeys('Autor Automatizado');
    $driver->findElement(WebDriverBy::name('preco'))->sendKeys('49.90');
    $driver->findElement(WebDriverBy::name('quant_estoque'))->sendKeys('10');
    $driver->findElement(WebDriverBy::name('id_categoria'))->findElements(WebDriverBy::tagName('option'))[1]->click();

    $driver->findElement(WebDriverBy::cssSelector('button[type="submit"]'))->click();

    sleep(2);

    $urlAtual = $driver->getCurrentURL();
    $conteudoPagina = $driver->getPageSource();

    if (strpos($urlAtual, 'home.php') !== false && strpos($conteudoPagina, $tituloUnico) !== false) {
        echo "\n[SUCESSO] Livro cadastrado com sucesso e listado na home!\n";
    } else {
        echo "\n[FALHA] Não foi possível confirmar o cadastro do livro na home.\n";
    }

} catch (Exception $e) {
    echo "\n[ERRO]: " . $e->getMessage() . "\n";
} finally {
    $driver->quit();
}
