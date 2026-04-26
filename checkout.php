<?php
require_once 'includes/header.php';

// Redirect if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    redirect('cart.php');
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$total += 10; // Shipping

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    // Validation
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($phone)) $errors[] = "Phone is required.";
    if (empty($address)) $errors[] = "Address is required.";
    
    if (empty($errors)) {
        // Insert user
        $stmt = $conn->prepare("INSERT INTO users (name, phone, address) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $phone, $address);
        $stmt->execute();
        $userId = $stmt->insert_id;
        $stmt->close();
        
        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
        $stmt->bind_param("id", $userId, $total);
        $stmt->execute();
        $orderId = $stmt->insert_id;
        $stmt->close();
        
        // Insert order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $item) {
            $stmt->bind_param("iiid", $orderId, $item['id'], $item['quantity'], $item['price']);
            $stmt->execute();
        }
        $stmt->close();
        
        // Clear cart
        unset($_SESSION['cart']);
        $success = true;
    }
}
?>

<!-- Checkout Page -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Checkout</h2>
        
        <?php if ($success): ?>
        <div class="text-center py-5">
            <i class="bi bi-check-circle-fill display-1 text-success"></i>
            <h3 class="mt-4 fw-bold">Order Placed Successfully!</h3>
            <p class="text-muted">Thank you for your purchase. We will contact you soon.</p>
            <a href="index.php" class="btn btn-primary btn-lg mt-3">
                <i class="bi bi-house me-2"></i>Back to Home
            </a>
        </div>
        <?php else: ?>
        
        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <?php echo showAlert($error, 'danger'); ?>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Checkout Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">Shipping Information</h5>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required 
                                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Shipping Address *</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-bag-check me-2"></i>Place Order
                            </button>
                        </form>
                    </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">Order Summary</h5>
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">
                                <?php echo htmlspecialchars($item['name']); ?> 
                                <small>(x<?php echo $item['quantity']; ?>)</small>
                            </span>
                            <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Shipping</span>
                            <span>$10.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-primary fs-5">$<?php echo number_format($total, 2); ?></span>
                        </div>
                </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
