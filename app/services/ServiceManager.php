<?php
// ServiceManager.php - Handle services and packages (catering, hair/makeup, styling, photography)

class ServiceManager
{
    private $conn;

    public function __construct($database_connection)
    {
        $this->conn = $database_connection;
    }

    /**
     * Get all services
     * @param string $category (optional) - filter by category
     * @return array List of services
     */
    public function getAllServices($category = null)
    {
        if ($category) {
            $query = "SELECT id, name, category, description, price, price_unit FROM services WHERE category = ? AND is_active = 1 ORDER BY name ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("s", $category);
        } else {
            $query = "SELECT id, name, category, description, price, price_unit FROM services WHERE is_active = 1 ORDER BY category ASC, name ASC";
            $stmt = $this->conn->prepare($query);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $services = [];

        while ($row = $result->fetch_assoc()) {
            $services[] = $row;
        }

        return $services;
    }

    /**
     * Get services grouped by category
     */
    public function getServicesByCategory()
    {
        $query = "SELECT id, name, category, description, price, price_unit FROM services WHERE is_active = 1 ORDER BY category ASC, name ASC";
        $result = $this->conn->query($query);
        $grouped = [];

        while ($row = $result->fetch_assoc()) {
            if (!isset($grouped[$row['category']])) {
                $grouped[$row['category']] = [];
            }
            $grouped[$row['category']][] = $row;
        }

        return $grouped;
    }

    /**
     * Get single service by ID
     */
    public function getServiceById($service_id)
    {
        $stmt = $this->conn->prepare("SELECT id, name, category, description, price, price_unit FROM services WHERE id = ? AND is_active = 1");
        $stmt->bind_param("i", $service_id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }

    /**
     * Get services by category
     */
    public function getServicesByName($category)
    {
        $query = "SELECT id, name, category, description, price, price_unit FROM services WHERE category = ? AND is_active = 1 ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();
        $services = [];

        while ($row = $result->fetch_assoc()) {
            $services[] = $row;
        }

        return $services;
    }

    /**
     * Create new service (admin only)
     */
    public function createService($service_data)
    {
        $required = ['name', 'category', 'price'];
        foreach ($required as $field) {
            if (empty($service_data[$field])) {
                return ['success' => false, 'message' => ucfirst($field) . ' is required'];
            }
        }

        $name = $service_data['name'];
        $category = $service_data['category'];
        $description = $service_data['description'] ?? '';
        $price = floatval($service_data['price']);
        $price_unit = $service_data['price_unit'] ?? 'flat_rate';

        $stmt = $this->conn->prepare(
            "INSERT INTO services (name, category, description, price, price_unit, is_active) VALUES (?, ?, ?, ?, ?, 1)"
        );

        $stmt->bind_param("sssds", $name, $category, $description, $price, $price_unit);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Service created', 'service_id' => $stmt->insert_id];
        }

        return ['success' => false, 'message' => 'Failed to create service'];
    }

    /**
     * Update service
     */
    public function updateService($service_id, $service_data)
    {
        $updates = [];
        $types = '';
        $values = [];

        if (isset($service_data['name'])) {
            $updates[] = "name = ?";
            $types .= 's';
            $values[] = $service_data['name'];
        }
        if (isset($service_data['category'])) {
            $updates[] = "category = ?";
            $types .= 's';
            $values[] = $service_data['category'];
        }
        if (isset($service_data['description'])) {
            $updates[] = "description = ?";
            $types .= 's';
            $values[] = $service_data['description'];
        }
        if (isset($service_data['price'])) {
            $updates[] = "price = ?";
            $types .= 'd';
            $values[] = floatval($service_data['price']);
        }
        if (isset($service_data['price_unit'])) {
            $updates[] = "price_unit = ?";
            $types .= 's';
            $values[] = $service_data['price_unit'];
        }

        if (empty($updates)) {
            return ['success' => false, 'message' => 'No fields to update'];
        }

        $types .= 'i';
        $values[] = $service_id;

        $query = "UPDATE services SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Service updated'];
        }

        return ['success' => false, 'message' => 'Failed to update service'];
    }

    /**
     * Delete service
     */
    public function deleteService($service_id)
    {
        $stmt = $this->conn->prepare("DELETE FROM services WHERE id = ?");
        $stmt->bind_param("i", $service_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Service deleted'];
        }

        return ['success' => false, 'message' => 'Failed to delete service'];
    }

    /**
     * Get services by price range
     */
    public function getServicesByPrice($min_price, $max_price)
    {
        $query = "SELECT id, name, category, description, price, price_unit FROM services WHERE price >= ? AND price <= ? AND is_active = 1 ORDER BY price ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("dd", $min_price, $max_price);
        $stmt->execute();
        $result = $stmt->get_result();
        $services = [];

        while ($row = $result->fetch_assoc()) {
            $services[] = $row;
        }

        return $services;
    }

    /**
     * Get service count
     */
    public function getServiceCount($category = null)
    {
        if ($category) {
            $stmt = $this->conn->prepare("SELECT COUNT(*) as count FROM services WHERE category = ?");
            $stmt->bind_param("s", $category);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $this->conn->query("SELECT COUNT(*) as count FROM services");
        }

        $row = $result->fetch_assoc();
        return $row['count'];
    }

    /**
     * Get all categories
     */
    public function getCategories()
    {
        $result = $this->conn->query("SELECT DISTINCT category FROM services ORDER BY category ASC");
        $categories = [];

        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }

        return $categories;
    }

    /**
     * Bulk insert services (for seeding)
     */
    public function bulkInsertServices($services)
    {
        $inserted = 0;
        foreach ($services as $service) {
            $result = $this->createService($service);
            if ($result['success']) {
                $inserted++;
            }
        }
        return $inserted;
    }
}
