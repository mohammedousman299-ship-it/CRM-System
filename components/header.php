<?php 
require_once __DIR__ . '/../database.php';
requireLogin();

$current_page = basename($_SERVER['PHP_SELF']);

// Fetch user data for header
$user_id = $_SESSION['user_id'] ?? 0;
$stmt = $pdo->prepare("SELECT profile_pic FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$header_user = $stmt->fetch(PDO::FETCH_ASSOC);
$user_pic = $header_user['profile_pic'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM System</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js for reports -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-address-card"></i> CRM System
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
                <a href="customers.php" class="nav-item <?= $current_page == 'customers.php' || $current_page == 'customer_details.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i> Customers
                </a>
                <a href="interactions.php" class="nav-item <?= $current_page == 'interactions.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-comments"></i> Interaction Logs
                </a>
                <a href="reports.php" class="nav-item <?= $current_page == 'reports.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-invoice"></i> Reports
                </a>
            </nav>
            <div style="padding: 24px; margin-top: auto;">
                <a href="logout.php" class="nav-item text-muted">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <div>
                    <!-- Breadcrumbs or Search could go here -->
                </div>
                <div style="display: flex; align-items: center; gap: 16px;">
                    <span style="font-weight: 500; color: var(--text-muted);">Hi, <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></span>
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: bold; overflow: hidden; border: 2px solid var(--border);">
                        <?php if ($user_pic && file_exists(__DIR__ . '/../' . $user_pic)): ?>
                            <img src="<?= htmlspecialchars($user_pic) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </header>
