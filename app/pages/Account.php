<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /Login');
    exit;
}

include '../config/db.php';
include '../services/BookingService.php';

$booking_service = new BookingService($conn);
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? 'customer';

// Fetch user account details from database
$user_stmt = $conn->prepare("SELECT id, name, email, phone, role, profile_image_url FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_data = $user_result->fetch_assoc();

if (!$user_data) {
    header('Location: /Login');
    exit;
}

// Parse full name into first and last name for display
$full_name = $user_data['name'] ?? 'Guest';
$name_parts = explode(' ', $full_name, 2);
$first_name = $name_parts[0] ?? '';
$last_name = $name_parts[1] ?? '';

// Update session with current database values
$_SESSION['first_name'] = $first_name;
$_SESSION['last_name'] = $last_name;
$_SESSION['email'] = $user_data['email'];
$_SESSION['phone'] = $user_data['phone'];

// Handle profile picture upload
$upload_message = '';
$upload_message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'upload_profile_picture' && isset($_FILES['profile_picture'])) {
        $file = $_FILES['profile_picture'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if ($file['size'] > $max_size) {
            $upload_message = 'File size exceeds 5MB limit';
            $upload_message_type = 'error';
        } elseif (!in_array($file['type'], $allowed_types)) {
            $upload_message = 'Only JPG, PNG, GIF, and WebP images are allowed';
            $upload_message_type = 'error';
        } elseif ($file['error'] === UPLOAD_ERR_OK) {
            // Create upload directory if it doesn't exist
            $upload_dir = __DIR__ . '/../../public/images/profile_pictures/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Generate unique filename
            $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'user_' . $user_id . '_' . time() . '.' . $file_extension;
            $file_path = $upload_dir . $filename;

            // Delete old profile picture if exists
            if (!empty($user_data['profile_image_url'])) {
                $old_file = __DIR__ . '/../../' . $user_data['profile_image_url'];
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }

            // Upload new file
            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                // Save to database
                $relative_path = 'public/images/profile_pictures/' . $filename;
                $update_stmt = $conn->prepare("UPDATE users SET profile_image_url = ? WHERE id = ?");
                $update_stmt->bind_param("si", $relative_path, $user_id);

                if ($update_stmt->execute()) {
                    $user_data['profile_image_url'] = $relative_path;
                    $upload_message = '✓ Profile picture updated successfully';
                    $upload_message_type = 'success';
                    // Refresh user data from database to ensure it's displayed
                    header("Location: /Account");
                    exit;
                } else {
                    unlink($file_path);
                    $upload_message = 'Failed to save profile picture';
                    $upload_message_type = 'error';
                }
            } else {
                $upload_message = 'Failed to upload file';
                $upload_message_type = 'error';
            }
        } else {
            $upload_message = 'File upload error';
            $upload_message_type = 'error';
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete_profile_picture') {
        if (!empty($user_data['profile_image_url'])) {
            $old_file = __DIR__ . '/../../' . $user_data['profile_image_url'];
            if (file_exists($old_file)) {
                unlink($old_file);
            }

            $update_stmt = $conn->prepare("UPDATE users SET profile_image_url = NULL WHERE id = ?");
            $update_stmt->bind_param("i", $user_id);

            if ($update_stmt->execute()) {
                $user_data['profile_image_url'] = null;
                $upload_message = '✓ Profile picture deleted';
                $upload_message_type = 'success';
                // Refresh page
                header("Location: /Account");
                exit;
            }
        }
    }
}

// Fetch user bookings
$bookings = $booking_service->getUserBookings($user_id);

$page_title = 'My Account';
include '../components/header.php';
?>

<style>
    .account-title {
        font-family: 'Playfair Display', serif;
        font-size: 3.5rem;
        color: #1a1a1a;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .section-heading {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        color: #1a1a1a;
        font-weight: 600;
        margin-bottom: 1.5rem;
        border-bottom: 3px solid #1A1738;
        padding-bottom: 0.75rem;
    }

    .label-name {
        font-family: 'Georgia', serif;
        font-size: 1.1rem;
        color: #1A1738;
        font-weight: 600;
    }

    .label-value {
        font-family: 'Georgia', serif;
        font-size: 1rem;
        color: #333;
    }

    .booking-card {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: box-shadow 0.3s;
    }

    .booking-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
        padding: 0.5rem 1rem;
        border-radius: 0.25rem;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .status-confirmed {
        background: #d1fae5;
        color: #065f46;
        padding: 0.5rem 1rem;
        border-radius: 0.25rem;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .status-completed {
        background: #dbeafe;
        color: #0c2d6b;
        padding: 0.5rem 1rem;
        border-radius: 0.25rem;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #7f1d1d;
        padding: 0.5rem 1rem;
        border-radius: 0.25rem;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .price-text {
        font-family: 'Georgia', serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: #00b4b4;
    }

    main {
        background-image: url('../public/images/gallery/weddingaccount.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-color: #F5F9FF;
    }

    main::after {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.4);
        pointer-events: none;
        z-index: 0;
    }

    main>* {
        position: relative;
        z-index: 1;
    }
</style>

<main>
    <!-- Page Title -->
    <section style="padding: 3rem 1rem; background: linear-gradient(135deg, #F5F9FF 0%, #F3F1EA 100%); text-align: center;">
        <div class="container">
            <h1 class="account-title">MY ACCOUNT</h1>
            <p style="font-size: 1.1rem; color: #666; margin-top: 1rem; font-family: 'Georgia', serif;">Welcome, <?php echo htmlspecialchars($first_name); ?>!</p>
        </div>
    </section>

    <!-- Account Content -->
    <section style="padding: 3rem 1rem; background: #f9f5f0;">
        <div class="container">
            <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">

                <!-- Left Side: Account Details -->
                <div style="border: 3px solid #1A1738; border-radius: 1rem; padding: 2rem; background: white; height: fit-content;">
                    <h2 class="section-heading">Account Details</h2>

                    <!-- Profile Picture Section -->
                    <?php if (!empty($upload_message)): ?>
                        <div style="background: <?php echo $upload_message_type === 'success' ? '#d1fae5' : '#fee2e2'; ?>; color: <?php echo $upload_message_type === 'success' ? '#065f46' : '#7f1d1d'; ?>; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border-left: 4px solid <?php echo $upload_message_type === 'success' ? '#10b981' : '#ef4444'; ?>;">
                            <?php echo htmlspecialchars($upload_message); ?>
                        </div>
                    <?php endif; ?>

                    <div style="margin-bottom: 2rem; text-align: center;">
                        <p class="label-name" style="margin-bottom: 1rem;">Profile Picture</p>
                        <?php if (!empty($user_data['profile_image_url'])): ?>
                            <img src="<?php echo '/' . htmlspecialchars($user_data['profile_image_url']); ?>" alt="Profile Picture" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid #1A1738; margin-bottom: 1rem; display: block; margin-left: auto; margin-right: auto;">
                        <?php else: ?>
                            <div style="width: 150px; height: 150px; border-radius: 50%; background: #e0e0e0; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; border: 3px solid #1A1738;">
                                <span style="color: #999; font-size: 0.9rem;">No Picture</span>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" style="margin-bottom: 1rem;">
                            <input type="hidden" name="action" value="upload_profile_picture">
                            <div style="margin-bottom: 0.75rem;">
                                <input type="file" name="profile_picture" accept="image/jpeg,image/png,image/gif,image/webp" required style="width: 100%; padding: 0.5rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.9rem;">
                            </div>
                            <button type="submit" style="width: 100%; background: #1A1738; color: white; padding: 0.5rem; border-radius: 0.5rem; border: none; font-weight: 700; cursor: pointer; font-size: 0.9rem; transition: background 0.3s;" onmouseover="this.style.background='#0f0f0f'" onmouseout="this.style.background='#1A1738'">Upload Picture</button>
                        </form>

                        <?php if (!empty($user_data['profile_image_url'])): ?>
                            <form method="POST" style="margin-bottom: 1rem;">
                                <input type="hidden" name="action" value="delete_profile_picture">
                                <button type="submit" style="width: 100%; background: #E63946; color: white; padding: 0.5rem; border-radius: 0.5rem; border: none; font-weight: 700; cursor: pointer; font-size: 0.9rem; transition: background 0.3s;" onmouseover="this.style.background='#d62828'" onmouseout="this.style.background='#E63946'">Delete Picture</button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <!-- Full Name -->
                    <div style="margin-bottom: 1.5rem;">
                        <p class="label-name">Full Name</p>
                        <p class="label-value"><?php echo htmlspecialchars($full_name); ?></p>
                    </div>

                    <!-- Email -->
                    <div style="margin-bottom: 1.5rem;">
                        <p class="label-name">Email Address</p>
                        <p class="label-value"><?php echo htmlspecialchars($user_data['email'] ?? 'N/A'); ?></p>
                    </div>

                    <!-- Phone Number -->
                    <div style="margin-bottom: 1.5rem;">
                        <p class="label-name">Phone Number</p>
                        <p class="label-value"><?php echo htmlspecialchars($user_data['phone'] ?? 'Not provided'); ?></p>
                    </div>

                    <!-- Account Type -->
                    <div style="margin-bottom: 2rem;">
                        <p class="label-name">Account Type</p>
                        <p class="label-value" style="text-transform: capitalize;"><?php echo htmlspecialchars($user_role); ?></p>
                    </div>

                    <!-- Edit Button -->
                    <a href="javascript:void(0)" onclick="editAccount()" style="display: inline-block; background: #1A1738; color: white; padding: 0.75rem 2rem; border-radius: 0.5rem; text-decoration: none; font-weight: 700; font-size: 1rem; cursor: pointer; border: none; transition: background 0.3s;">Edit Account</a>
                </div>

                <!-- Right Side: Booking History -->
                <div>
                    <h2 class="section-heading">My Bookings</h2>

                    <?php if (empty($bookings)): ?>
                        <div style="background: white; border: 2px dashed #ccc; border-radius: 0.75rem; padding: 3rem; text-align: center;">
                            <p style="font-family: 'Georgia', serif; font-size: 1.1rem; color: #666; margin: 0;">You haven't made any bookings yet.</p>
                            <a href="/Book" style="display: inline-block; margin-top: 1.5rem; background: #1A1738; color: white; padding: 0.75rem 2rem; border-radius: 0.5rem; text-decoration: none; font-weight: 700;">Book an Event</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <div class="booking-card">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                    <div style="flex: 1;">
                                        <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #1a1a1a; margin: 0 0 0.5rem 0; text-transform: capitalize;">
                                            <?php echo htmlspecialchars($booking['event_type']); ?> Event
                                        </h3>
                                        <p style="color: #666; font-family: 'Georgia', serif; margin: 0; font-size: 0.95rem;">
                                            📅 <?php echo date('M d, Y', strtotime($booking['event_date'])); ?>
                                        </p>
                                    </div>
                                    <div style="text-align: right;">
                                        <?php
                                        $status = strtolower($booking['status']);
                                        $statusClass = 'status-' . $status;
                                        ?>
                                        <span class="<?php echo $statusClass; ?>"><?php echo ucfirst($status); ?></span>
                                    </div>
                                </div>

                                <!-- Booking Details -->
                                <div style="background: #f9f5f0; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                        <div>
                                            <p class="label-name" style="margin: 0 0 0.25rem 0;">Guests</p>
                                            <p class="label-value" style="margin: 0;">👥 <?php echo htmlspecialchars($booking['guest_count']); ?> attendees</p>
                                        </div>
                                        <div>
                                            <p class="label-name" style="margin: 0 0 0.25rem 0;">Total Cost</p>
                                            <p class="price-text" style="margin: 0;">₱<?php echo number_format($booking['total_price'] ?? $booking['total_cost'] ?? 0, 2); ?></p>
                                        </div>
                                    </div>

                                    <?php if (!empty($booking['special_requests'])): ?>
                                        <div>
                                            <p class="label-name" style="margin: 0 0 0.25rem 0;">Special Requests</p>
                                            <p class="label-value" style="margin: 0; font-style: italic;">📝 <?php echo htmlspecialchars($booking['special_requests']); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Action Buttons -->
                                <div style="display: flex; gap: 1rem;">
                                    <a href="BookingDashboard.php?booking_id=<?php echo $booking['id']; ?>" style="flex: 1; text-align: center; background: #1A1738; color: white; padding: 0.625rem 1rem; border-radius: 0.5rem; text-decoration: none; font-weight: 700; font-size: 0.95rem;">View Details</a>
                                    <?php if ($status === 'pending' || $status === 'confirmed'): ?>
                                        <button onclick="cancelBooking(<?php echo $booking['id']; ?>)" style="flex: 1; background: #E63946; color: white; padding: 0.625rem 1rem; border-radius: 0.5rem; border: none; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: background 0.3s;" onmouseover="this.style.background='#d62828'" onmouseout="this.style.background='#E63946'">Cancel Booking</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

</main>

<div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 1rem; padding: 2rem; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 1.75rem; color: #1a1a1a; margin-bottom: 1.5rem;">Edit Account</h2>

        <form id="editForm" style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div>
                <label style="font-family: 'Georgia', serif; font-weight: 600; color: #1A1738; display: block; margin-bottom: 0.5rem;">First Name</label>
                <input type="text" id="firstName" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 1rem; font-family: 'Georgia', serif;" required>
            </div>

            <div>
                <label style="font-family: 'Georgia', serif; font-weight: 600; color: #1A1738; display: block; margin-bottom: 0.5rem;">Last Name</label>
                <input type="text" id="lastName" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 1rem; font-family: 'Georgia', serif;" required>
            </div>

            <div>
                <label style="font-family: 'Georgia', serif; font-weight: 600; color: #1A1738; display: block; margin-bottom: 0.5rem;">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 1rem; font-family: 'Georgia', serif;" required>
            </div>

            <div>
                <label style="font-family: 'Georgia', serif; font-weight: 600; color: #1A1738; display: block; margin-bottom: 0.5rem;">Phone Number</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>" style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 0.5rem; font-size: 1rem; font-family: 'Georgia', serif;">
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                <button type="submit" style="flex: 1; background: #1A1738; color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none; font-weight: 700; font-size: 1rem; cursor: pointer; transition: background 0.3s;">Save Changes</button>
                <button type="button" onclick="closeEditModal()" style="flex: 1; background: #e5e7eb; color: #333; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none; font-weight: 700; font-size: 1rem; cursor: pointer; transition: background 0.3s;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editAccount() {
        document.getElementById('editModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    document.getElementById('editForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const data = {
            action: 'update_profile',
            first_name: formData.get('first_name'),
            last_name: formData.get('last_name'),
            email: formData.get('email'),
            phone: formData.get('phone')
        };

        fetch('/api/bookings.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ Profile updated successfully');
                    location.reload();
                } else {
                    alert('Error: ' + (data.error || 'Failed to update profile'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating profile. Please try again.');
            });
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
                        alert('✓ Booking cancelled successfully');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to cancel booking'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error cancelling booking. Please try again.');
                });
        }
    }
</script>

<?php include '../components/footer.php'; ?>