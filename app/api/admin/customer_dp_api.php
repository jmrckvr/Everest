<?php

/**
 * Admin Customer DP API
 * Handles CRUD operations for customer profile images
 */

header('Content-Type: application/json');

// Check admin access
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Admin access required']);
    exit;
}

include '../../../config/db.php';
include '../../../services/CustomerDPService.php';

$customer_dp_service = new CustomerDPService($conn);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'get_all_customers':
            $limit = $_GET['limit'] ?? 50;
            $offset = $_GET['offset'] ?? 0;
            $customers = $customer_dp_service->getAllCustomerDPs($limit, $offset);
            echo json_encode(['success' => true, 'data' => $customers]);
            break;

        case 'search':
            $search_term = $_GET['q'] ?? '';
            if (!$search_term) {
                throw new Exception('Search term required');
            }
            $results = $customer_dp_service->searchCustomers($search_term);
            echo json_encode(['success' => true, 'data' => $results]);
            break;

        case 'get_customer_images':
            $user_id = $_GET['user_id'] ?? null;
            if (!$user_id) {
                throw new Exception('User ID required');
            }
            $images = $customer_dp_service->getCustomerImages($user_id);
            echo json_encode(['success' => true, 'data' => $images]);
            break;

        case 'get_image':
            $image_id = $_GET['id'] ?? null;
            if (!$image_id) {
                throw new Exception('Image ID required');
            }
            $image = $customer_dp_service->getImageById($image_id);
            if (!$image) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Image not found']);
                exit;
            }
            echo json_encode(['success' => true, 'data' => $image]);
            break;

        case 'upload':
            $user_id = $_POST['user_id'] ?? null;
            $image_url = $_POST['image_url'] ?? '';
            $file_name = $_POST['file_name'] ?? null;
            $file_size = $_POST['file_size'] ?? null;
            $mime_type = $_POST['mime_type'] ?? null;

            if (!$user_id || !$image_url) {
                throw new Exception('User ID and image URL required');
            }

            $result = $customer_dp_service->uploadProfileImage($user_id, $image_url, $file_name, $file_size, $mime_type);
            echo json_encode($result);
            break;

        case 'set_primary':
            $image_id = $_POST['image_id'] ?? null;

            if (!$image_id) {
                throw new Exception('Image ID required');
            }

            $result = $customer_dp_service->setAsPrimary($image_id);
            echo json_encode($result);
            break;

        case 'delete':
            $image_id = $_POST['image_id'] ?? null;

            if (!$image_id) {
                throw new Exception('Image ID required');
            }

            $result = $customer_dp_service->deleteImage($image_id);
            echo json_encode($result);
            break;

        case 'get_stats':
            $stats = $customer_dp_service->getStatistics();
            echo json_encode(['success' => true, 'data' => $stats]);
            break;

        case 'get_without_dp':
            $customers = $customer_dp_service->getCustomersWithoutDP();
            echo json_encode(['success' => true, 'data' => $customers]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
