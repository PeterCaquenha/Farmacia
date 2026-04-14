<?php
session_start();
require_once '../config/database.php';
$page_title = 'Cadastrar Funcionário';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

if($_SESSION['usuario_cargo'] != 'admin') { header('Location: ../dashboard.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, usuario, senha, cargo, status) VALUES (?, ?, ?, ?, 'ativo')");
    $stmt->execute([$_POST['nome'], $_POST['usuario'], $_POST['senha'], $_POST['cargo']]);
    header('Location: listar.php');
    exit;
}
?>

<div class="form-container">
    <h2>👥 Cadastrar Funcionário</h2>
    <form method="POST">
        <div class="form-group"><label>Nome *</label><input type="text" name="nome" required></div>
        <div class="form-group"><label>Usuário *</label><input type="text" name="usuario" required></div>
        <div class="form-group"><label>Senha *</label><input type="password" name="senha" required></div>
        <div class="form-group"><label>Cargo *</label><select name="cargo"><option value="funcionario">Funcionário</option><option value="admin">Administrador</option></select></div>
        <button type="submit" class="btn btn-success">Cadastrar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>