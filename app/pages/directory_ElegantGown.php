<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Elegant Gowns';
include '../components/header.php';
?>

<main>
  <!-- Page Header -->
  <section style="padding: 3rem 1rem; background: white; text-align: center;">
    <div class="container">
      <h1 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #1a1a1a; margin-bottom: 1rem;">Elegant Gowns</h1>
      <p style="font-size: 1.125rem; color: #2E2E2E; line-height: 1.8;">Beautiful formal wear for your special celebration</p>
    </div>
  </section>

  <!-- Gowns Showcase -->
  <section style="padding: 3rem 1rem; background: #ffffff;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 1200px; margin: 0 auto;">

        <!-- Wedding Gowns -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/gallery/gown1.jpg" alt="Wedding Gowns" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Wedding Gowns</h3>
            <p style="color: #666; margin-bottom: 1rem;">Stunning bridal gowns designed for the perfect bride.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

        <!-- Bridesmaid Dresses -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/gallery/gown2.jpg" alt="Bridesmaid Dresses" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Bridesmaid Dresses</h3>
            <p style="color: #666; margin-bottom: 1rem;">Coordinated gowns for your wedding party in various styles.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

        <!-- Formal Attire -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/gallery/gown3.jpg" alt="Formal Attire" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Formal Attire</h3>
            <p style="color: #666; margin-bottom: 1rem;">Elegant formal wear options for all guests and occasions.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section style="padding: 3rem 1rem; background: white;">
    <div class="container">
      <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; text-align: center; margin-bottom: 2rem; color: #1a1a1a;">Why Choose Our Gowns</h2>
      <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; max-width: 900px; margin: 0 auto;">
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Designer Selection</h4>
          <p style="color: #2E2E2E;">Curated collection from renowned designers and boutiques</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Perfect Fit</h4>
          <p style="color: #2E2E2E;">Expert tailoring and alterations for the perfect fit</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Premium Fabrics</h4>
          <p style="color: #2E2E2E;">High-quality materials and luxurious finishes</p>
        </div>
        <div>
          <h4 style="color: #333; margin-bottom: 0.5rem;">✓ Professional Styling</h4>
          <p style="color: #2E2E2E;">Expert consultations to find your perfect dress</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section style="padding: 2rem; background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%); color: #333; text-align: center;">
    <div class="container">
      <h2 style="color: #1a1a1a; margin-bottom: 1rem;">Find Your Perfect Gown</h2>
      <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 2rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600;">Book Consultation</a>
    </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>