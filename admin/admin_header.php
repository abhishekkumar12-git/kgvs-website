<?php
require_once('../config/db.php');
require_once('../includes/functions.php');
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// Get current page name for active sidebar link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KGVS Admin Panel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root { --primary-green: #2d5a27; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .admin-sidebar { 
            min-height: 100vh; 
            background: linear-gradient(135deg, var(--primary-green) 0%, #1e3a1a 100%);
            color: white; 
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
        }
        .admin-sidebar h5 { font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .admin-sidebar .nav-link { 
            color: rgba(255,255,255,0.75); 
            margin-bottom: 5px; 
            padding: 10px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .admin-sidebar .nav-link:hover { 
            color: white; 
            background: rgba(255,255,255,0.1);
            padding-left: 20px;
        }
        .admin-sidebar .nav-link.active { 
            color: white; 
            background: rgba(255,255,255,0.2);
            font-weight: 600;
            border-left: 3px solid #fff;
        }
        .main-content { padding: 30px; }
        .card { 
            border: none; 
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover { transform: translateY(-2px); box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); }
        .stat-card { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
        }
        .stat-card h6 { font-size: 0.9rem; opacity: 0.9; }
        .stat-card h3 { font-size: 2.5rem; font-weight: 700; }
        .stat-card.bg-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.bg-success { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.bg-warning { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.bg-info { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        @media (max-width: 768px) {
            .admin-sidebar { position: relative; }
            .main-content { padding: 15px; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 admin-sidebar p-3 d-none d-md-block">
            <h5 class="text-center mb-4 mt-2"><i class="fas fa-leaf me-2"></i>KGVS Admin</h5>
            <hr class="bg-white-50">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                        <i class="fas fa-chart-line me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage-members.php" class="nav-link <?php echo ($current_page == 'manage-members.php') ? 'active' : ''; ?>">
                        <i class="fas fa-users me-2"></i> Members
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage-gallery.php" class="nav-link <?php echo ($current_page == 'manage-gallery.php') ? 'active' : ''; ?>">
                        <i class="fas fa-images me-2"></i> Gallery
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage-projects.php" class="nav-link <?php echo ($current_page == 'manage-projects.php') ? 'active' : ''; ?>">
                        <i class="fas fa-project-diagram me-2"></i> Projects
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage-news.php" class="nav-link <?php echo ($current_page == 'manage-news.php') ? 'active' : ''; ?>">
                        <i class="fas fa-newspaper me-2"></i> News
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage-trustees.php" class="nav-link <?php echo ($current_page == 'manage-trustees.php') ? 'active' : ''; ?>">
                        <i class="fas fa-handshake me-2"></i> Trustees
                    </a>
                </li>
                <li class="nav-item">
                    <a href="messages.php" class="nav-link <?php echo ($current_page == 'messages.php') ? 'active' : ''; ?>">
                        <i class="fas fa-envelope me-2"></i> Messages
                    </a>
                </li>
                <li class="nav-item mt-5 pt-3 border-top">
                    <a href="logout.php" class="nav-link text-warning">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 main-content">