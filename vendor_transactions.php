<?php
require_once 'auth_helper.php';
checkRole('vendor');

$vendor_id = $_SESSION['vendor_id'];
$msg = "";

// Handle Status Update
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Note: status is in orders table. Product status in products table. 
    // The prompt says "Product Status Table: Name | Email | Address | Status | Update | Delete".
    // This usually refers to orders containing this vendor's products.
    mysqli_query($conn, "UPDATE orders SET status='$new_status' WHERE id=$order_id");
    $msg = "Order status updated.";
}

// Get orders that contain products from this vendor
$sql = "SELECT DISTINCT o.*, u.name as customer_name, u.email as customer_email 
        FROM orders o 
        JOIN order_items oi ON o.id = oi.order_id 
        JOIN products p ON oi.product_id = p.id 
        JOIN users u ON o.user_id = u.id
        WHERE p.vendor_id = $vendor_id 
        ORDER BY o.created_at DESC";

$transactions = mysqli_query($conn, $sql);

renderHeader("Transactions");
?>
<div class="card">
    <h2>Requested Products / Transactions</h2>
    <?php if($msg) echo "<p style='color:blue'>$msg</p>"; ?>
    <table>
        <tr>
            <th>Customer Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Status</th>
            <th>Update Status</th>
            <th>Actions</th>
        </tr>
        <?php while($t = mysqli_fetch_assoc($transactions)): ?>
        <tr>
            <td><?php echo $t['customer_name']; ?></td>
            <td><?php echo $t['customer_email']; ?></td>
            <td><?php echo $t['address'] . ", " . $t['city']; ?></td>
            <td><strong><?php echo ucfirst(str_replace('_', ' ', $t['status'])); ?></strong></td>
            <td>
                <form action="vendor_transactions.php" method="POST" style="display:flex; gap:5px;">
                    <input type="hidden" name="order_id" value="<?php echo $t['id']; ?>">
                    <select name="status" style="padding:5px;">
                        <option value="received" <?php echo $t['status'] == 'received' ? 'selected' : ''; ?>>Received</option>
                        <option value="ready_for_shipping" <?php echo $t['status'] == 'ready_for_shipping' ? 'selected' : ''; ?>>Ready for Shipping</option>
                        <option value="out_for_delivery" <?php echo $t['status'] == 'out_for_delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                </form>
            </td>
            <td>
                <a href="vendor_transactions.php?delete_order=<?php echo $t['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php renderFooter(); ?>
