<?php
require_once 'auth_helper.php';
checkRole('user');

$category = $_GET['category'] ?? '';
$where = $category ? "WHERE category = '$category'" : "";

$vendors = mysqli_query($conn, "SELECT v.*, u.name as vendor_name FROM vendors v JOIN users u ON v.user_id = u.id $where AND v.status = 'active' ORDER BY v.id DESC");

renderHeader("Browse Vendors");
?>
<div class="card">
    <form action="user_vendors.php" method="GET" style="display:flex; gap:10px; align-items:center;">
        <label>Category:</label>
        <select name="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <option value="catering" <?php echo $category == 'catering' ? 'selected' : ''; ?>>Catering</option>
            <option value="florist" <?php echo $category == 'florist' ? 'selected' : ''; ?>>Florist</option>
            <option value="decoration" <?php echo $category == 'decoration' ? 'selected' : ''; ?>>Decoration</option>
            <option value="lighting" <?php echo $category == 'lighting' ? 'selected' : ''; ?>>Lighting</option>
        </select>
        <a href="user_vendors.php" class="btn btn-secondary btn-sm">Reset</a>
    </form>
</div>

<div class="grid">
    <?php while($v = mysqli_fetch_assoc($vendors)): ?>
    <div class="card text-center">
        <h3><?php echo $v['vendor_name']; ?></h3>
        <p>Category: <?php echo ucfirst($v['category']); ?></p>
        <a href="user_products.php?vendor_id=<?php echo $v['id']; ?>" class="btn btn-primary">Shop Item</a>
    </div>
    <?php endwhile; ?>
</div>
<?php renderFooter(); ?>
