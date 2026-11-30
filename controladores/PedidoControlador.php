<?php

require_once __DIR__ . '/../servicos/LivroServico.php';
require_once __DIR__ . '/../servicos/PedidoServico.php';

class PedidoControlador
{
    private function exigirUsuario(): int
    {
        $idUsuario = (int) ($_SESSION['id_usuario'] ?? 0);
        if ($idUsuario <= 0) {
            header('Location: ../telas/autentificar.html');
            exit;
        }
        return $idUsuario;
    }

    public function adicionarAoCarrinho(): void
    {
        $this->exigirUsuario();
        $idLivro = filter_input(INPUT_POST, 'id_livro', FILTER_VALIDATE_INT);
        if (!$idLivro) {
            throw new InvalidArgumentException('Livro inválido.');
        }

        $livro = (new LivroServico())->buscarPorId($idLivro);
        if (!$livro || (int) $livro['quant_estoque'] <= 0) {
            header('Location: ../telas/home.php?erro=sem-estoque');
            exit;
        }

        $quantidadeAtual = (int) ($_SESSION['carrinho'][$idLivro] ?? 0);
        if ($quantidadeAtual >= (int) $livro['quant_estoque']) {
            header('Location: ../telas/home.php?erro=limite-estoque#carrinho');
            exit;
        }

        $_SESSION['carrinho'][$idLivro] = $quantidadeAtual + 1;
        header('Location: ../telas/home.php?carrinho=adicionado#carrinho');
        exit;
    }

    public function removerDoCarrinho(): void
    {
        $this->exigirUsuario();
        $idLivro = filter_input(INPUT_POST, 'id_livro', FILTER_VALIDATE_INT);
        if ($idLivro && isset($_SESSION['carrinho'][$idLivro])) {
            unset($_SESSION['carrinho'][$idLivro]);
        }
        header('Location: ../telas/home.php#carrinho');
        exit;
    }

    public function finalizar(): void
    {
        $idUsuario = $this->exigirUsuario();
        $idPedido = (new PedidoServico())->finalizar($idUsuario, $_SESSION['carrinho'] ?? []);
        $_SESSION['carrinho'] = [];
        header('Location: ../telas/meusPedidos.php?compra=sucesso&pedido=' . $idPedido);
        exit;
    }
}

