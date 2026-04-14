<?php
session_start();
require_once '../config/database.php';
$page_title = 'Editar Medicamento';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

$id = $_GET['id'];
$med = $pdo->prepare("SELECT * FROM medicamentos WHERE id = ?");
$med->execute([$id]);
$medicamento = $med->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE medicamentos SET nome=?, dosagem=?, forma=?, preco=?, quantidade=?, estoque_minimo=?, data_validade=?, fornecedor=? WHERE id=?");
    $stmt->execute([$_POST['nome'], $_POST['dosagem'], $_POST['forma'], $_POST['preco'], $_POST['quantidade'], $_POST['estoque_minimo'], $_POST['data_validade'], $_POST['fornecedor'], $id]);
    header('Location: listar.php');
    exit;
}
?>

<div class="form-container">
    <h2>✏️ Editar Medicamento</h2>
    <form method="POST">
        <div class="form-group"><label>Nome *</label><input type="text" name="nome" value="<?php echo $medicamento['nome']; ?>" required></div>
        <div class="form-group"><label>Dosagem</label><input type="text" name="dosagem" value="<?php echo $medicamento['dosagem']; ?>"></div>
        <div class="form-group"><label>Forma</label><select name="forma"><option <?php echo $medicamento['forma']=='comprimido'?'selected':''; ?>>comprimido</option><option <?php echo $medicamento['forma']=='xarope'?'selected':''; ?>>xarope</option><option <?php echo $medicamento['forma']=='injetável'?'selected':''; ?>>injetável</option><option <?php echo $medicamento['forma']=='cápsula'?'selected':''; ?>>cápsula</option></select></div>
        <div class="form-group"><label>Preço (Kz) *</label><input type="number" step="0.01" name="preco" value="<?php echo $medicamento['preco']; ?>" required></div>
        <div class="form-group"><label>Quantidade *</label><input type="number" name="quantidade" value="<?php echo $medicamento['quantidade']; ?>" required></div>
        <div class="form-group"><label>Estoque Mínimo *</label><input type="number" name="estoque_minimo" value="<?php echo $medicamento['estoque_minimo']; ?>" required></div>
        <div class="form-group"><label>Data de Validade *</label><input type="date" name="data_validade" value="<?php echo $medicamento['data_validade']; ?>" required></div>
        <div class="form-group"><label>Fornecedor</label><input type="text" name="fornecedor" value="<?php echo $medicamento['fornecedor']; ?>"></div>
        <button type="submit" class="btn btn-success">Atualizar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>