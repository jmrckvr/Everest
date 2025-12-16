<?php

/**
 * Admin Contact Messages API
 * Handles CRUD operations for contact messages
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
include '../../../services/ContactService.php';

$contact_service = new ContactService($conn);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'get_all':
            $status = $_GET['status'] ?? null;
            $limit = $_GET['limit'] ?? 50;
            $offset = $_GET['offset'] ?? 0;
            $messages = $contact_service->getAllMessages($status, $limit, $offset);
            echo json_encode(['success' => true, 'data' => $messages]);
            break;

        case 'get':
            $message_id = $_GET['id'] ?? null;
            if (!$message_id) {
                throw new Exception('Message ID required');
            }
            $message = $contact_service->getMessageById($message_id);
            if (!$message) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Message not found']);
                exit;
            }
            echo json_encode(['success' => true, 'data' => $message]);
            break;

        case 'create':
            $sender_name = $_POST['sender_name'] ?? '';
            $sender_email = $_POST['sender_email'] ?? '';
            $subject = $_POST['subject'] ?? '';
            $message = $_POST['message'] ?? '';
            $user_id = $_POST['user_id'] ?? null;

            $result = $contact_service->createMessage($sender_name, $sender_email, $subject, $message, $user_id);
            echo json_encode($result);
            break;

        case 'reply':
            $message_id = $_POST['message_id'] ?? null;
            $reply_text = $_POST['reply'] ?? '';

            if (!$message_id || !$reply_text) {
                throw new Exception('Message ID and reply text required');
            }

            $result = $contact_service->addReply($message_id, $_SESSION['user_id'], $reply_text);
            echo json_encode($result);
            break;

        case 'update_status':
            $message_id = $_POST['message_id'] ?? null;
            $status = $_POST['status'] ?? null;

            if (!$message_id || !$status) {
                throw new Exception('Message ID and status required');
            }

            $result = $contact_service->updateStatus($message_id, $status);
            echo json_encode($result);
            break;

        case 'delete':
            $message_id = $_POST['message_id'] ?? null;

            if (!$message_id) {
                throw new Exception('Message ID required');
            }

            $result = $contact_service->deleteMessage($message_id);
            echo json_encode($result);
            break;

        case 'get_counts':
            $counts = $contact_service->getMessageCounts();
            echo json_encode(['success' => true, 'data' => $counts]);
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
