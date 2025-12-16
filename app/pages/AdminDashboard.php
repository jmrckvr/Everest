<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Import admin routes middleware
include '../routes/admin_routes.php';

// Require admin access - will redirect if not admin
requireAdminAccess();

// If we reach here, user is definitely an admin
include '../config/db.php';
include '../services/BookingService.php';
include '../services/VenueService.php';
include '../services/ServiceManager.php';
include '../services/ContactService.php';
include '../services/GalleryService.php';
include '../services/CustomerDPService.php';

$booking_service = new BookingService($conn);
$venue_service = new VenueService($conn);
$service_manager = new ServiceManager($conn);
$contact_service = new ContactService($conn);
$gallery_service = new GalleryService($conn);
$customer_dp_service = new CustomerDPService($conn);

// Get dashboard statistics
$all_bookings = $booking_service->getAllBookings(); // We'll add this method
$all_users = $conn->query("SELECT * FROM users WHERE role = 'customer'")->fetch_all(MYSQLI_ASSOC) ?? [];
$all_venues = $venue_service->getAllVenues();
$all_services = $service_manager->getAllServices();

// Get admin-specific stats
$contact_counts = $contact_service->getMessageCounts();
$gallery_stats = $gallery_service->getGalleryStats();
$customer_dp_stats = $customer_dp_service->getStatistics();

// Calculate statistics
$total_bookings = count($all_bookings);
$pending_bookings = count(array_filter($all_bookings, fn($b) => $b['status'] === 'pending'));
$confirmed_bookings = count(array_filter($all_bookings, fn($b) => $b['status'] === 'confirmed'));
$completed_bookings = count(array_filter($all_bookings, fn($b) => $b['status'] === 'completed'));

$total_revenue = array_reduce($all_bookings, fn($sum, $b) => $sum + (floatval($b['total_price'] ?? $b['total_cost'] ?? 0)), 0);
$total_users = count($all_users);

$page_title = 'Admin Dashboard';
// Use admin header instead of regular header
include '../components/admin_header.php';
?>

<style>
    .admin-title {
        font-family: 'Playfair Display', serif;
        font-size: 3.5rem;
        color: #1A73E8;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #1A73E8 0%, #1565C0 100%);
        color: white;
        padding: 2rem;
        border-radius: 0.75rem;
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.2);
        transition: transform 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card.alt {
        background: linear-gradient(135deg, #00BFAG 0%, #008B8B 100%);
    }

    .stat-card.success {
        background: linear-gradient(135deg, #00BFA6 0%, #388e3c 100%);
    }

    .stat-card.warning {
        background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
    }

    .stat-card.danger {
        background: linear-gradient(135deg, #E63946 0%, #dc2626 100%);
    }

    .stat-number {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-family: 'Georgia', serif;
        font-size: 1rem;
        opacity: 0.95;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        color: #1a1a1a;
        font-weight: 600;
        margin-bottom: 1.5rem;
        border-bottom: 3px solid #1A1738;
        padding-bottom: 0.75rem;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .data-table thead {
        background: linear-gradient(135deg, #1A1738 0%, #0F0F23 100%);
        color: white;
    }

    .data-table th {
        padding: 1rem;
        text-align: left;
        font-family: 'Georgia', serif;
        font-weight: 700;
    }

    .data-table td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
        font-family: 'Georgia', serif;
    }

    .data-table tbody tr:hover {
        background: #f9f5f0;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-confirmed {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-completed {
        background: #dbeafe;
        color: #0c2d6b;
    }

    .badge-cancelled {
        background: #fee2e2;
        color: #7f1d1d;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-small {
        padding: 0.5rem 0.75rem;
        border: none;
        border-radius: 0.25rem;
        font-size: 0.85rem;
        cursor: pointer;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-view {
        background: #1A1738;
        color: white;
    }

    .btn-view:hover {
        background: #0F0F23;
    }

    .btn-delete {
        background: #E63946;
        color: white;
    }

    .btn-delete:hover {
        background: #dc2626;
    }

    .filter-controls {
        background: white;
        padding: 1.5rem;
        border-radius: 0.75rem;
        margin-bottom: 2rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-controls select,
    .filter-controls input {
        padding: 0.5rem 0.75rem;
        border: 2px solid #e5e7eb;
        border-radius: 0.25rem;
        font-family: 'Georgia', serif;
        font-size: 0.95rem;
    }

    .revenue-amount {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: #00b4b4;
    }
</style>

<main>
    <!-- Page Title -->
    <section style="padding: 3rem 1rem; background: linear-gradient(135deg, #F5F9FF 0%, #F3F1EA 100%); text-align: center;">
        <div class="container">
            <h1 class="admin-title">ADMIN DASHBOARD</h1>
            <p style="font-size: 1.1rem; color: #666; margin-top: 1rem; font-family: 'Georgia', serif;">Welcome, <?php echo htmlspecialchars($_SESSION['first_name'] ?? 'Admin'); ?>! Manage your booking system.</p>
        </div>
    </section>

    <!-- Dashboard Content -->
    <section style="padding: 3rem 1rem; background: #f9f5f0;">
        <div class="container">
            <div style="max-width: 1400px; margin: 0 auto;">

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo count($all_users); ?></div>
                        <div class="stat-label">Total Users</div>
                    </div>

                    <div class="stat-card alt">
                        <div class="stat-number"><?php echo $total_bookings; ?></div>
                        <div class="stat-label">Total Bookings</div>
                    </div>

                    <div class="stat-card success">
                        <div class="stat-number"><?php echo $confirmed_bookings; ?></div>
                        <div class="stat-label">Confirmed Bookings</div>
                    </div>

                    <div class="stat-card warning">
                        <div class="stat-number"><?php echo $pending_bookings; ?></div>
                        <div class="stat-label">Pending Bookings</div>
                    </div>

                    <div class="stat-card alt">
                        <div class="stat-number"><?php echo count($all_venues); ?></div>
                        <div class="stat-label">Total Venues</div>
                    </div>

                    <div class="stat-card success">
                        <div class="stat-number" style="font-size: 1.8rem;">₱<span class="revenue-amount" style="color: white; font-size: 1.8rem;"><?php echo number_format($total_revenue, 0); ?></span></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>

                <!-- Bookings Section -->
                <h2 class="section-title">Recent Bookings</h2>

                <div class="filter-controls">
                    <select id="statusFilter" onchange="filterBookings()">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>User</th>
                            <th>Event Type</th>
                            <th>Event Date</th>
                            <th>Venue</th>
                            <th>Guests</th>
                            <th>Total Cost</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="bookingsTable">
                        <?php foreach (array_slice($all_bookings, 0, 20) as $booking): ?>
                            <tr class="booking-row" data-status="<?php echo strtolower($booking['status']); ?>">
                                <td>#<?php echo htmlspecialchars($booking['id']); ?></td>
                                <td><?php echo htmlspecialchars($booking['user_name'] ?? 'Unknown'); ?></td>
                                <td style="text-transform: capitalize;"><?php echo htmlspecialchars($booking['event_type']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($booking['event_date'])); ?></td>
                                <td><?php echo htmlspecialchars($booking['venue_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($booking['guest_count']); ?></td>
                                <td class="revenue-amount">₱<?php echo number_format($booking['total_price'], 2); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower($booking['status']); ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-small btn-view" onclick="viewBookingDetails(<?php echo $booking['id']; ?>)">View</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Venues Section -->
                <h2 class="section-title">Venues</h2>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Venue Name</th>
                            <th>Location</th>
                            <th>Capacity</th>
                            <th>Price/Hour</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_venues as $venue): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($venue['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($venue['location']); ?></td>
                                <td><?php echo htmlspecialchars($venue['capacity']); ?> people</td>
                                <td class="revenue-amount">₱<?php echo number_format($venue['price_per_hour'], 2); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-small btn-view" onclick="editVenue(<?php echo $venue['id']; ?>)">Edit</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Services Section -->
                <h2 class="section-title">Services</h2>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Service Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_services as $service): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($service['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($service['category']); ?></td>
                                <td class="revenue-amount">₱<?php echo number_format($service['price'], 2); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-small btn-view" onclick="editService(<?php echo $service['id']; ?>)">Edit</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Users Section -->
                <h2 class="section-title">Recent Users</h2>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($all_users, 0, 10) as $user): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($user['id']); ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </section>

</main>

<script>
    function filterBookings() {
        const status = document.getElementById('statusFilter').value.toLowerCase();
        const rows = document.querySelectorAll('.booking-row');

        rows.forEach(row => {
            if (status === '' || row.getAttribute('data-status') === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function viewBookingDetails(bookingId) {
        window.location.href = 'admin/PendingBookingsAdmin.php?booking_id=' + bookingId;
    }

    function editVenue(venueId) {
        alert('Venue editing functionality coming soon!');
    }

    function editService(serviceId) {
        alert('Service editing functionality coming soon!');
    }
</script>