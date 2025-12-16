<?php
// venues.php - API endpoint for venue operations

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/db.php';
include '../services/VenueService.php';
include 'api_response.php';

$venue_service = new VenueService($conn);
$method = $_SERVER['REQUEST_METHOD'];

// GET requests - Public endpoint
if ($method === 'GET') {
    if (isset($_GET['action'])) {
        // Get single venue
        if ($_GET['action'] === 'get' && isset($_GET['id'])) {
            $venue_id = intval($_GET['id']);
            $venue = $venue_service->getVenueById($venue_id);

            if ($venue) {
                die(ApiResponse::success('Venue retrieved', $venue));
            } else {
                die(ApiResponse::error('Venue not found', 404));
            }
        }

        // Filter by capacity
        if ($_GET['action'] === 'by_capacity') {
            $min = intval($_GET['min'] ?? 0);
            $max = isset($_GET['max']) ? intval($_GET['max']) : null;
            $venues = $venue_service->getVenuesByCapacity($min, $max);
            die(ApiResponse::success('Venues retrieved', $venues));
        }

        // Filter by budget
        if ($_GET['action'] === 'by_budget') {
            $budget = floatval($_GET['budget'] ?? 0);
            $venues = $venue_service->getVenuesByBudget($budget);
            die(ApiResponse::success('Venues retrieved', $venues));
        }

        // Search
        if ($_GET['action'] === 'search') {
            $filters = [];
            if (isset($_GET['search'])) {
                $filters['search'] = $_GET['search'];
            }
            if (isset($_GET['capacity'])) {
                $filters['capacity_min'] = $_GET['capacity'];
            }
            if (isset($_GET['budget'])) {
                $filters['budget_max'] = $_GET['budget'];
            }
            $venues = $venue_service->getAllVenues($filters);
            die(ApiResponse::success('Venues retrieved', $venues));
        }
    }

    // Get all venues
    $venues = $venue_service->getAllVenues();
    die(ApiResponse::success('All venues retrieved', $venues));
}

// POST requests - Create venue (admin only)
if ($method === 'POST') {
    // Check if user is logged in (basic protection)
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        die(ApiResponse::error('Unauthorized', 401));
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        $data = $_POST;
    }

    $result = $venue_service->createVenue($data);

    if ($result['success']) {
        die(ApiResponse::success($result['message'], ['venue_id' => $result['venue_id']], 201));
    } else {
        die(ApiResponse::error($result['message'], 400));
    }
}

// PUT requests - Update venue (admin only)
if ($method === 'PUT') {
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        die(ApiResponse::error('Unauthorized', 401));
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id'])) {
        die(ApiResponse::error('Venue ID is required', 400));
    }

    $result = $venue_service->updateVenue($data['id'], $data);

    if ($result['success']) {
        die(ApiResponse::success($result['message']));
    } else {
        die(ApiResponse::error($result['message'], 400));
    }
}

// DELETE requests - Delete venue (admin only)
if ($method === 'DELETE') {
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        die(ApiResponse::error('Unauthorized', 401));
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id'])) {
        die(ApiResponse::error('Venue ID is required', 400));
    }

    $result = $venue_service->deleteVenue($data['id']);

    if ($result['success']) {
        die(ApiResponse::success($result['message']));
    } else {
        die(ApiResponse::error($result['message'], 400));
    }
}

die(ApiResponse::error('Method not allowed', 405));
