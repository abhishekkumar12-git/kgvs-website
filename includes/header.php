<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KGVS Latehar | Empowering Rural Jharkhand</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>assets/images/logo.png">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .navbar-brand img { height: 50px; }
        .bg-kgvs { background-color: #2d5a27 !important; }
        .text-kgvs { color: #2d5a27 !important; }
        .btn-kgvs { background-color: #f4b41a; color: #000; border: none; font-weight: 600; }
        .btn-kgvs:hover { background-color: #d39e15; }
        .dropdown-item:active { background-color: #2d5a27; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>index.php">
            <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Logo">
            <div class="ms-2">
                <div class="fw-bold text-kgvs lh-1">KGVS</div>
                <small class="text-muted d-none d-sm-block" style="font-size: 10px;">LATEHAR, JHARKHAND</small>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>about.php">About</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Programs</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>program-details.php?slug=agriculture-development">Agriculture</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>program-details.php?slug=women-shg">Women Empowerment</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>program-details.php?slug=skill-development">Skill Development</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>projects.php">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
            </ul>
            <div class="ms-lg-3 d-flex gap-2">
                <a href="<?php echo BASE_URL; ?>member/login.php" class="btn btn-outline-success btn-sm">Member Login</a>
                <a href="<?php echo BASE_URL; ?>admin/login.php" class="btn btn-outline-secondary btn-sm">Admin Login</a>
                <a href="<?php echo BASE_URL; ?>member/register.php" class="btn btn-kgvs btn-sm">Join Us</a>
            </div>
        </div>
    </div>
</nav>
<div id="main-content" style="flex: 1;">