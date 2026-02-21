<?php
require_once 'auth_helper.php';
checkRole('admin');

$msg = "";

// Handle Delete Vendor
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $v_res = mysqli_query($conn, "SELECT user_id FROM vendors WHERE id = $id");
    $v_data = mysqli_fetch_assoc($v_res);
    if ($v_data) {
        mysqli_query($conn, "DELETE FROM users WHERE id = " . $v_data['user_id']);
        $msg = "Vendor and account deleted.";
    }
}

// Handle Add/Update Vendor & Membership
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    // Membership data
    $action = $_POST['action'] ?? '';
    $duration = $_POST['duration'] ?? '6 months';
    $mem_no = mysqli_real_escape_string($conn, $_POST['membership_no'] ?? '');

    if (isset($_POST['vendor_id']) && !empty($_POST['vendor_id'])) {
        // UPDATE
        $v_id = (int)$_POST['vendor_id'];
        $u_id = (int)$_POST['user_id'];
        
        mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$u_id");
        mysqli_query($conn, "UPDATE vendors SET category='$category' WHERE id=$v_id");
        
        if ($action == 'extend' || $action == 'add_membership') {
            $start_date = date('Y-m-d');
            $current_v = mysqli_fetch_assoc(mysqli_query($conn, "SELECT membership_end, status FROM vendors WHERE id=$v_id"));
            
            if ($action == 'extend' && ($current_v['status'] ?? '') == 'active' && ($current_v['membership_end'] ?? '') >= date('Y-m-d')) {
                $start_date = $current_v['membership_end'];
            }
            
            $end_date = date('Y-m-d', strtotime("+$duration", strtotime($start_date)));
            if (empty($mem_no)) $mem_no = 'VEN' . str_pad($v_id, 5, '0', STR_PAD_LEFT);
            
            mysqli_query($conn, "UPDATE vendors SET membership_no='$mem_no', membership_start='$start_date', membership_end='$end_date', status='active' WHERE id=$v_id");
            mysqli_query($conn, "INSERT INTO membership (vendor_id, duration, start_date, end_date) VALUES ($v_id, '$duration', '$start_date', '$end_date')");
            $msg = "Vendor and Membership updated.";
        } elseif ($action == 'cancel') {
            mysqli_query($conn, "UPDATE vendors SET status='cancelled' WHERE id=$v_id");
            $msg = "Membership cancelled.";
        } else {
            $msg = "Vendor updated.";
        }
    } else {
        // ADD
        $password = password_hash($_POST['password'] ?? '123456', PASSWORD_DEFAULT);
        if (mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'vendor')")) {
            $u_id = mysqli_insert_id($conn);
            mysqli_query($conn, "INSERT INTO vendors (user_id, category) VALUES ($u_id, '$category')");
            $v_id = mysqli_insert_id($conn);
            
            if (!empty($duration)) {
                $start_date = date('Y-m-d');
                $end_date = date('Y-m-d', strtotime("+$duration", strtotime($start_date)));
                if (empty($mem_no)) $mem_no = 'VEN' . str_pad($v_id, 5, '0', STR_PAD_LEFT);
                mysqli_query($conn, "UPDATE vendors SET membership_no='$mem_no', membership_start='$start_date', membership_end='$end_date', status='active' WHERE id=$v_id");
                mysqli_query($conn, "INSERT INTO membership (vendor_id, duration, start_date, end_date) VALUES ($v_id, '$duration', '$start_date', '$end_date')");
            }
            $msg = "Vendor added successfully.";
        }
    }
}

$edit_vendor = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT v.*, u.name, u.email FROM vendors v JOIN users u ON v.user_id = u.id WHERE v.id = $id");
    $edit_vendor = mysqli_fetch_assoc($res);
}

$vendors = mysqli_query($conn, "SELECT v.*, u.name, u.email FROM vendors v JOIN users u ON v.user_id = u.id ORDER BY v.id DESC");

renderHeader("Maintain Vendor");
?>
<div class="card">
    <h2><?php echo $edit_vendor ? "Update Vendor & Membership" : "Add New Vendor"; ?></h2>
    <?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>
    <form action="maintain_vendors.php" method="POST" class="validated-form" id="vendorForm">
        <?php if($edit_vendor): ?>
            <input type="hidden" name="vendor_id" value="<?php echo $edit_vendor['id']; ?>">
            <input type="hidden" name="user_id" value="<?php echo $edit_vendor['user_id']; ?>">
        <?php endif; ?>
        
        <div class="grid">
            <div class="form-group">
                <label>Vendor Name</label>
                <input type="text" name="name" value="<?php echo $edit_vendor['name'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $edit_vendor['email'] ?? ''; ?>" required>
            </div>
            <?php if(!$edit_vendor): ?>
            <div class="form-group">
                <label>Password (Default: 123456)</label>
                <input type="password" name="password">
            </div>
            <?php endif; ?>
            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="catering" <?php echo (isset($edit_vendor['category']) && $edit_vendor['category'] == 'catering') ? 'selected' : ''; ?>>Catering</option>
                    <option value="florist" <?php echo (isset($edit_vendor['category']) && $edit_vendor['category'] == 'florist') ? 'selected' : ''; ?>>Florist</option>
                    <option value="decoration" <?php echo (isset($edit_vendor['category']) && $edit_vendor['category'] == 'decoration') ? 'selected' : ''; ?>>Decoration</option>
                    <option value="lighting" <?php echo (isset($edit_vendor['category']) && $edit_vendor['category'] == 'lighting') ? 'selected' : ''; ?>>Lighting</option>
                </select>
            </div>
        </div>

        <hr>
        <h3>Membership Management</h3>
        <div class="grid">
            <div class="form-group">
                <label>Membership No</label>
                <input type="text" name="membership_no" value="<?php echo $edit_vendor['membership_no'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Duration</label>
                <input type="radio" name="duration" value="6 months" checked> 6 Months
                <input type="radio" name="duration" value="1 year"> 1 Year
                <input type="radio" name="duration" value="2 years"> 2 Years
            </div>
        </div>

        <div class="mt-20">
            <?php if($edit_vendor): ?>
                <button type="submit" name="action" value="update" class="btn btn-primary">Update Info</button>
                <button type="submit" name="action" value="extend" class="btn btn-secondary">Extend/Add Membership</button>
                <?php if($edit_vendor['membership_no']): ?>
                    <button type="submit" name="action" value="cancel" class="btn btn-danger" onclick="return confirm('Cancel membership?')">Cancel</button>
                <?php endif; ?>
                <a href="maintain_vendors.php" class="btn btn-secondary">Cancel Edit</a>
            <?php else: ?>
                <button type="submit" name="action" value="add" class="btn btn-primary">Add Vendor</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <h2>All Vendors</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Category</th>
            <th>Membership No</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($v = mysqli_fetch_assoc($vendors)): ?>
        <tr>
            <td><?php echo $v['name']; ?></td>
            <td><?php echo $v['email']; ?></td>
            <td><?php echo ucfirst($v['category']); ?></td>
            <td><?php echo $v['membership_no'] ?: 'None'; ?></td>
            <td><?php echo ucfirst($v['status'] ?? 'N/A'); ?></td>
            <td>
                <a href="maintain_vendors.php?edit=<?php echo $v['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="maintain_vendors.php?delete=<?php echo $v['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php renderFooter(); ?>
