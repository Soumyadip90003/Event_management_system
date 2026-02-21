<?php
require_once 'auth_helper.php';
checkRole('user');

$user_id = $_SESSION['user_id'];
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");

renderHeader("Order Status");
?>
<div class="card">
    <h2>Your Orders</h2>
    <p>Track the status of your requested items below.</p>
    
    <?php if(mysqli_num_rows($orders) > 0): ?>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Receiver Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php while($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
            <td>#<?php echo $o['id']; ?></td>
            <td><?php echo $o['name']; ?></td>
            <td><?php echo $order_email = $o['email']; ?></td>
            <td><?php echo $o['address'] . ", " . $o['city']; ?></td>
            <td>
                <?php 
                $status_label = ucfirst(str_replace('_', ' ', $o['status']));
                $color = "orange";
                if ($o['status'] == 'ready_for_shipping') $color = "blue";
                if ($o['status'] == 'out_for_delivery') $color = "green";
                ?>
                <span style="color: <?php echo $color; ?>; font-weight: bold;"><?php echo $status_label; ?></span>
            </td>
            <td><?php echo date('d M Y, h:i A', strtotime($o['created_at'])); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>You haven't placed any orders yet. <a href="user_vendors.php">Browse Vendors</a></p>
    <?php endif; ?>
</div>
<?php renderFooter(); ?>
