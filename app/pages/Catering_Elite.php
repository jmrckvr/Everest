<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = 'Catering Package - Elite';
include '../components/header.php';
?>

<style>
    .pkg-hero {
        background: white;
        border-bottom: 3px solid #333;
        padding: 3rem 1rem;
        text-align: center;
    }

    .pkg-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.8rem;
        color: #2E2E2E;
        margin: 0 0 0.5rem 0;
        font-weight: 700;
    }

    .pkg-hero .price {
        font-size: 1rem;
        color: #333;
        font-weight: 700;
    }

    .menus {
        max-width: 1000px;
        margin: 2rem auto;
        padding: 0 1rem;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
    }

    .menu-col h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        text-align: center;
        color: #2E2E2E;
        margin: 0 0 1.5rem 0;
    }

    .menu-col section {
        margin: 1.5rem 0;
    }

    .menu-col h4 {
        font-family: 'Georgia', serif;
        font-size: 0.95rem;
        text-align: center;
        color: #333;
        font-weight: 700;
        margin: 1rem 0 0.5rem 0;
    }

    .menu-col p {
        font-family: 'Georgia', serif;
        font-size: 0.9rem;
        line-height: 1.6;
        text-align: center;
        color: #2E2E2E;
        margin: 0;
    }

    .inclusions {
        max-width: 1000px;
        margin: 2rem auto 3rem;
        padding: 0 1rem;
    }

    .inc-card {
        background: white;
        border: 3px solid #333;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .inc-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        text-align: center;
        color: #2E2E2E;
        margin: 0 0 1.5rem 0;
    }

    .inc-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .inc-grid ul {
        margin: 0;
        padding-left: 1.5rem;
        list-style: none;
    }

    .inc-grid li {
        font-family: 'Georgia', serif;
        font-size: 0.95rem;
        line-height: 1.6;
        color: #2E2E2E;
        margin: 0.75rem 0;
    }

    .inc-grid li:before {
        content: "• ";
        color: #333;
        font-weight: bold;
        margin-right: 0.5rem;
    }

    @media (max-width: 768px) {
        .pkg-hero h1 {
            font-size: 2rem;
        }

        .menus {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .inc-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<main>
    <section class="pkg-hero">
        <h1>Catering Package – Elite</h1>
        <div class="price">₱1,350.00</div>
    </section>

    <!-- Two best menus -->
    <section class="menus">
        <div class="menu-col">
            <h3>Best Menu 1</h3>

            <section>
                <h4>Appetizer</h4>
                <p>Parmesan Fish Fingers</p>
            </section>

            <section>
                <h4>Soup</h4>
                <p>Clear or Cream-based Soup</p>
            </section>

            <section>
                <h4>Entree/Salad</h4>
                <p>Mixed Greens with House Dressing</p>
            </section>

            <section>
                <h4>Main Entrées (5 choices)</h4>
                <p>Steamed Rice<br>
                    Slow-Roasted Beef with Pepper Sauce<br>
                    Pan-Grilled Pork Loin with Diane Sauce<br>
                    Pan-Seared Fish Fillet with Mango Salsa<br>
                    Baked Spaghetti<br>
                    Roasted Chicken with Herbs</p>
            </section>

            <section>
                <h4>Desserts</h4>
                <p>Mango Delights</p>
            </section>

            <section>
                <h4>Beverages</h4>
                <p>Refillable Iced Tea<br>Purified Water</p>
            </section>
        </div>

        <div class="menu-col">
            <h3>Best Menu 2</h3>

            <section>
                <h4>Appetizer</h4>
                <p>Nachos with Quattro Formaggio</p>
            </section>

            <section>
                <h4>Soup</h4>
                <p>Creamy Mushroom or Corn Chowder</p>
            </section>

            <section>
                <h4>Entree/Salad</h4>
                <p>Caprese Salad with Fresh Basil</p>
            </section>

            <section>
                <h4>Main Entrées (5 choices)</h4>
                <p>Steamed Rice<br>
                    Slow-Roasted Beef Ribs w/ Red Wine Sauce<br>
                    Chicken Cordon Bleu<br>
                    Fish Fillet with Lemon Butter Sauce<br>
                    Cheesy Baked Mac<br>
                    Grilled Lamb Chops</p>
            </section>

            <section>
                <h4>Desserts</h4>
                <p>Mango Sago</p>
            </section>

            <section>
                <h4>Beverages</h4>
                <p>Refillable Iced Tea<br>Purified Water</p>
            </section>
        </div>
    </section>

    <!-- Inclusions -->
    <section class="inclusions">
        <div class="inc-card">
            <h3>Elite Package Inclusions</h3>
            <div class="inc-grid">
                <ul>
                    <li>Stylish Couch and Dazzling Backdrop for the Couple</li>
                    <li>Guest List Online Portal</li>
                    <li>Elegant Setup for Presidential tables (Maximum of 20 persons)</li>
                    <li>Plated Service for VIP guests</li>
                    <li>Modern Table Centerpieces with Tea lights</li>
                    <li>Classy Dining Setup with Chinaware, Glassware & Silverware</li>
                    <li>Table Numbers with Holders</li>
                    <li>Custom-built Menu Cards and Place Cards</li>
                    <li>Table linens in striking colors of your choice</li>
                </ul>
                <ul>
                    <li>Sparkling Roll Top Chaffing Dishes</li>
                    <li>Superb Wedding Aisle Decor</li>
                    <li>Red Carpet</li>
                    <li>Extraordinary Full Buffet Setup</li>
                    <li>Name Labels at the Buffet</li>
                    <li>Chilled bottle of Premium Wine for toasting</li>
                    <li>Tables for Registration, Gifts, and Wedding Cake</li>
                    <li>Ruby Chairs with cover and Ribbons</li>
                    <li>Premium Bar Setup for Beverage Station</li>
                    <li>Well-Trained Uniformed Waiters</li>
                    <li>Menu tasting for 6 persons</li>
                </ul>
            </div>
        </div>
    </section>

</main>

<?php include '../components/footer.php'; ?>