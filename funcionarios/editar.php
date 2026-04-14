<?php
session_start();
require_once '../config/database.php';
$page_title = 'Editar Funcionário';
$base_url = '../';
include '../includes/header.php';
include '../includes/sidebar.php';

if($_SESSION['usuario_cargo'] != 'admin') { header('Location: ../dashboard.php'); exit; }

$id = $_GET['id'];
$func = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$func->execute([$id]);
$funcionario = $func->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(!empty($_POST['senha'])) {
        $stmt = $pdo->prepare("UPDATE usuarios SET nome=?, usuario=?, senha=?, cargo=?, status=? WHERE id=?");
        $stmt->execute([$_POST['nome'], $_POST['usuario'], $_POST['senha'], $_POST['cargo'], $_POST['status'], $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE usuarios SET nome=?, usuario=?, cargo=?, status=? WHERE id=?");
        $stmt->execute([$_POST['nome'], $_POST['usuario'], $_POST['cargo'], $_POST['status'], $id]);
    }
    header('Location: listar.php');
    exit;
}
?>

<div class="form-container">
    <h2>✏️ Editar Funcionário</h2>
    <form method="POST">
        <div class="form-group"><label>Nome *</label><input type="text" name="nome" value="<?php echo $funcionario['nome']; ?>" required></div>
        <div class="form-group"><label>Usuário *</label><input type="text" name="usuario" value="<?php echo $funcionario['usuario']; ?>" required></div>
        <div class="form-group"><label>Nova Senha</label><input type="password" name="senha" placeholder="Deixe em branco para manter"></div>
        <div class="form-group"><label>Cargo *</label><select name="cargo"><option value="funcionario" <?php echo $funcionario['cargo']=='funcionario'?'selected':''; ?>>Funcionário</option><option value="admin" <?php echo $funcionario['cargo']=='admin'?'selected':''; ?>>Administrador</option></select></div>
        <div class="form-group"><label>Status *</label><select name="status"><option value="ativo" <?php echo $funcionario['status']=='ativo'?'selected':''; ?>>Ativo</option><option value="inativo" <?php echo $funcionario['status']=='inativo'?'selected':''; ?>>Inativo</option></select></div>
        <button type="submit" class="btn btn-success">Atualizar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>