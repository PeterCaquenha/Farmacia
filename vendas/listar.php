<?php
session_start();
require_once '../config/database.php';
$page_title = 'Histórico de Vendas';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

$vendas = $pdo->query("SELECT v.*, u.nome as funcionario FROM vendas v JOIN usuarios u ON v.usuario_id = u.id ORDER BY v.data_venda DESC")->fetchAll();
?>

<div class="table-container">
    <h2>📋 Histórico de Vendas</h2>
    <table><thead><tr><th>Nº Venda</th><th>Data/Hora</th><th>Funcionário</th><th>Total</th><th>Recibo</th></tr></thead>
    <tbody><?php foreach($vendas as $venda): ?><tr><td>#<?php echo str_pad($venda['id'],6,'0',STR_PAD_LEFT); ?></td><td><?php echo date('d/m/Y H:i:s', strtotime($venda['data_venda'])); ?></td><td><?php echo $venda['funcionario']; ?></td><td>Kz <?php echo number_format($venda['total'],2); ?></td><td><a href="recibo.php?id=<?php echo $venda['id']; ?>" class="btn btn-primary" target="_blank">Ver Recibo</a></td></tr><?php endforeach; ?></tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>