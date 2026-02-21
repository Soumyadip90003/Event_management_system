<?php
require_once 'auth_helper.php';
checkRole('admin');

renderHeader("Admin Dashboard");
?>
<div class="hero">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo $_SESSION['name']; ?>! Manage your system here.</p>
</div>

<div class="grid">
    <div class="card text-center">
        <h3>Maintain User</h3>
        <p>Add/Update users and manage their memberships (Add/Extend).</p>
        <a href="maintain_users.php" class="btn btn-primary big-btn" style="padding: 10px 20px; font-size: 16px;">Maintain User</a>
    </div>
    <div class="card text-center">
        <h3>Maintain Vendor</h3>
        <p>Add/Update vendors and manage their memberships (Add/Extend).</p>
        <a href="maintain_vendors.php" class="btn btn-secondary big-btn" style="padding: 10px 20px; font-size: 16px;">Maintain Vendor</a>
    </div>
    <div class="card text-center">
        <h3>Reports & Transactions</h3>
        <p>View system reports and transactions.</p>
        <a href="admin_reports.php" class="btn btn-primary big-btn" style="padding: 10px 20px; font-size: 16px;">View Reports</a>
    </div>
</div>
<?php renderFooter(); ?>
