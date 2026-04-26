<?php
require_once 'includes/header.php';

$editMode = false;
$product = [];
$errors = [];
$success = '';

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get image to delete
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $imagePath = __DIR__ . '/../uploads/' . basename($row['image']);
        if (file_exists($imagePath) && !str_starts_with($row['image'], 'http')) {
            unlink($imagePath);
        }
    }
    $stmt->close();
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $success = "Product deleted successfully!";
}

// Handle Edit mode
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $product = $result->fetch_assoc();
        $editMode = true;
    }
    $stmt->close();
}

// Handle Add/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $ram = trim($_POST['ram'] ?? '');
    $storage = trim($_POST['storage'] ?? '');
    $camera = trim($_POST['camera'] ?? '');
    $battery = trim($_POST['battery'] ?? '');
    $image = '';
    
    if (empty($name)) $errors[] = "Product name is required.";
    if ($price <= 0) $errors[] = "Valid price is required.";
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
            $errors[] = "Only JPG, PNG, GIF, WEBP images are allowed.";
        } else {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $image = 'uploads/' . $fileName;
            } else {
                $errors[] = "Failed to upload image.";
            }
        }
    }
    
    if (empty($errors)) {
        if ($editMode) {
            // Update
            if ($image) {
                // Delete old image
                $oldImage = __DIR__ . '/../' . $product['image'];
                if (file_exists($oldImage) && !str_starts_with($product['image'], 'http')) {
                    unlink($oldImage);
                }
                $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, image=?, ram=?, storage=?, camera=?, battery=? WHERE id=?");
                $stmt->bind_param("ssdsssssi", $name, $description, $price, $image, $ram, $storage, $camera, $battery, $product['id']);
            } else {
                $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, ram=?, storage=?, camera=?, battery=? WHERE id=?");
                $stmt->bind_param("ssdssssi", $name, $description, $price, $ram, $storage, $camera, $battery, $product['id']);
            }
        } else {
            // Insert
            if (empty($image)) $image = 'https://via.placeholder.com/400x300?text=No+Image';
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, ram, storage, camera, battery) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsssss", $name, $description, $price, $image, $ram, $storage, $camera, $battery);
        }
        
        $stmt->execute();
        $stmt->close();
        
        $success = $editMode ? "Product updated successfully!" : "Product added successfully!";
        $editMode = false;
        $product = [];
    }
}

// Get all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<h2 class="fw-bold mb-4">Products Management</h2>

<?php if ($success): ?>
    <?php echo showAlert($success); ?>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $error): ?>
        <?php echo showAlert($error, 'danger'); ?>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Product Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-<?php echo $editMode ? 'pencil' : 'plus-circle'; ?> me-2"></i>
            <?php echo $editMode ? 'Edit Product' : 'Add New Product'; ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control" required 
                           value="<?php echo $editMode ? htmlspecialchars($product['name']) : ''; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Price ($) *</label>
                    <input type="number" name="price" step="0.01" class="form-control" required 
                           value="<?php echo $editMode ? $product['price'] : ''; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Image <?php echo $editMode ? '' : '*'; ?></label>
                    <input type="file" name="image" class="form-control" accept="image/*" <?php echo $editMode ? '' : 'required'; ?>>
                    <?php if ($editMode && $product['image']): ?>
                    <small class="text-muted">Leave empty to keep current image</small>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">RAM</label>
                    <input type="text" name="ram" class="form-control" placeholder="e.g., 8GB"
                           value="<?php echo $editMode ? htmlspecialchars($product['ram']) : ''; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Storage</label>
                    <input type="text" name="storage" class="form-control" placeholder="e.g., 256GB"
                           value="<?php echo $editMode ? htmlspecialchars($product['storage']) : ''; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Camera</label>
                    <input type="text" name="camera" class="form-control" placeholder="e.g., 48MP Main"
                           value="<?php echo $editMode ? htmlspecialchars($product['camera']) : ''; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Battery</label>
                    <input type="text" name="battery" class="form-control" placeholder="e.g., 5000 mAh"
                           value="<?php echo $editMode ? htmlspecialchars($product['battery']) : ''; ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo $editMode ? htmlspecialchars($product['description']) : ''; ?></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-<?php echo $editMode ? 'check' : 'plus'; ?> me-2"></i>
                        <?php echo $editMode ? 'Update Product' : 'Add Product'; ?>
                    </button>
                    <?php if ($editMode): ?>
                    <a href="products.php" class="btn btn-secondary ms-2">Cancel</a>
                    <?php endif; ?>
                </div>
        </form>
    </div>

<!-- Products Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-list me-2"></i>All Products</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>RAM</th>
                        <th>Storage</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <img src="../<?php echo htmlspecialchars($row['image']); ?>" alt="" width="50" height="50" style="object-fit:cover;border-radius:8px;">
                        </td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td class="fw-bold">$<?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['ram']); ?></td>
                        <td><?php echo htmlspecialchars($row['storage']); ?></td>
                        <td>
                            <a href="products.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="products.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" 
                               onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
</div>

<?php require_once 'includes/footer.php'; ?>
