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
include '../services/VenueService.php';
include '../services/ServiceManager.php';

$booking_service = new BookingService($conn);
$venue_service = new VenueService($conn);
$service_manager = new ServiceManager($conn);

$page_title = 'Book Your Event';
include '../components/header.php';
?>

<style>
  .book-heading {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    color: #1a1a1a;
    font-weight: 600;
    letter-spacing: 1px;
  }

  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.75rem;
    color: #1a1a1a;
    font-weight: 600;
    text-align: center;
    letter-spacing: 0.5px;
  }

  .box-title {
    font-weight: 700;
    font-size: 1.1rem;
    letter-spacing: 0.5px;
  }

  .label-text {
    font-family: 'Georgia', serif;
    font-size: 1rem;
    color: #333;
  }

  .price-display {
    font-family: 'Georgia', serif;
    font-size: 1.75rem;
    font-weight: 700;
    color: #00b4b4;
  }

  .btn-primary {
    background: #1A1738;
    color: white;
    padding: 0.875rem 2.5rem;
    border-radius: 0.5rem;
    border: none;
    font-weight: 700;
    font-size: 1.05rem;
    cursor: pointer;
    transition: background 0.3s;
  }

  .btn-primary:hover {
    background: #0F0F23;
  }
</style>

<main>
  <!-- Page Title -->
  <section style="padding: 3rem 1rem; background: linear-gradient(135deg, #F5F9FF 0%, #F3F1EA 100%); text-align: center;">
    <div class="container">
      <h1 class="book-heading">BOOK YOUR EVENT</h1>
      <p style="font-size: 1.1rem; color: #666; margin-top: 1rem; font-family: 'Georgia', serif;">Create unforgettable memories with Everest Events</p>
    </div>
  </section>

  <!-- Initial Booking Form -->
  <section id="initialForm" style="padding: 3rem 1rem; background: white;">
    <div class="container">
      <div style="max-width: 900px; margin: 0 auto;">

        <!-- SELECT YOUR PACKAGE Section -->
        <div style="margin-bottom: 3rem;">
          <h2 class="section-title" style="margin-bottom: 2rem;">SELECT YOUR PACKAGE</h2>

          <!-- Event Type Selection -->
          <div style="background: white; border: 2px solid #1A1738; border-radius: 0.75rem; margin-bottom: 1.5rem; overflow: hidden;">
            <div style="background: linear-gradient(135deg, #1A1738 0%, #0F0F23 100%); color: white; padding: 1.25rem; font-weight: 700; text-align: center; font-size: 1.1rem; letter-spacing: 0.5px;">What type of event are you planning?</div>
            <div style="padding: 1.75rem; background: #fafafa;">
              <label style="display: block; margin-bottom: 1rem; cursor: pointer; font-size: 1.05rem;">
                <input type="radio" name="eventType" value="wedding" checked onchange="updatePricing()" style="margin-right: 0.75rem; width: 18px; height: 18px; cursor: pointer;">
                <span class="label-text">Wedding Event</span>
              </label>
              <label style="display: block; cursor: pointer; font-size: 1.05rem;">
                <input type="radio" name="eventType" value="debut" onchange="updatePricing()" style="margin-right: 0.75rem; width: 18px; height: 18px; cursor: pointer;">
                <span class="label-text">Debut Event</span>
              </label>
            </div>
          </div>

          <!-- Venue Selection -->
          <div style="background: white; border: 2px solid #1A1738; border-radius: 0.75rem; overflow: hidden;">
            <div style="background: linear-gradient(135deg, #1A1738 0%, #0F0F23 100%); color: white; padding: 1.25rem; font-weight: 700; text-align: center; font-size: 1.1rem; letter-spacing: 0.5px;">Select Your Venue</div>
            <div style="padding: 1.75rem; background: #fafafa;">
              <?php
              $venues = $venue_service->getAllVenues();
              foreach ($venues as $venue) {
                echo '<label style="display: block; margin-bottom: 1rem; cursor: pointer; font-size: 1rem;">
                  <input type="radio" name="venue_id" value="' . $venue['id'] . '" data-price="' . $venue['price_per_hour'] . '" onchange="updatePricing()" style="margin-right: 0.75rem; width: 18px; height: 18px; cursor: pointer;"> 
                  <span class="label-text">' . htmlspecialchars($venue['name']) . ' - ₱' . number_format($venue['price_per_hour'], 2) . '/hr</span>
                </label>';
              }
              ?>
            </div>
          </div>

          <!-- Services Selection -->
          <div style="background: white; border: 2px solid #1A1738; border-radius: 0.75rem; margin-top: 1.5rem; overflow: hidden;">
            <div style="background: linear-gradient(135deg, #1A1738 0%, #0F0F23 100%); color: white; padding: 1.25rem; font-weight: 700; text-align: center; font-size: 1.1rem; letter-spacing: 0.5px;">Add Services (Check all that apply)</div>
            <div style="padding: 1.75rem;">
              <?php
              $categories = ['Catering', 'Hair & Makeup', 'Event Styling', 'Photography & Video'];
              foreach ($categories as $cat) {
                $services = $service_manager->getServicesByName($cat);
                echo '<div style="margin-bottom: 1.5rem;"><h4 class="label-text" style="font-weight: 600; margin-bottom: 1rem; color: #1A1738;">' . htmlspecialchars($cat) . '</h4>';
                foreach ($services as $service) {
                  echo '<label style="display: block; margin-bottom: 0.75rem; cursor: pointer; font-size: 1rem;">
                    <input type="checkbox" name="services[]" value="' . $service['id'] . '" data-price="' . $service['price'] . '" onchange="updatePricing()" style="margin-right: 0.75rem; width: 18px; height: 18px; cursor: pointer;"> 
                    <span class="label-text">' . htmlspecialchars($service['name']) . ' - ₱' . number_format($service['price'], 2) . '</span>
                  </label>';
                }
                echo '</div>';
              }
              ?>
            </div>
          </div>
        </div>

        <!-- Pricing Display & Book Now Button -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem; background: linear-gradient(135deg, #F5F9FF 0%, #F3F1EA 100%); padding: 2rem; border-radius: 0.75rem;">
          <div>
            <p style="font-size: 0.95rem; color: #666; margin: 0 0 0.5rem 0; font-family: 'Georgia', serif;">Estimated Total Cost</p>
            <div class="price-display" id="totalPrice">₱0.00</div>
            <div style="margin-top: 1rem; font-size: 0.85rem; color: #555; font-family: 'Georgia', serif; line-height: 1.4;">
              <p style="margin: 0 0 0.25rem 0;"><strong>Downpayment (30%):</strong> <span id="downpaymentDisplay">₱0.00</span></p>
              <p style="margin: 0;"><strong>Remaining Balance:</strong> <span id="balanceDisplay">₱0.00</span></p>
            </div>
          </div>
          <button onclick="expandBookingForm()" class="btn-primary">Proceed to Booking</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Expanded Booking Form (Hidden initially) -->
  <section id="expandedForm" style="padding: 3rem 1rem; background: linear-gradient(135deg, #F5F9FF 0%, #F3F1EA 100%); display: none;">
    <div class="container">
      <div style="max-width: 900px; margin: 0 auto; border: 3px solid #1A1738; border-radius: 1rem; padding: 2.5rem; background: white;">

        <h2 class="section-title" style="margin-bottom: 2.5rem;">CONFIRM YOUR BOOKING</h2>

        <!-- Booking Details Form -->
        <form id="bookingForm" style="margin-bottom: 2rem;">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
            <div>
              <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; font-size: 1rem; color: #1a1a1a;">Event Date *</label>
              <input type="date" id="eventDate" name="event_date" required style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 0.5rem; box-sizing: border-box; font-size: 1rem;">
            </div>
            <div>
              <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; font-size: 1rem; color: #1a1a1a;">Number of Attendees *</label>
              <input type="number" id="attendees" name="guest_count" required min="1" style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 0.5rem; box-sizing: border-box; font-size: 1rem;">
            </div>
          </div>

          <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; font-size: 1rem; color: #1a1a1a;">Special Requests or Comments</label>
            <textarea id="specialRequests" name="special_requests" style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 0.5rem; box-sizing: border-box; resize: vertical; height: 100px; font-size: 1rem; font-family: inherit;"></textarea>
          </div>

          <!-- Summary -->
          <div style="background: #f9f5e8; padding: 1.5rem; border-radius: 0.75rem; margin-bottom: 2rem;">
            <h3 class="section-title" style="font-size: 1.5rem; margin-bottom: 1.5rem;">Booking Summary</h3>
            <div id="bookingSummary" style="margin-bottom: 1rem;">
              <!-- Summary will be populated by JavaScript -->
            </div>
            <div style="border-top: 2px solid #ddd; padding-top: 1rem; text-align: right;">
              <p class="label-text" style="color: #666; margin-bottom: 0.5rem;">Total Cost</p>
              <div class="price-display" id="summaryTotal">₱0.00</div>
              <div style="margin-top: 1rem; font-size: 0.9rem; line-height: 1.6;">
                <p style="margin: 0.5rem 0;"><strong>Downpayment (30%):</strong> <span id="summaryDownpayment">₱0.00</span></p>
                <p style="margin: 0;"><strong>Remaining Balance:</strong> <span id="summaryBalance">₱0.00</span></p>
              </div>
            </div>
          </div>

          <!-- Confirm Buttons -->
          <div style="display: flex; gap: 1.5rem; justify-content: center;">
            <button type="button" onclick="cancelBooking()" style="background: #9ca3af; color: white; padding: 0.875rem 2.5rem; border-radius: 0.5rem; border: none; font-weight: 700; font-size: 1.05rem; cursor: pointer; transition: background 0.3s;">CANCEL</button>
            <button type="submit" style="background: #1A1738; color: white; padding: 0.875rem 2.5rem; border-radius: 0.5rem; border: none; font-weight: 700; font-size: 1.05rem; cursor: pointer; transition: background 0.3s;">CONFIRM BOOKING</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section style="padding: 4rem 1rem; background: white;">
    <div class="container" style="max-width: 700px;">
      <h2 class="section-title" style="margin-bottom: 2rem;">Frequently Asked Questions</h2>

      <div style="margin-bottom: 2rem;">
        <h4 style="color: #1A1738; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; font-family: 'Georgia', serif;">How far in advance should I book?</h4>
        <p style="color: #666; font-family: 'Georgia', serif; line-height: 1.6; margin: 0;">We recommend booking 3-6 months in advance for wedding events and 1-3 months for other celebrations. Rush bookings are available subject to availability.</p>
      </div>

      <div style="margin-bottom: 2rem;">
        <h4 style="color: #1A1738; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; font-family: 'Georgia', serif;">What's your cancellation policy?</h4>
        <p style="color: #666; font-family: 'Georgia', serif; line-height: 1.6; margin: 0;">Cancellations made 30+ days before the event receive a full refund. Cancellations within 30 days are subject to 50% penalty.</p>
      </div>

      <div style="margin-bottom: 2rem;">
        <h4 style="color: #1A1738; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; font-family: 'Georgia', serif;">Can I customize my package?</h4>
        <p style="color: #666; font-family: 'Georgia', serif; line-height: 1.6; margin: 0;">Absolutely! All our packages can be fully customized to fit your specific needs and budget. Contact us to discuss your requirements.</p>
      </div>

      <div>
        <h4 style="color: #1A1738; font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; font-family: 'Georgia', serif;">Do you provide add-ons?</h4>
        <p style="color: #666; font-family: 'Georgia', serif; line-height: 1.6; margin: 0;">Yes, we offer various add-ons including hair/makeup, premium decorations, additional photography, and more. Ask our team for a complete list.</p>
      </div>
    </div>
  </section>

</main>

<script>
  const priceMap = {
    venues: <?php
            $venues = $venue_service->getAllVenues();
            $venueMap = [];
            foreach ($venues as $v) {
              $venueMap[$v['id']] = $v['price_per_hour'];
            }
            echo json_encode($venueMap);
            ?>,
    services: <?php
              $allServices = $service_manager->getAllServices();
              $serviceMap = [];
              foreach ($allServices as $s) {
                $serviceMap[$s['id']] = $s['price'];
              }
              echo json_encode($serviceMap);
              ?>
  };

  function updatePricing() {
    let total = 0;

    // Add venue price
    const venueRadio = document.querySelector('input[name="venue_id"]:checked');
    if (venueRadio) {
      const venuePrice = parseFloat(venueRadio.dataset.price) * 4; // Assume 4-hour event
      total += venuePrice;
    }

    // Add selected services
    const serviceCheckboxes = document.querySelectorAll('input[name="services[]"]:checked');
    serviceCheckboxes.forEach(checkbox => {
      total += parseFloat(checkbox.dataset.price);
    });

    // Calculate downpayment (30%) and remaining balance
    const downpayment = total * 0.30;
    const balance = total - downpayment;

    // Update display
    document.getElementById('totalPrice').textContent = '₱' + total.toLocaleString('en-PH', {
      minimumFractionDigits: 2
    });

    document.getElementById('downpaymentDisplay').textContent = '₱' + downpayment.toLocaleString('en-PH', {
      minimumFractionDigits: 2
    });

    document.getElementById('balanceDisplay').textContent = '₱' + balance.toLocaleString('en-PH', {
      minimumFractionDigits: 2
    });
  }

  function expandBookingForm() {
    document.getElementById('initialForm').style.display = 'none';
    document.getElementById('expandedForm').style.display = 'block';
    updateSummary();
    window.scrollTo(0, 0);
  }

  function cancelBooking() {
    document.getElementById('expandedForm').style.display = 'none';
    document.getElementById('initialForm').style.display = 'block';
  }

  function updateSummary() {
    let summary = '';

    // Event type
    const eventType = document.querySelector('input[name="eventType"]:checked').value;
    summary += '<p class="label-text"><strong>Event Type:</strong> ' + (eventType === 'wedding' ? 'Wedding' : 'Debut') + '</p>';

    // Venue
    const venueRadio = document.querySelector('input[name="venue_id"]:checked');
    if (venueRadio) {
      const venueName = venueRadio.parentElement.querySelector('.label-text').textContent.split(' - ')[0];
      summary += '<p class="label-text"><strong>Venue:</strong> ' + venueName + '</p>';
    }

    // Services
    const serviceCheckboxes = document.querySelectorAll('input[name="services[]"]:checked');
    if (serviceCheckboxes.length > 0) {
      summary += '<p class="label-text"><strong>Services:</strong></p><ul style="margin: 0.5rem 0 0 1.5rem;">';
      serviceCheckboxes.forEach(checkbox => {
        const label = checkbox.parentElement.querySelector('.label-text').textContent;
        summary += '<li class="label-text">' + label + '</li>';
      });
      summary += '</ul>';
    }

    document.getElementById('bookingSummary').innerHTML = summary;

    // Update total in summary too
    const total = document.getElementById('totalPrice').textContent;
    const totalAmount = parseFloat(total.replace('₱', '').replace(/,/g, ''));
    const downpayment = totalAmount * 0.30;
    const balance = totalAmount - downpayment;

    document.getElementById('summaryTotal').textContent = total;
    document.getElementById('summaryDownpayment').textContent = '₱' + downpayment.toLocaleString('en-PH', {
      minimumFractionDigits: 2
    });
    document.getElementById('summaryBalance').textContent = '₱' + balance.toLocaleString('en-PH', {
      minimumFractionDigits: 2
    });
  }

  // Handle form submission
  document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData();
    formData.append('action', 'create_booking');
    formData.append('event_type', document.querySelector('input[name="eventType"]:checked').value);
    formData.append('event_date', document.getElementById('eventDate').value);
    formData.append('guest_count', document.getElementById('attendees').value);
    formData.append('special_requests', document.getElementById('specialRequests').value);

    const venueRadio = document.querySelector('input[name="venue_id"]:checked');
    if (venueRadio) {
      formData.append('venue_id', venueRadio.value);
    }

    const serviceCheckboxes = document.querySelectorAll('input[name="services[]"]:checked');
    const services = [];
    serviceCheckboxes.forEach(checkbox => {
      services.push(checkbox.value);
    });
    formData.append('services', JSON.stringify(services));

    fetch('/app/api/bookings.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('✓ Booking confirmed! Booking ID: ' + data.booking_id + '\nOur team will contact you shortly.');
          window.location.href = '/app/pages/BookingDashboard.php';
        } else {
          alert('Error: ' + (data.error || 'Failed to create booking'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error submitting booking. Please try again.');
      });
  });

  // Initialize pricing on page load
  updatePricing();
</script>

<?php include '../components/footer.php'; ?>