<?php

require_once('Banco.php');

class Medicamento
{
    public $id;
    public $nome;
    public $preco;
    public $id_fabricante;
    public $limite_vendas;
    public $departamento_id;

    // inserir medicamento
    public function Salvar()
    {
        try {
            $banco = new Banco();
            $conexao = $banco->conectar();

            $sql = "INSERT INTO medicamentos 
                    (nome, preco, id_fabricante, limite_vendas, departamento_id) 
                    VALUES (?, ?, ?, ?, ?)";

            $comando = $conexao->prepare($sql);

            $comando->execute([
                $this->nome,
                $this->preco,
                $this->id_fabricante,
                $this->limite_vendas,
                $this->departamento_id
            ]);

            return $comando->rowCount();

        } catch (Exception $e) {
            echo "Erro: " . $e->getMessage();
            return false;
        }
    }

    // LISTAR MEDICAMENTOS
    public function listar()
    {
        try {
            $banco = new Banco();
            $conexao = $banco->conectar();

            $sql = "SELECT m.*, f.nome AS fabricante_nome, d.nome AS departamento_nome
                    FROM medicamentos m
                    JOIN fabricante f ON m.id_fabricante = f.id
                    JOIN departamento d ON m.departamento_id = d.id
                    ORDER BY m.nome";

            $comando = $conexao->prepare($sql);
            $comando->execute();

            return $comando->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            echo "Erro: " . $e->getMessage();
            return [];
        }
    }
}
