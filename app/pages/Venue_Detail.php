<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Venue Details';
include '../components/header.php';

// Get venue ID from URL
$venue_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Sample venue data
$venues = [
  1 => [
    'name' => 'Grand Hyatt Manila',
    'image' => 'venue_hyatt.jpg',
    'price' => 500,
    'capacity' => '500+',
    'description' => 'Luxury hotel venue with world-class amenities and stunning views of the city',
  ],
  2 => [
    'name' => 'Kauai Beach Club',
    'image' => 'venue_kauai.jpg',
    'price' => 350,
    'capacity' => '300',
    'description' => 'Beautiful beachfront venue with ocean views and modern facilities',
  ],
  3 => [
    'name' => 'Alexandrite Grand Ballroom',
    'image' => 'venue_alexandrite.jpg',
    'price' => 400,
    'capacity' => '400',
    'description' => 'Elegant ballroom with exquisite décor and professional event support',
  ],
  4 => [
    'name' => 'Golden Palace Events',
    'image' => 'venue_goldenpalace.jpg',
    'price' => 300,
    'capacity' => '250',
    'description' => 'Sophisticated venue perfect for weddings and corporate events',
  ],
];

$venue = $venues[$venue_id] ?? $venues[1];
?>

<main>
  <!-- Breadcrumb -->
  <div class="section" style="padding: 1rem 0;">
    <div class="container">
      <div class="breadcrumb">
        <a href="/directory_venue">Venues</a>
        <span>/</span>
        <span><?php echo htmlspecialchars($venue['name']); ?></span>
      </div>
    </div>
  </div>

  <!-- Venue Header -->
  <section class="section">
    <div class="container">
      <div class="grid grid-cols-2" style="gap: 3rem; align-items: start;">
        <!-- Image -->
        <div>
          <div style="width: 100%; height: 400px; background: #e5e7eb; border-radius: 0.75rem; overflow: hidden;">
            <img src="../../public/images/venues/<?php echo htmlspecialchars($venue['image']); ?>" alt="<?php echo htmlspecialchars($venue['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        </div>

        <!-- Details -->
        <div>
          <h1 style="margin-top: 0; margin-bottom: 1rem;"><?php echo htmlspecialchars($venue['name']); ?></h1>
          <p style="color: #666; font-size: 1.125rem; margin-bottom: 1.5rem;"><?php echo htmlspecialchars($venue['description']); ?></p>

          <div style="background: #f8fafc; padding: 1.5rem; border-radius: 0.75rem; margin-bottom: 1.5rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
              <div>
                <h4 style="color: #0c63ff; margin: 0 0 0.5rem; font-size: 0.875rem;">RENTAL PRICE</h4>
                <p style="font-size: 1.75rem; font-weight: 700; margin: 0;">$<?php echo htmlspecialchars($venue['price']); ?>/hr</p>
              </div>
              <div>
                <h4 style="color: #0c63ff; margin: 0 0 0.5rem; font-size: 0.875rem;">CAPACITY</h4>
                <p style="font-size: 1.75rem; font-weight: 700; margin: 0;"><?php echo htmlspecialchars($venue['capacity']); ?></p>
              </div>
            </div>
          </div>

          <a href="/Book" class="btn btn-primary btn-lg" style="width: 100%; text-align: center;">Reserve This Venue</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Amenities -->
  <section class="section" style="background: #f8fafc;">
    <div class="container">
      <h2 style="text-align: center; margin-bottom: 2rem;">Amenities & Features</h2>
      <div class="grid grid-cols-4">
        <div style="text-align: center; padding: 1.5rem;">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">🅿️</div>
          <h4>Free Parking</h4>
        </div>
        <div style="text-align: center; padding: 1.5rem;">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">🎤</div>
          <h4>Sound System</h4>
        </div>
        <div style="text-align: center; padding: 1.5rem;">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">🍽️</div>
          <h4>In-house Catering</h4>
        </div>
        <div style="text-align: center; padding: 1.5rem;">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">🚿</div>
          <h4>Restrooms</h4>
        </div>
      </div>
    </div>
  </section>

  <!-- Additional Info -->
  <section class="section">
    <div class="container">
      <div class="grid grid-cols-3" style="gap: 2rem;">
        <div class="card">
          <h3 class="card-title">Location</h3>
          <p class="card-text">Metro Manila, Philippines with easy access via major roads and public transportation</p>
        </div>

        <div class="card">
          <h3 class="card-title">Hours</h3>
          <p class="card-text">Monday - Sunday: 9:00 AM - Midnight. Extended hours available upon request</p>
        </div>

        <div class="card">
          <h3 class="card-title">Capacity</h3>
          <p class="card-text">Can accommodate <?php echo htmlspecialchars($venue['capacity']); ?> guests. Flexible setup for various arrangements</p>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include '../components/footer.php'; ?>