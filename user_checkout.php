<?php
require_once 'auth_helper.php';
checkRole('user');

$user_id = $_SESSION['user_id'];
$cart_items = mysqli_query($conn, "SELECT c.*, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id");

if (mysqli_num_rows($cart_items) == 0) {
    header("Location: user_cart.php");
    exit();
}

$grand_total = 0;
while($row = mysqli_fetch_assoc($cart_items)) {
    $grand_total += $row['price'] * $row['quantity'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_now'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    // Create Order
    $sql = "INSERT INTO orders (user_id, total_amount, payment_method, name, email, address, city, state, pincode, status) 
            VALUES ($user_id, $grand_total, '$payment_method', '$name', '$email', '$address', '$city', '$state', '$pincode', 'received')";
    
    if (mysqli_query($conn, $sql)) {
        $order_id = mysqli_insert_id($conn);
        
        // Move cart items to order_items
        $cart_items_res = mysqli_query($conn, "SELECT c.*, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id");
        while ($c = mysqli_fetch_assoc($cart_items_res)) {
            $p_id = $c['product_id'];
            $price = $c['price'];
            $qty = $c['quantity'];
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, price, quantity) VALUES ($order_id, $p_id, $price, $qty)");
        }
        
        // Clear Cart
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
        
        header("Location: user_payment_success.php?order_id=$order_id");
        exit();
    }
}

renderHeader("Checkout");
?>
<div class="card" style="max-width: 800px; margin: auto;">
    <h2>Checkout</h2>
    <div class="grid">
        <form action="user_checkout.php" method="POST" class="validated-form" id="checkoutForm">
            <h3>Shipping Details</h3>
            <div class="form-group">
                <label>Receiver Name</label>
                <input type="text" name="name" value="<?php echo $_SESSION['name']; ?>" required>
            </div>
            <div class="grid">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" required>
                </div>
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" required></textarea>
            </div>
            <div class="grid">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" required>
                </div>
                <div class="form-group">
                    <label>State</label>
                    <input type="text" name="state" required>
                </div>
                <div class="form-group">
                    <label>Pincode</label>
                    <input type="text" name="pincode" required>
                </div>
            </div>
            
            <h3>Payment Method</h3>
            <div class="form-group">
                <select name="payment_method" required>
                    <option value="Cash">Cash</option>
                    <option value="UPI">UPI</option>
                </select>
            </div>

            <div class="card" style="background:#eee;">
                <h4>Order Summary</h4>
                <p>Total Amount: <strong>Rs. <?php echo number_format($grand_total, 2); ?></strong></p>
                <button type="submit" name="order_now" class="btn btn-primary" style="width:100%">Order Now</button>
            </div>
        </form>
    </div>
</div>
<?php renderFooter(); ?>
