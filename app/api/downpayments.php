<?php
session_start();

include '../config/db.php';
include '../config/auth.php';
include '../services/DownpaymentService.php';
include 'api_response.php';

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    sendResponse(false, 'Unauthorized', 401);
    exit();
}

$user = $auth->getCurrentUser();
$user_id = $user['id'];

$downpayment_service = new DownpaymentService($conn);

// Get request method
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? null;

// Handle JSON input
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

if ($method === 'POST') {
    if ($action === 'submit' || isset($input['action']) && $input['action'] === 'submit') {
        // Customer submitting a downpayment
        $booking_id = intval($input['booking_id'] ?? 0);
        $amount = floatval($input['amount'] ?? 0);
        $payment_method = $input['payment_method'] ?? 'bank_transfer';
        $notes = $input['notes'] ?? '';

        // Verify booking belongs to user and is in a valid status for downpayment
        $verify_stmt = $conn->prepare(
            "SELECT id, status, total_price FROM bookings WHERE id = ? AND user_id = ?"
        );
        $verify_stmt->bind_param("ii", $booking_id, $user_id);
        $verify_stmt->execute();
        $result = $verify_stmt->get_result();

        if ($result->num_rows === 0) {
            sendResponse(false, 'Booking not found or access denied', 404);
            exit();
        }

        $booking = $result->fetch_assoc();

        // Check if booking is in a valid status for downpayment (confirmed or completed)
        if (!in_array($booking['status'], ['confirmed', 'completed'])) {
            sendResponse(false, 'Downpayment can only be submitted for confirmed or completed bookings', 400);
            exit();
        }

        // Submit downpayment
        $downpayment_result = $downpayment_service->submitDownpayment(
            $booking_id,
            $user_id,
            $amount,
            $payment_method,
            $notes
        );

        if ($downpayment_result['success']) {
            sendResponse(true, $downpayment_result['message'], 201, [
                'payment_id' => $downpayment_result['payment_id'] ?? null
            ]);
        } else {
            sendResponse(false, $downpayment_result['message'], 400);
        }
        exit();
    }
} elseif ($method === 'GET') {
    if ($action === 'list') {
        // Get downpayments for current user
        $stmt = $conn->prepare(
            "SELECT p.*, 
                    b.event_type, b.event_date, b.status as booking_status,
                    u.name, u.email
             FROM payments p
             JOIN bookings b ON p.booking_id = b.id
             JOIN users u ON p.user_id = u.id
             WHERE p.user_id = ?
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $downpayments = $result->fetch_all(MYSQLI_ASSOC);

        sendResponse(true, 'Downpayments retrieved', 200, ['downpayments' => $downpayments]);
        exit();
    }

    if ($action === 'booking') {
        // Get downpayments for specific booking
        $booking_id = intval($_GET['booking_id'] ?? 0);

        // Verify booking belongs to user
        $verify_stmt = $conn->prepare(
            "SELECT id FROM bookings WHERE id = ? AND user_id = ?"
        );
        $verify_stmt->bind_param("ii", $booking_id, $user_id);
        $verify_stmt->execute();

        if ($verify_stmt->get_result()->num_rows === 0) {
            sendResponse(false, 'Booking not found or access denied', 404);
            exit();
        }

        $stmt = $conn->prepare(
            "SELECT * FROM payments WHERE booking_id = ? AND user_id = ? ORDER BY created_at DESC"
        );
        $stmt->bind_param("ii", $booking_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $downpayments = $result->fetch_all(MYSQLI_ASSOC);

        sendResponse(true, 'Downpayments retrieved', 200, ['downpayments' => $downpayments]);
        exit();
    }
}

// If no valid action
sendResponse(false, 'Invalid request', 400);
