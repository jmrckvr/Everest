<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Packages - Event Plans';
include '../components/header.php';
?>

<main>
  <!-- Page Title -->
  <section style="padding: 3rem 1rem; background: white; text-align: center;">
    <div class="container">
      <h1 style="font-family: 'Playfair Display', serif; font-size: 3.5rem; color: #1a1a1a; margin-bottom: 1rem;">WEDDING & DEBUT<br>PACKAGES</h1>
    </div>
  </section>

  <!-- Package 1: Stars of Eternity Wedding Package -->
  <section style="padding: 4rem 1rem; background: linear-gradient(135deg, #F5F9FF 0%, #FFFFFF 100%);">
    <div class="container">
      <div style="max-width: 1300px; margin: 0 auto;">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 3rem; text-align: center; margin-bottom: 0.5rem; color: #1A73E8; letter-spacing: 1px;">Stars of Eternity Wedding Package</h2>
        <p style="text-align: center; font-size: 1.25rem; color: #2E2E2E; margin-bottom: 0.5rem; font-weight: 600;">₱200,000 All-in Complete Promo</p>
        <p style="text-align: center; font-size: 1rem; color: #d97706; font-weight: 500; margin-bottom: 3rem; font-style: italic; line-height: 1.6; max-width: 900px; margin-left: auto; margin-right: auto;">
          Introducing the "Stars of Eternity" package for 200k catering for 100, elegant cake, 600 souvenirs, flowers, RTW gown, bridesmaid dress, makeup, photo & video, and a choice of venue at Hyatt Regency Maui Resorts or Kauai Wedding Venue
        </p>

        <!-- Images Row - Enhanced Layout -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3rem;">
          <div style="position: relative; overflow: hidden; border-radius: 1rem; box-shadow: 0 10px 30px rgba(26, 115, 232, 0.15); transition: all 0.3s ease;">
            <img src="../../public/images/gallery/starwed1.jpg" alt="Stars Wedding 1" style="width: 100%; height: 350px; object-fit: cover; display: block; transition: transform 0.3s ease;">
          </div>
          <div style="position: relative; overflow: hidden; border-radius: 1rem; box-shadow: 0 10px 30px rgba(26, 115, 232, 0.15); transition: all 0.3s ease;">
            <img src="../../public/images/gallery/starwed2.jpg" alt="Stars Wedding 2" style="width: 100%; height: 350px; object-fit: cover; display: block; transition: transform 0.3s ease;">
          </div>
          <div style="position: relative; overflow: hidden; border-radius: 1rem; box-shadow: 0 10px 30px rgba(26, 115, 232, 0.15); transition: all 0.3s ease;">
            <img src="../../public/images/gallery/starwed3.jpg" alt="Stars Wedding 3" style="width: 100%; height: 350px; object-fit: cover; display: block; transition: transform 0.3s ease;">
          </div>
        </div>

        <!-- Package Details - Elegant Layout -->
        <div style="max-width: 900px; margin: 0 auto; background: white; padding: 3rem; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
          <h3 style="font-family: 'Playfair Display', serif; font-size: 1.8rem; margin-bottom: 2rem; text-align: center; color: #1A73E8; border-bottom: 3px solid #1A73E8; padding-bottom: 1rem;">Bridal Package Inclusions</h3>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
              <h4 style="color: #d97706; font-weight: 700; margin-bottom: 1rem; font-size: 1.1rem;">Catering Package 100pax</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Rice, Pasta Soup, Vegetables</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• 3 main courses (Chicken, Fish and Pork or Beef)</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Unlimited ice tea for drinks</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Complete Catering Set-up</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Couple's Table & Presidential Table</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Cake/Gift and Registration Table</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• 1 Bottle of red wine</li>
              </ul>

              <h4 style="color: #d97706; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Wedding Cake</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Three (3) tier cake with edible top</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Sounds and Light System</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• LED WALL 3ft x 9ft</li>
              </ul>

              <h4 style="color: #d97706; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Wedding Souvenir</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• 100 pieces (upon availability)</li>
              </ul>
            </div>

            <div>
              <h4 style="color: #d97706; font-weight: 700; margin-bottom: 1rem; font-size: 1.1rem;">Photo & Video Coverage</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Photo coverage - 1 photographer</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Video coverage - 1 videographer</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• 3-5 mins MTV style wedding highlights</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Preup Photoshoot (4 hours, 25-50 images)</li>
              </ul>

              <h4 style="color: #d97706; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Elegant Bridal Gown</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Choice from our Practical Collections</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Ready to Wear</li>
              </ul>

              <h4 style="color: #d97706; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Bridesmaid Dresses & Services</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Six (6) elegant boho dresses with headdress</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Professional hair and makeup</li>
              </ul>

              <h4 style="color: #d97706; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Wedding Venue (Complimentary)</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Hyatt Regency Maui or Kauai Wedding Venue</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• With elegant styling & decoration</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Three (3) hours rental</li>
              </ul>
            </div>
          </div>

          <p style="text-align: center; margin-top: 2.5rem; padding-top: 2rem; border-top: 2px solid #e0e0e0; font-weight: 600; color: #d97706; font-size: 1rem; line-height: 1.8;">
            Additional pax: ₱1,500 per head | Minimum of 25 pax
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Package 2: Hearts of Forever Wedding Package -->
  <section style="padding: 4rem 1rem; background: white;">
    <div class="container">
      <div style="max-width: 1300px; margin: 0 auto;">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 3rem; text-align: center; margin-bottom: 0.5rem; color: #ec4899; letter-spacing: 1px;">Hearts of Forever Wedding Package</h2>
        <p style="text-align: center; font-size: 1.25rem; color: #2E2E2E; margin-bottom: 0.5rem; font-weight: 600;">₱250,000 All-in Complete Promo</p>
        <p style="text-align: center; font-size: 1rem; color: #ec4899; font-weight: 500; margin-bottom: 3rem; font-style: italic; line-height: 1.6; max-width: 900px; margin-left: auto; margin-right: auto;">
          Introducing the "Hearts of Forever" package for 250k catering for 100, elegant cake, 600 souvenirs, flowers, RTW gown, bridesmaid dress, makeup, photo & video, and a choice of venue at Hyatt Regency or Kauai Wedding Venue
        </p>

        <!-- Images Row - Enhanced Layout -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; margin-bottom: 3rem;">
          <div style="position: relative; overflow: hidden; border-radius: 1rem; box-shadow: 0 10px 30px rgba(236, 72, 153, 0.15); transition: all 0.3s ease;">
            <img src="../../public/images/gallery/heartswed3 (1).jpg" alt="Hearts Wedding 1" style="width: 100%; height: 300px; object-fit: cover; display: block; transition: transform 0.3s ease;">
          </div>
          <div style="position: relative; overflow: hidden; border-radius: 1rem; box-shadow: 0 10px 30px rgba(236, 72, 153, 0.15); transition: all 0.3s ease;">
            <img src="../../public/images/gallery/heartswed3 (2).jpg" alt="Hearts Wedding 2" style="width: 100%; height: 300px; object-fit: cover; display: block; transition: transform 0.3s ease;">
          </div>
          <div style="position: relative; overflow: hidden; border-radius: 1rem; box-shadow: 0 10px 30px rgba(236, 72, 153, 0.15); transition: all 0.3s ease;">
            <img src="../../public/images/gallery/heartswed3 (3).jpg" alt="Hearts Wedding 3" style="width: 100%; height: 300px; object-fit: cover; display: block; transition: transform 0.3s ease;">
          </div>
          <div style="position: relative; overflow: hidden; border-radius: 1rem; box-shadow: 0 10px 30px rgba(236, 72, 153, 0.15); transition: all 0.3s ease;">
            <img src="../../public/images/gallery/heartswed4.jpg" alt="Hearts Wedding 4" style="width: 100%; height: 300px; object-fit: cover; display: block; transition: transform 0.3s ease;">
          </div>
        </div>

        <!-- Package Details - Elegant Layout -->
        <div style="max-width: 900px; margin: 0 auto; background: linear-gradient(135deg, #FFF5F9 0%, #FFFFFF 100%); padding: 3rem; border-radius: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
          <h3 style="font-family: 'Playfair Display', serif; font-size: 1.8rem; margin-bottom: 2rem; text-align: center; color: #ec4899; border-bottom: 3px solid #ec4899; padding-bottom: 1rem;">Bridal Package Inclusions</h3>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
              <h4 style="color: #ec4899; font-weight: 700; margin-bottom: 1rem; font-size: 1.1rem;">Catering Package 100pax</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Rice, Pasta Soup, Vegetables</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• 4 main courses (Chicken, Fish, Pork and Beef)</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Unlimited ice tea for drinks</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Complete Catering Set-up</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Couple's Table & Presidential Table</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Cake/Gift and Registration Table</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• 1 Bottle of red wine</li>
              </ul>

              <h4 style="color: #ec4899; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Wedding Cake</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Three (3) tier cake with edible top</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Sounds and Light System</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• LED WALL 3ft x 9ft</li>
              </ul>

              <h4 style="color: #ec4899; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Wedding Souvenir</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• 100 pieces (upon availability)</li>
              </ul>
            </div>

            <div>
              <h4 style="color: #ec4899; font-weight: 700; margin-bottom: 1rem; font-size: 1.1rem;">Photo & Video Coverage</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Photo coverage - 1 photographer</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Video coverage - 1 videographer</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• 3-5 mins MTV style wedding highlights</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Preup Photoshoot (4 hours, 25-50 images)</li>
              </ul>

              <h4 style="color: #ec4899; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Elegant Bridal Gown</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Choice from our Exclusive Collections</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Ready to Wear</li>
              </ul>

              <h4 style="color: #ec4899; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Bridesmaid Dresses & Services</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Six (6) elegant boho dresses with headdress</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Professional hair and makeup</li>
              </ul>

              <h4 style="color: #ec4899; font-weight: 700; margin-bottom: 1rem; margin-top: 2rem; font-size: 1.1rem;">Wedding Venue (Complimentary)</h4>
              <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Hyatt Regency Maui or Kauai Wedding Venue</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• With elegant styling & decoration</li>
                <li style="padding: 0.4rem 0; color: #333; line-height: 1.6;">• Three (3) hours rental</li>
              </ul>
            </div>
          </div>

          <p style="text-align: center; margin-top: 2.5rem; padding-top: 2rem; border-top: 2px solid #e0e0e0; font-weight: 600; color: #ec4899; font-size: 1rem; line-height: 1.8;">
            Additional pax: ₱1,500 per head | Minimum of 25 pax
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Package 3: Midnight Rose Debut Package -->
  <section style="padding: 3rem 1rem; background: #f8f9fa;">
    <div class="container">
      <div style="max-width: 1200px; margin: 0 auto;">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; text-align: center; margin-bottom: 0.5rem;">Midnight Rose Debut Package</h2>
        <p style="text-align: center; font-size: 1.125rem; color: #666; margin-bottom: 0.25rem;">Php 148k All-in Complete Promo</p>

        <!-- Images Row -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
          <img src="../../public/images/gallery/mid1.jpg" alt="Midnight Rose 1" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem;">
          <img src="../../public/images/gallery/mid2.jpg" alt="Midnight Rose 2" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem;">
          <img src="../../public/images/gallery/mid3.jpg" alt="Midnight Rose 3" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem;">
          <img src="../../public/images/gallery/mid4.jpg" alt="Midnight Rose 4" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem;">
        </div>

        <!-- Package Details - Vertical Column -->
        <div style="max-width: 700px; margin: 0 auto;">
          <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 1.5rem; text-align: center;">Debut Package Inclusions</h3>

          <div>
            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem;">Affordable Catering Package 100 pax</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Rice, Pasta, Soup and Vegetables</li>
              <li style="padding: 0.3rem 0;">- 3 main course (Pork, Chicken and Fish)</li>
              <li style="padding: 0.3rem 0;">- Unlimited ice tea for drinks</li>
              <li style="padding: 0.3rem 0;">- Complete Catering Set-up</li>
              <li style="padding: 0.3rem 0;">- Cake/Gift and Registration Table</li>
              <li style="padding: 0.3rem 0;">- Presidential Table</li>
              <li style="padding: 0.3rem 0;">- Tables & Chairs</li>
            </ul>

            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">Elegant Birthday Cake</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Three (3) tier cake top edible</li>
              <li style="padding: 0.3rem 0;">- Sounds and Light System</li>
              <li style="padding: 0.3rem 0;">- LED WALL 3Ft x 9ft</li>
            </ul>

            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">Photo and Video Coverage Package</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- 1 Photographer</li>
              <li style="padding: 0.3rem 0;">- 1 Videographer</li>
              <li style="padding: 0.3rem 0;">- Video coverage 3-5mins debut highlights</li>
            </ul>

            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">Elegant Debutant Gown (Owned)</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- A choice from our Practical Collections</li>
              <li style="padding: 0.3rem 0;">- Ready to Wear</li>
            </ul>

            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">On the Day Coordinators</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Two (2) staff</li>
            </ul>
          </div>

          <!-- Right Column -->
          <div>
            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem;">On the Day Coordinators</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Two (2) staff</li>
            </ul>

            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">Hair and Make-up service package</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Traditional Make-up for Debutant</li>
            </ul>

            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">18 Roses and Candles</h4>

            <h4 style="color: #8b5cf6; font-weight: 700; margin-bottom: 1rem;">FREE Debut Venue (Events Place)</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">at The Alexandrite Resort (Max capacity 200pax)</li>
              <li style="padding: 0.3rem 0;">or The Golden Palace (Max capacity 300 pax)</li>
              <li style="padding: 0.3rem 0;">Three (3) rental venue</li>
            </ul>
          </div>

          <p style="text-align: center; margin-top: 2rem; font-weight: 600; color: #8b5cf6;">
            For any add on pax 1,250 per head<br>minimum of 25 pax
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Package 4: Enchanted Garden Debut Package -->
  <section style="padding: 3rem 1rem; background: white;">
    <div class="container">
      <div style="max-width: 1200px; margin: 0 auto;">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; text-align: center; margin-bottom: 0.5rem;">Enchanted Garden Debut Package</h2>
        <p style="text-align: center; font-size: 1.125rem; color: #666; margin-bottom: 0.25rem;">Php 188k All-in Complete Promo</p>

        <!-- Images Row -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
          <img src="../../public/images/gallery/gar1.jpg" alt="Enchanted Garden 1" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem;">
          <img src="../../public/images/gallery/gar2.jpg" alt="Enchanted Garden 2" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem;">
          <img src="../../public/images/gallery/gar3.jpg" alt="Enchanted Garden 3" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem;">
          <img src="../../public/images/gallery/gar4.jpg" alt="Enchanted Garden 4" style="width: 100%; height: 180px; object-fit: cover; border-radius: 0.75rem;">
        </div>

        <!-- Package Details - Vertical Column -->
        <div style="max-width: 700px; margin: 0 auto;">
          <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 1.5rem; text-align: center;">Debut Package Inclusions</h3>

          <div>
            <h4 style="color: #16a34a; font-weight: 700; margin-bottom: 1rem;">Affordable Catering Package 100 pax</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Rice, Pasta, Soup and Vegetables</li>
              <li style="padding: 0.3rem 0;">- 3 main course (Pork, Chicken and Fish)</li>
              <li style="padding: 0.3rem 0;">- Unlimited ice tea for drinks</li>
              <li style="padding: 0.3rem 0;">- Complete Catering Set-up</li>
              <li style="padding: 0.3rem 0;">- Cake/Gift and Registration Table</li>
              <li style="padding: 0.3rem 0;">- Presidential Table</li>
              <li style="padding: 0.3rem 0;">- Tables & Chairs</li>
            </ul>

            <h4 style="color: #16a34a; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">Elegant Birthday Cake</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Three (3) tier cake top edible</li>
              <li style="padding: 0.3rem 0;">- Sounds and Light System</li>
              <li style="padding: 0.3rem 0;">- LED WALL 3Ft x 9ft</li>
            </ul>

            <h4 style="color: #16a34a; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">Photo and Video Coverage Package</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- 1 Photographer</li>
              <li style="padding: 0.3rem 0;">- 1 Videographer</li>
              <li style="padding: 0.3rem 0;">- Video coverage 3-5mins debut highlights</li>
            </ul>

            <h4 style="color: #16a34a; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">Elegant Debutant Gown (Owned)</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- A choice from our Practical Collections</li>
              <li style="padding: 0.3rem 0;">- Ready to Wear</li>
            </ul>

            <h4 style="color: #16a34a; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">On the Day Coordinators</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Two (2) staff</li>
            </ul>
          </div>

          <!-- Right Column -->
          <div>
            <h4 style="color: #16a34a; font-weight: 700; margin-bottom: 1rem;">Hair and Make-up service package</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">- Traditional Make-up for Debutant</li>
            </ul>

            <h4 style="color: #16a34a; font-weight: 700; margin-bottom: 1rem; margin-top: 1.5rem;">18 Roses and Candles</h4>

            <h4 style="color: #16a34a; font-weight: 700; margin-bottom: 1rem;">FREE Debut Venue (Events Place)</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 0.3rem 0;">at The Alexandrite Resort (Max capacity 200pax)</li>
              <li style="padding: 0.3rem 0;">or The Golden Palace (Max capacity 300 pax)</li>
              <li style="padding: 0.3rem 0;">Three (3) rental venue</li>
            </ul>
          </div>

          <p style="text-align: center; margin-top: 2rem; font-weight: 600; color: #16a34a;">
            For any add on pax 1,250 per head<br>minimum of 25 pax
          </p>
        </div>

        <p style="text-align: center; margin-top: 2rem;">
          <a href="#" style="color: #16a34a; font-weight: 600; text-decoration: none;">BACK TO TOP</a>
        </p>
      </div>
    </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>