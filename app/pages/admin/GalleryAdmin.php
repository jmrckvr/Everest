<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require admin access
include '../../routes/admin_routes.php';
requireAdminAccess();

include '../../config/db.php';
include '../../services/GalleryService.php';

$gallery_service = new GalleryService($conn);

// Handle actions
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'create') {
            $result = $gallery_service->createItem(
                $_POST['title'] ?? '',
                $_POST['description'] ?? '',
                $_POST['category'] ?? '',
                $_POST['image_url'] ?? '',
                $_SESSION['user_id'],
                isset($_POST['is_featured'])
            );
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'error';
        } elseif ($_POST['action'] === 'update') {
            $result = $gallery_service->updateItem(
                $_POST['item_id'] ?? '',
                $_POST['title'] ?? '',
                $_POST['description'] ?? '',
                $_POST['category'] ?? '',
                $_POST['image_url'] ?? ''
            );
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'error';
        } elseif ($_POST['action'] === 'toggle_featured') {
            $result = $gallery_service->toggleFeatured($_POST['item_id']);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'error';
        }
    }
}

// Handle GET actions
if (isset($_GET['action']) && $_GET['action'] === 'toggle_active' && isset($_GET['id'])) {
    $result = $gallery_service->toggleActive($_GET['id']);
    $message = $result['message'];
    $message_type = $result['success'] ? 'success' : 'error';
} elseif (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $result = $gallery_service->deleteItem($_GET['id']);
    $message = $result['message'];
    $message_type = $result['success'] ? 'success' : 'error';
}

$gallery_items = $gallery_service->getAllItems(null, false);
$gallery_stats = $gallery_service->getGalleryStats();
$categories = $gallery_service->getCategories();

$page_title = 'Gallery Admin';
include '../../components/admin_header.php';
?>

<style>
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: #1A73E8;
        font-weight: 600;
        margin-bottom: 1.5rem;
        border-bottom: 3px solid #1A73E8;
        padding-bottom: 0.5rem;
    }

    .message-alert {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 8px;
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .message-alert.error {
        background: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #1A73E8, #1565C0);
        color: white;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        font-family: 'Playfair Display', serif;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary {
        background: #1A73E8;
        color: white;
    }

    .btn-primary:hover {
        background: #1565C0;
    }

    .btn-secondary {
        background: #e6ecf7;
        color: #1A73E8;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .gallery-card {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .gallery-card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        transform: translateY(-4px);
    }

    .gallery-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #f5f8fe;
    }

    .gallery-content {
        padding: 1.5rem;
    }

    .gallery-title {
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        color: #1A73E8;
    }

    .gallery-category {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #e6ecf7;
        border-radius: 4px;
        font-size: 0.85rem;
        color: #1A73E8;
        margin-bottom: 1rem;
    }

    .gallery-badges {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-active {
        background: #d4edda;
        color: #155724;
    }

    .badge-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .badge-featured {
        background: #fff3cd;
        color: #856404;
    }

    .gallery-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .gallery-actions button,
    .gallery-actions a {
        flex: 1;
        padding: 0.5rem;
        border: 1px solid #e6ecf7;
        border-radius: 4px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        color: #1A73E8;
        text-decoration: none;
        text-align: center;
    }

    .gallery-actions button:hover,
    .gallery-actions a:hover {
        background: #1A73E8;
        color: white;
        border-color: #1A73E8;
    }

    .form-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .form-modal.active {
        display: flex;
    }

    .form-modal-content {
        background: white;
        border-radius: 8px;
        padding: 2rem;
        max-width: 500px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #1A73E8;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e6ecf7;
        border-radius: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        box-sizing: border-box;
    }

    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .file-input-label {
        display: block;
        padding: 0.75rem;
        border: 2px dashed #1A73E8;
        border-radius: 6px;
        background: #f5f8fe;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .file-input-label:hover {
        background: #e6ecf7;
        border-color: #1565C0;
    }

    .file-input-wrapper input[type="file"] {
        display: none;
    }

    .file-preview {
        margin-top: 1rem;
        text-align: center;
    }

    .file-preview img {
        max-width: 100%;
        max-height: 200px;
        border-radius: 6px;
        margin-bottom: 0.5rem;
    }

    .file-preview-name {
        font-size: 0.85rem;
        color: #666;
        word-break: break-all;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #1A73E8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }

    .form-checkbox {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-checkbox input {
        width: auto;
    }

    .modal-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .modal-buttons button {
        flex: 1;
        padding: 0.75rem;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .modal-buttons .btn-primary {
        background: #1A73E8;
        color: white;
    }

    .modal-buttons .btn-primary:hover {
        background: #1565C0;
    }

    .modal-buttons .btn-secondary {
        background: #e6ecf7;
        color: #1A73E8;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #5b6775;
    }
</style>

<h2 class="section-title">Gallery Management</h2>

<?php if ($message): ?>
    <div class="message-alert <?php echo $message_type === 'error' ? 'error' : ''; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?php echo $gallery_stats['total']; ?></div>
        <div class="stat-label">Total Items</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #00BFA6, #008B8B);">
        <div class="stat-number"><?php echo $gallery_stats['active']; ?></div>
        <div class="stat-label">Active Items</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #ff9800, #f57c00);">
        <div class="stat-number"><?php echo $gallery_stats['featured']; ?></div>
        <div class="stat-label">Featured</div>
    </div>
</div>

<!-- Action Bar -->
<div class="action-bar">
    <button class="btn btn-primary" onclick="openCreateModal()">+ Add Gallery Item</button>
</div>

<!-- Gallery Grid -->
<div class="gallery-grid">
    <?php if (empty($gallery_items)): ?>
        <div class="empty-state" style="grid-column: 1 / -1;">
            <h3>No gallery items yet</h3>
            <p>Click "Add Gallery Item" to create your first gallery item</p>
        </div>
    <?php else: ?>
        <?php foreach ($gallery_items as $item): ?>
            <div class="gallery-card">
                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="gallery-image">
                <div class="gallery-content">
                    <div class="gallery-title"><?php echo htmlspecialchars($item['title']); ?></div>
                    <span class="gallery-category"><?php echo htmlspecialchars($item['category']); ?></span>

                    <div class="gallery-badges">
                        <span class="badge <?php echo $item['is_active'] ? 'badge-active' : 'badge-inactive'; ?>">
                            <?php echo $item['is_active'] ? 'Active' : 'Inactive'; ?>
                        </span>
                        <?php if ($item['is_featured']): ?>
                            <span class="badge badge-featured">Featured</span>
                        <?php endif; ?>
                    </div>

                    <div class="gallery-actions">
                        <a href="?action=toggle_active&id=<?php echo $item['id']; ?>" class="btn">
                            <?php echo $item['is_active'] ? 'Deactivate' : 'Activate'; ?>
                        </a>
                        <button onclick="toggleFeatured(<?php echo $item['id']; ?>, <?php echo $item['is_featured'] ? '0' : '1'; ?>)" class="btn">
                            <?php echo $item['is_featured'] ? 'Unfeature' : 'Feature'; ?>
                        </button>
                        <a href="?action=delete&id=<?php echo $item['id']; ?>" class="btn" onclick="return confirm('Are you sure?')">Delete</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Create/Edit Modal -->
<div id="itemModal" class="form-modal">
    <div class="form-modal-content">
        <h3 style="margin-bottom: 1.5rem; color: #1A73E8;">Add Gallery Item</h3>
        <form method="POST" id="gallery-form">
            <input type="hidden" name="action" value="create">

            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description"></textarea>
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="">Select a category</option>
                    <option value="wedding">Wedding</option>
                    <option value="debut">Debut</option>
                    <option value="corporate">Corporate</option>
                    <option value="decor">Decoration</option>
                    <option value="catering">Catering</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Upload Image:</label>
                <div class="file-input-wrapper">
                    <label for="image_file" class="file-input-label">
                        <span id="file-label-text">Click to upload or drag and drop<br><small>PNG, JPG, GIF, WebP up to 5MB</small></span>
                    </label>
                    <input type="file" id="image_file" name="image_file" accept="image/*" onchange="handleFileSelect(event)">
                </div>
                <div id="file-preview" class="file-preview"></div>
                <input type="hidden" id="image_url" name="image_url" value="">
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="is_featured"> Featured Item
                </label>
            </div>

            <div class="modal-buttons">
                <button type="submit" class="btn btn-primary" id="submit-btn">Create Item</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateModal() {
        document.getElementById('itemModal').classList.add('active');
        // Reset form
        document.getElementById('gallery-form').reset();
        document.getElementById('file-preview').innerHTML = '';
        document.getElementById('image_url').value = '';
        document.getElementById('file-label-text').textContent = 'Click to upload or drag and drop\n PNG, JPG, GIF, WebP up to 5MB';
    }

    function closeModal() {
        document.getElementById('itemModal').classList.remove('active');
    }

    function handleFileSelect(event) {
        const file = event.target.files[0];
        const previewDiv = document.getElementById('file-preview');
        const fileInput = document.getElementById('image_url');
        const fileLabel = document.getElementById('file-label-text');

        if (!file) return;

        // Show preview and filename
        const reader = new FileReader();
        reader.onload = function(e) {
            previewDiv.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <div class="file-preview-name">${file.name}</div>
            `;
        };
        reader.readAsDataURL(file);
        fileLabel.textContent = file.name;

        // Upload file
        const formData = new FormData();
        formData.append('image', file);

        fetch('../../api/admin/upload_gallery_image.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    fileInput.value = data.image_url;
                    console.log('Image uploaded successfully');
                } else {
                    alert('Upload failed: ' + data.message);
                    previewDiv.innerHTML = '<div style="color: red;">Upload failed: ' + data.message + '</div>';
                    fileLabel.textContent = 'Upload failed, try again';
                    event.target.value = '';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Upload error: ' + error.message);
                previewDiv.innerHTML = '<div style="color: red;">Upload error: ' + error.message + '</div>';
                fileLabel.textContent = 'Error uploading file';
                event.target.value = '';
            });
    }

    function toggleFeatured(itemId, isFeatured) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
        <input type="hidden" name="action" value="toggle_featured">
        <input type="hidden" name="item_id" value="${itemId}">
    `;
        document.body.appendChild(form);
        form.submit();
    }

    // Validate form submission
    document.getElementById('gallery-form').addEventListener('submit', function(e) {
        const imageUrl = document.getElementById('image_url').value;
        if (!imageUrl) {
            e.preventDefault();
            alert('Please upload an image first');
        }
    });

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('itemModal');
        if (event.target === modal) {
            closeModal();
        }
    }

    // Drag and drop support
    const fileInput = document.getElementById('image_file');
    const fileLabel = document.querySelector('.file-input-label');

    if (fileLabel && fileInput) {
        fileLabel.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileLabel.style.background = '#d4edda';
            fileLabel.style.borderColor = '#28a745';
        });

        fileLabel.addEventListener('dragleave', () => {
            fileLabel.style.background = '#f5f8fe';
            fileLabel.style.borderColor = '#1A73E8';
        });

        fileLabel.addEventListener('drop', (e) => {
            e.preventDefault();
            fileLabel.style.background = '#f5f8fe';
            fileLabel.style.borderColor = '#1A73E8';
            fileInput.files = e.dataTransfer.files;
            handleFileSelect({
                target: fileInput
            });
        });
    }
</script>

</main>
</body>

</html>