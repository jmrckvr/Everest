<?php

/**
 * CustomerDPService
 * Handles customer profile images (Display Pictures) CRUD operations
 */

class CustomerDPService
{
    private $conn;
    private $upload_dir = 'public/images/profiles/';

    public function __construct($database_connection, $upload_directory = null)
    {
        $this->conn = $database_connection;
        if ($upload_directory) {
            $this->upload_dir = $upload_directory;
        }
    }

    /**
     * Upload and create customer profile image
     */
    public function uploadProfileImage($user_id, $image_url, $file_name = null, $file_size = null, $mime_type = null)
    {
        if (empty($user_id) || empty($image_url)) {
            return ['success' => false, 'message' => 'User ID and image URL are required'];
        }

        // Check if user exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            return ['success' => false, 'message' => 'User not found'];
        }

        // Set new image as primary and old images as non-primary
        $is_primary = true;
        $this->conn->query("UPDATE customer_profile_images SET is_primary = 0 WHERE user_id = $user_id");

        $stmt = $this->conn->prepare(
            "INSERT INTO customer_profile_images (user_id, image_url, file_name, file_size, mime_type, is_primary) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("issssi", $user_id, $image_url, $file_name, $file_size, $mime_type, $is_primary);

        if ($stmt->execute()) {
            // Update user's profile_image_url
            $this->updateUserProfileImage($user_id, $image_url);
            return ['success' => true, 'message' => 'Profile image uploaded', 'image_id' => $stmt->insert_id];
        } else {
            return ['success' => false, 'message' => 'Failed to upload image: ' . $this->conn->error];
        }
    }

    /**
     * Get all profile images for a customer
     */
    public function getCustomerImages($user_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM customer_profile_images WHERE user_id = ? ORDER BY is_primary DESC, uploaded_at DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get primary profile image for a customer
     */
    public function getPrimaryImage($user_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM customer_profile_images WHERE user_id = ? AND is_primary = 1 LIMIT 1"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Get image by ID
     */
    public function getImageById($image_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM customer_profile_images WHERE id = ?");
        $stmt->bind_param("i", $image_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Set image as primary
     */
    public function setAsPrimary($image_id)
    {
        $image = $this->getImageById($image_id);
        if (!$image) {
            return ['success' => false, 'message' => 'Image not found'];
        }

        $user_id = $image['user_id'];

        // Set all other images for this user as non-primary
        $this->conn->query("UPDATE customer_profile_images SET is_primary = 0 WHERE user_id = $user_id");

        // Set this image as primary
        $stmt = $this->conn->prepare("UPDATE customer_profile_images SET is_primary = 1 WHERE id = ?");
        $stmt->bind_param("i", $image_id);

        if ($stmt->execute()) {
            // Update user's profile_image_url
            $this->updateUserProfileImage($user_id, $image['image_url']);
            return ['success' => true, 'message' => 'Image set as primary'];
        } else {
            return ['success' => false, 'message' => 'Failed to set as primary'];
        }
    }

    /**
     * Delete a profile image
     */
    public function deleteImage($image_id)
    {
        $image = $this->getImageById($image_id);
        if (!$image) {
            return ['success' => false, 'message' => 'Image not found'];
        }

        // Check if this is the only image
        $user_id = $image['user_id'];
        $count = $this->conn->query("SELECT COUNT(*) as count FROM customer_profile_images WHERE user_id = $user_id")->fetch_assoc()['count'];

        if ($count === 1 && $image['is_primary']) {
            return ['success' => false, 'message' => 'Cannot delete the only primary image'];
        }

        $stmt = $this->conn->prepare("DELETE FROM customer_profile_images WHERE id = ?");
        $stmt->bind_param("i", $image_id);

        if ($stmt->execute()) {
            // If deleted image was primary, set next image as primary
            if ($image['is_primary']) {
                $next_image = $this->getCustomerImages($user_id)[0] ?? null;
                if ($next_image) {
                    $this->setAsPrimary($next_image['id']);
                }
            }

            return ['success' => true, 'message' => 'Image deleted'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete image'];
        }
    }

    /**
     * Get all customers with their profile images
     */
    public function getAllCustomerDPs($limit = 50, $offset = 0)
    {
        $query = "SELECT u.id, u.name, u.email, u.profile_image_url, 
                  (SELECT COUNT(*) FROM customer_profile_images WHERE user_id = u.id) as image_count
                  FROM users u WHERE u.role = 'customer' ORDER BY u.created_at DESC LIMIT ? OFFSET ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Search customers by name or email
     */
    public function searchCustomers($search_term, $limit = 50)
    {
        $search = "%{$search_term}%";
        $query = "SELECT u.id, u.name, u.email, u.profile_image_url,
                  (SELECT COUNT(*) FROM customer_profile_images WHERE user_id = u.id) as image_count
                  FROM users u WHERE u.role = 'customer' AND (u.name LIKE ? OR u.email LIKE ?) LIMIT ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssi", $search, $search, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get customer DP statistics
     */
    public function getStatistics()
    {
        $total_customers = $this->conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'")->fetch_assoc()['count'];
        $customers_with_dp = $this->conn->query(
            "SELECT COUNT(DISTINCT user_id) as count FROM customer_profile_images"
        )->fetch_assoc()['count'];
        $total_images = $this->conn->query("SELECT COUNT(*) as count FROM customer_profile_images")->fetch_assoc()['count'];

        return [
            'total_customers' => $total_customers,
            'customers_with_dp' => $customers_with_dp,
            'without_dp' => $total_customers - $customers_with_dp,
            'total_images' => $total_images
        ];
    }

    /**
     * Update user's profile_image_url (referenced from users table)
     */
    private function updateUserProfileImage($user_id, $image_url)
    {
        $stmt = $this->conn->prepare("UPDATE users SET profile_image_url = ? WHERE id = ?");
        $stmt->bind_param("si", $image_url, $user_id);
        return $stmt->execute();
    }

    /**
     * Get customers without profile images
     */
    public function getCustomersWithoutDP()
    {
        $query = "SELECT u.id, u.name, u.email FROM users u 
                  WHERE u.role = 'customer' AND u.id NOT IN (
                    SELECT DISTINCT user_id FROM customer_profile_images
                  ) ORDER BY u.created_at DESC";

        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
