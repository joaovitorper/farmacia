<?php
require_once('model/medicamento.php');
require_once('model/Fabricante.php');
require_once('model/Banco.php');

/* =========================
   BUSCAR DADOS
========================= */
$fabricanteModel = new Fabricante();
$fabricantes = $fabricanteModel->listar();

$banco = new Banco();
$con = $banco->conectar();

$departamentos = $con->query("SELECT * FROM departamento")
->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   SALVAR MEDICAMENTO
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // validação básica
    if (empty($_POST['nome']) || $_POST['preco'] <= 0) {
        $erro = "Preencha os campos corretamente.";
    } else {

        $med = new Medicamento();
        $med->nome = trim($_POST['nome']);
        $med->preco = (float) $_POST['preco'];
        $med->id_fabricante = (int) $_POST['id_fabricante'];
        $med->limite_vendas = $_POST['limite_vendas'] ?: null;
        $med->departamento_id = (int) $_POST['departamento_id'];

        if ($med->salvar()) {
            header("Location: index.php?sucesso=1");
            exit;
        } else {
            $erro = "Erro ao salvar medicamento.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Medicamento</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- TÍTULO -->
    <h2 class="mb-4 text-center">Cadastro de Medicamento</h2>

    <!-- ERRO -->
    <?php if (!empty($erro)): ?>
        <div class="alert alert-danger text-center">
            <?= $erro ?>
        </div>
    <?php endif; ?>

    <!-- FORMULÁRIO -->
    <div class="card shadow p-4">

        <form method="POST">

            <!-- NOME -->
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" required>
            </div>

            <!-- PREÇO -->
            <div class="mb-3">
                <label class="form-label">Preço</label>
                <input type="number" step="0.01" name="preco" class="form-control" required>
            </div>

            <!-- LIMITE -->
            <div class="mb-3">
                <label class="form-label">Limite de Vendas</label>
                <input type="number" name="limite_vendas" class="form-control">
            </div>

            <!-- FABRICANTE -->
            <div class="mb-3">
                <label class="form-label">Fabricante</label>
                <select name="id_fabricante" class="form-select" required>
                    <option value="">Selecione</option>
                    <?php foreach ($fabricantes as $f): ?>
                        <option value="<?= $f['id'] ?>">
                            <?= htmlspecialchars($f['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- DEPARTAMENTO -->
            <div class="mb-3">
                <label class="form-label">Departamento</label>
                <select name="departamento_id" class="form-select" required>
                    <option value="">Selecione</option>
                    <?php foreach ($departamentos as $d): ?>
                        <option value="<?= $d['id'] ?>">
                            <?= htmlspecialchars($d['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- BOTÕES -->
            <div class="d-flex justify-content-between mt-4">

                <a href="index.php" class="btn btn-secondary">
                    Voltar
                </a>

                <button type="submit" class="btn btn-success">
                    Salvar
                </button>

            </div>

        </form>

    </div>
</div>

</body>
</html>