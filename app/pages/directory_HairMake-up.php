<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Hair & Makeup Services';
include '../components/header.php';
?>

<main>
  <!-- Page Header -->
  <section style="padding: 3rem 1rem; background: white; text-align: center;">
    <div class="container">
      <h1 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #1a1a1a; margin-bottom: 1rem;">Hair & Makeup</h1>
      <p style="font-size: 1.125rem; color: #2E2E2E; line-height: 1.8;">Professional beauty services to make you feel absolutely stunning</p>
    </div>
  </section>

  <!-- Hair & Makeup Showcase -->
  <section style="padding: 3rem 1rem; background: #ffffff;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 1200px; margin: 0 auto;">

        <!-- Bridal Makeup -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/services/hair-makeup/hm_luxe.jpg" alt="Bridal Makeup" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Bridal Makeup</h3>
            <p style="color: #666; margin-bottom: 1rem;">Full bridal makeup with premium products and professional application.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

        <!-- Hair Styling -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/services/hair-makeup/hm_classic.jpg" alt="Hair Styling" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Hair Styling</h3>
            <p style="color: #666; margin-bottom: 1rem;">Professional hair styling for all occasions and preferences.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

        <!-- Combo Package -->
        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="../../public/images/services/hair-makeup/hm_fresh.jpg" alt="Combo Package" style="width: 100%; height: 300px; object-fit: cover;">
          <div style="padding: 1.5rem; background: white;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.5rem;">Hair & Makeup Combo</h3>
            <p style="color: #666; margin-bottom: 1rem;">Complete hair and makeup package for a polished, unified look.</p>
            <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none;">Book Now</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section style="padding: 3rem 1rem; background: white;">
    <div class="container">
      <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; text-align: center; margin-bottom: 2rem; color: #1A1738;">Why Choose Our Beauty Services</h2>
      <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; max-width: 900px; margin: 0 auto;">
        <div>
          <h4 style="color: #00BFA6; margin-bottom: 0.5rem;">✓ Expert Artists</h4>
          <p style="color: #2E2E2E;">Experienced makeup artists and hair stylists with proven expertise</p>
        </div>
        <div>
          <h4 style="color: #00BFA6; margin-bottom: 0.5rem;">✓ Premium Products</h4>
          <p style="color: #2E2E2E;">High-quality, long-lasting makeup and styling products</p>
        </div>
        <div>
          <h4 style="color: #00BFA6; margin-bottom: 0.5rem;">✓ Customized Look</h4>
          <p style="color: #2E2E2E;">Personalized designs tailored to your preferences and style</p>
        </div>
        <div>
          <h4 style="color: #00BFA6; margin-bottom: 0.5rem;">✓ On-Site Services</h4>
          <p style="color: #2E2E2E;">We can provide services at your venue for convenience</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section style="padding: 2rem; background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%); color: #333; text-align: center;">
    <div class="container">
      <h2 style="color: #1a1a1a; margin-bottom: 1rem;">Ready to Look Your Best?</h2>
      <a href="/Book" class="btn" style="background: white; color: #333; border: 1px solid #e0e0e0; padding: 0.75rem 2rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600;">Book Beauty Services</a>
    </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>