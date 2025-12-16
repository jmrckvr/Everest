<?php

/**
 * DownpaymentService
 * Handles customer downpayment tracking and management
 */

class DownpaymentService
{
    private $conn;

    public function __construct($database_connection)
    {
        $this->conn = $database_connection;
    }

    /**
     * Record a downpayment from a customer
     */
    public function submitDownpayment($booking_id, $user_id, $amount, $payment_method = 'bank_transfer', $notes = '')
    {
        if (empty($booking_id) || empty($user_id) || empty($amount)) {
            return ['success' => false, 'message' => 'Booking ID, User ID, and amount are required'];
        }

        if ($amount <= 0) {
            return ['success' => false, 'message' => 'Downpayment amount must be greater than 0'];
        }

        // Verify booking exists and belongs to user
        $verify_stmt = $this->conn->prepare("SELECT id, total_price FROM bookings WHERE id = ? AND user_id = ?");
        $verify_stmt->bind_param("ii", $booking_id, $user_id);
        $verify_stmt->execute();
        $booking_result = $verify_stmt->get_result();

        if ($booking_result->num_rows === 0) {
            return ['success' => false, 'message' => 'Booking not found'];
        }

        $booking = $booking_result->fetch_assoc();
        if ($amount > $booking['total_price']) {
            return ['success' => false, 'message' => 'Downpayment cannot exceed total booking price'];
        }

        // Insert downpayment record
        $status = 'pending';
        $currency = 'PHP';
        $stmt = $this->conn->prepare(
            "INSERT INTO payments (booking_id, user_id, amount, currency, payment_method, status, notes) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iidssss", $booking_id, $user_id, $amount, $currency, $payment_method, $status, $notes);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Downpayment submitted successfully', 'payment_id' => $stmt->insert_id];
        } else {
            return ['success' => false, 'message' => 'Failed to submit downpayment: ' . $this->conn->error];
        }
    }

    /**
     * Get all downpayments with booking and customer details
     */
    public function getAllDownpayments($status_filter = null, $limit = 100)
    {
        $query = "SELECT p.*, b.event_type, b.event_date, b.total_price, u.name, u.email 
                  FROM payments p
                  JOIN bookings b ON p.booking_id = b.id
                  JOIN users u ON p.user_id = u.id";

        if ($status_filter) {
            $query .= " WHERE p.status = '" . $this->conn->real_escape_string($status_filter) . "'";
        }

        $query .= " ORDER BY p.created_at DESC LIMIT " . intval($limit);

        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get downpayments by booking ID
     */
    public function getDownpaymentsByBooking($booking_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT p.*, u.name, u.email 
             FROM payments p
             JOIN users u ON p.user_id = u.id
             WHERE p.booking_id = ?
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get downpayments by user ID
     */
    public function getDownpaymentsByUser($user_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT p.*, b.event_type, b.event_date, b.total_price 
             FROM payments p
             JOIN bookings b ON p.booking_id = b.id
             WHERE p.user_id = ?
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Approve/confirm a downpayment
     */
    public function approveDownpayment($payment_id, $transaction_id = '', $notes = '')
    {
        $status = 'completed';
        $stmt = $this->conn->prepare(
            "UPDATE payments SET status = ?, transaction_id = ?, notes = ?, updated_at = NOW() WHERE id = ?"
        );
        $stmt->bind_param("sssi", $status, $transaction_id, $notes, $payment_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Downpayment approved'];
        } else {
            return ['success' => false, 'message' => 'Failed to approve downpayment'];
        }
    }

    /**
     * Reject a downpayment
     */
    public function rejectDownpayment($payment_id, $reason = '')
    {
        $status = 'failed';
        $stmt = $this->conn->prepare(
            "UPDATE payments SET status = ?, failure_reason = ?, updated_at = NOW() WHERE id = ?"
        );
        $stmt->bind_param("ssi", $status, $reason, $payment_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Downpayment rejected'];
        } else {
            return ['success' => false, 'message' => 'Failed to reject downpayment'];
        }
    }

    /**
     * Get downpayment statistics
     */
    public function getStatistics()
    {
        $stats = [];

        // Total customers with downpayments
        $result = $this->conn->query("SELECT COUNT(DISTINCT user_id) as count FROM payments");
        $stats['total_customers'] = $result->fetch_assoc()['count'];

        // Total downpayments amount
        $result = $this->conn->query("SELECT SUM(amount) as total FROM payments WHERE status = 'completed'");
        $total = $result->fetch_assoc()['total'];
        $stats['total_amount'] = $total ? floatval($total) : 0;

        // Pending downpayments count
        $result = $this->conn->query("SELECT COUNT(*) as count FROM payments WHERE status = 'pending'");
        $stats['pending_count'] = $result->fetch_assoc()['count'];

        // Completed downpayments count
        $result = $this->conn->query("SELECT COUNT(*) as count FROM payments WHERE status = 'completed'");
        $stats['completed_count'] = $result->fetch_assoc()['count'];

        return $stats;
    }

    /**
     * Search downpayments by customer name or email
     */
    public function searchDownpayments($search_term)
    {
        $search_term = '%' . $this->conn->real_escape_string($search_term) . '%';
        $query = "SELECT p.*, b.event_type, b.event_date, b.total_price, u.name, u.email 
                  FROM payments p
                  JOIN bookings b ON p.booking_id = b.id
                  JOIN users u ON p.user_id = u.id
                  WHERE u.name LIKE ? OR u.email LIKE ?
                  ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $search_term, $search_term);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
