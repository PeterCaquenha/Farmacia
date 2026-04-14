<?php
session_start();
require_once '../config/database.php';
$page_title = 'Cadastrar Medicamento';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO medicamentos (nome, dosagem, forma, preco, quantidade, estoque_minimo, data_validade, fornecedor) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['nome'], $_POST['dosagem'], $_POST['forma'], $_POST['preco'], $_POST['quantidade'], $_POST['estoque_minimo'], $_POST['data_validade'], $_POST['fornecedor']]);
    header('Location: listar.php');
    exit;
}
?>

<div class="form-container">
    <h2>📝 Cadastrar Medicamento</h2>
    <form method="POST">
        <div class="form-group"><label>Nome *</label><input type="text" name="nome" required></div>
        <div class="form-group"><label>Dosagem</label><input type="text" name="dosagem" placeholder="Ex: 500mg"></div>
        <div class="form-group"><label>Forma</label><select name="forma"><option>comprimido</option><option>xarope</option><option>injetável</option><option>cápsula</option></select></div>
        <div class="form-group"><label>Preço (Kz) *</label><input type="number" step="0.01" name="preco" required></div>
        <div class="form-group"><label>Quantidade *</label><input type="number" name="quantidade" required></div>
        <div class="form-group"><label>Estoque Mínimo *</label><input type="number" name="estoque_minimo" value="10" required></div>
        <div class="form-group"><label>Data de Validade *</label><input type="date" name="data_validade" required></div>
        <div class="form-group"><label>Fornecedor</label><input type="text" name="fornecedor"></div>
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>