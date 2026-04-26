<?php
require_once 'includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: orders.php');
    exit();
}

$orderId = (int)$_GET['id'];

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, u.name as user_name, u.phone, u.address 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: orders.php');
    exit();
}

$order = $result->fetch_assoc();
$stmt->close();

// Get order items
$stmt = $conn->prepare("
    SELECT oi.*, p.name as product_name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$items = $stmt->get_result();
$stmt->close();
?>

<h2 class="fw-bold mb-4">Order Details</h2>

<div class="row g-4">
    <!-- Order Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-info-circle me-2"></i>Order Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">Order ID</small>
                    <strong>#<?php echo $order['id']; ?></strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Customer Name</small>
                    <strong><?php echo htmlspecialchars($order['user_name']); ?></strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Phone</small>
                    <strong><?php echo htmlspecialchars($order['phone']); ?></strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Address</small>
                    <strong><?php echo nl2br(htmlspecialchars($order['address'])); ?></strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Order Date</small>
                    <strong><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold text-primary fs-4">$<?php echo number_format($order['total_price'], 2); ?></span>
                </div>
        </div>
    
    <!-- Order Items -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-box-seam me-2"></i>Order Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = $items->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="../<?php echo htmlspecialchars($item['image']); ?>" alt="" width="50" height="50" class="me-3 rounded" style="object-fit:cover;">
                                        <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td class="fw-bold">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
        </div>
</div>

<div class="mt-4">
    <a href="orders.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Orders
    </a>
</div>

<?php require_once 'includes/footer.php'; ?>
