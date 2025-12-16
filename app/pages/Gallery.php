<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$page_title = 'Gallery - Event Photos';
include '../config/db.php';
include '../services/GalleryService.php';
include '../components/header.php';

$gallery_service = new GalleryService($conn);
$gallery_items = $gallery_service->getAllItems(null, true); // Get only active items
?>

<main>
  <!-- Page Title -->
  <section style="padding: 3rem 1rem; background: white; text-align: center;">
    <div class="container">
      <h1 style="font-family: 'Playfair Display', serif; font-size: 3.5rem; color: #1a1a1a; margin-bottom: 1rem;">GALLERY</h1>
    </div>
  </section>

  <!-- Gallery Grid - Horizontal Layout -->
  <section style="padding: 3rem 1rem; background: #ffffff;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.5rem; max-width: 1400px; margin: 0 auto;">
        <?php
        if (empty($gallery_items)) {
          echo '<p style="grid-column: 1/-1; text-align: center; padding: 2rem; color: #666;">No gallery items to display.</p>';
        } else {
          foreach ($gallery_items as $item) {
            $item_title = htmlspecialchars($item['title']);
            $item_description = htmlspecialchars($item['description']);
            $item_image = htmlspecialchars($item['image_url']);
            $alt_text = $item_title;
        ?>
            <!-- Gallery Item -->
            <div style="border: 4px solid #1A1738; border-radius: 1rem; overflow: hidden; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
              <img src="<?php echo $item_image; ?>" alt="<?php echo $alt_text; ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 0.75rem; display: block;">
              <div style="padding: 1rem; text-align: center;">
                <p style="font-weight: 600; color: #1A1738; margin: 0.5rem 0; font-size: 0.95rem;"><?php echo $item_title; ?></p>
                <?php if (!empty($item_description)) { ?>
                  <p style="color: #666; font-size: 0.85rem; margin: 0;"><?php echo $item_description; ?></p>
                <?php } ?>
              </div>
            </div>
        <?php
          }
        }
        ?>
      </div>
    </div>
  </section>

  <!-- Back to Top Link -->
  <section style="padding: 2rem 1rem; background: white; text-align: right;">
    <div class="container">
      <div style="max-width: 1200px; margin: 0 auto;">
        <a href="#" style="color: #666; font-weight: 600; text-decoration: none; font-size: 0.9rem;">BACK TO TOP</a>
      </div>
    </div>
  </section>

</main>

<?php include '../components/footer.php'; ?>