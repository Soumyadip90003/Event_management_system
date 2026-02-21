<?php
require_once 'auth_helper.php';
checkRole('user');

$user_id = $_SESSION['user_id'];
$msg = "";

// Handle Remove
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id = $id AND user_id = $user_id");
    $msg = "Item removed.";
}

// Handle Delete All
if (isset($_POST['delete_all'])) {
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
    $msg = "Cart cleared.";
}

// Handle Update Quantity
if (isset($_POST['update_qty'])) {
    $id = (int)$_POST['cart_id'];
    $qty = (int)$_POST['quantity'];
    mysqli_query($conn, "UPDATE cart SET quantity = $qty WHERE id = $id AND user_id = $user_id");
}

$cart_items = mysqli_query($conn, "SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id");

$grand_total = 0;

renderHeader("Your Cart");
?>
<div class="card">
    <h2>Shopping Cart</h2>
    <?php if($msg) echo "<p style='color:blue'>$msg</p>"; ?>
    
    <?php if(mysqli_num_rows($cart_items) > 0): ?>
    <table>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Actions</th>
        </tr>
        <?php while($c = mysqli_fetch_assoc($cart_items)): 
            $total = $c['price'] * $c['quantity'];
            $grand_total += $total;
        ?>
        <tr>
            <td><img src="uploads/<?php echo $c['image']; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/100'"></td>
            <td><?php echo $c['name']; ?></td>
            <td>Rs. <?php echo $c['price']; ?></td>
            <td>
                <form action="user_cart.php" method="POST" style="display:inline;">
                    <input type="hidden" name="cart_id" value="<?php echo $c['id']; ?>">
                    <select name="quantity" onchange="this.form.submit()" style="width: auto;">
                        <?php for($i=1; $i<=10; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo $c['quantity'] == $i ? 'selected' : ''; ?>><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                    <input type="hidden" name="update_qty" value="1">
                </form>
            </td>
            <td>Rs. <?php echo number_format($total, 2); ?></td>
            <td>
                <a href="user_cart.php?remove=<?php echo $c['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">Remove</a>
            </td>
        </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="4" style="text-align:right; font-weight:bold;">Grand Total:</td>
            <td colspan="2" style="font-weight:bold; font-size:18px;">Rs. <?php echo number_format($grand_total, 2); ?></td>
        </tr>
    </table>

    <div class="mt-20" style="display:flex; justify-content:space-between;">
        <form action="user_cart.php" method="POST">
            <button type="submit" name="delete_all" class="btn btn-danger" onclick="return confirm('Clear your cart?')">Delete All</button>
        </form>
        <div>
            <a href="user_vendors.php" class="btn btn-secondary">Continue Shopping</a>
            <a href="user_checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        </div>
    </div>
    
    <?php else: ?>
        <p>Your cart is empty. <a href="user_vendors.php">Browse Vendors</a></p>
    <?php endif; ?>
</div>
<?php renderFooter(); ?>
