<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include '../config/db.php';
include '../services/VenueService.php';

$venue_service = new VenueService($conn);
$venues = $venue_service->getAllVenues();

$page_title = 'Venues - Event Locations';
include '../components/header.php';
?>

<style>
  .venue-card {
    background: white;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    height: 100%;
    border: 1px solid #f0f0f0;
  }

  .venue-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    border-color: #e0e0e0;
  }

  .venue-card-image {
    width: 100%;
    height: 300px;
    background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }

  .venue-card-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%);
  }

  .venue-card-content {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .venue-card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: #1a1a1a;
    margin: 0 0 0.5rem 0;
    font-weight: 700;
  }

  .venue-card-location {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .venue-card-details {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
  }

  .venue-detail-item {
    display: flex;
    flex-direction: column;
  }

  .venue-detail-label {
    color: #999;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
  }

  .venue-detail-value {
    color: #333;
    font-size: 1rem;
    font-weight: 600;
  }

  .venue-card-footer {
    margin-top: auto;
    padding-top: 1rem;
    border-top: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .venue-card-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: #333;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .venue-card:hover .venue-card-cta {
    color: #1a1a1a;
    gap: 0.75rem;
  }

  .venue-card-badge {
    display: inline-block;
    background: #f5f5f5;
    color: #666;
    padding: 0.25rem 0.75rem;
    border-radius: 2rem;
    font-size: 0.75rem;
    font-weight: 500;
  }
</style>

<main>
  <!-- Page Header -->
  <section class="section" style="background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%); color: #333;">
    <div class="container">
      <h1 style="color: #1a1a1a; margin-bottom: 1rem;">Venue Listings</h1>
      <p style="font-size: 1.125rem; color: #666;">Discover the perfect location for your event</p>
    </div>
  </section>

  <!-- Venues Grid -->
  <section class="section">
    <div class="container">
      <div class="grid grid-cols-2" style="gap: 2.5rem; margin-bottom: 2rem;">
        <?php if (!empty($venues)): ?>
          <?php foreach ($venues as $venue): ?>
            <a href="Book.php?venue_id=<?php echo $venue['id']; ?>" style="text-decoration: none; color: inherit;">
              <div class="venue-card">
                <div class="venue-card-image">
                  <?php if (!empty($venue['featured_image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($venue['featured_image_url']); ?>" alt="<?php echo htmlspecialchars($venue['name']); ?>">
                  <?php else: ?>
                    <span style="color: #ccc; font-size: 0.9rem;">No image available</span>
                  <?php endif; ?>
                </div>

                <div class="venue-card-content">
                  <h3 class="venue-card-title"><?php echo htmlspecialchars($venue['name']); ?></h3>

                  <p class="venue-card-location">
                    📍 <?php echo htmlspecialchars($venue['location']); ?>
                  </p>

                  <div class="venue-card-details">
                    <div class="venue-detail-item">
                      <span class="venue-detail-label">Price</span>
                      <span class="venue-detail-value">₱<?php echo number_format($venue['price_per_hour'], 2); ?>/hr</span>
                    </div>
                    <div class="venue-detail-item">
                      <span class="venue-detail-label">Capacity</span>
                      <span class="venue-detail-value"><?php echo $venue['capacity']; ?> guests</span>
                    </div>
                  </div>

                  <div class="venue-card-footer">
                    <span class="venue-card-cta">
                      Book Now
                      <span style="transition: transform 0.3s ease;">→</span>
                    </span>
                    <span class="venue-card-badge">Available</span>
                  </div>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="grid-column: 1 / -1; text-align: center; color: #999; padding: 3rem;">No venues available at the moment.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section" style="background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%); color: #333; text-align: center;">
    <div class="container-small">
      <h2 style="color: white;">Found Your Perfect Venue?</h2>
      <p style="color: rgba(255,255,255,0.9); margin-bottom: 2rem;">Reserve it today and start planning</p>
      <a href="/Book" class="btn btn-lg" style="background: white; color: #333; border: 1px solid #e0e0e0; font-weight: 700;">Book a Venue</a>
    </div>
  </section>
</main>

<?php include '../components/footer.php'; ?>