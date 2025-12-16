<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Catering Services';
include '../components/header.php';
?>

<style>
  .catering-hero {
    padding: 4rem 1rem;
    background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
    text-align: center;
    border-bottom: 1px solid #e0e0e0;
  }

  .catering-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 3.5rem;
    color: #2E2E2E;
    margin-bottom: 1rem;
    letter-spacing: 2px;
    font-weight: 700;
  }

  .catering-hero p {
    font-family: 'Georgia', serif;
    font-size: 1.1rem;
    color: #555;
    max-width: 600px;
    margin: 0 auto;
  }

  .catering-section {
    padding: 4rem 1rem;
    background: white;
  }

  .catering-container {
    max-width: 1200px;
    margin: 0 auto;
  }

  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    color: #2E2E2E;
    text-align: center;
    margin-bottom: 3rem;
    letter-spacing: 1px;
  }

  .catering-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2.5rem;
  }

  .catering-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 1rem;
    padding: 2.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    display: flex;
    flex-direction: column;
  }

  .catering-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    border-color: #999;
  }

  .catering-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.75rem;
    color: #2E2E2E;
    margin-bottom: 1.5rem;
    font-weight: 700;
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 1rem;
  }

  .catering-card h4 {
    font-family: 'Georgia', serif;
    font-size: 1rem;
    color: #333;
    font-weight: 700;
    margin-top: 1.2rem;
    margin-bottom: 0.5rem;
  }

  .catering-card p {
    font-family: 'Georgia', serif;
    color: #2E2E2E;
    font-size: 0.95rem;
    margin: 0;
    line-height: 1.5;
  }

  .catering-details {
    flex-grow: 1;
    margin-bottom: 2rem;
  }

  .catering-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 1.5rem;
    border-top: 1px solid #E0E0E0;
  }

  .catering-price {
    font-family: 'Georgia', serif;
    font-size: 1.4rem;
    font-weight: 700;
    color: #333;
  }

  .book-btn {
    background: #333;
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 2rem;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: 'Inter', sans-serif;
  }

  .book-btn:hover {
    background: #555;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transform: translateY(-2px);
  }

  @media (max-width: 768px) {
    .catering-hero h1 {
      font-size: 2.5rem;
    }

    .section-title {
      font-size: 2rem;
    }

    .catering-grid {
      grid-template-columns: 1fr;
    }

    .catering-footer {
      flex-direction: column;
      gap: 1rem;
      align-items: flex-start;
    }

    .book-btn {
      width: 100%;
      text-align: center;
    }
  }
</style>

<main>
  <!-- Hero Section -->
  <section class="catering-hero">
    <div class="catering-container">
      <h1>CATERING SERVICES</h1>
      <p>Exquisite culinary experiences crafted for your special events. From intimate gatherings to grand celebrations, our catering packages offer elegant cuisine and impeccable service.</p>
    </div>
  </section>

  <!-- Catering Packages Section -->
  <section class="catering-section">
    <div class="catering-container">
      <h2 class="section-title">Our Signature Packages</h2>

      <!-- Catering Packages Grid -->
      <div class="catering-grid">

        <!-- Package 1: Bronze -->
        <div class="catering-card">
          <h3>Bronze Package</h3>

          <div class="catering-details">
            <h4>Appetizer</h4>
            <p>Choice of one</p>

            <h4>Main Entrees</h4>
            <p>Choice of Three Main Courses with Steamed Rice</p>

            <h4>Dessert</h4>
            <p>Choice of one</p>

            <h4>Beverages</h4>
            <p>Refillable Iced Tea</p>
          </div>

          <div class="catering-footer">
            <a href="/Catering_Bronze" class="book-btn">Book Now</a>
            <span class="catering-price">₱850.00</span>
          </div>
        </div>

        <!-- Package 2: Tiffany -->
        <div class="catering-card">
          <h3>Tiffany Package</h3>

          <div class="catering-details">
            <h4>Appetizer</h4>
            <p>Choice of One</p>

            <h4>Soup</h4>
            <p>Choice of One</p>

            <h4>Entree/Salad</h4>
            <p>Choice of One</p>

            <h4>Main Entrees</h4>
            <p>Choice of Four Main Courses with Steamed Rice</p>

            <h4>Dessert</h4>
            <p>Choice of One</p>

            <h4>Beverages</h4>
            <p>Refillable Iced Tea</p>
          </div>

          <div class="catering-footer">
            <a href="/Catering_Tiffany" class="book-btn">Book Now</a>
            <span class="catering-price">₱1,100.00</span>
          </div>
        </div>

        <!-- Package 3: Silver -->
        <div class="catering-card">
          <h3>Silver Package</h3>

          <div class="catering-details">
            <h4>Appetizer</h4>
            <p>Choice of one</p>

            <h4>Main Entrees</h4>
            <p>Choice of Four Main Courses with Steamed Rice</p>

            <h4>Dessert</h4>
            <p>Choice of one</p>

            <h4>Beverages</h4>
            <p>Refillable Iced Tea</p>
          </div>

          <div class="catering-footer">
            <a href="/Catering_Silver" class="book-btn">Book Now</a>
            <span class="catering-price">₱950.00</span>
          </div>
        </div>

        <!-- Package 4: Elite -->
        <div class="catering-card">
          <h3>Elite Package</h3>

          <div class="catering-details">
            <h4>Appetizer</h4>
            <p>Choice of One</p>

            <h4>Soup</h4>
            <p>Choice of One</p>

            <h4>Entree/Salad</h4>
            <p>Choice of One</p>

            <h4>Main Entrees</h4>
            <p>Choice of Five high-end Main Courses with Steamed Rice</p>

            <h4>Dessert</h4>
            <p>Choice of One</p>

            <h4>Beverages</h4>
            <p>Refillable Iced Tea</p>
          </div>

          <div class="catering-footer">
            <a href="/Catering_Elite" class="book-btn">Book Now</a>
            <span class="catering-price">₱1,350.00</span>
          </div>
        </div>
      </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>