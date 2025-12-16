<?php
// BookingService.php - Handle all booking operations

class BookingService
{
    private $conn;

    public function __construct($database_connection)
    {
        $this->conn = $database_connection;
    }

    /**
     * Create a new booking
     * @param int $user_id
     * @param array $booking_data (event_type, event_date, event_time, venue_id, guest_count, budget, special_requests, services[])
     * @return array Result with success status and booking_id or error message
     */
    public function createBooking($user_id, $booking_data)
    {
        // Validate required fields
        $required_fields = ['event_type', 'event_date'];
        foreach ($required_fields as $field) {
            if (empty($booking_data[$field])) {
                return ['success' => false, 'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required'];
            }
        }

        // Validate date is in future
        $event_date = strtotime($booking_data['event_date']);
        if ($event_date < strtotime('today')) {
            return ['success' => false, 'message' => 'Event date must be in the future'];
        }

        // Prepare booking data
        $event_type = $booking_data['event_type'];
        $event_date = $booking_data['event_date'];
        $event_time = $booking_data['event_time'] ?? '10:00:00';  // Default to 10 AM if not provided
        $start_time = $event_time;
        $end_time = date('H:i:s', strtotime($start_time . ' +4 hours'));  // Default to 4 hours duration
        $venue_id = !empty($booking_data['venue_id']) ? intval($booking_data['venue_id']) : null;
        $guest_count = intval($booking_data['guest_count'] ?? 50);
        $budget = floatval($booking_data['budget'] ?? 0);
        $special_requests = $booking_data['special_requests'] ?? '';
        $selected_services = $booking_data['services'] ?? [];

        // Validate venue_id is required
        if (!$venue_id) {
            return ['success' => false, 'message' => 'Venue is required'];
        }

        // Start transaction
        $this->conn->begin_transaction();

        try {
            // Insert booking
            $stmt = $this->conn->prepare(
                "INSERT INTO bookings (user_id, venue_id, event_type, event_date, start_time, end_time, guest_count, budget, special_requests, status, total_price) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 0)"
            );

            $stmt->bind_param("iissssiis", $user_id, $venue_id, $event_type, $event_date, $start_time, $end_time, $guest_count, $budget, $special_requests);

            if (!$stmt->execute()) {
                $this->conn->rollback();
                return ['success' => false, 'message' => 'Error creating booking: ' . $this->conn->error];
            }

            $booking_id = $stmt->insert_id;
            $total_cost = 0;

            // Add selected services
            if (!empty($selected_services)) {
                foreach ($selected_services as $service_id) {
                    $service_id = intval($service_id);
                    if (!$this->addServiceToBooking($booking_id, $service_id, $total_cost)) {
                        $this->conn->rollback();
                        return ['success' => false, 'message' => 'Error adding services to booking'];
                    }
                }
            }

            // If venue was selected, add venue cost (assuming 4-hour default duration)
            if ($venue_id) {
                $venue_stmt = $this->conn->prepare("SELECT price_per_hour FROM venues WHERE id = ?");
                $venue_stmt->bind_param("i", $venue_id);
                $venue_stmt->execute();
                $venue_result = $venue_stmt->get_result();
                if ($venue_row = $venue_result->fetch_assoc()) {
                    $venue_cost = $venue_row['price_per_hour'] * 4; // 4-hour default
                    $total_cost += $venue_cost;
                }
                $venue_stmt->close();
            }

            // Update booking with total cost and downpayment
            $downpayment_amount = $total_cost * 0.30; // 30% downpayment
            $update_stmt = $this->conn->prepare("UPDATE bookings SET total_price = ?, downpayment_amount = ?, payment_status = 'pending' WHERE id = ?");
            $update_stmt->bind_param("ddi", $total_cost, $downpayment_amount, $booking_id);
            $update_stmt->execute();

            // Create payment record
            $this->createPayment($booking_id, $user_id, $total_cost);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Booking created successfully',
                'booking_id' => $booking_id,
                'total_cost' => $total_cost,
                'downpayment_amount' => $downpayment_amount,
                'remaining_balance' => $total_cost - $downpayment_amount
            ];
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Add service to booking and update total cost
     * @param int $booking_id
     * @param int $service_id
     * @param float $total_cost (passed by reference, will be updated)
     */
    private function addServiceToBooking($booking_id, $service_id, &$total_cost)
    {
        $price_stmt = $this->conn->prepare("SELECT price FROM services WHERE id = ?");
        $price_stmt->bind_param("i", $service_id);
        $price_stmt->execute();
        $price_result = $price_stmt->get_result();

        if ($price_result->num_rows > 0) {
            $price_row = $price_result->fetch_assoc();
            $unit_price = $price_row['price'];
            $quantity = 1;
            $total_price = $unit_price * $quantity;
            $total_cost += $total_price;

            $service_stmt = $this->conn->prepare("INSERT INTO booking_services (booking_id, service_id, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)");
            $service_stmt->bind_param("iiidd", $booking_id, $service_id, $quantity, $unit_price, $total_price);
            return $service_stmt->execute();
        }
        return false;
    }

    /**
     * Get user's bookings
     * @param int $user_id
     * @param string $status (optional filter)
     * @return array List of bookings with services
     */
    public function getUserBookings($user_id, $status = null)
    {
        if ($status) {
            $query = "SELECT id, event_type, event_date, start_time, end_time, venue_id, guest_count, budget, special_requests, status, total_price, downpayment_amount, payment_status, created_at 
                      FROM bookings 
                      WHERE user_id = ? AND status = ? 
                      ORDER BY event_date DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("is", $user_id, $status);
        } else {
            $query = "SELECT id, event_type, event_date, start_time, end_time, venue_id, guest_count, budget, special_requests, status, total_price, downpayment_amount, payment_status, created_at 
                      FROM bookings 
                      WHERE user_id = ? 
                      ORDER BY event_date DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $user_id);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $bookings = [];

        while ($row = $result->fetch_assoc()) {
            // Get services for this booking
            $row['services'] = $this->getBookingServices($row['id']);
            $row['venue'] = $this->getVenueInfo($row['venue_id']);
            $bookings[] = $row;
        }

        return $bookings;
    }

    /**
     * Get single booking by ID with all details
     * @param int $booking_id
     * @param int $user_id (verify ownership)
     * @return array|null Booking details or null if not found
     */
    public function getBookingById($booking_id, $user_id = null)
    {
        $query = "SELECT * FROM bookings WHERE id = ?";
        if ($user_id) {
            $query .= " AND user_id = ?";
        }

        $stmt = $this->conn->prepare($query);
        if ($user_id) {
            $stmt->bind_param("ii", $booking_id, $user_id);
        } else {
            $stmt->bind_param("i", $booking_id);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $booking = $result->fetch_assoc();
            $booking['services'] = $this->getBookingServices($booking_id);
            $booking['venue'] = $this->getVenueInfo($booking['venue_id']);
            $booking['payment'] = $this->getPaymentInfo($booking_id);
            return $booking;
        }

        return null;
    }

    /**
     * Get services attached to a booking
     */
    private function getBookingServices($booking_id)
    {
        $query = "SELECT bs.id, s.id as service_id, s.name, s.category, bs.unit_price, bs.quantity, bs.total_price
                  FROM booking_services bs
                  JOIN services s ON bs.service_id = s.id
                  WHERE bs.booking_id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $services = [];
        while ($row = $result->fetch_assoc()) {
            $services[] = $row;
        }

        return $services;
    }

    /**
     * Get venue information
     */
    private function getVenueInfo($venue_id)
    {
        if (!$venue_id) return null;

        $stmt = $this->conn->prepare("SELECT id, name, location, price_per_hour, capacity FROM venues WHERE id = ?");
        $stmt->bind_param("i", $venue_id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }

    /**
     * Get payment information for a booking
     */
    private function getPaymentInfo($booking_id)
    {
        $stmt = $this->conn->prepare("SELECT id, amount, payment_method, status, transaction_id, paid_at FROM payments WHERE booking_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }

    /**
     * Update booking status
     * @param int $booking_id
     * @param string $new_status (pending, confirmed, completed, cancelled)
     */
    public function updateBookingStatus($booking_id, $new_status)
    {
        $valid_statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        if (!in_array($new_status, $valid_statuses)) {
            return ['success' => false, 'message' => 'Invalid status'];
        }

        $stmt = $this->conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $booking_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Booking status updated'];
        }

        return ['success' => false, 'message' => 'Failed to update status'];
    }

    /**
     * Update special requests for a booking
     */
    public function updateSpecialRequests($booking_id, $special_requests, $user_id = null)
    {
        $query = "UPDATE bookings SET special_requests = ? WHERE id = ?";
        if ($user_id) {
            $query .= " AND user_id = ?";
        }

        $stmt = $this->conn->prepare($query);
        if ($user_id) {
            $stmt->bind_param("sii", $special_requests, $booking_id, $user_id);
        } else {
            $stmt->bind_param("si", $special_requests, $booking_id);
        }

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            return ['success' => true, 'message' => 'Special requests updated'];
        }

        return ['success' => false, 'message' => 'Failed to update or booking not found'];
    }

    /**
     * Cancel a booking (only if pending)
     */
    public function cancelBooking($booking_id, $user_id = null)
    {
        $query = "UPDATE bookings SET status = 'cancelled' WHERE id = ? AND status IN ('pending', 'confirmed')";
        if ($user_id) {
            $query .= " AND user_id = ?";
        }

        $stmt = $this->conn->prepare($query);
        if ($user_id) {
            $stmt->bind_param("ii", $booking_id, $user_id);
        } else {
            $stmt->bind_param("i", $booking_id);
        }

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            return ['success' => true, 'message' => 'Booking cancelled successfully'];
        }

        return ['success' => false, 'message' => 'This booking cannot be cancelled. It may have already been completed or cancelled.'];
    }

    /**
     * Create payment record for booking
     */
    private function createPayment($booking_id, $user_id, $amount)
    {
        $status = 'pending';
        $stmt = $this->conn->prepare("INSERT INTO payments (booking_id, user_id, amount, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iids", $booking_id, $user_id, $amount, $status);
        return $stmt->execute();
    }

    /**
     * Get total bookings count by status
     */
    public function getBookingStats($user_id)
    {
        $query = "SELECT status, COUNT(*) as count FROM bookings WHERE user_id = ? GROUP BY status";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $stats = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
        while ($row = $result->fetch_assoc()) {
            $stats[$row['status']] = $row['count'];
        }

        return $stats;
    }

    /**
     * Get all bookings (for admin dashboard)
     */
    public function getAllBookings()
    {
        $query = "SELECT 
                    b.id, 
                    b.user_id, 
                    b.event_type, 
                    b.event_date, 
                    b.start_time,
                    b.end_time,
                    b.guest_count, 
                    b.special_requests, 
                    b.status, 
                    b.total_price,
                    b.created_at,
                    u.name as user_name,
                    v.name as venue_name,
                    v.id as venue_id
                  FROM bookings b
                  LEFT JOIN users u ON b.user_id = u.id
                  LEFT JOIN venues v ON b.venue_id = v.id
                  ORDER BY b.created_at DESC";

        $result = $this->conn->query($query);
        $bookings = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $bookings[] = $row;
            }
        }

        return $bookings;
    }
}
