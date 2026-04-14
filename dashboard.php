<?php
session_start();
require_once 'config/database.php';
$page_title = 'Dashboard';
$base_url = '';
include 'includes/header.php';
include 'includes/sidebar.php';

$total_medicamentos = $pdo->query("SELECT COUNT(*) as total FROM medicamentos")->fetch()['total'];
$total_vendas_hoje = $pdo->query("SELECT COALESCE(SUM(total), 0) as total FROM vendas WHERE DATE(data_venda) = CURDATE()")->fetch()['total'];
$total_vendas_mes = $pdo->query("SELECT COALESCE(SUM(total), 0) as total FROM vendas WHERE MONTH(data_venda) = MONTH(CURDATE())")->fetch()['total'];
$alertas_estoque = $pdo->query("SELECT * FROM medicamentos WHERE quantidade <= estoque_minimo LIMIT 5")->fetchAll();
$alertas_validade = $pdo->query("SELECT * FROM medicamentos WHERE data_validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) LIMIT 5")->fetchAll();
$ultimas_vendas = $pdo->query("SELECT v.*, u.nome as funcionario FROM vendas v JOIN usuarios u ON v.usuario_id = u.id ORDER BY v.data_venda DESC LIMIT 5")->fetchAll();
?>

<div class="dashboard-cards">
    <div class="card">
        <h3>💊 Total Medicamentos</h3>
        <div class="value"><?php echo $total_medicamentos; ?></div>
    </div>
    <div class="card">
        <h3>💰 Vendas Hoje</h3>
        <div class="value">Kz <?php echo number_format($total_vendas_hoje, 2); ?></div>
    </div>
    <div class="card">
        <h3>📊 Vendas do Mês</h3>
        <div class="value">Kz <?php echo number_format($total_vendas_mes, 2); ?></div>
    </div>
</div>

<?php if(count($alertas_estoque) > 0 || count($alertas_validade) > 0): ?>
<div class="alertas">
    <h3>⚠️ Alertas do Sistema</h3>
    <?php foreach($alertas_estoque as $alerta): ?>
        <div class="alerta-item alerta-estoque">
            <strong><?php echo $alerta['nome']; ?></strong> - Estoque: <?php echo $alerta['quantidade']; ?> (Mínimo: <?php echo $alerta['estoque_minimo']; ?>)
        </div>
    <?php endforeach; ?>
    <?php foreach($alertas_validade as $alerta): ?>
        <div class="alerta-item alerta-validade">
            <strong><?php echo $alerta['nome']; ?></strong> - Vence em: <?php echo date('d/m/Y', strtotime($alerta['data_validade'])); ?>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>



<?php include 'includes/footer.php'; ?>