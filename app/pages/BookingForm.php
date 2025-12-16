<?php
include '../config/auth.php';

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: /Login');
    exit();
}

$user = $auth->getCurrentUser();
$message = '';
$message_type = '';

// Get venues for dropdown
$venues_query = "SELECT id, name, price_per_hour FROM venues ORDER BY name";
$venues_result = $conn->query($venues_query);
$venues = [];
if ($venues_result && $venues_result->num_rows > 0) {
    while ($row = $venues_result->fetch_assoc()) {
        $venues[] = $row;
    }
}

// Get services for checkboxes
$services_query = "SELECT id, name, category, price FROM services ORDER BY category, name";
$services_result = $conn->query($services_query);
$services = [];
if ($services_result && $services_result->num_rows > 0) {
    while ($row = $services_result->fetch_assoc()) {
        $services[] = $row;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_type = $_POST['event_type'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $venue_id = $_POST['venue_id'] ?? null;
    $guest_count = $_POST['guest_count'] ?? 0;
    $budget = $_POST['budget'] ?? 0;
    $special_requests = $_POST['special_requests'] ?? '';
    $selected_services = $_POST['services'] ?? [];

    // Validate required fields
    if (empty($event_type) || empty($event_date) || empty($event_time)) {
        $message = 'Please fill in all required fields';
        $message_type = 'error';
    } else {
        // Insert booking
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, event_type, event_date, event_time, venue_id, guest_count, budget, special_requests, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");

        $user_id = $user['id'];
        $venue_id = empty($venue_id) ? null : intval($venue_id);
        $guest_count = intval($guest_count);
        $budget = floatval($budget);

        $stmt->bind_param("isssiiis", $user_id, $event_type, $event_date, $event_time, $venue_id, $guest_count, $budget, $special_requests);

        if ($stmt->execute()) {
            $booking_id = $stmt->insert_id;

            // Insert selected services
            $total_cost = 0;
            foreach ($selected_services as $service_id) {
                $service_id = intval($service_id);

                // Get service price
                $price_stmt = $conn->prepare("SELECT price FROM services WHERE id = ?");
                $price_stmt->bind_param("i", $service_id);
                $price_stmt->execute();
                $price_result = $price_stmt->get_result();

                if ($price_result->num_rows > 0) {
                    $price_row = $price_result->fetch_assoc();
                    $service_price = $price_row['price'];
                    $total_cost += $service_price;

                    // Insert booking service
                    $service_stmt = $conn->prepare("INSERT INTO booking_services (booking_id, service_id, price) VALUES (?, ?, ?)");
                    $service_stmt->bind_param("iid", $booking_id, $service_id, $service_price);
                    $service_stmt->execute();
                    $service_stmt->close();
                }
                $price_stmt->close();
            }

            // Update booking with total cost
            $update_stmt = $conn->prepare("UPDATE bookings SET total_cost = ? WHERE id = ?");
            $update_stmt->bind_param("di", $total_cost, $booking_id);
            $update_stmt->execute();
            $update_stmt->close();

            $message = 'Booking created successfully! Booking ID: ' . $booking_id;
            $message_type = 'success';
        } else {
            $message = 'Error creating booking: ' . $conn->error;
            $message_type = 'error';
        }
        $stmt->close();
    }
}

// Group services by category
$services_by_category = [];
foreach ($services as $service) {
    $category = $service['category'];
    if (!isset($services_by_category[$category])) {
        $services_by_category[$category] = [];
    }
    $services_by_category[$category][] = $service;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Event — Everest</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
            background: #f5f8fe;
            color: #0d1117;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: linear-gradient(#fafcfe, #f1f5fb);
            border-bottom: 2px solid #e6ecf7;
            padding: 16px 32px;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 32px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 0 0 auto;
        }

        .brand h1 {
            font-size: 12px;
            font-weight: 800;
            margin: 0;
            letter-spacing: .3px;
        }

        .user-info {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-left: auto;
        }

        .user-info span {
            font-weight: 600;
            font-size: 14px;
            color: #0c63ff;
        }

        .logout-btn {
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, .3);
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 52px 24px 80px;
            flex: 1;
            width: 100%;
        }

        h1 {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 48px;
            margin: 0 0 18px;
            text-align: center;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .subtitle {
            text-align: center;
            color: #49576a;
            margin: 0 0 36px;
            font-size: 16px;
            line-height: 1.6;
        }

        .form-section {
            background: white;
            border-radius: 14px;
            padding: 36px;
            margin-bottom: 32px;
            box-shadow: 0 4px 12px rgba(20, 35, 57, .06);
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 28px;
            padding-bottom: 14px;
            border-bottom: 2px solid #667eea;
            color: #0d1117;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-bottom: 28px;
        }

        .form-row.full {
            grid-template-columns: 1fr;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 0;
        }

        label {
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
            color: #0d1117;
        }

        .required::after {
            content: " *";
            color: #dc3545;
        }

        input,
        select,
        textarea {
            padding: 12px 16px;
            border: 1.5px solid #e6ecf7;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: 0.2s;
            color: #0d1117;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, .1);
        }

        textarea {
            resize: vertical;
            min-height: 130px;
            line-height: 1.6;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .service-group {
            margin-bottom: 32px;
        }

        .service-group:last-child {
            margin-bottom: 0;
        }

        .service-group-title {
            font-weight: 700;
            color: #667eea;
            margin-bottom: 16px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .checkbox-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border: 1.5px solid #e6ecf7;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .checkbox-item:hover {
            background: #f5f8fe;
            border-color: #667eea;
        }

        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            margin: 2px 0 0 0;
            border: none;
            padding: 0;
            flex: 0 0 18px;
        }

        .checkbox-label {
            display: flex;
            flex-direction: column;
            cursor: pointer;
            flex: 1;
            gap: 4px;
        }

        .checkbox-label strong {
            font-size: 14px;
            font-weight: 600;
        }

        .checkbox-label small {
            color: #49576a;
            font-size: 12px;
            margin-top: 2px;
        }

        .price-tag {
            color: #667eea;
            font-weight: 700;
            font-size: 13px;
            margin-left: auto;
            flex: 0 0 auto;
            white-space: nowrap;
        }

        .message {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 28px;
            font-size: 14px;
            line-height: 1.6;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .submit-btn {
            width: 100%;
            padding: 14px 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 8px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, .3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .footer {
            background: #2a2a2a;
            color: #b0b0b0;
            text-align: center;
            padding: 20px 24px;
            font-size: 12px;
            border-top: 2px solid #444;
            margin-top: auto;
            letter-spacing: .3px;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .user-info {
                margin-left: 0;
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
            }

            .container {
                padding: 32px 20px;
            }

            h1 {
                font-size: 40px;
            }

            .form-section {
                padding: 24px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="header-content">
            <div class="brand">
                <h1>EVEREST</h1>
            </div>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <a href="/logout" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h1>Book Your Event</h1>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <!-- Basic Event Details -->
            <div class="form-section">
                <div class="section-title">Event Details</div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="event_type" class="required">Event Type</label>
                        <select id="event_type" name="event_type" required>
                            <option value="">Select event type...</option>
                            <option value="Wedding">Wedding</option>
                            <option value="Debut">Debut</option>
                            <option value="Corporate">Corporate Event</option>
                            <option value="Birthday">Birthday Party</option>
                            <option value="Anniversary">Anniversary</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="guest_count">Number of Guests</label>
                        <input type="number" id="guest_count" name="guest_count" min="1" value="50">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="event_date" class="required">Event Date</label>
                        <input type="date" id="event_date" name="event_date" required>
                    </div>
                    <div class="form-group">
                        <label for="event_time" class="required">Event Time</label>
                        <input type="time" id="event_time" name="event_time" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="budget">Budget (PHP)</label>
                        <input type="number" id="budget" name="budget" step="0.01" placeholder="0.00">
                    </div>
                </div>
            </div>

            <!-- Venue Selection -->
            <div class="form-section">
                <div class="section-title">Venue</div>

                <div class="form-group">
                    <label for="venue_id">Select Venue (Optional)</label>
                    <select id="venue_id" name="venue_id">
                        <option value="">-- No specific venue --</option>
                        <?php foreach ($venues as $venue): ?>
                            <option value="<?php echo $venue['id']; ?>">
                                <?php echo htmlspecialchars($venue['name']); ?> - ₱<?php echo number_format($venue['price_per_hour'], 2); ?>/hr
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Services Selection -->
            <?php if (!empty($services_by_category)): ?>
                <div class="form-section">
                    <div class="section-title">Add Services</div>

                    <?php foreach ($services_by_category as $category => $category_services): ?>
                        <div class="service-group">
                            <div class="service-group-title"><?php echo htmlspecialchars($category); ?></div>
                            <div class="services-grid">
                                <?php foreach ($category_services as $service): ?>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="service_<?php echo $service['id']; ?>"
                                            name="services[]" value="<?php echo $service['id']; ?>">
                                        <label for="service_<?php echo $service['id']; ?>" class="checkbox-label">
                                            <strong><?php echo htmlspecialchars($service['name']); ?></strong>
                                            <small><?php echo htmlspecialchars($service['category']); ?></small>
                                        </label>
                                        <?php if ($service['price']): ?>
                                            <span class="price-tag">₱<?php echo number_format($service['price'], 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Special Requests -->
            <div class="form-section">
                <div class="section-title">Special Requests</div>

                <div class="form-group">
                    <label for="special_requests">Any special requests or notes?</label>
                    <textarea id="special_requests" name="special_requests" placeholder="Tell us about any specific requirements..."></textarea>
                </div>
            </div>

            <button type="submit" class="submit-btn">Submit Booking</button>
        </form>

        <div class="footer">
            Our team will review your booking and contact you within 24 hours.
        </div>
    </div>
</body>

</html>