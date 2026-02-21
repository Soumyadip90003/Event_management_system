<?php
require_once 'auth_helper.php';
checkRole('vendor');

$vendor_id = $_SESSION['vendor_id'];
$msg = "";

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $id AND vendor_id = $vendor_id");
    header("Location: vendor_items.php");
    exit();
}

// Handle Add/Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $image_name = $_POST['existing_image'] ?? '';
    
    // Handle Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        // Simple type check
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if($check !== false) {
            move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        } else {
            $msg = "Error: File is not an image.";
        }
    }

    if (empty($msg)) {
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $id = (int)$_POST['id'];
            $sql = "UPDATE products SET name='$name', price='$price', image='$image_name', status='$status' WHERE id=$id AND vendor_id=$vendor_id";
            if (mysqli_query($conn, $sql)) $msg = "Product updated.";
        } else {
            $sql = "INSERT INTO products (vendor_id, name, price, image, status) VALUES ($vendor_id, '$name', '$price', '$image_name', '$status')";
            if (mysqli_query($conn, $sql)) $msg = "Product added.";
        }
    }
}

$edit_p = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id AND vendor_id = $vendor_id");
    $edit_p = mysqli_fetch_assoc($res);
}

renderHeader($edit_p ? "Edit Item" : "Add New Item");
?>
<div class="card" style="max-width: 600px; margin: auto;">
    <h2><?php echo $edit_p ? "Update" : "Insert"; ?> Product</h2>
    <?php if($msg) echo "<p style='color:blue'>$msg</p>"; ?>
    <form action="vendor_add_item.php" method="POST" enctype="multipart/form-data" class="validated-form" id="productForm">
        <?php if($edit_p): ?>
            <input type="hidden" name="id" value="<?php echo $edit_p['id']; ?>">
            <input type="hidden" name="existing_image" value="<?php echo $edit_p['image']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" value="<?php echo $edit_p['name'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?php echo $edit_p['price'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" <?php echo $edit_p ? '' : 'required'; ?>>
            <?php if(isset($edit_p['image'])): ?>
                <p>Current: <?php echo $edit_p['image']; ?></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="active" <?php echo (isset($edit_p['status']) && $edit_p['status'] == 'active') ? 'selected' : ''; ?>>Active (Visible)</option>
                <option value="hidden" <?php echo (isset($edit_p['status']) && $edit_p['status'] == 'hidden') ? 'selected' : ''; ?>>Hidden (Out of Stock)</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary"><?php echo $edit_p ? "Update" : "Insert"; ?></button>
        <a href="vendor_items.php" class="btn btn-secondary">Back to List</a>
    </form>
</div>
<?php renderFooter(); ?>
