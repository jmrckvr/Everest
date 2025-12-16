<?php
// VenueService.php - Handle venue operations

class VenueService
{
    private $conn;

    public function __construct($database_connection)
    {
        $this->conn = $database_connection;
    }

    /**
     * Get all venues
     * @param array $filters (optional) - capacity_min, budget_max, etc.
     * @return array List of venues
     */
    public function getAllVenues($filters = [])
    {
        $query = "SELECT id, name, location, city, capacity, price_per_hour, description, featured_image_url FROM venues WHERE is_active = 1";

        if (!empty($filters['capacity_min'])) {
            $capacity = intval($filters['capacity_min']);
            $query .= " AND capacity >= $capacity";
        }

        if (!empty($filters['budget_max'])) {
            $budget = floatval($filters['budget_max']);
            $query .= " AND price_per_hour <= $budget";
        }

        if (!empty($filters['search'])) {
            $search = "%" . $this->conn->real_escape_string($filters['search']) . "%";
            $query .= " AND (name LIKE '$search' OR location LIKE '$search' OR city LIKE '$search')";
        }

        $query .= " ORDER BY name ASC";

        $result = $this->conn->query($query);
        $venues = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $venues[] = $row;
            }
        }

        return $venues;
    }

    /**
     * Get single venue by ID with details
     * @param int $venue_id
     * @return array|null Venue details or null if not found
     */
    public function getVenueById($venue_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, name, location, city, capacity, price_per_hour, description, featured_image_url, created_at FROM venues WHERE id = ? AND is_active = 1"
        );
        $stmt->bind_param("i", $venue_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }

        return null;
    }

    /**
     * Create new venue (admin only)
     */
    public function createVenue($venue_data)
    {
        $required = ['name', 'location', 'city', 'capacity', 'price_per_hour'];
        foreach ($required as $field) {
            if (empty($venue_data[$field])) {
                return ['success' => false, 'message' => ucfirst($field) . ' is required'];
            }
        }

        $name = $venue_data['name'];
        $location = $venue_data['location'];
        $city = $venue_data['city'];
        $capacity = intval($venue_data['capacity']);
        $price_per_hour = floatval($venue_data['price_per_hour']);
        $description = $venue_data['description'] ?? '';
        $featured_image_url = $venue_data['featured_image_url'] ?? null;

        $stmt = $this->conn->prepare(
            "INSERT INTO venues (name, location, city, capacity, price_per_hour, description, featured_image_url) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("sssiids", $name, $location, $city, $capacity, $price_per_hour, $description, $featured_image_url);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Venue created', 'venue_id' => $stmt->insert_id];
        }

        return ['success' => false, 'message' => 'Failed to create venue: ' . $this->conn->error];
    }

    /**
     * Update venue details
     */
    public function updateVenue($venue_id, $venue_data)
    {
        $updates = [];
        $types = '';
        $values = [];

        if (isset($venue_data['name'])) {
            $updates[] = "name = ?";
            $types .= 's';
            $values[] = $venue_data['name'];
        }
        if (isset($venue_data['location'])) {
            $updates[] = "location = ?";
            $types .= 's';
            $values[] = $venue_data['location'];
        }
        if (isset($venue_data['city'])) {
            $updates[] = "city = ?";
            $types .= 's';
            $values[] = $venue_data['city'];
        }
        if (isset($venue_data['capacity'])) {
            $updates[] = "capacity = ?";
            $types .= 'i';
            $values[] = intval($venue_data['capacity']);
        }
        if (isset($venue_data['price_per_hour'])) {
            $updates[] = "price_per_hour = ?";
            $types .= 'd';
            $values[] = floatval($venue_data['price_per_hour']);
        }
        if (isset($venue_data['description'])) {
            $updates[] = "description = ?";
            $types .= 's';
            $values[] = $venue_data['description'];
        }
        if (isset($venue_data['featured_image_url'])) {
            $updates[] = "featured_image_url = ?";
            $types .= 's';
            $values[] = $venue_data['featured_image_url'];
        }

        if (empty($updates)) {
            return ['success' => false, 'message' => 'No fields to update'];
        }

        $types .= 'i';
        $values[] = $venue_id;

        $query = "UPDATE venues SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Venue updated'];
        }

        return ['success' => false, 'message' => 'Failed to update venue'];
    }

    /**
     * Delete venue
     */
    public function deleteVenue($venue_id)
    {
        $stmt = $this->conn->prepare("DELETE FROM venues WHERE id = ?");
        $stmt->bind_param("i", $venue_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Venue deleted'];
        }

        return ['success' => false, 'message' => 'Failed to delete venue'];
    }

    /**
     * Get venues by capacity range
     */
    public function getVenuesByCapacity($min_capacity, $max_capacity = null)
    {
        if ($max_capacity) {
            $query = "SELECT * FROM venues WHERE capacity >= ? AND capacity <= ? ORDER BY capacity ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ii", $min_capacity, $max_capacity);
        } else {
            $query = "SELECT * FROM venues WHERE capacity >= ? ORDER BY capacity ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $min_capacity);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $venues = [];

        while ($row = $result->fetch_assoc()) {
            $venues[] = $row;
        }

        return $venues;
    }

    /**
     * Get venues by budget
     */
    public function getVenuesByBudget($max_price_per_hour)
    {
        $query = "SELECT * FROM venues WHERE price_per_hour <= ? ORDER BY price_per_hour ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("d", $max_price_per_hour);
        $stmt->execute();
        $result = $stmt->get_result();
        $venues = [];

        while ($row = $result->fetch_assoc()) {
            $venues[] = $row;
        }

        return $venues;
    }

    /**
     * Get venue count
     */
    public function getVenueCount()
    {
        $result = $this->conn->query("SELECT COUNT(*) as count FROM venues");
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}
