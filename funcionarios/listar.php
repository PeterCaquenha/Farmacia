<?php
session_start();
require_once '../config/database.php';
$page_title = 'Funcionários';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

if($_SESSION['usuario_cargo'] != 'admin') { header('Location: ../dashboard.php'); exit; }

$funcionarios = $pdo->query("SELECT * FROM usuarios ORDER BY nome")->fetchAll();
?>

<div class="table-container">
    <div style="margin-bottom: 20px;"><a href="cadastrar.php" class="btn btn-success">➕ Novo Funcionário</a></div>
    <table><thead><tr><th>Nome</th><th>Usuário</th><th>Cargo</th><th>Status</th><th>Data Cadastro</th><th>Ações</th></tr></thead>
    <tbody><?php foreach($funcionarios as $func): ?><tr><td><?php echo $func['nome']; ?></td><td><?php echo $func['usuario']; ?></td><td><?php echo $func['cargo']=='admin'?'Administrador':'Funcionário'; ?></td><td><?php echo $func['status']; ?></td><td><?php echo date('d/m/Y', strtotime($func['data_cadastro'])); ?></td><td><a href="editar.php?id=<?php echo $func['id']; ?>" class="btn btn-primary">Editar</a><?php if($func['id']!=$_SESSION['usuario_id']): ?>
        <a href="excluir.php?id=<?php echo $func['id']; ?>" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Apagar</a><?php endif; ?></td></tr><?php endforeach; ?></tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>