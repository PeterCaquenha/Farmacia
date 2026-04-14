<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="user-avatar">
            🏥
        </div>
        <h2>Farmácia Angola</h2>
        <h3><?php echo $_SESSION['usuario_nome']; ?></h3>
        <small><?php echo $_SESSION['usuario_cargo'] == 'admin' ? '👑 Administrador' : '⭐ Funcionário'; ?></small>
    </div>
    
    <div class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Principal</div>
            <a href="<?php echo $base_url; ?>dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <span class="icon">📊</span>
                <span class="text">Dashboard</span>
            </a>
            <a href="<?php echo $base_url; ?>medicamentos/listar.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'medicamentos') !== false ? 'active' : ''; ?>">
                <span class="icon">💊</span>
                <span class="text">Medicamentos</span>
            </a>
        </div>
        
        <?php if($_SESSION['usuario_cargo'] == 'funcionario' || $_SESSION['usuario_cargo'] == 'admin'): ?>
        <div class="nav-section">
            <div class="nav-section-title">Vendas</div>
            <a href="<?php echo $base_url; ?>vendas/nova.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'nova.php' ? 'active' : ''; ?>">
                <span class="icon">💰</span>
                <span class="text">Nova Venda</span>
            </a>
            <a href="<?php echo $base_url; ?>vendas/listar.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'listar.php' && strpos($_SERVER['PHP_SELF'], 'vendas') !== false ? 'active' : ''; ?>">
                <span class="icon">📋</span>
                <span class="text">Histórico</span>
            </a>
        </div>
        <?php endif; ?>
        
        <?php if($_SESSION['usuario_cargo'] == 'admin'): ?>
        <div class="nav-section">
            <div class="nav-section-title">Gestão</div>
            <a href="<?php echo $base_url; ?>funcionarios/listar.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'funcionarios') !== false ? 'active' : ''; ?>">
                <span class="icon">👥</span>
                <span class="text">Funcionários</span>
            </a>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Relatórios</div>
            <a href="<?php echo $base_url; ?>relatorios/vendas.php">
                <span class="icon">📈</span>
                <span class="text">Vendas</span>
            </a>
            <a href="<?php echo $base_url; ?>relatorios/estoque.php">
                <span class="icon">📦</span>
                <span class="text">Estoque</span>
            </a>
            <a href="<?php echo $base_url; ?>relatorios/validade.php">
                <span class="icon">⚠️</span>
                <span class="text">Validade</span>
            </a>
        </div>
        <?php endif; ?>
        
        <a href="<?php echo $base_url; ?>logout.php" class="logout-link">
            <span class="icon">🚪</span>
            <span class="text">Sair do Sistema</span>
        </a>
    </div>
</div>

<button class="menu-toggle" id="menuToggle">☰</button>

<div class="main-content">
    <div class="top-bar">
        <h2><?php echo $page_title ?? 'Dashboard'; ?></h2>
        <div class="user-info">
            <span class="user-name">👋 Olá, <?php echo $_SESSION['usuario_nome']; ?></span>
            <div class="user-avatar-small">
                <?php echo substr($_SESSION['usuario_nome'], 0, 1); ?>
            </div>
            <span id="clock" style="font-size: 13px; color: #64748b;"></span>
        </div>
    </div>