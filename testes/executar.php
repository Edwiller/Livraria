<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$diretorio = __DIR__ . '/resultados';
if (!is_dir($diretorio) && !mkdir($diretorio, 0775, true) && !is_dir($diretorio)) {
    throw new RuntimeException('Falha ao criar o diretório de resultados.');
}

$falhou = false;
foreach (['criarAdmin', 'criarComum', 'testeTokenSessao', 'teste', 'testeAdmComum', 'testeCadastrarLivro'] as $etapa) {
    $script = escapeshellarg(__DIR__ . "/$etapa.php");
    $arquivo = "$diretorio/$etapa.log";
    echo "Executando $etapa...\n";
    $saida = [];
    exec(escapeshellarg(PHP_BINARY) . " $script 2>&1", $saida, $codigo);
    $resultado = implode(PHP_EOL, $saida) . PHP_EOL . "Código de saída: $codigo" . PHP_EOL;
    if (file_put_contents($arquivo, $resultado, LOCK_EX) === false) {
        throw new RuntimeException("Falha ao gravar $arquivo");
    }
    echo $resultado;
    if ($codigo !== 0) {
        $falhou = true;
    }
}
exit($falhou ? 1 : 0);
