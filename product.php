<?php
require_once 'includes/header.php';

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('products.php');
}

$productId = (int)$_GET['id'];

// Get product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    redirect('products.php');
}

$product = $result->fetch_assoc();

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if ($quantity < 1) $quantity = 1;
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'id' => $productId,
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity
        ];
    }
    
    $success = "Product added to cart successfully!";
}

$stmt->close();
?>

<!-- Product Details -->
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
            </ol>
        </nav>
        
        <?php if (isset($success)): ?>
            <?php echo showAlert($success); ?>
        <?php endif; ?>
        
        <div class="row g-5">
            <!-- Product Image -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         style="max-height: 500px; object-fit: cover;">
                </div>
            
            <!-- Product Info -->
            <div class="col-lg-6">
                <h1 class="fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                <h3 class="text-primary fw-bold mb-4">$<?php echo number_format($product['price'], 2); ?></h3>
                
                <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                
                <!-- Specifications -->
                <div class="card border-0 bg-light mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3"><i class="bi bi-cpu me-2"></i>Specifications</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-memory text-primary me-2 fs-4"></i>
                                    <div>
                                        <small class="text-muted d-block">RAM</small>
                                        <strong><?php echo htmlspecialchars($product['ram']); ?></strong>
                                    </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-hdd text-primary me-2 fs-4"></i>
                                    <div>
                                        <small class="text-muted d-block">Storage</small>
                                        <strong><?php echo htmlspecialchars($product['storage']); ?></strong>
                                    </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-camera text-primary me-2 fs-4"></i>
                                    <div>
                                        <small class="text-muted d-block">Camera</small>
                                        <strong><?php echo htmlspecialchars($product['camera']); ?></strong>
                                    </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-battery-full text-primary me-2 fs-4"></i>
                                    <div>
                                        <small class="text-muted d-block">Battery</small>
                                        <strong><?php echo htmlspecialchars($product['battery']); ?></strong>
                                    </div>
                            </div>
                    </div>
                
                <!-- Add to Cart -->
                <form method="POST" action="" class="d-flex gap-3 align-items-center">
                    <div class="input-group" style="width: 150px;">
                        <button type="button" class="btn btn-outline-secondary" onclick="this.parentNode.querySelector('input').stepDown()">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="number" name="quantity" value="1" min="1" class="form-control text-center">
                        <button type="button" class="btn btn-outline-secondary" onclick="this.parentNode.querySelector('input').stepUp()">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg flex-grow-1">
                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </button>
                </form>
            </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
