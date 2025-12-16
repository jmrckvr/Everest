<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Souvenirs & Gifts';
include '../components/header.php';
?>

<main>
  <!-- Page Header -->
  <section style="padding: 3rem 1rem; background: white; text-align: center;">
    <div class="container">
      <h1 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #1a1a1a; margin-bottom: 1rem;">Souvenirs & Gifts</h1>
      <p style="font-size: 1.125rem; color: #2E2E2E; line-height: 1.8;">Memorable gifts that your guests will treasure</p>
    </div>
  </section>

  <!-- Souvenirs Showcase -->
  <section style="padding: 3rem 1rem; background: #ffffff;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 1200px; margin: 0 auto;">

        <!-- Custom Gifts -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/gallery/customgifts.jpg" alt="Custom Gifts" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Custom Gifts</h3>
            <p style="color: #666; margin-bottom: 1rem;">Personalized souvenirs tailored to your event theme.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Order Now</a>
          </div>
        </div>

        <!-- Gift Baskets -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/gallery/giftbasket.jpg" alt="Gift Baskets" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Gift Baskets</h3>
            <p style="color: #666; margin-bottom: 1rem;">Curated packages filled with premium gifts for guests.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Order Now</a>
          </div>
        </div>

        <!-- Favors & Keepsakes -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/gallery/keepsakes.jpg" alt="Favors" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Favors & Keepsakes</h3>
            <p style="color: #666; margin-bottom: 1rem;">Small tokens to help guests remember your special day.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Order Now</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section style="padding: 3rem 1rem; background: white;">
    <div class="container">
      <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; text-align: center; margin-bottom: 2rem; color: #1a1a1a;">Why Choose Our Souvenirs</h2>
      <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; max-width: 900px; margin: 0 auto;">
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Customization</h4>
          <p style="color: #2E2E2E;">Fully customizable gifts with your event details and branding</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Premium Quality</h4>
          <p style="color: #2E2E2E;">High-quality materials and craftsmanship in every item</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Affordable Pricing</h4>
          <p style="color: #2E2E2E;">Competitive prices for bulk orders and packages</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Fast Delivery</h4>
          <p style="color: #2E2E2E;">Quick turnaround time to meet your event timeline</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section style="padding: 2rem; background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%); color: #333; text-align: center;">
    <div class="container">
      <h2 style="color: #1a1a1a; margin-bottom: 1rem;">Ready to Order Souvenirs?</h2>
      <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 2rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600;">Order Now</a>
    </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>