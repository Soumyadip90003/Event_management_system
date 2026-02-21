<?php
require_once 'auth_helper.php';
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already exists.";
        } else {
            $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_pw', 'admin')";
            if (mysqli_query($conn, $sql)) {
                $success = "Admin account created. <a href='admin_login.php'>Login here</a>";
            } else {
                $error = "Error creating account.";
            }
        }
    }
}

renderHeader("Admin Signup");
?>
<div class="card" style="max-width: 400px; margin: 50px auto;">
    <h2 class="text-center">Admin Sign Up</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p style='color:green'>$success</p>"; ?>
    <form action="admin_signup.php" method="POST" id="adminSignupForm" class="validated-form">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">Sign Up</button>
    </form>
    <p class="text-center mt-20">Already have an account? <a href="admin_login.php">Login</a></p>
</div>
<?php renderFooter(); ?>
