<?php
require_once 'includes/header.php';

// Get all products
$stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Products Page -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-2 fw-bold">All Products</h2>
        <p class="text-center text-muted mb-5">Browse our complete collection of smartphones</p>
        
        <div class="row g-4">
            <?php while ($product = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <div class="product-image-wrapper">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             class="card-img-top product-image" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text text-muted small flex-grow-1">
                            <?php echo substr(htmlspecialchars($product['description']), 0, 100) . '...'; ?>
                        </p>
                        <div class="product-specs small text-muted mb-3">
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-memory me-1"></i><?php echo htmlspecialchars($product['ram']); ?>
                            </span>
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-hdd me-1"></i><?php echo htmlspecialchars($product['storage']); ?>
                            </span>
                        </div>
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
</section>

<?php
$stmt->close();
require_once 'includes/footer.php';
?>
