<?php
  class Conexao{

        static public function criar(){
            try {
                $host = getenv('DB_HOST') ?: 'localhost';
                $banco = getenv('DB_NAME') ?: 'livraria';
                $usuario = getenv('DB_USER') ?: 'root';
                $senha = getenv('DB_PASSWORD') ?: '';
                $conn = new PDO(
                    "mysql:host={$host};dbname={$banco};charset=utf8mb4",
                    $usuario,
                    $senha
                );
                $conn->setAttribute(PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                throw new RuntimeException(
                    "Falha ao conectar ao banco 'livraria' (verifique se o MySQL está ativo, o nome do banco e as credenciais): "
                    . $e->getMessage(), 0, $e);
            }

            return $conn;
        }
    }


?>
