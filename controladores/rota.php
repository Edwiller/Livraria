<?php
require_once __DIR__ . '/../seguranca/Sessao.php';
Sessao::abrir();

require_once __DIR__ . '/livroControlador.php';
require_once __DIR__ . '/UsuarioControlador.php';
require_once __DIR__ . '/CategoriaControlador.php';
require_once __DIR__ . '/PedidoControlador.php';


try {
    $acao = $_GET['acao'] ?? '';
    if (!is_string($acao)) {
        throw new InvalidArgumentException("Parâmetro 'acao' inválido.");
    }

    if (in_array($acao, ['sessao', 'atividade'], true)) {
        $expira = Sessao::exigir(true);
        if ($acao === 'atividade') {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_AURORA_SESSAO'] ?? '') !== '1') {
                http_response_code(403);
                exit;
            }
            $expira = Sessao::renovar();
        }
        header('Cache-Control: no-store');
        header('Content-Type: application/json');
        echo json_encode(['segundosRestantes' => max(0, $expira - time())]);
        exit;
    }

    if (!in_array($acao, ['', 'login', 'salvarUsuario', 'logout'], true)) {
        Sessao::exigir();
        Sessao::renovar();
    }

    switch ($acao) {
        case 'login':
            $ctrl = new UsuarioControlador();
            $ctrl->login();
            break;

        case 'salvarUsuario':
            $ctrl = new UsuarioControlador();
            $ctrl->salvar();
            break;

        case 'salvarLivro':
            $ctrl = new LivroControlador();
            $ctrl->salvar();
            break;

        case 'editarLivro':
            $ctrl = new LivroControlador();
            $ctrl->editar();
            break;

        case 'excluirLivro':
            $ctrl = new LivroControlador();
            $ctrl->excluir();
            break;

        case 'salvarUsuarioAdmin':
            (new UsuarioControlador())->salvarPorAdmin();
            break;

        case 'alterarCargoUsuario':
            (new UsuarioControlador())->alterarCargo();
            break;

        case 'salvarCategoria':
            (new CategoriaControlador())->salvar();
            break;

        case 'editarCategoria':
            (new CategoriaControlador())->editar();
            break;

        case 'excluirCategoria':
            (new CategoriaControlador())->excluir();
            break;

        case 'adicionarCarrinho':
            (new PedidoControlador())->adicionarAoCarrinho();
            break;

        case 'removerCarrinho':
            (new PedidoControlador())->removerDoCarrinho();
            break;

        case 'finalizarCompra':
            (new PedidoControlador())->finalizar();
            break;

        case 'logout':
            Sessao::encerrar();
            header("Location: ../telas/autentificar.html");
            break;

        case '':
            header("Location: ../index.html");
            break;

        default:
            throw new InvalidArgumentException("Ação desconhecida: '" . $acao . "'.");
    }
} catch (InvalidArgumentException $e) {
    error_log($e);
    if (($acao ?? '') === 'salvarUsuario') {
        header('Location: ../telas/autentificar.html?erro=cadastro#cadastro');
        exit;
    }
    if (in_array(($acao ?? ''), ['salvarUsuarioAdmin', 'alterarCargoUsuario'], true)) {
        header('Location: ../telas/usuarios.php?erro=usuario');
        exit;
    }
    if (($acao ?? '') === 'finalizarCompra') {
        header('Location: ../telas/home.php?erro=compra#carrinho');
        exit;
    }
    http_response_code(400);
    echo "Requisição inválida: " . htmlspecialchars($e->getMessage());
} catch (Throwable $e) {
    error_log($e);
    if (($acao ?? '') === 'finalizarCompra') {
        header('Location: ../telas/home.php?erro=compra#carrinho');
        exit;
    }
    if (in_array(($acao ?? ''), ['salvarUsuarioAdmin', 'alterarCargoUsuario'], true)) {
        header('Location: ../telas/usuarios.php?erro=usuario');
        exit;
    }
    if (http_response_code() < 400) {
        http_response_code(500);
    }
    echo "Erro: " . htmlspecialchars($e->getMessage());
}
?>
