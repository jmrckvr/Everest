<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require admin access
include '../../routes/admin_routes.php';
requireAdminAccess();

include '../../config/db.php';
include '../../services/BookingService.php';

$booking_service = new BookingService($conn);

// Handle actions
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'approve') {
            $booking_id = intval($_POST['booking_id']);
            $approval_notes = $_POST['approval_notes'] ?? '';

            // Verify booking exists
            $verify_stmt = $conn->prepare("SELECT id, status FROM bookings WHERE id = ?");
            $verify_stmt->bind_param("i", $booking_id);
            $verify_stmt->execute();
            $verify_result = $verify_stmt->get_result();

            if ($verify_result->num_rows === 0) {
                $message = 'Booking not found';
                $message_type = 'error';
            } elseif (($row = $verify_result->fetch_assoc()) && $row['status'] !== 'pending') {
                $message = 'Only pending bookings can be approved';
                $message_type = 'error';
            } else {
                // Update booking status to confirmed and record approval
                $admin_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("UPDATE bookings SET status = 'confirmed', approved_at = NOW(), approved_by = ?, approval_notes = ? WHERE id = ?");
                $stmt->bind_param("isi", $admin_id, $approval_notes, $booking_id);

                if ($stmt->execute()) {
                    $message = '✓ Booking approved successfully! Customer has been notified.';
                    $message_type = 'success';
                } else {
                    $message = 'Failed to approve booking: ' . $conn->error;
                    $message_type = 'error';
                }
            }
        } elseif ($_POST['action'] === 'reject') {
            $booking_id = intval($_POST['booking_id']);
            $rejection_reason = $_POST['rejection_reason'] ?? '';

            // Verify booking exists
            $verify_stmt = $conn->prepare("SELECT id, status FROM bookings WHERE id = ?");
            $verify_stmt->bind_param("i", $booking_id);
            $verify_stmt->execute();
            $verify_result = $verify_stmt->get_result();

            if ($verify_result->num_rows === 0) {
                $message = 'Booking not found';
                $message_type = 'error';
            } elseif (($row = $verify_result->fetch_assoc()) && $row['status'] !== 'pending') {
                $message = 'Only pending bookings can be rejected';
                $message_type = 'error';
            } else {
                // Update booking status to cancelled and record rejection
                $admin_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled', approved_by = ?, approval_notes = ? WHERE id = ?");
                $stmt->bind_param("isi", $admin_id, $rejection_reason, $booking_id);

                if ($stmt->execute()) {
                    $message = '✓ Booking rejected. Customer has been notified.';
                    $message_type = 'success';
                } else {
                    $message = 'Failed to reject booking: ' . $conn->error;
                    $message_type = 'error';
                }
            }
        } elseif ($_POST['action'] === 'update_status') {
            $booking_id = intval($_POST['booking_id']);
            $new_status = $_POST['status'];

            $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $new_status, $booking_id);

            if ($stmt->execute()) {
                $message = 'Booking status updated';
                $message_type = 'success';
            } else {
                $message = 'Failed to update booking';
                $message_type = 'error';
            }
        } elseif ($_POST['action'] === 'add_note') {
            $booking_id = intval($_POST['booking_id']);
            $notes = $_POST['notes'];

            $stmt = $conn->prepare("UPDATE bookings SET notes_internal = ? WHERE id = ?");
            $stmt->bind_param("si", $notes, $booking_id);

            if ($stmt->execute()) {
                $message = 'Notes added';
                $message_type = 'success';
            } else {
                $message = 'Failed to add notes';
                $message_type = 'error';
            }
        }
    }
}

// Get bookings
$status_filter = $_GET['status'] ?? null;

if ($status_filter) {
    $result = $conn->query("SELECT b.*, u.name as customer_name, u.email as customer_email, v.name as venue_name, 
                            admin.name as approved_by_name
                            FROM bookings b 
                            JOIN users u ON b.user_id = u.id 
                            JOIN venues v ON b.venue_id = v.id 
                            LEFT JOIN users admin ON b.approved_by = admin.id
                            WHERE b.status = '$status_filter' 
                            ORDER BY b.event_date ASC");
} else {
    $result = $conn->query("SELECT b.*, u.name as customer_name, u.email as customer_email, v.name as venue_name,
                            admin.name as approved_by_name
                            FROM bookings b 
                            JOIN users u ON b.user_id = u.id 
                            JOIN venues v ON b.venue_id = v.id 
                            LEFT JOIN users admin ON b.approved_by = admin.id
                            ORDER BY b.status ASC, b.event_date ASC");
}

$bookings = $result->fetch_all(MYSQLI_ASSOC);

// Count bookings by status
$status_counts = [];
$result = $conn->query("SELECT status, COUNT(*) as count FROM bookings GROUP BY status");
while ($row = $result->fetch_assoc()) {
    $status_counts[$row['status']] = $row['count'];
}

$page_title = 'Pending Bookings Admin';
include '../../components/admin_header.php';
?>

<style>
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: #1A73E8;
        font-weight: 600;
        margin-bottom: 1.5rem;
        border-bottom: 3px solid #1A73E8;
        padding-bottom: 0.5rem;
    }

    .message-alert {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 8px;
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .message-alert.error {
        background: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }

    .status-tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .status-tab {
        padding: 0.75rem 1.5rem;
        border: 2px solid #e6ecf7;
        border-radius: 8px;
        background: white;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .status-tab:hover {
        border-color: #1A73E8;
        color: #1A73E8;
    }

    .status-tab.active {
        background: #1A73E8;
        color: white;
        border-color: #1A73E8;
    }

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }

    .badge-pending {
        background: #ffeaa7;
        color: #d63031;
    }

    .badge-confirmed {
        background: #55efc4;
        color: #00b894;
    }

    .badge-paid {
        background: #74b9ff;
        color: #0984e3;
    }

    .badge-completed {
        background: #dfe6e9;
        color: #636e72;
    }

    .badge-cancelled {
        background: #fab1a0;
        color: #d63031;
    }

    .bookings-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .bookings-table thead {
        background: linear-gradient(135deg, #1A73E8, #1565C0);
        color: white;
    }

    .bookings-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
    }

    .bookings-table td {
        padding: 1rem;
        border-bottom: 1px solid #e6ecf7;
    }

    .bookings-table tbody tr:hover {
        background: #f5f8fe;
    }

    .booking-row-expandable {
        cursor: pointer;
    }

    .booking-details {
        display: none;
    }

    .booking-details.active {
        display: table-row;
    }

    .booking-details-content {
        padding: 1.5rem;
        background: #f5f8fe;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .detail-item {
        background: white;
        padding: 1rem;
        border-radius: 6px;
        border-left: 4px solid #1A73E8;
    }

    .detail-label {
        font-weight: 600;
        color: #1A73E8;
        font-size: 0.9rem;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
    }

    .detail-value {
        color: #0d1117;
        font-size: 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #1A73E8;
    }

    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e6ecf7;
        border-radius: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
    }

    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #1A73E8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary {
        background: #1A73E8;
        color: white;
    }

    .btn-primary:hover {
        background: #1565C0;
    }

    .btn-secondary {
        background: #e6ecf7;
        color: #1A73E8;
    }

    .btn-success {
        background: #00BFA6;
        color: white;
    }

    .btn-success:hover {
        background: #009d8e;
    }

    .btn-danger {
        background: #E63946;
        color: white;
    }

    .btn-danger:hover {
        background: #d32f2f;
    }

    .approval-section {
        background: #f0f8ff;
        border-left: 4px solid #00BFA6;
        padding: 1rem;
        border-radius: 6px;
        margin-bottom: 1rem;
    }

    .approval-status {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1rem;
        background: white;
        border-radius: 6px;
    }

    .approval-info {
        flex: 1;
    }

    .approval-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .approval-badge.approved {
        background: #d4edda;
        color: #155724;
    }

    .approval-badge.pending {
        background: #fff3cd;
        color: #856404;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #5b6775;
    }

    .expand-icon {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .booking-row-expandable.expanded .expand-icon {
        transform: rotate(180deg);
    }
</style>

<h2 class="section-title">Pending Bookings</h2>

<?php if ($message): ?>
    <div class="message-alert <?php echo $message_type === 'error' ? 'error' : ''; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Status Tabs -->
<div class="status-tabs">
    <a href="/PendingBookingsAdmin" class="status-tab <?php echo !$status_filter ? 'active' : ''; ?>">
        All <span class="status-badge" style="background: #dfe6e9;"><?php echo array_sum($status_counts); ?></span>
    </a>
    <a href="/PendingBookingsAdmin?status=pending" class="status-tab <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">
        Pending <span class="status-badge badge-pending"><?php echo $status_counts['pending'] ?? 0; ?></span>
    </a>
    <a href="/PendingBookingsAdmin?status=confirmed" class="status-tab <?php echo $status_filter === 'confirmed' ? 'active' : ''; ?>">
        Confirmed <span class="status-badge badge-confirmed"><?php echo $status_counts['confirmed'] ?? 0; ?></span>
    </a>
    <a href="/PendingBookingsAdmin?status=paid" class="status-tab <?php echo $status_filter === 'paid' ? 'active' : ''; ?>">
        Paid <span class="status-badge badge-paid"><?php echo $status_counts['paid'] ?? 0; ?></span>
    </a>
    <a href="/PendingBookingsAdmin?status=completed" class="status-tab <?php echo $status_filter === 'completed' ? 'active' : ''; ?>">
        Completed <span class="status-badge badge-completed"><?php echo $status_counts['completed'] ?? 0; ?></span>
    </a>
    <a href="/PendingBookingsAdmin?status=cancelled" class="status-tab <?php echo $status_filter === 'cancelled' ? 'active' : ''; ?>">
        Cancelled <span class="status-badge badge-cancelled"><?php echo $status_counts['cancelled'] ?? 0; ?></span>
    </a>
</div>

<!-- Bookings Table -->
<?php if (empty($bookings)): ?>
    <div class="empty-state">
        <h3>No bookings</h3>
        <p>No bookings found in this category</p>
    </div>
<?php else: ?>
    <table class="bookings-table">
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Venue</th>
                <th>Event Date</th>
                <th>Status</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr class="booking-row-expandable" onclick="toggleDetails(this)">
                    <td>#<?php echo htmlspecialchars($booking['id']); ?></td>
                    <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($booking['venue_name']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($booking['event_date'])); ?></td>
                    <td>
                        <span class="status-badge badge-<?php echo $booking['status']; ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                    </td>
                    <td>₱<?php echo number_format($booking['total_price'] ?? 0, 2); ?></td>
                    <td>
                        <span class="expand-icon">▼</span>
                    </td>
                </tr>
                <tr class="booking-details">
                    <td colspan="7">
                        <div class="booking-details-content">
                            <div class="details-grid">
                                <div class="detail-item">
                                    <div class="detail-label">Booking Code</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($booking['confirmation_code'] ?? '-'); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Guest Count</div>
                                    <div class="detail-value"><?php echo $booking['guest_count'] ?? '-'; ?> guests</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Customer Email</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($booking['customer_email']); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Time</div>
                                    <div class="detail-value"><?php echo date('H:i A', strtotime($booking['start_time'])); ?> - <?php echo date('H:i A', strtotime($booking['end_time'])); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Subtotal</div>
                                    <div class="detail-value">₱<?php echo number_format($booking['subtotal'] ?? 0, 2); ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Service Fee</div>
                                    <div class="detail-value">₱<?php echo number_format($booking['service_fee'] ?? 0, 2); ?></div>
                                </div>
                            </div>

                            <div style="background: white; padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
                                <div class="detail-label">Special Requests</div>
                                <div class="detail-value"><?php echo htmlspecialchars($booking['special_requests'] ?? 'None'); ?></div>
                            </div>

                            <!-- Approval Status Section -->
                            <?php if ($booking['status'] === 'pending'): ?>
                                <div class="approval-section">
                                    <div style="margin-bottom: 1rem;">
                                        <h3 style="margin: 0 0 1rem 0; color: #1A73E8;">Booking Approval</h3>
                                        <p style="color: #5b6775; margin: 0;">This booking is awaiting admin approval. Approve or reject below.</p>
                                    </div>

                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                        <!-- Approve Form -->
                                        <form method="POST" style="background: #d4edda; padding: 1rem; border-radius: 6px; border: 1px solid #c3e6cb;">
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">

                                            <div class="form-group">
                                                <label for="approval_notes_<?php echo $booking['id']; ?>">Approval Notes (optional):</label>
                                                <textarea id="approval_notes_<?php echo $booking['id']; ?>" name="approval_notes" placeholder="Add notes for the customer..." style="min-height: 80px; background: white;"></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 0.5rem;">
                                                ✓ APPROVE BOOKING
                                            </button>
                                        </form>

                                        <!-- Reject Form -->
                                        <form method="POST" style="background: #f8d7da; padding: 1rem; border-radius: 6px; border: 1px solid #f5c6cb;">
                                            <input type="hidden" name="action" value="reject">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">

                                            <div class="form-group">
                                                <label for="rejection_reason_<?php echo $booking['id']; ?>">Rejection Reason:</label>
                                                <textarea id="rejection_reason_<?php echo $booking['id']; ?>" name="rejection_reason" placeholder="Explain why the booking is rejected..." style="min-height: 80px; background: white;"></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-danger" style="width: 100%; margin-top: 0.5rem;">
                                                ✗ REJECT BOOKING
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Approval Status Display -->
                                <div class="approval-status">
                                    <div class="approval-info">
                                        <div class="detail-label" style="margin-bottom: 0.5rem;">Approval Status</div>
                                        <?php if ($booking['status'] === 'confirmed'): ?>
                                            <span class="approval-badge approved">✓ APPROVED</span>
                                            <?php if ($booking['approved_at']): ?>
                                                <div style="font-size: 0.85rem; color: #666; margin-top: 0.5rem;">
                                                    Approved on <?php echo date('M d, Y H:i A', strtotime($booking['approved_at'])); ?>
                                                    <?php if ($booking['approved_by_name']): ?>
                                                        by <?php echo htmlspecialchars($booking['approved_by_name']); ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($booking['approval_notes']): ?>
                                                <div style="margin-top: 0.5rem; padding: 0.5rem; background: white; border-radius: 4px; font-size: 0.9rem;">
                                                    <strong>Approval Notes:</strong> <?php echo htmlspecialchars($booking['approval_notes']); ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php elseif ($booking['status'] === 'cancelled'): ?>
                                            <span class="approval-badge" style="background: #f8d7da; color: #721c24;">✗ REJECTED</span>
                                            <?php if ($booking['approval_notes']): ?>
                                                <div style="margin-top: 0.5rem; padding: 0.5rem; background: white; border-radius: 4px; font-size: 0.9rem;">
                                                    <strong>Rejection Reason:</strong> <?php echo htmlspecialchars($booking['approval_notes']); ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="approval-badge pending">⏱ <?php echo ucfirst($booking['status']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <form method="POST" style="background: white; padding: 1rem; border-radius: 6px;">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">

                                <div class="form-group">
                                    <label for="status_<?php echo $booking['id']; ?>">Update Status:</label>
                                    <select id="status_<?php echo $booking['id']; ?>" name="status" required>
                                        <option value="pending" <?php echo $booking['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="confirmed" <?php echo $booking['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="paid" <?php echo $booking['status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                                        <option value="completed" <?php echo $booking['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $booking['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary">Update Status</button>
                            </form>

                            <form method="POST" style="background: white; padding: 1rem; border-radius: 6px; margin-top: 1rem;">
                                <input type="hidden" name="action" value="add_note">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">

                                <div class="form-group">
                                    <label for="notes_<?php echo $booking['id']; ?>">Internal Notes:</label>
                                    <textarea id="notes_<?php echo $booking['id']; ?>" name="notes" placeholder="Add notes for other admin staff..."><?php echo htmlspecialchars($booking['notes_internal'] ?? ''); ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">Save Notes</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<script>
    function toggleDetails(row) {
        const nextRow = row.nextElementSibling;
        if (nextRow && nextRow.classList.contains('booking-details')) {
            row.classList.toggle('expanded');
            nextRow.classList.toggle('active');
        }
    }
</script>

</main>
</body>

</html>