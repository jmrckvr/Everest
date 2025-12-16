<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = 'Home - Wedding & Event Planning';
include '../components/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(135deg, #6d28d9 0%, #0c63ff 100%);">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto;">
                <h1 class="hero-title">Plan Your Perfect Event</h1>
                <p class="hero-subtitle">Create unforgettable memories with our expert event planning and wedding services</p>
                <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem; flex-wrap: wrap;">
                    <a href="/Book" class="btn btn-primary btn-lg">Book Now</a>
                    <a href="/directory" class="btn btn-secondary" style="background: white; color: #0c63ff; border: none;">Explore Services</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Services Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Our Services</h2>
                <p>Everything you need to make your special day extraordinary</p>
            </div>

            <div class="grid grid-cols-3">
                <!-- Service Card 1 -->
                <div class="card">
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #ec4899 0%, #f59e0b 100%); border-radius: 0.75rem; margin: -1rem -1rem 1rem -1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                        📍
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Venues</h3>
                        <p class="card-text">Choose from our curated selection of stunning venues that perfectly match your vision.</p>
                        <a href="/directory_venue" style="color: #0c63ff; font-weight: 600; margin-top: 1rem; display: inline-block;">Explore Venues →</a>
                    </div>
                </div>

                <!-- Service Card 2 -->
                <div class="card">
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #0c63ff 0%, #06b6d4 100%); border-radius: 0.75rem; margin: -1rem -1rem 1rem -1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                        🍽️
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Catering</h3>
                        <p class="card-text">Delight your guests with our exceptional catering packages and culinary expertise.</p>
                        <a href="/Catering_Services" style="color: #0c63ff; font-weight: 600; margin-top: 1rem; display: inline-block;">View Catering →</a>
                    </div>
                </div>

                <!-- Service Card 3 -->
                <div class="card">
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #16a34a 0%, #84cc16 100%); border-radius: 0.75rem; margin: -1rem -1rem 1rem -1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                        📸
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Photos & Videos</h3>
                        <p class="card-text">Capture every precious moment with our professional photography and videography services.</p>
                        <a href="/directory_PhotosVideos" style="color: #0c63ff; font-weight: 600; margin-top: 1rem; display: inline-block;">See Portfolio →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="section" style="background: #f8fafc;">
        <div class="container-small">
            <div class="section-header">
                <h2>Why Choose Everest</h2>
                <p>Industry-leading event planning with a personal touch</p>
            </div>

            <div class="grid grid-cols-2" style="gap: 2rem;">
                <div>
                    <h4 style="color: #0c63ff; font-size: 1.125rem; margin-bottom: 0.5rem;">✓ Expert Team</h4>
                    <p>Our experienced coordinators bring years of expertise to every event.</p>
                </div>
                <div>
                    <h4 style="color: #0c63ff; font-size: 1.125rem; margin-bottom: 0.5rem;">✓ Customized Solutions</h4>
                    <p>Tailored packages designed to match your vision and budget.</p>
                </div>
                <div>
                    <h4 style="color: #0c63ff; font-size: 1.125rem; margin-bottom: 0.5rem;">✓ Premium Partners</h4>
                    <p>Access to our network of trusted vendors and service providers.</p>
                </div>
                <div>
                    <h4 style="color: #0c63ff; font-size: 1.125rem; margin-bottom: 0.5rem;">✓ 24/7 Support</h4>
                    <p>Dedicated support before, during, and after your event.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section" style="background: linear-gradient(135deg, #6d28d9 0%, #0c63ff 100%); color: white; text-align: center;">
        <div class="container-small">
            <h2 style="color: white; margin-bottom: 1rem;">Ready to Plan Your Event?</h2>
            <p style="font-size: 1.125rem; margin-bottom: 2rem; color: rgba(255,255,255,0.9);">Let us help you create an unforgettable experience</p>
            <a href="/Book" class="btn btn-lg" style="background: white; color: #0c63ff; border: none; font-weight: 700;">Start Booking Today</a>
        </div>
    </section>
</main>

<?php include '../components/footer.php'; ?>