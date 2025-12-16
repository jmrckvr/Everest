<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/auth.php';

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: /Login');
    exit();
}

$page_title = 'My Bookings - Wedding & Event Planning';
include '../components/header.php';

include '../services/BookingService.php';

$booking_service = new BookingService($conn);
$user = $auth->getCurrentUser();
$user_id = $user['id'];

// Get filter status
$filter_status = $_GET['status'] ?? null;

// Get bookings
$bookings = $booking_service->getUserBookings($user_id, $filter_status);
$stats = $booking_service->getBookingStats($user_id);

// Get status counts - show filtered count if filtering, otherwise show total
$total_bookings = $filter_status ? count($bookings) : array_sum($stats);
?>

<main>
    <!-- Hero Section -->
    <section style="background: #F5F9FF; padding: 2rem 1rem;">
        <div class="container">
            <div style="max-width: 1400px; margin: 0 auto;">
                <h1 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; color: #1a1a1a; margin: 0;">My Bookings</h1>
                <p style="color: #666; margin-top: 0.5rem;">Manage and track all your event bookings</p>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section style="padding: 2rem 1rem; background: white; border-bottom: 1px solid #e0e0e0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; max-width: 1400px; margin: 0 auto;">
                <!-- Total Bookings Card -->
                <div style="background: #F5F9FF; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #1A1738; text-align: center;">
                    <div style="font-size: 3rem; font-weight: 900; color: #1A1738;"><?php echo $total_bookings; ?></div>
                    <p style="color: #666; margin: 0.5rem 0 0 0; font-size: 0.95rem;">Total Bookings</p>
                </div>

                <!-- Pending Card -->
                <div style="background: #fff3e0; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #ff9800; text-align: center;">
                    <div style="font-size: 3rem; font-weight: 900; color: #ff9800;"><?php echo $stats['pending']; ?></div>
                    <p style="color: #666; margin: 0.5rem 0 0 0; font-size: 0.95rem;">Pending</p>
                </div>

                <!-- Confirmed Card -->
                <div style="background: #e3f2fd; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #2196f3; text-align: center;">
                    <div style="font-size: 3rem; font-weight: 900; color: #2196f3;"><?php echo $stats['confirmed']; ?></div>
                    <p style="color: #666; margin: 0.5rem 0 0 0; font-size: 0.95rem;">Confirmed</p>
                </div>

                <!-- Completed Card -->
                <div style="background: #e8f5e9; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #00BFA6; text-align: center;">
                    <div style="font-size: 3rem; font-weight: 900; color: #00BFA6;"><?php echo $stats['completed']; ?></div>
                    <p style="color: #666; margin: 0.5rem 0 0 0; font-size: 0.95rem;">Completed</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter & Action Section -->
    <section style="padding: 1.5rem 1rem; background: #f9f9f9;">
        <div class="container">
            <div style="max-width: 1400px; margin: 0 auto; display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <div>
                    <label style="color: #666; font-weight: 500;">Filter by Status:</label>
                </div>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="/BookingDashboard" style="padding: 0.5rem 1rem; border-radius: 0.25rem; background: <?php echo $filter_status === null ? '#1A1738' : '#e0e0e0'; ?>; color: <?php echo $filter_status === null ? 'white' : '#333'; ?>; text-decoration: none; transition: all 0.3s;">
                        All
                    </a>
                    <a href="/BookingDashboard?status=pending" style="padding: 0.5rem 1rem; border-radius: 0.25rem; background: <?php echo $filter_status === 'pending' ? '#ff9800' : '#e0e0e0'; ?>; color: <?php echo $filter_status === 'pending' ? 'white' : '#333'; ?>; text-decoration: none; transition: all 0.3s;">
                        Pending
                    </a>
                    <a href="/BookingDashboard?status=confirmed" style="padding: 0.5rem 1rem; border-radius: 0.25rem; background: <?php echo $filter_status === 'confirmed' ? '#2196f3' : '#e0e0e0'; ?>; color: <?php echo $filter_status === 'confirmed' ? 'white' : '#333'; ?>; text-decoration: none; transition: all 0.3s;">
                        Confirmed
                    </a>
                    <a href="/BookingDashboard?status=completed" style="padding: 0.5rem 1rem; border-radius: 0.25rem; background: <?php echo $filter_status === 'completed' ? '#00BFA6' : '#e0e0e0'; ?>; color: <?php echo $filter_status === 'completed' ? 'white' : '#333'; ?>; text-decoration: none; transition: all 0.3s;">
                        Completed
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Bookings List Section -->
    <section style="padding: 2rem 1rem; background: white;">
        <div class="container">
            <div style="max-width: 1400px; margin: 0 auto;">
                <?php if (empty($bookings)): ?>
                    <div style="text-align: center; padding: 3rem 1rem;">
                        <p style="font-size: 1.1rem; color: #999; margin-bottom: 1.5rem;">No bookings found.</p>
                        <a href="/Book" style="padding: 0.75rem 1.5rem; background: #1A1738; color: white; text-decoration: none; border-radius: 0.25rem; display: inline-block;">
                            Create Your First Booking
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($bookings as $booking): ?>
                        <!-- Booking Card -->
                        <div style="border: 1px solid #e0e0e0; border-radius: 0.5rem; margin-bottom: 1.5rem; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                            <!-- Booking Header -->
                            <div style="background: linear-gradient(135deg, #1A1738 0%, #8b5cf6 100%); padding: 1.5rem; color: white;">
                                <div style="display: flex; justify-content: space-between; align-items: start; gap: 1rem;">
                                    <div>
                                        <h3 style="margin: 0; font-size: 1.3rem;"><?php echo htmlspecialchars($booking['event_type']); ?> - <?php echo date('M d, Y', strtotime($booking['event_date'])); ?></h3>
                                        <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Booking ID: #<?php echo $booking['id']; ?></p>
                                    </div>
                                    <div style="text-align: right;">
                                        <span style="display: inline-block; padding: 0.5rem 1rem; background: rgba(255,255,255,0.2); border-radius: 0.25rem; font-weight: 500;">
                                            <?php
                                            $status_display = [
                                                'pending' => 'Pending Approval',
                                                'confirmed' => 'Approved',
                                                'completed' => 'Completed',
                                                'cancelled' => 'Cancelled'
                                            ];
                                            echo $status_display[$booking['status']] ?? $booking['status'];
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Approval Status Alert -->
                            <?php if ($booking['status'] === 'pending'): ?>
                                <div style="background: #fff3cd; border-left: 4px solid #ff9800; padding: 1rem 1.5rem; border-top: 0;">
                                    <p style="margin: 0; color: #856404;">
                                        <strong>⏱ Pending Approval</strong><br />
                                        Your booking is waiting for admin approval. You'll receive a notification once it's reviewed.
                                    </p>
                                </div>
                            <?php elseif ($booking['status'] === 'confirmed'): ?>
                                <div style="background: #d4edda; border-left: 4px solid #00BFA6; padding: 1rem 1.5rem; border-top: 0;">
                                    <p style="margin: 0; color: #155724;">
                                        <strong>✓ Booking Approved!</strong><br />
                                        Your booking has been approved by our team.
                                        <?php if (!empty($booking['approved_at'])): ?>
                                            Approved on <?php echo date('M d, Y', strtotime($booking['approved_at'])); ?>.
                                        <?php endif; ?>
                                    </p>
                                </div>
                            <?php elseif ($booking['status'] === 'cancelled'): ?>
                                <div style="background: #f8d7da; border-left: 4px solid #E63946; padding: 1rem 1.5rem; border-top: 0;">
                                    <p style="margin: 0; color: #721c24;">
                                        <strong>✗ Booking Rejected</strong><br />
                                        Your booking was not approved. Please contact support for more information.
                                    </p>
                                </div>
                            <?php endif; ?>

                            <!-- Booking Details -->
                            <div style="padding: 1.5rem;">
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                                    <!-- Event Details -->
                                    <div>
                                        <h4 style="margin: 0 0 0.5rem 0; color: #333;">Event Details</h4>
                                        <p style="margin: 0.25rem 0; color: #666;">
                                            <strong>Date & Time:</strong> <?php echo date('M d, Y @ h:i A', strtotime($booking['event_date'] . ' ' . $booking['start_time'])); ?>
                                        </p>
                                        <p style="margin: 0.25rem 0; color: #666;">
                                            <strong>Guest Count:</strong> <?php echo $booking['guest_count'] > 0 ? $booking['guest_count'] . ' guests' : 'Not specified'; ?>
                                        </p>
                                        <p style="margin: 0.25rem 0; color: #666;">
                                            <strong>Budget:</strong> <?php echo $booking['budget'] > 0 ? 'PHP ' . number_format($booking['budget'], 2) : 'Not set'; ?>
                                        </p>
                                    </div>

                                    <!-- Venue Information -->
                                    <div>
                                        <h4 style="margin: 0 0 0.5rem 0; color: #333;">Venue</h4>
                                        <?php if ($booking['venue']): ?>
                                            <p style="margin: 0.25rem 0; color: #666;">
                                                <strong><?php echo htmlspecialchars($booking['venue']['name']); ?></strong>
                                            </p>
                                            <p style="margin: 0.25rem 0; color: #666;">
                                                <?php echo htmlspecialchars($booking['venue']['location']); ?>
                                            </p>
                                            <p style="margin: 0.25rem 0; color: #666;">
                                                <strong>Rate:</strong> PHP <?php echo number_format($booking['venue']['price_per_hour'], 2); ?>/hour
                                            </p>
                                        <?php else: ?>
                                            <p style="margin: 0.25rem 0; color: #999;">Not selected</p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Cost Summary -->
                                    <div>
                                        <h4 style="margin: 0 0 0.5rem 0; color: #333;">Cost Summary</h4>
                                        <p style="margin: 0.25rem 0; color: #666;">
                                            <strong>Total Cost:</strong> ₱<?php echo number_format($booking['total_price'] ?? 0, 2); ?>
                                        </p>
                                        <p style="margin: 0.25rem 0; color: #666;">
                                            <strong>Downpayment (30%):</strong> ₱<?php echo number_format($booking['downpayment_amount'] ?? ($booking['total_price'] * 0.30), 2); ?>
                                        </p>
                                        <p style="margin: 0.25rem 0; color: #666;">
                                            <strong>Remaining Balance:</strong> ₱<?php echo number_format(($booking['total_price'] ?? 0) - ($booking['downpayment_amount'] ?? ($booking['total_price'] * 0.30)), 2); ?>
                                        </p>
                                        <div style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid #ddd;">
                                            <span style="display: inline-block; padding: 0.25rem 0.75rem; background: <?php
                                                                                                                        $payment_status = $booking['payment_status'] ?? 'pending';
                                                                                                                        echo $payment_status === 'paid' ? '#4caf50' : ($payment_status === 'partial' ? '#ff9800' : '#f44336');
                                                                                                                        ?>; color: white; border-radius: 0.25rem; font-size: 0.85rem; font-weight: 500; text-transform: capitalize;">
                                                Payment: <?php echo $payment_status; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Services List -->
                                <?php if (!empty($booking['services'])): ?>
                                    <div style="margin-bottom: 1.5rem;">
                                        <h4 style="margin: 0 0 0.5rem 0; color: #333;">Selected Services</h4>
                                        <div style="background: #f9f9f9; padding: 1rem; border-radius: 0.25rem;">
                                            <?php foreach ($booking['services'] as $service): ?>
                                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0; margin-bottom: 0.5rem;">
                                                    <div>
                                                        <strong style="color: #333;"><?php echo htmlspecialchars($service['name']); ?></strong>
                                                        <p style="margin: 0.25rem 0 0 0; color: #999; font-size: 0.9rem;">
                                                            <?php echo htmlspecialchars($service['category']); ?>
                                                        </p>
                                                    </div>
                                                    <span style="color: #1A1738; font-weight: 500;">
                                                        PHP <?php echo number_format($service['unit_price'], 2); ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Special Requests -->
                                <?php if ($booking['special_requests']): ?>
                                    <div style="margin-bottom: 1.5rem;">
                                        <h4 style="margin: 0 0 0.5rem 0; color: #333;">Special Requests</h4>
                                        <p style="margin: 0; color: #666; padding: 1rem; background: #f9f9f9; border-radius: 0.25rem; border-left: 3px solid #1A1738;">
                                            <?php echo nl2br(htmlspecialchars($booking['special_requests'])); ?>
                                        </p>
                                    </div>
                                <?php endif; ?>

                                <!-- Downpayment Status Section -->
                                <?php if (in_array($booking['status'], ['confirmed', 'completed'])): ?>
                                    <div style="margin-bottom: 1.5rem; padding: 1rem; background: #e3f2fd; border-left: 4px solid #2196f3; border-radius: 0.25rem;">
                                        <h4 style="margin: 0 0 0.5rem 0; color: #1565c0;">Downpayment Payment</h4>
                                        <p style="margin: 0 0 0.5rem 0; color: #555;">
                                            Amount Due: <strong>₱<?php echo number_format($booking['downpayment_amount'] ?? ($booking['total_price'] * 0.30), 2); ?></strong>
                                        </p>
                                        <button onclick="showDownpaymentModal(<?php echo $booking['id']; ?>, '<?php echo htmlspecialchars($booking['event_type']); ?>', <?php echo $booking['downpayment_amount'] ?? ($booking['total_price'] * 0.30); ?>)" style="padding: 0.5rem 1rem; background: #2196f3; color: white; border: none; border-radius: 0.25rem; cursor: pointer; font-size: 0.9rem; font-weight: 500;">
                                            Submit Downpayment
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <!-- Actions -->
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <a href="/BookingDetail?id=<?php echo $booking['id']; ?>" style="padding: 0.5rem 1rem; background: #1A1738; color: white; text-decoration: none; border-radius: 0.25rem; font-size: 0.9rem;">
                                        View Details
                                    </a>
                                    <?php if ($booking['status'] === 'pending'): ?>
                                        <a href="/BookingForm?edit=<?php echo $booking['id']; ?>" style="padding: 0.5rem 1rem; background: #2196f3; color: white; text-decoration: none; border-radius: 0.25rem; font-size: 0.9rem;">
                                            Edit Request
                                        </a>
                                    <?php endif; ?>
                                    <?php if (in_array($booking['status'], ['pending', 'confirmed'])): ?>
                                        <button onclick="cancelBooking(<?php echo $booking['id']; ?>)" style="padding: 0.5rem 1rem; background: #E63946; color: white; border: none; border-radius: 0.25rem; cursor: pointer; font-size: 0.9rem; transition: all 0.3s ease;" onmouseover="this.style.background='#d62828'" onmouseout="this.style.background='#E63946'">
                                            Cancel Booking
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- New Booking CTA -->
    <?php if (!empty($bookings)): ?>
        <section style="padding: 2rem 1rem; background: #F5F9FF; text-align: center;">
            <div class="container">
                <a href="/Book" style="padding: 0.75rem 2rem; background: #1A1738; color: white; text-decoration: none; border-radius: 0.25rem; display: inline-block; font-weight: 500;">
                    Create New Booking
                </a>
            </div>
        </section>
    <?php endif; ?>

</main>

<!-- Downpayment Modal -->
<div id="downpaymentModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 0.5rem; padding: 2rem; max-width: 500px; width: 90%;">
        <h2 style="margin: 0 0 0.5rem 0; color: #1A1738;">Submit Downpayment</h2>
        <p id="modalEventInfo" style="margin: 0 0 1.5rem 0; color: #666;"></p>

        <form id="downpaymentForm" style="display: none;">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #333;">Amount Due:</label>
                <input type="text" id="amountDue" readonly style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.25rem; background: #f9f9f9; color: #666;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #333;">Amount to Submit:</label>
                <input type="number" id="downpaymentAmount" name="amount" step="0.01" min="0.01" placeholder="Enter amount" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.25rem;" required>
                <small style="display: block; margin-top: 0.25rem; color: #999;">Must not exceed the downpayment amount due</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #333;">Payment Method:</label>
                <select id="paymentMethod" name="payment_method" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.25rem;" required>
                    <option value="">Select payment method...</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="cash">Cash</option>
                    <option value="gcash">GCash</option>
                    <option value="paypal">PayPal</option>
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #333;">Notes (Optional):</label>
                <textarea id="paymentNotes" name="notes" rows="3" placeholder="Add any notes about your payment..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.25rem; font-family: inherit;"></textarea>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="closeDownpaymentModal()" style="padding: 0.75rem 1.5rem; background: #e0e0e0; color: #333; border: none; border-radius: 0.25rem; cursor: pointer; font-weight: 500;">
                    Cancel
                </button>
                <button type="submit" style="padding: 0.75rem 1.5rem; background: #4caf50; color: white; border: none; border-radius: 0.25rem; cursor: pointer; font-weight: 500;">
                    Submit Downpayment
                </button>
            </div>
        </form>

        <div id="submitMessage" style="text-align: center;"></div>
    </div>
</div>

<script>
    function showDownpaymentModal(bookingId, eventType, amountDue) {
        document.getElementById('modalEventInfo').textContent = 'Event: ' + eventType;
        document.getElementById('amountDue').value = '₱' + parseFloat(amountDue).toFixed(2);
        document.getElementById('downpaymentAmount').value = '';
        document.getElementById('downpaymentAmount').max = amountDue;
        document.getElementById('paymentMethod').value = '';
        document.getElementById('paymentNotes').value = '';
        document.getElementById('downpaymentForm').style.display = 'block';
        document.getElementById('submitMessage').innerHTML = '';
        document.getElementById('downpaymentModal').style.display = 'flex';

        // Store booking ID on the form
        document.getElementById('downpaymentForm').onsubmit = function(e) {
            e.preventDefault();
            submitDownpayment(bookingId, amountDue);
        };
    }

    function closeDownpaymentModal() {
        document.getElementById('downpaymentModal').style.display = 'none';
    }

    function submitDownpayment(bookingId, maxAmount) {
        const amount = parseFloat(document.getElementById('downpaymentAmount').value);
        const paymentMethod = document.getElementById('paymentMethod').value;
        const notes = document.getElementById('paymentNotes').value;

        if (!amount || amount <= 0) {
            alert('Please enter a valid amount');
            return;
        }

        if (amount > maxAmount) {
            alert('Amount cannot exceed the downpayment due of ₱' + parseFloat(maxAmount).toFixed(2));
            return;
        }

        if (!paymentMethod) {
            alert('Please select a payment method');
            return;
        }

        // Disable submit button
        const submitBtn = document.querySelector('#downpaymentForm button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.6';

        fetch('/app/api/downpayments.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'submit',
                    booking_id: bookingId,
                    amount: amount,
                    payment_method: paymentMethod,
                    notes: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('downpaymentForm').style.display = 'none';
                    document.getElementById('submitMessage').innerHTML = '<div style="padding: 1.5rem; background: #d4edda; color: #155724; border-radius: 0.25rem; margin-bottom: 1rem;"><h3 style="margin: 0 0 0.5rem 0;">✓ Success!</h3><p style="margin: 0;">' + data.message + '</p></div><button onclick="closeDownpaymentModal(); location.reload();" style="padding: 0.75rem 1.5rem; background: #1A1738; color: white; border: none; border-radius: 0.25rem; cursor: pointer; font-weight: 500;">Close & Refresh</button>';
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while submitting downpayment');
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
            });
    }

    // Close modal when clicking outside
    document.getElementById('downpaymentModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDownpaymentModal();
        }
    });

    function cancelBooking(bookingId) {
        if (confirm('Are you sure you want to cancel this booking? This action cannot be undone.')) {
            fetch('/app/api/bookings.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        booking_id: bookingId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Booking cancelled successfully');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while cancelling the booking');
                });
        }
    }
</script>

<?php include '../components/footer.php'; ?>