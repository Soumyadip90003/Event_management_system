<?php
require_once 'auth_helper.php';
checkRole('user');

$vendor_id = (int)$_GET['vendor_id'];
$user_id = $_SESSION['user_id'];
$msg = "";

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    
    // Check if already in cart
    $check = mysqli_query($conn, "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id");
    if (mysqli_num_rows($check) > 0) {
        $cart_item = mysqli_fetch_assoc($check);
        $new_qty = $cart_item['quantity'] + 1;
        mysqli_query($conn, "UPDATE cart SET quantity = $new_qty WHERE id = " . $cart_item['id']);
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
    }
    $msg = "Item added to cart!";
}

$v_res = mysqli_query($conn, "SELECT u.name FROM vendors v JOIN users u ON v.user_id = u.id WHERE v.id = $vendor_id");
$v_data = mysqli_fetch_assoc($v_res);

$products = mysqli_query($conn, "SELECT * FROM products WHERE vendor_id = $vendor_id AND status = 'active'");

renderHeader($v_data['name'] . " - Products");
?>
<div class="hero">
    <h1><?php echo $v_data['name']; ?> - Products</h1>
    <?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>
    <a href="user_cart.php" class="btn btn-secondary">View Cart</a>
</div>

<div class="grid">
    <?php while($p = mysqli_fetch_assoc($products)): ?>
    <div class="card text-center">
        <img src="uploads/<?php echo $p['image']; ?>" class="product-img" style="width:200px; height:200px;" onerror="this.src='https://via.placeholder.com/200'">
        <h3><?php echo $p['name']; ?></h3>
        <p>Price: Rs. <?php echo $p['price']; ?></p>
        <form action="user_products.php?vendor_id=<?php echo $vendor_id; ?>" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
            <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
        </form>
    </div>
    <?php endwhile; ?>
</div>
<?php renderFooter(); ?>
