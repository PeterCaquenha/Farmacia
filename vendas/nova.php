<?php
session_start();
require_once '../config/database.php';
$page_title = 'Nova Venda';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['adicionar'])) {
    $stmt = $pdo->prepare("SELECT * FROM medicamentos WHERE id = ?");
    $stmt->execute([$_POST['medicamento_id']]);
    $med = $stmt->fetch();
    
    if ($med && $med['quantidade'] >= $_POST['quantidade']) {
        $_SESSION['carrinho'][] = [
            'id' => $med['id'], 'nome' => $med['nome'], 'preco' => $med['preco'],
            'quantidade' => $_POST['quantidade'], 'subtotal' => $med['preco'] * $_POST['quantidade']
        ];
        echo "<script>alert('Produto adicionado!');</script>";
    } else {
        echo "<script>alert('Estoque insuficiente!');</script>";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['finalizar'])) {
    if (empty($_SESSION['carrinho'])) {
        echo "<script>alert('Carrinho vazio!');</script>";
    } else {
        $total = array_sum(array_column($_SESSION['carrinho'], 'subtotal'));
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO vendas (usuario_id, total) VALUES (?, ?)");
        $stmt->execute([$_SESSION['usuario_id'], $total]);
        $venda_id = $pdo->lastInsertId();
        
        foreach ($_SESSION['carrinho'] as $item) {
            $stmt = $pdo->prepare("INSERT INTO itens_venda (venda_id, medicamento_id, quantidade, preco_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$venda_id, $item['id'], $item['quantidade'], $item['preco'], $item['subtotal']]);
            $stmt = $pdo->prepare("UPDATE medicamentos SET quantidade = quantidade - ? WHERE id = ?");
            $stmt->execute([$item['quantidade'], $item['id']]);
        }
        $pdo->commit();
        $_SESSION['carrinho'] = [];
        header("Location: recibo.php?id=$venda_id");
        exit;
    }
}

if (isset($_GET['remover'])) {
    unset($_SESSION['carrinho'][$_GET['remover']]);
    $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
    echo "<script>window.location='nova.php';</script>";
}

$medicamentos = $pdo->query("SELECT * FROM medicamentos WHERE quantidade > 0 ORDER BY nome")->fetchAll();
$carrinho = $_SESSION['carrinho'];
?>

<div class="form-container">
    <h2>💰 Nova Venda</h2>
    
    <form method="POST" style="margin-bottom: 30px; background: #f8f9fa; padding: 20px; border-radius: 10px;">
        <div class="form-group"><label>Medicamento</label><select name="medicamento_id" required><option value="">Selecione...</option><?php foreach($medicamentos as $med): ?><option value="<?php echo $med['id']; ?>"><?php echo $med['nome']; ?> - Kz <?php echo number_format($med['preco'], 2); ?> (Estoque: <?php echo $med['quantidade']; ?>)</option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Quantidade</label><input type="number" name="quantidade" min="1" value="1" required></div>
        <button type="submit" name="adicionar" class="btn btn-primary">➕ Adicionar</button>
    </form>
    
    <?php if(!empty($carrinho)): ?>
        <h3>🛒 Carrinho</h3>
        <table><thead><tr><th>Produto</th><th>Qtd</th><th>Preço</th><th>Subtotal</th><th>Ação</th></tr></thead>
        <tbody><?php $total=0; foreach($carrinho as $i=>$item): ?><tr><td><?php echo $item['nome']; ?></td><td><?php echo $item['quantidade']; ?></td><td>Kz <?php echo number_format($item['preco'],2); ?></td><td>Kz <?php echo number_format($item['subtotal'],2); ?></td><td><a href="?remover=<?php echo $i; ?>" class="btn btn-danger">Remover</a></td></tr><?php $total+=$item['subtotal']; endforeach; ?></tbody>
        </table>
        <div class="total">Total: Kz <?php echo number_format($total, 2); ?></div>
        <form method="POST" class="mt-20"><button type="submit" name="finalizar" class="btn btn-success" onclick="return confirm('Finalizar venda?')">✅ Finalizar Venda</button></form>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>