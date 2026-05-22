<?php
require_once('Banco.php');

class Fabricante {

    public $id;
    public $nome;

  
    public function cadastrar() {
        $sql = "INSERT INTO fabricante (nome) VALUES (?)";

        $banco = new Banco();
        $pdo = $banco->conectar();

        $comando = $pdo->prepare($sql);
        $comando->execute([$this->nome]);

        return $comando->rowCount();
    }

    public function listar() {
        $sql = "SELECT * FROM fabricante ORDER BY nome";

        $banco = new Banco();
        $pdo = $banco->conectar();

        $comando = $pdo->prepare($sql);
        $comando->execute();

        return $comando->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
 





