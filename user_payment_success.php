<?php
require_once 'auth_helper.php';
checkRole('user');

$order_id = (int)$_GET['order_id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$res = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($res);

if (!$order) {
    header("Location: user_dashboard.php");
    exit();
}

renderHeader("Order Success");
?>
<div class="card text-center" style="max-width: 600px; margin: 50px auto; border-top: 5px solid green;">
    <div style="font-size: 50px; color: green; margin-bottom: 20px;">✔</div>
    <h1>THANK YOU!</h1>
    <p>Your order has been placed successfully.</p>
    
    <div style="text-align: left; background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 20px;">
        <h3>Order Summary</h3>
        <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
        <p><strong>Total Amount:</strong> Rs. <?php echo number_format($order['total_amount'], 2); ?></p>
        <p><strong>Name:</strong> <?php echo $order['name']; ?></p>
        <p><strong>Address:</strong> <?php echo $order['address']; ?></p>
        <p><strong>Location:</strong> <?php echo $order['city'] . ", " . $order['state'] . " - " . $order['pincode']; ?></p>
        <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
    </div>

    <div class="mt-20">
        <a href="user_vendors.php" class="btn btn-primary">Continue Shopping</a>
        <a href="user_order_status.php" class="btn btn-secondary">Check Order Status</a>
    </div>
</div>

<script>
// Popup simulation as requested
window.onload = function() {
    alert("THANK YOU! Your order of Rs. " + <?php echo $order['total_amount']; ?> + " has been placed.");
};
</script>
<?php renderFooter(); ?>
