<?php
session_start();
require_once '../config/database.php';

$venda_id = $_GET['id'];
$venda = $pdo->prepare("SELECT v.*, u.nome as funcionario FROM vendas v JOIN usuarios u ON v.usuario_id = u.id WHERE v.id = ?");
$venda->execute([$venda_id]);
$venda = $venda->fetch();

$itens = $pdo->prepare("SELECT i.*, m.nome FROM itens_venda i JOIN medicamentos m ON i.medicamento_id = m.id WHERE i.venda_id = ?");
$itens->execute([$venda_id]);
$itens = $itens->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head><meta charset="UTF-8"><title>Recibo - Farmácia Caquenha</title><link rel="stylesheet" href="../css/style.css"></head>
<body>
<div class="recibo">
    <div class="recibo-header"><h2>🏥 Farmácia Caquenha</h2><p>NIF: 1234567890<br>Huambo - Angola</p></div>
    <div><p><strong>Data:</strong> <?php echo date('d/m/Y H:i', strtotime($venda['data_venda'])); ?></p><p><strong>Funcionário:</strong> <?php echo $venda['funcionario']; ?></p><p><strong>Recibo Nº:</strong> <?php echo str_pad($venda['id'],6,'0',STR_PAD_LEFT); ?></p></div>
    <table><thead><tr><th>Produto</th><th>Qtd</th><th>Preço Unit.</th><th>Subtotal</th></tr></thead>
    <tbody><?php foreach($itens as $item): ?><tr><td><?php echo $item['nome']; ?></td><td><?php echo $item['quantidade']; ?></td><td>Kz <?php echo number_format($item['preco_unitario'],2); ?></td><td>Kz <?php echo number_format($item['subtotal'],2); ?></td></tr><?php endforeach; ?></tbody>
    </table>
    <div class="total">Total: Kz <?php echo number_format($venda['total'], 2); ?></div>
    <div class="recibo-footer"><p>Obrigado pela preferência!<br>Volte sempre</p></div>
    <div class="recibo-buttons"><button onclick="window.print()" class="btn btn-primary">🖨️ Imprimir</button><button onclick="window.location.href='nova.php'" class="btn btn-success">➕ Nova Venda</button></div>
</div>
</body>
</html>