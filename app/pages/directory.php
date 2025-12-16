<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Directory - Services & Vendors';
include '../components/header.php';
?>

<style>
  .directory-card {
    transition: all 0.3s ease;
    transform: translateY(0);
  }

  .directory-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
  }

  .directory-card:hover .overlay {
    background: rgba(0, 0, 0, 0.25) !important;
  }

  .directory-card:hover h2 {
    text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.5) !important;
  }
</style>

<main>
  <!-- Page Title Section -->
  <section style="padding: 3rem 1rem; background: white; text-align: center;">
    <div class="container">
      <h1 style="font-family: 'Playfair Display', serif; font-size: 3rem; color: #1a1a1a; margin-bottom: 2rem;">DIRECTORY</h1>
      <p style="font-size: 1rem; color: #666; line-height: 1.8; max-width: 800px; margin: 0 auto;">
        Let Everest's Event management bring your dream celebration to life. Our creative team will design and execute a stunning ambiance that mirrors your love story and showcases your one-of-a-kind style.
      </p>
    </div>
  </section>

  <!-- Service Categories Grid with Images -->
  <section style="padding: 3rem 1rem; background: #ffffff;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 1200px; margin: 0 auto;">

        <!-- Venue Card -->
        <a href="/directory_venue" style="text-decoration: none;">
          <div class="directory-card" style="position: relative; border-radius: 1.5rem; overflow: hidden; height: 250px; cursor: pointer; border: 1px solid #e0e0e0; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
            <img src="../../public/images/gallery/VENUE.jpg" alt="Venue" style="width: 100%; height: 100%; object-fit: cover;">
            <div class="overlay" style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.15); display: flex; align-items: center; justify-content: center; transition: background 0.3s ease;">
              <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; color: white; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);">Venue</h2>
            </div>
          </div>
        </a>

        <!-- Photos & Videos Card -->
        <a href="/directory_PhotosVideos" style="text-decoration: none;">
          <div class="directory-card" style="position: relative; border-radius: 1.5rem; overflow: hidden; height: 250px; cursor: pointer; border: 1px solid #e0e0e0; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
            <img src="../../public/images/gallery/PNV.jpg" alt="Photos & Videos" style="width: 100%; height: 100%; object-fit: cover;">
            <div class="overlay" style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.15); display: flex; align-items: center; justify-content: center; transition: background 0.3s ease;">
              <h2 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: white; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);">Photos<br>& Videos</h2>
            </div>
          </div>
        </a>

        <!-- Souvenirs Card -->
        <a href="/directory_Souvenirs" style="text-decoration: none;">
          <div class="directory-card" style="position: relative; border-radius: 1.5rem; overflow: hidden; height: 250px; cursor: pointer; border: 1px solid #e0e0e0; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
            <img src="../../public/images/gallery/SOUV.jpg" alt="Souvenirs" style="width: 100%; height: 100%; object-fit: cover;">
            <div class="overlay" style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.15); display: flex; align-items: center; justify-content: center; transition: background 0.3s ease;">
              <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; color: white; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);">Souvenirs</h2>
            </div>
          </div>
        </a>

        <!-- Elegant Gown Card -->
        <a href="/directory_ElegantGown" style="text-decoration: none;">
          <div class="directory-card" style="position: relative; border-radius: 1.5rem; overflow: hidden; height: 250px; cursor: pointer; border: 1px solid #e0e0e0; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
            <img src="../../public/images/gallery/Egown.jpg" alt="Elegant Gown" style="width: 100%; height: 100%; object-fit: cover;">
            <div class="overlay" style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.15); display: flex; align-items: center; justify-content: center; transition: background 0.3s ease;">
              <h2 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: white; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);">Elegant<br>Gown</h2>
            </div>
          </div>
        </a>

        <!-- Hair and Makeup Card -->
        <a href="/directory_HairMake-up" style="text-decoration: none;">
          <div class="directory-card" style="position: relative; border-radius: 1.5rem; overflow: hidden; height: 250px; cursor: pointer; border: 1px solid #e0e0e0; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
            <img src="../../public/images/gallery/makenhair.jpg" alt="Hair and Make-up" style="width: 100%; height: 100%; object-fit: cover;">
            <div class="overlay" style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.15); display: flex; align-items: center; justify-content: center; transition: background 0.3s ease;">
              <h2 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: white; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);">Hair and<br>Make-up</h2>
            </div>
          </div>
        </a>

        <!-- Catering Card -->
        <a href="/Catering_Services" style="text-decoration: none;">
          <div class="directory-card" style="position: relative; border-radius: 1.5rem; overflow: hidden; height: 250px; cursor: pointer; border: 1px solid #e0e0e0; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
            <img src="../../public/images/gallery/cater.jpg" alt="Catering" style="width: 100%; height: 100%; object-fit: cover;">
            <div class="overlay" style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.15); display: flex; align-items: center; justify-content: center; transition: background 0.3s ease;">
              <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; color: white; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);">Catering</h2>
            </div>
          </div>
        </a>

      </div>
    </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>