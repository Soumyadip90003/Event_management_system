<?php
require_once 'auth_helper.php';
checkRole('admin');

$msg = "";

// Handle Delete User
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if (mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'user'")) {
        $msg = "User deleted successfully.";
    } else {
        $msg = "Error deleting user.";
    }
}

// Handle Add/Update User & Membership
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Membership data
    $action = $_POST['action'] ?? '';
    $duration = $_POST['duration'] ?? '6 months';
    $mem_no = mysqli_real_escape_string($conn, $_POST['membership_no'] ?? '');

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // UPDATE
        $id = (int)$_POST['id'];
        
        // Update basic info
        mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$id");
        
        // Handle Membership Actions
        if ($action == 'extend' || $action == 'add_membership') {
            $start_date = date('Y-m-d');
            $current_res = mysqli_query($conn, "SELECT membership_end, membership_status FROM users WHERE id=$id");
            $current = mysqli_fetch_assoc($current_res);
            
            if ($action == 'extend' && $current['membership_status'] == 'active' && $current['membership_end'] >= date('Y-m-d')) {
                $start_date = $current['membership_end'];
            }
            
            $end_date = date('Y-m-d', strtotime("+$duration", strtotime($start_date)));
            if (empty($mem_no)) $mem_no = 'USR' . str_pad($id, 5, '0', STR_PAD_LEFT);
            
            mysqli_query($conn, "UPDATE users SET membership_no='$mem_no', membership_start='$start_date', membership_end='$end_date', membership_status='active' WHERE id=$id");
            $msg = "User and Membership updated.";
        } elseif ($action == 'cancel') {
            mysqli_query($conn, "UPDATE users SET membership_status='cancelled' WHERE id=$id");
            $msg = "Membership cancelled.";
        } else {
            $msg = "User updated.";
        }
    } else {
        // ADD
        $password = password_hash($_POST['password'] ?? '123456', PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'user')";
        if (mysqli_query($conn, $sql)) {
            $id = mysqli_insert_id($conn);
            // Auto add membership if duration is provided
            if (!empty($duration)) {
                $start_date = date('Y-m-d');
                $end_date = date('Y-m-d', strtotime("+$duration", strtotime($start_date)));
                if (empty($mem_no)) $mem_no = 'USR' . str_pad($id, 5, '0', STR_PAD_LEFT);
                mysqli_query($conn, "UPDATE users SET membership_no='$mem_no', membership_start='$start_date', membership_end='$end_date', membership_status='active' WHERE id=$id");
            }
            $msg = "User added successfully.";
        }
    }
}

$edit_user = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE id = $id AND role = 'user'");
    $edit_user = mysqli_fetch_assoc($res);
}

$users = mysqli_query($conn, "SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC");

renderHeader("Maintain User");
?>
<div class="card">
    <h2><?php echo $edit_user ? "Update User & Membership" : "Add New User"; ?></h2>
    <?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>
    <form action="maintain_users.php" method="POST" class="validated-form" id="userForm">
        <?php if($edit_user): ?>
            <input type="hidden" name="id" value="<?php echo $edit_user['id']; ?>">
        <?php endif; ?>
        
        <div class="grid">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo $edit_user['name'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $edit_user['email'] ?? ''; ?>" required>
            </div>
            <?php if(!$edit_user): ?>
            <div class="form-group">
                <label>Password (Default: 123456)</label>
                <input type="password" name="password">
            </div>
            <?php endif; ?>
        </div>

        <hr>
        <h3>Membership Management</h3>
        <div class="grid">
            <div class="form-group">
                <label>Membership No (Auto-fill if blank)</label>
                <input type="text" name="membership_no" value="<?php echo $edit_user['membership_no'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Duration</label>
                <input type="radio" name="duration" value="6 months" checked> 6 Months
                <input type="radio" name="duration" value="1 year"> 1 Year
                <input type="radio" name="duration" value="2 years"> 2 Years
            </div>
        </div>

        <div class="mt-20">
            <?php if($edit_user): ?>
                <button type="submit" name="action" value="update" class="btn btn-primary">Update Info</button>
                <button type="submit" name="action" value="extend" class="btn btn-secondary">Extend/Add Membership</button>
                <?php if($edit_user['membership_no']): ?>
                    <button type="submit" name="action" value="cancel" class="btn btn-danger" onclick="return confirm('Cancel membership?')">Cancel</button>
                <?php endif; ?>
                <a href="maintain_users.php" class="btn btn-secondary">Cancel Edit</a>
            <?php else: ?>
                <button type="submit" name="action" value="add" class="btn btn-primary">Add User</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <h2>All Users</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Membership No</th>
            <th>Expiry</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($u = mysqli_fetch_assoc($users)): ?>
        <tr>
            <td><?php echo $u['name']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td><?php echo $u['membership_no'] ?: 'None'; ?></td>
            <td><?php echo $u['membership_end'] ?: 'N/A'; ?></td>
            <td><?php echo ucfirst($u['membership_status'] ?? 'N/A'); ?></td>
            <td>
                <a href="maintain_users.php?edit=<?php echo $u['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="maintain_users.php?delete=<?php echo $u['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php renderFooter(); ?>
