<?php
session_start();
require_once '../config/database.php';
$page_title = 'Medicamentos Próximos da Validade';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

if($_SESSION['usuario_cargo'] != 'admin') { header('Location: ../dashboard.php'); exit; }

$medicamentos = $pdo->query("SELECT * FROM medicamentos WHERE data_validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 60 DAY) ORDER BY data_validade ASC")->fetchAll();
?>

<div class="table-container">
    <h2>⚠️ Medicamentos Próximos da Validade</h2>
    <table><thead><tr><th>Medicamento</th><th>Data de Validade</th><th>Dias Restantes</th><th>Estoque</th></tr></thead>
    <tbody><?php foreach($medicamentos as $med): $dias = (strtotime($med['data_validade']) - time()) / 86400; ?><tr><td><?php echo $med['nome']; ?></td><td><?php echo date('d/m/Y', strtotime($med['data_validade'])); ?></td><td style="color:<?php echo $dias<=30?'red':'orange'; ?>"><?php echo ceil($dias); ?> dias</td><td><?php echo $med['quantidade']; ?></td></tr><?php endforeach; ?></tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>