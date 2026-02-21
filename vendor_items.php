<?php
require_once 'auth_helper.php';
checkRole('vendor');

$vendor_id = $_SESSION['vendor_id'];
$products = mysqli_query($conn, "SELECT * FROM products WHERE vendor_id = $vendor_id ORDER BY id DESC");

renderHeader("Your Items");
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Product List</h2>
        <a href="vendor_add_item.php" class="btn btn-primary">Add New Item</a>
    </div>
    <table>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($p = mysqli_fetch_assoc($products)): ?>
        <tr>
            <td><img src="uploads/<?php echo $p['image']; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/100'"></td>
            <td><?php echo $p['name']; ?></td>
            <td>Rs. <?php echo $p['price']; ?></td>
            <td><?php echo ucfirst($p['status']); ?></td>
            <td>
                <a href="vendor_add_item.php?edit=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                <a href="vendor_add_item.php?delete=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php renderFooter(); ?>
