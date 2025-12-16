<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Home - Wedding & Event Planning';
include '../components/header.php';
?>

<main>
  <!-- Hero Section with Text and Image -->
  <section style="background: #F5F9FF; padding: 4rem 1rem;">
    <div class="container">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; max-width: 1400px; margin: 0 auto;">
        <!-- Left Side: Heading with Border -->
        <div style="text-align: center;">
          <div style="border: 3px solid #1A73E8; padding: 2rem; border-radius: 1rem; text-align: center;">
            <h1 style="font-family: 'Playfair Display', serif; font-size: 3rem; line-height: 1.2; color: #1A73E8; margin: 0;">Wedding & Debut<br>Event Planning</h1>
          </div>
          <p style="font-size: 1.125rem; color: #333; margin-top: 2rem; line-height: 1.6; font-family: 'Georgia', serif;">Turning your dream celebrations into timeless memories.</p>
          <a href="/Book" style="display: inline-block; margin-top: 2rem; padding: 1rem 3rem; background: #1abc9c; color: white; text-decoration: none; border-radius: 2rem; font-size: 1.1rem; font-weight: 600; border: none; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(26, 188, 156, 0.3);" onmouseover="this.style.background='#16a085'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(26, 188, 156, 0.4)';" onmouseout="this.style.background='#1abc9c'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(26, 188, 156, 0.3)';">Book Now</a>
        </div>
        <!-- Right Side: Hero Image -->
        <div>
          <img src="../../public/images/gallery/wedding1.jpg" alt="Wedding couple holding hands" style="width: 100%; border-radius: 1.5rem; object-fit: cover; height: 450px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        </div>
      </div>
    </div>
  </section>

  <!-- Tagline Section -->
  <section style="padding: 4rem 1rem; background: white;">
    <div class="container">
      <div style="text-align: center; max-width: 900px; margin: 0 auto;">
        <p style="font-size: 1.5rem; color: #333; font-weight: 500; line-height: 1.8; font-family: 'Georgia', serif; margin: 0;">
          LET US TAKE CARE OF EVERY DETAIL SO YOU CAN ENJOY A BEAUTIFULLY PLANNED, WORRY-FREE CELEBRATION.
        </p>
        <p style="font-size: 1rem; color: #666; margin-top: 1.5rem; line-height: 1.8;">
          Turn your celebration into an unforgettable masterpiece with Everest's Event Styling. Our talented team collaborates with you to craft a breathtaking atmosphere that perfectly captures your personality and vision.
        </p>
      </div>
    </div>
  </section>

  <!-- Event Type Cards Section -->
  <section style="padding: 4rem 1rem; background: #f8f9fa;">
    <div class="container">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 1000px; margin: 0 auto;">
        <!-- Wedding Card -->
        <div style="position: relative; border-radius: 1.5rem; overflow: hidden; height: 350px; cursor: pointer; transition: transform 0.3s ease;">
          <img src="../../public/images/gallery/gallery5.jpg" alt="Wedding" style="width: 100%; height: 100%; object-fit: cover;">
          <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: white; text-shadow: 2px 2px 8px rgba(0,0,0,0.5);">Wedding</h2>
          </div>
          <div style="border: 3px solid #1A1738; position: absolute; bottom: -2px; left: -2px; right: -2px; height: 3px;"></div>
        </div>

        <!-- Debut Card -->
        <div style="position: relative; border-radius: 1.5rem; overflow: hidden; height: 350px; cursor: pointer; transition: transform 0.3s ease;">
          <img src="../../public/images/gallery/debut.jpg" alt="Debut" style="width: 100%; height: 100%; object-fit: cover;">
          <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: white; text-shadow: 2px 2px 8px rgba(0,0,0,0.5);">Debut</h2>
          </div>
          <div style="border: 3px solid #1A1738; position: absolute; bottom: -2px; left: -2px; right: -2px; height: 3px;"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Us Section -->
  <section style="padding: 4rem 1rem; background: white;">
    <div class="container">
      <div style="text-align: center; max-width: 1000px; margin: 0 auto;">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #1A73E8; margin-bottom: 3rem; border-bottom: 3px solid #1A73E8; padding-bottom: 2rem;">ABOUT US</h2>

        <div style="background: linear-gradient(135deg, #F5F9FF 0%, #F3F1EA 100%); padding: 3rem; border-radius: 1rem; box-shadow: 0 4px 20px rgba(26, 115, 232, 0.1);">
          <p style="font-family: 'Georgia', serif; font-size: 1.15rem; color: #2E2E2E; line-height: 1.9; margin-bottom: 2rem; font-weight: 500; letter-spacing: 0.3px;">
            At <span style="font-family: 'Playfair Display', serif; font-size: 1.3rem; color: #1A73E8; font-weight: 700;">Everest</span>, we believe that every event—big or small—deserves to reach its peak. Our platform is designed to simplify and elevate the entire event planning experience, providing clients and organizers with a seamless, efficient, and stress-free way to manage every detail from start to finish.
          </p>

          <p style="font-family: 'Georgia', serif; font-size: 1.15rem; color: #2E2E2E; line-height: 1.9; margin-bottom: 2rem; font-weight: 500; letter-spacing: 0.3px;">
            Built with a commitment to innovation and user-centered design, Everest offers a clean, minimal, and intuitive interface that allows users to book, organize, and track events with ease. Whether it's a wedding, debut, corporate gathering, or special celebration, our system ensures that every step is handled with clarity and precision.
          </p>

          <p style="font-family: 'Georgia', serif; font-size: 1.15rem; color: #2E2E2E; line-height: 1.9; font-weight: 500; letter-spacing: 0.3px;">
            Our mission is to empower event planners and clients by giving them the tools they need to create unforgettable experiences. With Everest, organizing events becomes not just manageable—but exceptional. We aim to bring elegance, efficiency, and reliability to every celebration, helping you reach new heights with every event you create.
          </p>
        </div>
      </div>
    </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>