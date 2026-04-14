<?php
session_start();
require_once 'config/database.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND status = 'ativo'");
    $stmt->execute([$usuario]);
    $user = $stmt->fetch();
    
    if ($user && $senha == $user['senha']) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        $_SESSION['usuario_cargo'] = $user['cargo'];
        header('Location: dashboard.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Login - Farmácia Angola</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Estilos extras específicos para garantir o centralizado */
        .login-page {
            background: linear-gradient(135deg, #e8f0e8 0%, #d4e4d4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
        }
        
        .login-box {
            background: white;
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }
        
        @media (max-width: 480px) {
            .login-box {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <div style="font-size: 48px; margin-bottom: 16px;">🏥</div>
                <h1>Farmácia Angola</h1>
                <p>Sistema de Gestão de Farmácia</p>
            </div>
            
            <?php if($erro): ?>
                <div class="alert-error">
                    ⚠️ <?php echo $erro; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label>Usuário</label>
                    <input type="text" name="usuario" required placeholder="Digite seu usuário" autofocus>
                </div>
                <div class="form-group">
                    <label>Senha</label>
                    <input type="password" name="senha" required placeholder="Digite sua senha">
                </div>
                <button type="submit" class="btn-login">
                    Entrar no Sistema
                </button>
            </form>
            
            <div class="login-footer">
                <small>
                    Sistema desenvolvido para Farmácias em Angola<br>
                    Versão 2.0
                </small>
            </div>
        </div>
    </div>
</body>
</html>