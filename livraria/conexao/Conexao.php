<?php
  class Conexao{

        static public function criar(){
            try {
                $conn = new PDO("mysql:host=localhost;dbname=livraria",
                    "root","");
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
