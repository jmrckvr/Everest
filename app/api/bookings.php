<?php
// bookings.php - API endpoint for booking operations

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php';
include '../services/BookingService.php';
include 'api_response.php';

// Check authentication
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    die(ApiResponse::error('Unauthorized access', 401));
}

$booking_service = new BookingService($conn);
$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

// GET requests
if ($method === 'GET') {
    if (isset($_GET['action'])) {
        // Get single booking
        if ($_GET['action'] === 'get' && isset($_GET['id'])) {
            $booking_id = intval($_GET['id']);
            $booking = $booking_service->getBookingById($booking_id, $user_id);

            if ($booking) {
                die(ApiResponse::success('Booking retrieved', $booking));
            } else {
                die(ApiResponse::error('Booking not found', 404));
            }
        }

        // Get booking stats
        if ($_GET['action'] === 'stats') {
            $stats = $booking_service->getBookingStats($user_id);
            die(ApiResponse::success('Booking stats', $stats));
        }
    }

    // Get all user bookings
    $status = $_GET['status'] ?? null;
    $bookings = $booking_service->getUserBookings($user_id, $status);
    die(ApiResponse::success('Bookings retrieved', $bookings));
}

// POST requests - Create booking or cancel
if ($method === 'POST') {
    // Get action
    $action = $_POST['action'] ?? $_GET['action'] ?? null;

    // Try to get JSON data first, then fallback to POST/GET
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        $data = array_merge($_POST, $_GET);
    }

    // Handle create_booking
    if ($action === 'create_booking' || (!$action && isset($data['event_date']))) {
        // Prepare booking data
        $booking_data = [
            'event_type' => $data['event_type'] ?? 'wedding',
            'event_date' => $data['event_date'] ?? null,
            'guest_count' => intval($data['guest_count'] ?? 1),
            'venue_id' => intval($data['venue_id'] ?? 0),
            'special_requests' => $data['special_requests'] ?? '',
            'services' => []
        ];

        // Parse services
        if (isset($data['services'])) {
            if (is_string($data['services'])) {
                $booking_data['services'] = json_decode($data['services'], true) ?? [];
            } else {
                $booking_data['services'] = is_array($data['services']) ? $data['services'] : [];
            }
        }

        // Validate required fields
        if (!$booking_data['event_date']) {
            die(ApiResponse::error('Event date is required', 400));
        }

        $result = $booking_service->createBooking($user_id, $booking_data);

        if ($result['success']) {
            die(ApiResponse::success($result['message'], [
                'booking_id' => $result['booking_id'],
                'total_cost' => $result['total_cost']
            ], 201));
        } else {
            die(ApiResponse::error($result['message'], 400));
        }
    }

    // Handle cancel_booking
    if ($action === 'cancel_booking') {
        $booking_id = intval($data['booking_id'] ?? 0);
        if (!$booking_id) {
            die(ApiResponse::error('Booking ID is required', 400));
        }

        $result = $booking_service->cancelBooking($booking_id, $user_id);

        if ($result['success']) {
            die(ApiResponse::success($result['message']));
        } else {
            die(ApiResponse::error($result['message'], 400));
        }
    }

    // Handle update_profile
    if ($action === 'update_profile') {
        $first_name = trim($data['first_name'] ?? '');
        $last_name = trim($data['last_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');

        // Validate required fields
        if (!$first_name || !$last_name || !$email) {
            die(ApiResponse::error('First name, last name, and email are required', 400));
        }

        // Combine names for the 'name' field
        $full_name = $first_name . ' ' . $last_name;

        // Update user in database
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssi", $full_name, $email, $phone, $user_id);

        if ($stmt->execute()) {
            // Update session variables
            $_SESSION['first_name'] = $first_name;
            $_SESSION['last_name'] = $last_name;
            $_SESSION['email'] = $email;
            $_SESSION['phone'] = $phone;

            die(ApiResponse::success('Profile updated successfully'));
        } else {
            die(ApiResponse::error('Failed to update profile: ' . $conn->error, 400));
        }
    }

    die(ApiResponse::error('Invalid action', 400));
}

// PUT requests - Update booking
if ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        die(ApiResponse::error('Invalid request data', 400));
    }

    if (isset($data['action'])) {
        $booking_id = $data['booking_id'] ?? null;

        if (!$booking_id) {
            die(ApiResponse::error('Booking ID is required', 400));
        }

        // Update status
        if ($data['action'] === 'update_status') {
            if (!isset($data['status'])) {
                die(ApiResponse::error('Status is required', 400));
            }
            $result = $booking_service->updateBookingStatus($booking_id, $data['status']);
            die(ApiResponse::success($result['message']) ?: ApiResponse::error($result['message'], 400));
        }

        // Update special requests
        if ($data['action'] === 'update_requests') {
            $special_requests = $data['special_requests'] ?? '';
            $result = $booking_service->updateSpecialRequests($booking_id, $special_requests, $user_id);
            die($result['success'] ? ApiResponse::success($result['message']) : ApiResponse::error($result['message'], 400));
        }
    }

    die(ApiResponse::error('Invalid action', 400));
}

// DELETE requests - Cancel booking
if ($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['booking_id'])) {
        die(ApiResponse::error('Booking ID is required', 400));
    }

    $result = $booking_service->cancelBooking($data['booking_id'], $user_id);

    if ($result['success']) {
        die(ApiResponse::success($result['message']));
    } else {
        die(ApiResponse::error($result['message'], 400));
    }
}

die(ApiResponse::error('Method not allowed', 405));
