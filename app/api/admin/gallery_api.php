<?php

/**
 * Admin Gallery API
 * Handles CRUD operations for gallery items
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
include '../../../services/GalleryService.php';

$gallery_service = new GalleryService($conn);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'get_all':
            $category = $_GET['category'] ?? null;
            $active_only = $_GET['active_only'] ?? true;
            $items = $gallery_service->getAllItems($category, $active_only);
            echo json_encode(['success' => true, 'data' => $items]);
            break;

        case 'get':
            $item_id = $_GET['id'] ?? null;
            if (!$item_id) {
                throw new Exception('Item ID required');
            }
            $item = $gallery_service->getItemById($item_id);
            if (!$item) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Item not found']);
                exit;
            }
            echo json_encode(['success' => true, 'data' => $item]);
            break;

        case 'create':
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $category = $_POST['category'] ?? '';
            $image_url = $_POST['image_url'] ?? '';
            $is_featured = isset($_POST['is_featured']) ? 1 : 0;

            $result = $gallery_service->createItem($title, $description, $category, $image_url, $_SESSION['user_id'], $is_featured);
            echo json_encode($result);
            break;

        case 'update':
            $item_id = $_POST['item_id'] ?? null;
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $category = $_POST['category'] ?? '';
            $image_url = $_POST['image_url'] ?? '';

            if (!$item_id) {
                throw new Exception('Item ID required');
            }

            $result = $gallery_service->updateItem($item_id, $title, $description, $category, $image_url);
            echo json_encode($result);
            break;

        case 'delete':
            $item_id = $_POST['item_id'] ?? null;

            if (!$item_id) {
                throw new Exception('Item ID required');
            }

            $result = $gallery_service->deleteItem($item_id);
            echo json_encode($result);
            break;

        case 'toggle_active':
            $item_id = $_POST['item_id'] ?? null;

            if (!$item_id) {
                throw new Exception('Item ID required');
            }

            $result = $gallery_service->toggleActive($item_id);
            echo json_encode($result);
            break;

        case 'toggle_featured':
            $item_id = $_POST['item_id'] ?? null;

            if (!$item_id) {
                throw new Exception('Item ID required');
            }

            $result = $gallery_service->toggleFeatured($item_id);
            echo json_encode($result);
            break;

        case 'get_stats':
            $stats = $gallery_service->getGalleryStats();
            echo json_encode(['success' => true, 'data' => $stats]);
            break;

        case 'get_categories':
            $categories = $gallery_service->getCategories();
            echo json_encode(['success' => true, 'data' => $categories]);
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
