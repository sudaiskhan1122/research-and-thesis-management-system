<?php if (!isset($_SESSION)) session_start(); ?>
<div class="header">
    <div>
        <h2>Research Paper Management</h2>
    </div>
    <div class="admin-profile">
        <img src="#" alt="Admin" onerror="this.innerHTML='<?php echo substr($_SESSION['admin_name'], 0, 1); ?>'; this.style.color='white'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center';">
        <div class="admin-info">
            <h4><?php echo $_SESSION['admin_name']; ?></h4>
            <p>Administrator</p>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</div>