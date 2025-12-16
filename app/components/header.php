<?php

/**
 * Header Component
 * Renders the page header with navigation
 * 
 * Usage: <?php include 'header.php'; ?>
 */

$current_page = basename($_SERVER['PHP_SELF'], '.php');
$pages = [
    'User_Homepage' => 'Home',
    'directory' => 'Directory',
    'Packages' => 'Packages',
    'Catering_Services' => 'Catering',
    'Contact' => 'Contact',
    'Gallery' => 'Gallery',
    'Book' => 'Book',
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Everest Event Management System - Wedding & Debut Planning" />
    <link rel="stylesheet" href="/public/css/style.css" />
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - Everest' : 'Everest Event Management'; ?></title>
</head>

<body>

    <header>
        <div class="header-wrapper">
            <!-- Brand -->
            <a href="/" class="brand">
                <img src="/public/images/logos/everest_logo.png" alt="Everest Logo" class="brand-logo-img">
                <div class="brand-name">Everest</div>
            </a>

            <!-- Mobile Menu Toggle -->
            <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Navigation Menu -->
            <nav class="nav-menu" id="navMenu">
                <?php foreach ($pages as $file => $label): ?>
                    <a href="/<?php echo htmlspecialchars($file); ?>" class="<?php echo $current_page === $file ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($label); ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Search Bar -->
            <div class="search-bar">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="search" placeholder="Search..." aria-label="Search" />
            </div>

            <!-- Right Actions -->
            <div class="header-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Logged In -->
                    <a href="/Book" class="btn-primary">Book Now</a>

                    <div class="account-menu" id="accountMenu">
                        <button class="account-toggle" id="accountToggle">
                            <span><?php echo htmlspecialchars($_SESSION['name'] ?? 'Account'); ?></span>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        </button>
                        <div class="dropdown-menu">
                            <?php
                            $user_email = $_SESSION['email'] ?? '';
                            $is_admin = strpos(strtolower($user_email), 'admin') !== false || ($_SESSION['role'] ?? '') === 'admin';
                            if ($is_admin):
                            ?>
                                <a href="/AdminDashboard" style="font-weight: 700; color: #1A1738; border-bottom: 2px solid #C1D1D9 !important;">📊 Admin Dashboard</a>
                            <?php endif; ?>
                            <a href="/Account">My Account</a>
                            <a href="/logout">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Not Logged In -->
                    <a href="/Login" class="btn-secondary">Login</a>
                    <a href="/Register" class="btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <script>
        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('open');
        });

        // Account dropdown toggle
        document.getElementById('accountToggle').addEventListener('click', function() {
            document.getElementById('accountMenu').classList.toggle('open');
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            const accountMenu = document.getElementById('accountMenu');
            if (accountMenu && !accountMenu.contains(event.target)) {
                accountMenu.classList.remove('open');
            }
        });
    </script>