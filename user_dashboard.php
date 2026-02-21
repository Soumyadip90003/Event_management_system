<?php
require_once 'auth_helper.php';
checkRole('user');

renderHeader("User Dashboard");
?>
<div class="hero">
    <h1>User Dashboard</h1>
    <p>Welcome, <?php echo $_SESSION['name']; ?>! Plan your event with our top vendors.</p>
</div>

<div class="grid">
    <div class="card text-center">
        <h3>Vendors</h3>
        <p>Browse vendors and shop for your event.</p>
        <a href="user_vendors.php" class="btn btn-primary">Browse Vendors</a>
    </div>
    <div class="card text-center">
        <h3>Your Cart</h3>
        <p>Review items you've selected.</p>
        <a href="user_cart.php" class="btn btn-secondary">View Cart</a>
    </div>
    <div class="card text-center">
        <h3>Order Status</h3>
        <p>Track your requested event items.</p>
        <a href="user_order_status.php" class="btn btn-primary">Track Orders</a>
    </div>
    <div class="card text-center">
        <h3>Guest List</h3>
        <p>Manage your event's guest list.</p>
        <a href="user_guest_list.php" class="btn btn-secondary">Guest List</a>
    </div>
</div>
<?php renderFooter(); ?>
