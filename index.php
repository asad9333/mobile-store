<?php
require_once 'includes/header.php';

// Get featured products (first 6)
$stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 6");
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Discover the Latest Smartphones</h1>
                <p class="lead mb-4">Explore our premium collection of mobile phones from top brands. Best prices guaranteed with fast delivery.</p>
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Shop Now
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="bi bi-phone display-1 text-primary opacity-25"></i>
            </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Featured Products</h2>
        <div class="row g-4">
            <?php while ($product = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <div class="product-image-wrapper">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             class="card-img-top product-image" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-memory me-1"></i><?php echo htmlspecialchars($product['ram']); ?> | 
                            <i class="bi bi-hdd me-1"></i><?php echo htmlspecialchars($product['storage']); ?>
                        </p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="text-primary fw-bold mb-0">$<?php echo number_format($product['price'], 2); ?></h5>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm">
                                    View Details
                                </a>
                            </div>
                    </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-dark btn-lg">
                View All Products <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Choose Us?</h2>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">
                    <i class="bi bi-truck display-4 text-primary"></i>
                </div>
                <h5>Fast Delivery</h5>
                <p class="text-muted">Free shipping on all orders with quick delivery to your doorstep.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">
                    <i class="bi bi-shield-check display-4 text-primary"></i>
                </div>
                <h5>Secure Payment</h5>
                <p class="text-muted">Your transactions are protected with industry-standard encryption.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-icon mb-3">
                    <i class="bi bi-headset display-4 text-primary"></i>
                </div>
                <h5>24/7 Support</h5>
                <p class="text-muted">Our support team is available round the clock to assist you.</p>
            </div>
    </div>
</section>

<?php
$stmt->close();
require_once 'includes/footer.php';
?>
