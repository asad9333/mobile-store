<?php
require_once 'includes/header.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email)) $errors[] = "Email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (empty($message)) $errors[] = "Message is required.";
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();
        $stmt->close();
        $success = true;
    }
}
?>

<!-- Contact Page -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-2 fw-bold">Contact Us</h2>
        <p class="text-center text-muted mb-5">We'd love to hear from you. Send us a message!</p>
        
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <?php if ($success): ?>
                    <?php echo showAlert("Thank you for your message! We will get back to you soon."); ?>
                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-primary">
                            <i class="bi bi-house me-2"></i>Back to Home
                        </a>
                    </div>
                <?php else: ?>
                
                <?php if (!empty($errors)): ?>
                    <?php foreach ($errors as $error): ?>
                        <?php echo showAlert($error, 'danger'); ?>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required
                                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-send me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Get in Touch</h5>
                        <div class="mb-3">
                            <i class="bi bi-geo-alt me-2"></i>
                            <span>123 Tech Street, City, Country</span>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-telephone me-2"></i>
                            <span>+1 (555) 123-4567</span>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-envelope me-2"></i>
                            <span>support@mobilestore.com</span>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-clock me-2"></i>
                            <span>Mon - Sat: 9:00 AM - 8:00 PM</span>
                        </div>
                </div>
        </div>
</section>

<?php require_once 'includes/footer.php'; ?>
