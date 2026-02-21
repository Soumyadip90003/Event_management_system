<?php
require_once 'auth_helper.php';
checkRole('vendor');

$vendor_id = $_SESSION['vendor_id'];

renderHeader("Vendor Dashboard");
?>
<div class="hero">
    <h1>Vendor Dashboard</h1>
    <p>Welcome, <?php echo $_SESSION['name']; ?>! Manage your items and orders.</p>
</div>

<div class="grid">
    <div class="card text-center">
        <h3>Product List</h3>
        <p>View all your products.</p>
        <a href="vendor_items.php" class="btn btn-primary">Your Items</a>
    </div>
    <div class="card text-center">
        <h3>Add New Item</h3>
        <p>Insert a new product into the system.</p>
        <a href="vendor_add_item.php" class="btn btn-secondary">Add Item</a>
    </div>
    <div class="card text-center">
        <h3>Transactions</h3>
        <p>View requested items and update status.</p>
        <a href="vendor_transactions.php" class="btn btn-primary">Transactions</a>
    </div>
</div>
<?php renderFooter(); ?>
