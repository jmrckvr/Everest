<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Photos & Videos';
include '../components/header.php';
?>

<main>
  <!-- Page Header -->
  <section class="section" style="background: linear-gradient(135deg, #f5f5f5 0%, #ffffff 100%); color: #333;">
    <div class="container">
      <h1 style="color: #1a1a1a; margin-bottom: 1rem;">Photography & Videography</h1>
      <p style="font-size: 1.125rem; color: #666;">Professional services to capture your precious moments</p>
    </div>
  </section>

  <!-- Services -->
  <section class="section" style="background: #FFFFFF;">
    <div class="container">
      <div class="grid grid-cols-3">
        <div class="card">
          <img src="../../public/images/gallery/debu1.jpg" alt="Wedding Photography" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem; margin: -1rem -1rem 1rem -1rem;">
          <h3 class="card-title">Wedding Photography</h3>
          <p class="card-text">Professional photographers capturing every beautiful moment of your special day</p>
          <a href="/Book" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 1rem;">Book Now</a>
        </div>

        <div class="card">
          <img src="../../public/images/gallery/videography1.jpg" alt="Videography Services" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem; margin: -1rem -1rem 1rem -1rem;">
          <h3 class="card-title">Videography Services</h3>
          <p class="card-text">High-quality video production and editing for cinematic memories</p>
          <a href="/Book" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 1rem;">Book Now</a>
        </div>

        <div class="card">
          <img src="../../public/images/gallery/bundle1.jpg" alt="Photo & Video Bundle" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem; margin: -1rem -1rem 1rem -1rem;">
          <h3 class="card-title">Photo & Video Bundle</h3>
          <p class="card-text">Complete coverage with both professional photography and videography</p>
          <a href="/Book" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 1rem;">Book Now</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Packages -->
  <section class="section" style="background: #ffffff;">
    <div class="container">
      <h2 style="text-align: center; margin-bottom: 2rem; color: #1a1a1a;">Service Packages</h2>
      <div class="grid grid-cols-3" style="gap: 2rem;">
        <div style="padding: 1.5rem; background: white; border-radius: 0.75rem; border: 1px solid #e0e0e0;">
          <h4 style="color: #1a1a1a;">Basic</h4>
          <p style="font-size: 1.5rem; font-weight: 700; color: #333;">$800</p>
          <ul style="list-style: none; padding: 0; color: #666; font-size: 0.9rem;">
            <li>✓ 4 hours coverage</li>
            <li>✓ 500+ photos</li>
            <li>✓ Digital copies</li>
          </ul>
        </div>

        <div style="padding: 1.5rem; background: white; border-radius: 0.75rem; border: 2px solid #333; transform: scale(1.05);">
          <h4 style="color: #1a1a1a;">Premium</h4>
          <p style="font-size: 1.5rem; font-weight: 700; color: #333;">$1,200</p>
          <ul style="list-style: none; padding: 0; color: #666; font-size: 0.9rem;">
            <li>✓ 8 hours coverage</li>
            <li>✓ 1000+ photos</li>
            <li>✓ Professional editing</li>
            <li>✓ Photo album</li>
          </ul>
        </div>

        <div style="padding: 1.5rem; background: white; border-radius: 0.75rem; border: 1px solid #e0e0e0;">
          <h4 style="color: #1a1a1a;">Full Package</h4>
          <p style="font-size: 1.5rem; font-weight: 700; color: #333;">$2,000</p>
          <ul style="list-style: none; padding: 0; color: #666; font-size: 0.9rem;">
            <li>✓ All-day coverage</li>
            <li>✓ Photography + Video</li>
            <li>✓ 4K video</li>
            <li>✓ Highlight reel</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include '../components/footer.php'; ?>