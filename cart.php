<?php
require_once 'includes/header.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $productId => $quantity) {
            $quantity = (int)$quantity;
            if ($quantity > 0) {
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$productId]);
            }
        }
    }
    
    if (isset($_POST['remove_item']) && isset($_POST['product_id'])) {
        $productId = (int)$_POST['product_id'];
        unset($_SESSION['cart'][$productId]);
    }
}

// Calculate totals
$subtotal = 0;
$cartItems = [];
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $itemTotal = $item['price'] * $item['quantity'];
        $subtotal += $itemTotal;
        $cartItems[] = $item;
    }
}
$shipping = $subtotal > 0 ? 10.00 : 0;
$total = $subtotal + $shipping;
?>

<!-- Cart Page -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Shopping Cart</h2>
        
        <?php if (empty($cartItems)): ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h4 class="mt-4 text-muted">Your cart is empty</h4>
            <p class="text-muted">Browse our products and add items to your cart.</p>
            <a href="products.php" class="btn btn-primary btn-lg mt-3">
                <i class="bi bi-grid-3x3-gap me-2"></i>Continue Shopping
            </a>
        </div>
        <?php else: ?>
        <form method="POST" action="">
            <div class="row g-4">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <?php foreach ($cartItems as $item): 
                                $itemTotal = $item['price'] * $item['quantity'];
                            ?>
                            <div class="row align-items-center mb-4 pb-4 border-bottom">
                                <div class="col-md-2">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                         class="img-fluid rounded" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         style="max-height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <small class="text-muted">$<?php echo number_format($item['price'], 2); ?> each</small>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group input-group-sm">
                                        <button type="button" class="btn btn-outline-secondary" onclick="this.parentNode.querySelector('input').stepDown(); this.form.submit();">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="0" class="form-control text-center">
                                        <button type="button" class="btn btn-outline-secondary" onclick="this.parentNode.querySelector('input').stepUp(); this.form.submit();">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                <div class="col-md-2 text-end">
                                    <h6 class="fw-bold mb-0">$<?php echo number_format($itemTotal, 2); ?></h6>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="submit" name="remove_item" class="btn btn-link text-danger p-0" onclick="return confirm('Remove this item?')">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="submit" name="update_cart" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Update Cart
                                </button>
                                <a href="products.php" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                                </a>
                            </div>
                    </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Order Summary</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal</span>
                                <span>$<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Shipping</span>
                                <span>$<?php echo number_format($shipping, 2); ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold text-primary fs-5">$<?php echo number_format($total, 2); ?></span>
                            </div>
                            <a href="checkout.php" class="btn btn-primary w-100 btn-lg">
                                <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                            </a>
                        </div>
                </div>
        </form>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
