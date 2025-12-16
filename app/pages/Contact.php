<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include '../config/db.php';
include '../services/ContactService.php';

$contact_service = new ContactService($conn);
$user_id = $_SESSION['user_id'] ?? null;
$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sender_name = $_POST['name'] ?? '';
  $sender_email = $_POST['email'] ?? '';
  $sender_phone = $_POST['phone'] ?? '';
  $subject = $_POST['subject'] ?? '';
  $message_content = $_POST['message'] ?? '';

  $result = $contact_service->createMessage($sender_name, $sender_email, $subject, $message_content, $user_id);
  $message = $result['message'];
  $message_type = $result['success'] ? 'success' : 'error';
}

$page_title = 'Contact Us';
include '../components/header.php';
?>

<main>
  <!-- Page Header -->
  <section class="section" style="background: linear-gradient(135deg, #6d28d9 0%, #0c63ff 100%); color: white;">
    <div class="container">
      <h1 style="color: white; margin-bottom: 1rem;">Get In Touch</h1>
      <p style="font-size: 1.125rem; color: rgba(255,255,255,0.9);">We're here to answer any questions about your event</p>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="section">
    <div class="container">
      <!-- Success/Error Message -->
      <?php if (!empty($message)): ?>
        <div style="background: <?php echo $message_type === 'success' ? '#d1fae5' : '#fee2e2'; ?>; color: <?php echo $message_type === 'success' ? '#065f46' : '#7f1d1d'; ?>; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border-left: 4px solid <?php echo $message_type === 'success' ? '#10b981' : '#ef4444'; ?>;">
          <strong><?php echo $message_type === 'success' ? '✓ Success:' : '✗ Error:'; ?></strong> <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <div class="grid grid-cols-2" style="gap: 3rem; margin-bottom: 2rem;">
        <!-- Contact Info -->
        <div>
          <h2 style="margin-bottom: 1.5rem;">Contact Information</h2>

          <div style="margin-bottom: 2rem;">
            <h4 style="color: #0c63ff; margin-bottom: 0.5rem;">📍 Address</h4>
            <p style="color: #666; line-height: 1.6;">
              Everest Event Management<br>
              Metro Manila, Philippines<br>
              Suite 1000, Manila Tower
            </p>
          </div>

          <div style="margin-bottom: 2rem;">
            <h4 style="color: #0c63ff; margin-bottom: 0.5rem;">📞 Phone</h4>
            <p style="color: #666; line-height: 1.6;">
              <strong>Main:</strong> +63 2 1234 5678<br>
              <strong>Mobile:</strong> +63 900 123 4567<br>
              <strong>Support:</strong> +63 900 987 6543
            </p>
          </div>

          <div style="margin-bottom: 2rem;">
            <h4 style="color: #0c63ff; margin-bottom: 0.5rem;">📧 Email</h4>
            <p style="color: #666; line-height: 1.6;">
              <strong>General:</strong> <a href="mailto:info@everest.com" style="color: #0c63ff; text-decoration: none;">info@everest.com</a><br>
              <strong>Bookings:</strong> <a href="mailto:bookings@everest.com" style="color: #0c63ff; text-decoration: none;">bookings@everest.com</a><br>
              <strong>Support:</strong> <a href="mailto:support@everest.com" style="color: #0c63ff; text-decoration: none;">support@everest.com</a>
            </p>
          </div>

          <div>
            <h4 style="color: #0c63ff; margin-bottom: 1rem;">🕐 Business Hours</h4>
            <p style="color: #666; line-height: 1.8;">
              Monday - Friday: 9:00 AM - 6:00 PM<br>
              Saturday: 10:00 AM - 4:00 PM<br>
              Sunday & Holidays: By appointment
            </p>
          </div>
        </div>

        <!-- Contact Form -->
        <div>
          <h2 style="margin-bottom: 1.5rem;">Send us a Message</h2>
          <form method="POST" action="">
            <div class="form-group">
              <label class="form-label">Your Name</label>
              <input type="text" name="name" class="form-input" placeholder="Full name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-input" placeholder="your@email.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <input type="tel" name="phone" class="form-input" placeholder="+63 900 000 0000" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label class="form-label">Subject</label>
              <input type="text" name="subject" class="form-input" placeholder="What is this about?" required value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label class="form-label">Message</label>
              <textarea name="message" class="form-input" placeholder="Your message..." rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Map Section -->
  <section class="section" style="background: #f8fafc;">
    <div class="container">
      <h2 style="text-align: center; margin-bottom: 2rem;">Visit Us</h2>
      <div style="width: 100%; height: 400px; background: #e5e7eb; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; color: #666;">
        <div style="text-align: center;">
          <p style="font-size: 1.125rem; margin-bottom: 1rem;">📍 Map View</p>
          <p>Interactive map would be displayed here</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Social Media -->
  <section class="section">
    <div class="container">
      <h2 style="text-align: center; margin-bottom: 1.5rem;">Follow Us on Social Media</h2>
      <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="#" class="btn" style="background: #1877f2; color: white; border: none; text-decoration: none;">Facebook</a>
        <a href="#" class="btn" style="background: #000; color: white; border: none; text-decoration: none;">Instagram</a>
        <a href="#" class="btn" style="background: #1da1f2; color: white; border: none; text-decoration: none;">Twitter</a>
        <a href="#" class="btn" style="background: #e60023; color: white; border: none; text-decoration: none;">Pinterest</a>
      </div>
    </div>
  </section>
</main>

<?php include '../components/footer.php'; ?>