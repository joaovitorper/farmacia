<?php

class Banco {

    private $host = "localhost";
    private $db = "farmacia";
    private $user = "root";
    private $pass = "";
    private $conn = null;

    public function conectar() {

        if ($this->conn === null) {
            try {
                $this->conn = new PDO(
                    "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4",
                    $this->user,
                    $this->pass
                );

                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            } catch (PDOException $e) {
                die("Erro de conexão: " . $e->getMessage());
            }
        }

        return $this->conn;
    }
}