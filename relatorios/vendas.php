<?php
session_start();
require_once '../config/database.php';
$page_title = 'Relatório de Vendas';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

if($_SESSION['usuario_cargo'] != 'admin') { header('Location: ../dashboard.php'); exit; }

$periodo = $_GET['periodo'] ?? 'hoje';
switch($periodo) {
    case 'hoje': $where = "DATE(data_venda) = CURDATE()"; $titulo = "Vendas de Hoje"; break;
    case 'mes': $where = "MONTH(data_venda) = MONTH(CURDATE())"; $titulo = "Vendas do Mês"; break;
    default: $where = "1=1"; $titulo = "Todas as Vendas";
}

$total_vendas = $pdo->query("SELECT COALESCE(SUM(total),0) as total FROM vendas WHERE $where")->fetch()['total'];
$total_vendas_count = $pdo->query("SELECT COUNT(*) as total FROM vendas WHERE $where")->fetch()['total'];
$mais_vendidos = $pdo->query("SELECT m.nome, SUM(iv.quantidade) as total_vendido, SUM(iv.subtotal) as total_faturado FROM itens_venda iv JOIN medicamentos m ON iv.medicamento_id = m.id JOIN vendas v ON iv.venda_id = v.id WHERE $where GROUP BY m.id ORDER BY total_vendido DESC LIMIT 10")->fetchAll();
?>

<div class="table-container">
    <h2>📊 <?php echo $titulo; ?></h2>
    <div class="mb-20"><form method="GET"><select name="periodo" onchange="this.form.submit()" class="btn" style="background:#ecf0f1;"><option value="hoje" <?php echo $periodo=='hoje'?'selected':''; ?>>Hoje</option><option value="mes" <?php echo $periodo=='mes'?'selected':''; ?>>Este Mês</option></select></form></div>
    <div class="dashboard-cards"><div class="card"><h3>Total Faturado</h3><div class="value">Kz <?php echo number_format($total_vendas,2); ?></div></div><div class="card"><h3>Total de Vendas</h3><div class="value"><?php echo $total_vendas_count; ?></div></div></div>
    <h3>🏆 Produtos Mais Vendidos</h3>
    <table><thead><tr><th>Medicamento</th><th>Quantidade</th><th>Total Faturado</th></tr></thead>
    <tbody><?php foreach($mais_vendidos as $p): ?><tr><td><?php echo $p['nome']; ?></td><td><?php echo $p['total_vendido']; ?> unidades</td><td>Kz <?php echo number_format($p['total_faturado'],2); ?></td></tr><?php endforeach; ?></tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>