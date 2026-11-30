<?php

require_once __DIR__ . '/../conexao/Conexao.php';
require_once __DIR__ . '/../DAOs/PedidoDAO.php';

class PedidoServico
{
    public function garantirEstrutura(): void
    {
        $conn = Conexao::criar();
        (new PedidoDAO())->garantirEstrutura($conn);
    }

    public function finalizar(int $idUsuario, array $carrinho): int
    {
        if ($idUsuario <= 0) {
            throw new RuntimeException('Faça login para concluir a compra.');
        }
        if (!$carrinho) {
            throw new InvalidArgumentException('Seu carrinho está vazio.');
        }

        $conn = Conexao::criar();
        $dao = new PedidoDAO();
        $dao->garantirEstrutura($conn);
        $conn->beginTransaction();

        try {
            $itens = [];
            $valorTotal = 0.0;

            foreach ($carrinho as $idLivro => $quantidade) {
                $idLivro = (int) $idLivro;
                $quantidade = (int) $quantidade;
                if ($idLivro <= 0 || $quantidade <= 0) {
                    throw new InvalidArgumentException('Há um item inválido no carrinho.');
                }

                $livro = $dao->buscarLivroParaCompra($idLivro, $conn);
                if (!$livro) {
                    throw new RuntimeException('Um dos livros do carrinho não está mais disponível.');
                }
                if ((int) $livro['quant_estoque'] < $quantidade) {
                    throw new RuntimeException('Estoque insuficiente para “' . $livro['titulo'] . '”.');
                }

                $itens[] = ['livro' => $livro, 'quantidade' => $quantidade];
                $valorTotal += (float) $livro['preco'] * $quantidade;
            }

            $idPedido = $dao->criarPedido($idUsuario, $valorTotal, $conn);
            foreach ($itens as $item) {
                $dao->adicionarItem($idPedido, $item['livro'], $item['quantidade'], $conn);
                $dao->reduzirEstoque((int) $item['livro']['id'], $item['quantidade'], $conn);
            }

            $conn->commit();
            return $idPedido;
        } catch (Throwable $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            throw $e;
        }
    }

    public function listarDoUsuario(int $idUsuario): array
    {
        $conn = Conexao::criar();
        $dao = new PedidoDAO();
        $dao->garantirEstrutura($conn);
        return $dao->listarPorUsuario($idUsuario, $conn);
    }
}

