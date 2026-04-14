<?php
session_start();
require_once '../config/database.php';
$page_title = 'Relatório de Estoque';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

if($_SESSION['usuario_cargo'] != 'admin') { header('Location: ../dashboard.php'); exit; }

$medicamentos = $pdo->query("SELECT * FROM medicamentos ORDER BY nome")->fetchAll();
?>

<div class="table-container">
    <h2>📦 Relatório de Estoque</h2>
    <table><thead><tr><th>Medicamento</th><th>Estoque Atual</th><th>Estoque Mínimo</th><th>Status</th></tr></thead>
    <tbody><?php foreach($medicamentos as $med): ?><tr><td><?php echo $med['nome']; ?></td><td><?php echo $med['quantidade']; ?></td><td><?php echo $med['estoque_minimo']; ?></td><td><?php echo $med['quantidade'] <= $med['estoque_minimo'] ? '<span style="color:red;">⚠️ Estoque Baixo</span>' : '<span style="color:green;">✓ OK</span>'; ?></td></tr><?php endforeach; ?></tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>