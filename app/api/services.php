<?php
// services.php - API endpoint for service/package operations

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php';
include '../services/ServiceManager.php';
include 'api_response.php';

$service_manager = new ServiceManager($conn);
$method = $_SERVER['REQUEST_METHOD'];

// GET requests - Public endpoint
if ($method === 'GET') {
    if (isset($_GET['action'])) {
        // Get single service
        if ($_GET['action'] === 'get' && isset($_GET['id'])) {
            $service_id = intval($_GET['id']);
            $service = $service_manager->getServiceById($service_id);

            if ($service) {
                die(ApiResponse::success('Service retrieved', $service));
            } else {
                die(ApiResponse::error('Service not found', 404));
            }
        }

        // Get services by category
        if ($_GET['action'] === 'by_category' && isset($_GET['category'])) {
            $category = $_GET['category'];
            $services = $service_manager->getServicesByName($category);
            die(ApiResponse::success('Services retrieved', $services));
        }

        // Get services by price range
        if ($_GET['action'] === 'by_price') {
            $min = floatval($_GET['min'] ?? 0);
            $max = floatval($_GET['max'] ?? 100000);
            $services = $service_manager->getServicesByPrice($min, $max);
            die(ApiResponse::success('Services retrieved', $services));
        }

        // Get all categories
        if ($_GET['action'] === 'categories') {
            $categories = $service_manager->getCategories();
            die(ApiResponse::success('Categories retrieved', $categories));
        }

        // Get services grouped by category
        if ($_GET['action'] === 'grouped') {
            $services = $service_manager->getServicesByCategory();
            die(ApiResponse::success('Services retrieved', $services));
        }
    }

    // Get all services, optionally filtered by category
    $category = $_GET['category'] ?? null;
    $services = $service_manager->getAllServices($category);
    die(ApiResponse::success('All services retrieved', $services));
}

// POST requests - Create service (admin only)
if ($method === 'POST') {
    // Check if user is logged in (basic protection)
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        die(ApiResponse::error('Unauthorized', 401));
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        $data = $_POST;
    }

    $result = $service_manager->createService($data);

    if ($result['success']) {
        die(ApiResponse::success($result['message'], ['service_id' => $result['service_id']], 201));
    } else {
        die(ApiResponse::error($result['message'], 400));
    }
}

// PUT requests - Update service (admin only)
if ($method === 'PUT') {
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        die(ApiResponse::error('Unauthorized', 401));
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id'])) {
        die(ApiResponse::error('Service ID is required', 400));
    }

    $result = $service_manager->updateService($data['id'], $data);

    if ($result['success']) {
        die(ApiResponse::success($result['message']));
    } else {
        die(ApiResponse::error($result['message'], 400));
    }
}

// DELETE requests - Delete service (admin only)
if ($method === 'DELETE') {
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        die(ApiResponse::error('Unauthorized', 401));
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id'])) {
        die(ApiResponse::error('Service ID is required', 400));
    }

    $result = $service_manager->deleteService($data['id']);

    if ($result['success']) {
        die(ApiResponse::success($result['message']));
    } else {
        die(ApiResponse::error($result['message'], 400));
    }
}

die(ApiResponse::error('Method not allowed', 405));
