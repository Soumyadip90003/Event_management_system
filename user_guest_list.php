<?php
require_once 'auth_helper.php';
checkRole('user');

$user_id = $_SESSION['user_id'];
$msg = "";

// Handle Add/Update Guest
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $sql = "UPDATE guest_list SET name='$name', contact='$contact', email='$email', status='$status' WHERE id=$id AND user_id=$user_id";
        if (mysqli_query($conn, $sql)) $msg = "Guest updated successfully.";
    } else {
        $sql = "INSERT INTO guest_list (user_id, name, contact, email, status) VALUES ($user_id, '$name', '$contact', '$email', '$status')";
        if (mysqli_query($conn, $sql)) $msg = "Guest added successfully.";
    }
}

// Handle Delete Guest
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM guest_list WHERE id = $id AND user_id = $user_id");
    $msg = "Guest removed.";
}

$edit_guest = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM guest_list WHERE id = $id AND user_id = $user_id");
    $edit_guest = mysqli_fetch_assoc($res);
}

$guests = mysqli_query($conn, "SELECT * FROM guest_list WHERE user_id = $user_id ORDER BY id DESC");

renderHeader("Guest List Management");
?>
<div class="card">
    <h2><?php echo $edit_guest ? "Edit Guest" : "Add New Guest"; ?></h2>
    <?php if($msg) echo "<p style='color:blue'>$msg</p>"; ?>
    <form action="user_guest_list.php" method="POST" class="validated-form" id="guestForm">
        <?php if($edit_guest): ?>
            <input type="hidden" name="id" value="<?php echo $edit_guest['id']; ?>">
        <?php endif; ?>
        <div class="grid">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo $edit_guest['name'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Contact</label>
                <input type="text" name="contact" value="<?php echo $edit_guest['contact'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $edit_guest['email'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="invited" <?php echo (isset($edit_guest['status']) && $edit_guest['status'] == 'invited') ? 'selected' : ''; ?>>Invited</option>
                    <option value="confirmed" <?php echo (isset($edit_guest['status']) && $edit_guest['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="declined" <?php echo (isset($edit_guest['status']) && $edit_guest['status'] == 'declined') ? 'selected' : ''; ?>>Declined</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><?php echo $edit_guest ? "Update" : "Add"; ?> Guest</button>
        <?php if($edit_guest): ?>
            <a href="user_guest_list.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h2>All Guests</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($g = mysqli_fetch_assoc($guests)): ?>
        <tr>
            <td><?php echo $g['name']; ?></td>
            <td><?php echo $g['contact']; ?></td>
            <td><?php echo $g['email']; ?></td>
            <td><?php echo ucfirst($g['status']); ?></td>
            <td>
                <a href="user_guest_list.php?edit=<?php echo $g['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                <a href="user_guest_list.php?delete=<?php echo $g['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php renderFooter(); ?>
