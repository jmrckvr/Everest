<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Event Styling';
include '../components/header.php';
?>

<main>
  <!-- Page Header -->
  <section style="padding: 3rem 1rem; background: white; text-align: center;">
    <div class="container">
      <h1 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #1a1a1a; margin-bottom: 1rem;">Event Styling</h1>
      <p style="font-size: 1.125rem; color: #2E2E2E; line-height: 1.8;">Transform your venue with stunning decorations and styling services</p>
    </div>
  </section>

  <!-- Event Styling Showcase -->
  <section style="padding: 3rem 1rem; background: #ffffff;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 1200px; margin: 0 auto;">

        <!-- Style 1 -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/services/styling/es_elegance.jpg" alt="Elegance Styling" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Elegance Style</h3>
            <p style="color: #666; margin-bottom: 1rem;">Classic and sophisticated decoration with timeless elegance.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

        <!-- Style 2 -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/services/styling/es_aura.jpg" alt="Aura Styling" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Aura Style</h3>
            <p style="color: #666; margin-bottom: 1rem;">Modern and trendy styling with contemporary flair.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

        <!-- Style 3 -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/services/styling/es_grandluxe.jpg" alt="Grand Luxe Styling" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Grand Luxe Style</h3>
            <p style="color: #666; margin-bottom: 1rem;">Opulent and luxurious styling for unforgettable celebrations.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section style="padding: 3rem 1rem; background: white;">
    <div class="container">
      <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; text-align: center; margin-bottom: 2rem; color: #1a1a1a;">Our Event Styling Services</h2>
      <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; max-width: 900px; margin: 0 auto;">
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Venue Decoration</h4>
          <p style="color: #2E2E2E;">Complete venue transformation with theme-based decorations</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Floral Arrangements</h4>
          <p style="color: #2E2E2E;">Custom floral designs and centerpieces for every occasion</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Lighting & Ambiance</h4>
          <p style="color: #2E2E2E;">Professional lighting design to set the perfect mood</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Setup & Installation</h4>
          <p style="color: #2E2E2E;">Complete setup and installation of all decorative elements</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section style="padding: 2rem; background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%); color: #333; text-align: center;">
    <div class="container">
      <h2 style="color: #1a1a1a; margin-bottom: 1rem;">Ready to Style Your Event?</h2>
      <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 2rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600;">Book Now</a>
    </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>