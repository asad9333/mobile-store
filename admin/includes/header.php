<?php
require_once __DIR__ . '/../../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Get current page
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Mobile Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="admin-sidebar d-flex flex-column p-3">
            <a href="index.php" class="d-flex align-items-center mb-4 text-white text-decoration-none">
                <i class="bi bi-phone-fill fs-4 me-2"></i>
                <span class="fs-5 fw-bold">Mobile Store</span>
            </a>
            
            <ul class="nav flex-column mb-auto">
                <li class="nav-item mb-1">
                    <a href="index.php" class="sidebar-link <?php echo $currentPage == 'index' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a href="products.php" class="sidebar-link <?php echo $currentPage == 'products' ? 'active' : ''; ?>">
                        <i class="bi bi-box-seam me-2"></i>Products
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a href="orders.php" class="sidebar-link <?php echo $currentPage == 'orders' ? 'active' : ''; ?>">
                        <i class="bi bi-cart-check me-2"></i>Orders
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a href="users.php" class="sidebar-link <?php echo $currentPage == 'users' ? 'active' : ''; ?>">
                        <i class="bi bi-people me-2"></i>Users
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a href="contacts.php" class="sidebar-link <?php echo $currentPage == 'contacts' ? 'active' : ''; ?>">
                        <i class="bi bi-envelope me-2"></i>Contacts
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a href="admins.php" class="sidebar-link <?php echo $currentPage == 'admins' ? 'active' : ''; ?>">
                        <i class="bi bi-shield-lock me-2"></i>Admins
                    </a>
                </li>
            </ul>
            
            <hr class="text-white-50">
            
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i>
                    <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                    <li><a class="dropdown-item" href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>View Site</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
                </ul>
            </div>
        </nav>
        
        <!-- Main Content -->
        <div class="admin-main flex-grow-1 bg-light">
            <div class="container-fluid p-4">
