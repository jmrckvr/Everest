<?php

/**
 * Admin Header Component
 * Dedicated admin-only navigation and layout
 * Includes links to all admin functions
 */

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /Login');
    exit;
}

// Determine if we're in the admin subdirectory (admin/GalleryAdmin.php, etc.)
// or in the main pages directory (AdminDashboard.php)
$current_file = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$is_in_admin_subdir = ($current_dir === 'admin');

// Generate base path for navigation links
$admin_base_path = $is_in_admin_subdir ? '' : 'admin/';
$dashboard_path = $is_in_admin_subdir ? '../AdminDashboard.php' : 'AdminDashboard.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($page_title ?? 'Admin Dashboard'); ?> — Everest</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --primary: #1A73E8;
            --primary-dark: #1565C0;
            --success: #00BFA6;
            --warning: #ff9800;
            --danger: #E63946;
            --bg: #f5f8fe;
            --text: #0d1117;
            --muted: #5b6775;
            --border: #e6ecf7;
            --admin-bg: #0f1423;
            --admin-text: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
            width: 100%;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        /* ===== ADMIN HEADER ===== */
        .admin-header {
            background: linear-gradient(135deg, var(--admin-bg) 0%, #1a1f3a 100%);
            color: var(--admin-text);
            padding: 1rem 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-header-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: var(--admin-text);
            font-weight: 700;
            font-size: 1.3rem;
        }

        .admin-brand:hover {
            color: var(--primary);
        }

        .admin-brand img {
            width: 44px;
            height: 44px;
            border-radius: 8px;
        }

        /* ===== ADMIN NAV ===== */
        .admin-nav {
            display: flex;
            gap: 0;
            list-style: none;
            flex: 1;
            margin: 0;
            padding: 0;
        }

        .admin-nav li {
            position: relative;
        }

        .admin-nav a {
            display: block;
            padding: 1rem 1.2rem;
            color: var(--admin-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.08);
            border-bottom-color: var(--primary);
            color: var(--primary);
        }

        .admin-nav a.active {
            background: rgba(26, 115, 232, 0.15);
            border-bottom-color: var(--primary);
            color: var(--primary);
        }

        /* ===== ADMIN USER MENU ===== */
        .admin-user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.25rem;
        }

        .user-name {
            font-weight: 600;
            color: var(--admin-text);
        }

        .user-email {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .logout-btn {
            background: var(--danger);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: #c41e3a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(230, 57, 70, 0.3);
        }

        /* ===== MAIN CONTENT ===== */
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .admin-header-wrapper {
                gap: 1rem;
                flex-wrap: wrap;
            }

            .admin-nav {
                order: 3;
                width: 100%;
                flex-wrap: wrap;
            }

            .admin-nav a {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }

            .admin-user-menu {
                flex-direction: column;
                align-items: flex-end;
                gap: 0.5rem;
            }

            .user-info {
                align-items: flex-end;
            }

            .admin-container {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <header class="admin-header">
        <div class="admin-header-wrapper">
            <!-- Admin Brand -->
            <a href="<?php echo $dashboard_path; ?>" class="admin-brand">
                <img src="/public/images/logos/everest_logo.png" alt="Everest logo" />
                <span>ADMIN PANEL</span>
            </a>

            <!-- Admin Navigation -->
            <nav>
                <ul class="admin-nav">
                    <li><a href="/AdminDashboard" class="<?php echo ($current_file === 'AdminDashboard.php') ? 'active' : ''; ?>">Dashboard</a></li>
                    <li><a href="/ContactAdmin" class="<?php echo (strpos($current_file, 'ContactAdmin.php') !== false) ? 'active' : ''; ?>">Messages</a></li>
                    <li><a href="/GalleryAdmin" class="<?php echo (strpos($current_file, 'GalleryAdmin.php') !== false) ? 'active' : ''; ?>">Gallery</a></li>
                    <li><a href="/PendingBookingsAdmin" class="<?php echo (strpos($current_file, 'PendingBookingsAdmin.php') !== false) ? 'active' : ''; ?>">Bookings</a></li>
                    <li><a href="/CustomerDPAdmin" class="<?php echo (strpos($current_file, 'CustomerDPAdmin.php') !== false) ? 'active' : ''; ?>">Customer DP</a></li>
                </ul>
            </nav>

            <!-- User Menu -->
            <div class="admin-user-menu">
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></div>
                    <div class="user-email"><?php echo htmlspecialchars($_SESSION['email'] ?? 'admin@everest.com'); ?></div>
                </div>
                <a href="/logout" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <main class="admin-container">