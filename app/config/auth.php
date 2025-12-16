<?php
// auth.php - Authentication helper functions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection (use absolute path so includes work regardless of current working directory)
include __DIR__ . '/db.php';

class Auth
{
    private $conn;

    public function __construct($database_connection)
    {
        $this->conn = $database_connection;
    }

    // Register a new user (always as 'customer' role)
    public function register($first_name, $last_name, $email, $phone, $password, $address, $city)
    {
        // Validate input
        if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }

        // Check if email already exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $full_name = $first_name . ' ' . $last_name;
        $role = 'customer'; // Always assign 'customer' role for new registrations

        // Insert user with role assignment
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, phone, password_hash, address, city, role, is_active, is_verified) VALUES (?, ?, ?, ?, ?, ?, ?, 1, 0)");
        $stmt->bind_param("sssssss", $full_name, $email, $phone, $hashed_password, $address, $city, $role);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Registration successful! Please log in.', 'user_id' => $stmt->insert_id, 'role' => 'customer'];
        } else {
            return ['success' => false, 'message' => 'Registration failed: ' . $this->conn->error];
        }
    }

    // Login user
    public function login($email, $password)
    {
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email and password are required'];
        }

        $stmt = $this->conn->prepare("SELECT id, name, email, phone, password_hash, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        $user = $result->fetch_assoc();

        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['phone'] = $user['phone'];
        $_SESSION['logged_in'] = true;
        $_SESSION['role'] = $user['role'] ?? 'customer';

        return ['success' => true, 'message' => 'Login successful!', 'user_id' => $user['id']];
    }

    // Logout user
    public function logout()
    {
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }

    // Check if user is logged in
    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    // Get current user
    public function getCurrentUser()
    {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email']
            ];
        }
        return null;
    }

    // Update user profile
    public function updateProfile($name, $email)
    {
        if (empty($name) || empty($email)) {
            return ['success' => false, 'message' => 'Name and email are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            return ['success' => false, 'message' => 'User not found'];
        }

        // Check if new email already exists (excluding current user)
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => 'Email already in use'];
        }

        // Update user
        $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $email, $user_id);

        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Profile update failed: ' . $this->conn->error];
        }
    }

    // Change password
    public function changePassword($current_password, $new_password, $confirm_password)
    {
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if ($new_password !== $confirm_password) {
            return ['success' => false, 'message' => 'New passwords do not match'];
        }

        if (strlen($new_password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }

        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            return ['success' => false, 'message' => 'User not found'];
        }

        // Get current password hash
        $stmt = $this->conn->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }

        // Verify current password
        if (!password_verify($current_password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Current password is incorrect'];
        }

        // Hash new password
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

        // Update password
        $stmt = $this->conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $user_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Password changed successfully'];
        } else {
            return ['success' => false, 'message' => 'Password change failed: ' . $this->conn->error];
        }
    }

    // ============ ROLE-BASED ACCESS CONTROL ============

    // Get current user's role
    public function getUserRole()
    {
        return $_SESSION['role'] ?? 'guest';
    }

    // Check if current user is admin
    public function isAdmin()
    {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    // Check if current user is customer
    public function isCustomer()
    {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
    }

    // Check if current user is vendor
    public function isVendor()
    {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'vendor';
    }

    // Require admin role (redirect if not)
    public function requireAdmin()
    {
        if (!$this->isLoggedIn()) {
            header('Location: /Login');
            exit;
        }

        if (!$this->isAdmin()) {
            header('Location: /User_Homepage');
            exit;
        }
    }

    // Require customer role (redirect if not)
    public function requireCustomer()
    {
        if (!$this->isLoggedIn()) {
            header('Location: /Login');
            exit;
        }

        if ($this->isAdmin()) {
            header('Location: /AdminDashboard');
            exit;
        }
    }

    // Get user by ID
    public function getUserById($user_id)
    {
        $stmt = $this->conn->prepare("SELECT id, name, email, phone, role, profile_image_url, is_active FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Get user's full details
    public function getCurrentUserDetails()
    {
        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            return null;
        }
        return $this->getUserById($user_id);
    }
}

$auth = new Auth($conn);
