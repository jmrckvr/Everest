<?php

/**
 * GalleryService
 * Handles gallery items CRUD operations
 */

class GalleryService
{
    private $conn;
    private $upload_dir = 'public/images/gallery/';

    public function __construct($database_connection, $upload_directory = null)
    {
        $this->conn = $database_connection;
        if ($upload_directory) {
            $this->upload_dir = $upload_directory;
        }
    }

    /**
     * Create a new gallery item
     */
    public function createItem($title, $description, $category, $image_url, $admin_id, $is_featured = false)
    {
        if (empty($title) || empty($category) || empty($image_url)) {
            return ['success' => false, 'message' => 'Title, category, and image are required'];
        }

        $is_active = true;
        $display_order = $this->getNextDisplayOrder();

        $stmt = $this->conn->prepare(
            "INSERT INTO gallery_items (title, description, category, image_url, display_order, is_featured, is_active, created_by_admin_id) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssiiis", $title, $description, $category, $image_url, $display_order, $is_featured, $is_active, $admin_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Gallery item created', 'item_id' => $stmt->insert_id];
        } else {
            return ['success' => false, 'message' => 'Failed to create item: ' . $this->conn->error];
        }
    }

    /**
     * Get all gallery items with optional filtering
     */
    public function getAllItems($category = null, $active_only = true, $order_by = 'display_order')
    {
        $query = "SELECT * FROM gallery_items";

        if ($active_only) {
            $query .= " WHERE is_active = 1";
            if ($category) {
                $query .= " AND category = ?";
                $stmt = $this->conn->prepare($query . " ORDER BY {$order_by} ASC");
                $stmt->bind_param("s", $category);
            } else {
                $stmt = $this->conn->prepare($query . " ORDER BY {$order_by} ASC");
            }
        } else {
            if ($category) {
                $query .= " WHERE category = ?";
                $stmt = $this->conn->prepare($query . " ORDER BY {$order_by} ASC");
                $stmt->bind_param("s", $category);
            } else {
                $stmt = $this->conn->prepare($query . " ORDER BY {$order_by} ASC");
            }
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get a single gallery item by ID
     */
    public function getItemById($item_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM gallery_items WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Update a gallery item
     */
    public function updateItem($item_id, $title, $description, $category, $image_url = null, $is_featured = null)
    {
        $item = $this->getItemById($item_id);
        if (!$item) {
            return ['success' => false, 'message' => 'Item not found'];
        }

        // Use existing values if not provided
        $title = $title ?? $item['title'];
        $description = $description ?? $item['description'];
        $category = $category ?? $item['category'];
        $image_url = $image_url ?? $item['image_url'];
        $is_featured = $is_featured !== null ? $is_featured : $item['is_featured'];

        $stmt = $this->conn->prepare(
            "UPDATE gallery_items SET title = ?, description = ?, category = ?, image_url = ?, is_featured = ? WHERE id = ?"
        );
        $stmt->bind_param("ssssi", $title, $description, $category, $image_url, $is_featured, $item_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Item updated'];
        } else {
            return ['success' => false, 'message' => 'Failed to update item'];
        }
    }

    /**
     * Delete a gallery item
     */
    public function deleteItem($item_id)
    {
        $item = $this->getItemById($item_id);
        if (!$item) {
            return ['success' => false, 'message' => 'Item not found'];
        }

        // Delete from database
        $stmt = $this->conn->prepare("DELETE FROM gallery_items WHERE id = ?");
        $stmt->bind_param("i", $item_id);

        if ($stmt->execute()) {
            // Optionally delete image file
            // if (file_exists($item['image_url'])) {
            //     unlink($item['image_url']);
            // }
            return ['success' => true, 'message' => 'Item deleted'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete item'];
        }
    }

    /**
     * Toggle item active status
     */
    public function toggleActive($item_id)
    {
        $item = $this->getItemById($item_id);
        if (!$item) {
            return ['success' => false, 'message' => 'Item not found'];
        }

        $new_status = $item['is_active'] ? 0 : 1;
        $stmt = $this->conn->prepare("UPDATE gallery_items SET is_active = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_status, $item_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Item status updated'];
        } else {
            return ['success' => false, 'message' => 'Failed to update status'];
        }
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured($item_id)
    {
        $item = $this->getItemById($item_id);
        if (!$item) {
            return ['success' => false, 'message' => 'Item not found'];
        }

        $new_featured = $item['is_featured'] ? 0 : 1;
        $stmt = $this->conn->prepare("UPDATE gallery_items SET is_featured = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_featured, $item_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Featured status updated'];
        } else {
            return ['success' => false, 'message' => 'Failed to update featured status'];
        }
    }

    /**
     * Update display order
     */
    public function updateDisplayOrder($item_id, $new_order)
    {
        $stmt = $this->conn->prepare("UPDATE gallery_items SET display_order = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_order, $item_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Display order updated'];
        } else {
            return ['success' => false, 'message' => 'Failed to update display order'];
        }
    }

    /**
     * Get next display order value
     */
    private function getNextDisplayOrder()
    {
        $result = $this->conn->query("SELECT MAX(display_order) as max_order FROM gallery_items");
        $row = $result->fetch_assoc();
        return ($row['max_order'] ?? 0) + 1;
    }

    /**
     * Get gallery statistics
     */
    public function getGalleryStats()
    {
        $total = $this->conn->query("SELECT COUNT(*) as count FROM gallery_items")->fetch_assoc()['count'];
        $active = $this->conn->query("SELECT COUNT(*) as count FROM gallery_items WHERE is_active = 1")->fetch_assoc()['count'];
        $featured = $this->conn->query("SELECT COUNT(*) as count FROM gallery_items WHERE is_featured = 1")->fetch_assoc()['count'];

        return [
            'total' => $total,
            'active' => $active,
            'featured' => $featured,
            'inactive' => $total - $active
        ];
    }

    /**
     * Get items by category
     */
    public function getCategories()
    {
        $result = $this->conn->query(
            "SELECT DISTINCT category FROM gallery_items WHERE is_active = 1 ORDER BY category"
        );
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }
        return $categories;
    }
}
