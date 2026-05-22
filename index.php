<?php
require_once('model/medicamento.php');

$medicamento = new Medicamento();
$lista_medicamentos = $medicamento->listar();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Medicamentos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <h1>Lista de Medicamentos</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Fabricante</th>
                <th>Departamento</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lista_medicamentos as $medicamento): ?>
                <tr>
                    <td><?php echo htmlspecialchars($medicamento['id']); ?></td>
                    <td><?php echo htmlspecialchars($medicamento['nome']); ?></td>
                    <td><?php echo htmlspecialchars($medicamento['preco']); ?></td>
                    <td><?php echo htmlspecialchars($medicamento['fabricante_nome']); ?></td>
                    <td><?php echo htmlspecialchars($medicamento['departamento_nome']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>