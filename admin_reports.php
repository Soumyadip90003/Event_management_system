<?php
require_once 'auth_helper.php';
checkRole('admin');

// Simple Reports: Count of Users, Vendors, and Orders
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM users WHERE role='user'"))['cnt'];
$vendor_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM vendors"))['cnt'];
$order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM orders"))['cnt'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as rev FROM orders"))['rev'] ?? 0;

$orders = mysqli_query($conn, "SELECT o.*, u.name as customer FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10");

renderHeader("Admin Reports & Transactions");
?>
<div class="hero">
    <h1>Reports & Transactions</h1>
</div>

<div class="grid">
    <div class="card text-center">
        <h3>Total Users</h3>
        <p style="font-size: 24px; font-weight: bold;"><?php echo $user_count; ?></p>
    </div>
    <div class="card text-center">
        <h3>Total Vendors</h3>
        <p style="font-size: 24px; font-weight: bold;"><?php echo $vendor_count; ?></p>
    </div>
    <div class="card text-center">
        <h3>Total Orders</h3>
        <p style="font-size: 24px; font-weight: bold;"><?php echo $order_count; ?></p>
    </div>
    <div class="card text-center">
        <h3>Total Revenue</h3>
        <p style="font-size: 24px; font-weight: bold;">Rs. <?php echo number_format($total_revenue, 2); ?></p>
    </div>
</div>

<div class="card">
    <h2>Recent Transactions</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php while($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
            <td>#<?php echo $o['id']; ?></td>
            <td><?php echo $o['customer']; ?></td>
            <td>Rs. <?php echo $o['total_amount']; ?></td>
            <td><?php echo $o['payment_method']; ?></td>
            <td><?php echo ucfirst(str_replace('_', ' ', $o['status'])); ?></td>
            <td><?php echo $o['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php renderFooter(); ?>
