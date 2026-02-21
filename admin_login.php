<?php
require_once 'auth_helper.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id, name, password, role FROM users WHERE email = '$email' AND role = 'admin'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Admin account not found.";
    }
}

renderHeader("Admin Login");
?>
<div class="card" style="max-width: 400px; margin: 50px auto;">
    <h2 class="text-center">Admin Login</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form action="admin_login.php" method="POST" id="adminLoginForm" class="validated-form">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">Login</button>
    </form>
    <p class="text-center mt-20">Don't have an account? <a href="admin_signup.php">Sign Up</a></p>
</div>
<?php renderFooter(); ?>
