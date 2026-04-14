<?php
session_start();
require_once '../config/database.php';
$page_title = 'Medicamentos';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

$medicamentos = $pdo->query("SELECT * FROM medicamentos ORDER BY nome")->fetchAll();
?>

<div class="table-container">
    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <a href="cadastrar.php" class="btn btn-success">➕ Novo Medicamento</a>
        <input type="text" id="searchInput" placeholder="🔍 Buscar medicamento..." style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; width: 250px;">
    </div>
    
    <table>
        <thead>
            <tr><th>Nome</th><th>Dosagem</th><th>Forma</th><th>Preço</th><th>Estoque</th><th>Validade</th><th>Ações</th></tr>
        </thead>
        <tbody>
            <?php foreach($medicamentos as $med): ?>
            <tr>
                <td><?php echo $med['nome']; ?></td>
                <td><?php echo $med['dosagem']; ?></td>
                <td><?php echo $med['forma']; ?></td>
                <td>Kz <?php echo number_format($med['preco'], 2); ?></td>
                <td class="<?php echo $med['quantidade'] <= $med['estoque_minimo'] ? 'estoque-baixo' : ''; ?>"><?php echo $med['quantidade']; ?></td>
                <td class="<?php echo strtotime($med['data_validade']) < strtotime('+30 days') ? 'validade-proxima' : ''; ?>"><?php echo date('d/m/Y', strtotime($med['data_validade'])); ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $med['id']; ?>" class="btn btn-primary">Editar</a>
                    <a href="excluir.php?id=<?php echo $med['id']; ?>" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Apagar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>