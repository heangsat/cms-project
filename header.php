<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global News Portal - CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* Global Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Selection Style */
        ::selection {
            background: #ffc107;
            color: #000;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        .nav-link {
            font-weight: 500;
            transition: color 0.2s ease;
            position: relative;
        }
        .nav-link:hover {
            color: #ffc107 !important;
        }
        .nav-link.active {
            font-weight: 700;
            color: #ffc107 !important;
        }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #ffc107;
        }
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(33, 37, 41, 0.95) !important;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .search-box {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            padding: 5px 15px;
            color: white;
        }
        .search-box:focus {
            background: rgba(255,255,255,0.2);
            border-color: #ffc107;
            color: white;
            outline: none;
        }

        /* Global Hover Effects */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
        }
        .hover-shadow {
            transition: all 0.3s ease;
        }
        .hover-shadow:hover {
            transform: translateY(-3px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
        }

        /* Card Image Zoom Effect */
        .card-img-zoom {
            overflow: hidden;
        }
        .card-img-zoom img {
            transition: transform 0.4s ease;
        }
        .card-img-zoom:hover img {
            transform: scale(1.08);
        }

        /* Loading Skeleton Animation */
        @keyframes shimmer {
            0% { background-position: -200px 0; }
            100% { background-position: 200px 0; }
        }
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200px 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 4px;
        }

        /* Fade In Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fade-in-up {
            animation: fadeInUp 0.5s ease forwards;
        }
        .fade-in-up:nth-child(2) { animation-delay: 0.1s; }
        .fade-in-up:nth-child(3) { animation-delay: 0.2s; }
        .fade-in-up:nth-child(4) { animation-delay: 0.3s; }

        /* Responsive Image Containers */
        .img-responsive {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Card Consistent Heights */
        .card-equal-height {
            display: flex;
            flex-direction: column;
        }
        .card-equal-height .card-body {
            flex: 1;
        }

        /* Badge Pulse Effect for Live */
        .badge-live {
            animation: pulse-live 1.5s ease-in-out infinite;
        }
        @keyframes pulse-live {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        /* Mobile Optimizations */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.2rem;
            }
            .display-4 {
                font-size: 2rem;
            }
            .display-5 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand text-warning" href="home.php">
            <i class="bi bi-broadcast me-2"></i>Global News
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'home.php') ? 'active text-warning' : ''; ?>" href="home.php">
                        <i class="bi bi-house-door me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo ($current_page == 'sport.php' || $current_page == 'entertainment.php') ? 'active text-warning' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-newspaper me-1"></i>Categories
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="sport.php">
                            <i class="bi bi-trophy me-2 text-warning"></i>Sport
                        </a></li>
                        <li><a class="dropdown-item" href="entertainment.php">
                            <i class="bi bi-film me-2 text-danger"></i>Entertainment
                        </a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active text-warning' : ''; ?>" href="about.php">
                        <i class="bi bi-info-circle me-1"></i>About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active text-warning' : ''; ?>" href="contact.php">
                        <i class="bi bi-envelope me-1"></i>Contact
                    </a>
                </li>
            </ul>
            <form class="d-flex me-3" role="search">
                <input class="search-box form-control me-2" type="search" placeholder="Search articles..." aria-label="Search">
                <button class="btn btn-warning btn-sm" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <a href="admin.php" class="btn btn-outline-warning btn-sm">
                <i class="bi bi-gear me-1"></i>Admin
            </a>
        </div>
    </div>
</nav>
<div class="container mt-4">
