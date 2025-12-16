<?php

/**
 * ContactService
 * Handles contact messages CRUD operations
 */

class ContactService
{
    private $conn;

    public function __construct($database_connection)
    {
        $this->conn = $database_connection;
    }

    /**
     * Create a new contact message
     */
    public function createMessage($sender_name, $sender_email, $subject, $message, $user_id = null)
    {
        if (empty($sender_name) || empty($sender_email) || empty($subject) || empty($message)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if (!filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        $status = 'new';

        $stmt = $this->conn->prepare(
            "INSERT INTO contact_messages (user_id, sender_name, sender_email, subject, message, status) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("isssss", $user_id, $sender_name, $sender_email, $subject, $message, $status);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Message sent successfully', 'message_id' => $stmt->insert_id];
        } else {
            return ['success' => false, 'message' => 'Failed to send message: ' . $this->conn->error];
        }
    }

    /**
     * Get all contact messages with optional filtering
     */
    public function getAllMessages($status = null, $limit = 50, $offset = 0)
    {
        $query = "SELECT * FROM contact_messages";

        if ($status) {
            $query .= " WHERE status = ?";
            $stmt = $this->conn->prepare($query . " ORDER BY created_at DESC LIMIT ? OFFSET ?");
            $stmt->bind_param("sii", $status, $limit, $offset);
        } else {
            $stmt = $this->conn->prepare($query . " ORDER BY created_at DESC LIMIT ? OFFSET ?");
            $stmt->bind_param("ii", $limit, $offset);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get a single contact message by ID
     */
    public function getMessageById($message_id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM contact_messages WHERE id = ?");
        $stmt->bind_param("i", $message_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Mark message as read
     */
    public function markAsRead($message_id)
    {
        $status = 'read';
        $stmt = $this->conn->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $message_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Message marked as read'];
        } else {
            return ['success' => false, 'message' => 'Failed to update message'];
        }
    }

    /**
     * Add admin reply to a message
     */
    public function addReply($message_id, $admin_id, $reply_text)
    {
        if (empty($reply_text)) {
            return ['success' => false, 'message' => 'Reply cannot be empty'];
        }

        $status = 'responded';
        $now = date('Y-m-d H:i:s');

        $stmt = $this->conn->prepare(
            "UPDATE contact_messages 
             SET admin_reply = ?, status = ?, replied_by_admin_id = ?, admin_replied_at = ? 
             WHERE id = ?"
        );
        $stmt->bind_param("ssisi", $reply_text, $status, $admin_id, $now, $message_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Reply sent successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to send reply'];
        }
    }

    /**
     * Update message status
     */
    public function updateStatus($message_id, $status)
    {
        $allowed_statuses = ['new', 'read', 'responded', 'closed'];

        if (!in_array($status, $allowed_statuses)) {
            return ['success' => false, 'message' => 'Invalid status'];
        }

        $stmt = $this->conn->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $message_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Status updated'];
        } else {
            return ['success' => false, 'message' => 'Failed to update status'];
        }
    }

    /**
     * Delete a contact message
     */
    public function deleteMessage($message_id)
    {
        $stmt = $this->conn->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->bind_param("i", $message_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Message deleted'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete message'];
        }
    }

    /**
     * Get message count by status
     */
    public function getMessageCounts()
    {
        $result = $this->conn->query(
            "SELECT status, COUNT(*) as count FROM contact_messages GROUP BY status"
        );

        $counts = ['new' => 0, 'read' => 0, 'responded' => 0, 'closed' => 0];

        while ($row = $result->fetch_assoc()) {
            $counts[$row['status']] = $row['count'];
        }

        return $counts;
    }

    /**
     * Get unread message count
     */
    public function getUnreadCount()
    {
        $result = $this->conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'");
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
}
