<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require admin access
include '../../routes/admin_routes.php';
requireAdminAccess();

include '../../config/db.php';
include '../../services/ContactService.php';

$contact_service = new ContactService($conn);

// Handle actions
$message = '';
$message_type = '';
$action = $_GET['action'] ?? '';
$message_id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'reply') {
            $result = $contact_service->addReply($_POST['message_id'], $_SESSION['user_id'], $_POST['reply']);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'error';
        } elseif ($_POST['action'] === 'update_status') {
            $result = $contact_service->updateStatus($_POST['message_id'], $_POST['status']);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'error';
        }
    }
}

// Get messages
$status_filter = $_GET['status'] ?? null;
$messages = $contact_service->getAllMessages($status_filter);
$message_counts = $contact_service->getMessageCounts();

$page_title = 'Contact Messages Admin';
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

    .status-tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .status-tab {
        padding: 0.75rem 1.5rem;
        border: 2px solid #e6ecf7;
        border-radius: 8px;
        background: white;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .status-tab:hover {
        border-color: #1A73E8;
        color: #1A73E8;
    }

    .status-tab.active {
        background: #1A73E8;
        color: white;
        border-color: #1A73E8;
    }

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }

    .badge-new {
        background: #ffeaa7;
        color: #d63031;
    }

    .badge-read {
        background: #74b9ff;
        color: #0984e3;
    }

    .badge-responded {
        background: #55efc4;
        color: #00b894;
    }

    .badge-closed {
        background: #dfe6e9;
        color: #636e72;
    }

    .messages-grid {
        display: grid;
        gap: 1.5rem;
    }

    .message-card {
        background: white;
        border: 1px solid #e6ecf7;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .message-card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    }

    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
        border-bottom: 1px solid #e6ecf7;
        padding-bottom: 1rem;
    }

    .message-from {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .message-from-name {
        font-weight: 600;
        color: #1A73E8;
    }

    .message-from-email {
        font-size: 0.9rem;
        color: #5b6775;
    }

    .message-subject {
        font-size: 1.2rem;
        font-weight: 600;
        color: #0d1117;
        margin-bottom: 0.5rem;
    }

    .message-body {
        color: #5b6775;
        line-height: 1.8;
        margin: 1rem 0;
        padding: 1rem;
        background: #f5f8fe;
        border-radius: 6px;
        border-left: 4px solid #1A73E8;
    }

    .message-reply {
        background: #eef5ff;
        border-left: 4px solid #00b894;
        margin-top: 1rem;
    }

    .reply-form {
        margin-top: 1.5rem;
        padding: 1rem;
        background: #f5f8fe;
        border-radius: 6px;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #1A73E8;
    }

    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e6ecf7;
        border-radius: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
    }

    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #1A73E8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }

    .button-group {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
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

    .btn-secondary:hover {
        background: #d0dce8;
    }

    .btn-danger {
        background: #E63946;
        color: white;
    }

    .btn-danger:hover {
        background: #c41e3a;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #5b6775;
    }

    .empty-state svg {
        width: 100px;
        height: 100px;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
</style>

<h2 class="section-title">Contact Messages</h2>

<?php if ($message): ?>
    <div class="message-alert <?php echo $message_type === 'error' ? 'error' : ''; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Status Tabs -->
<div class="status-tabs">
    <a href="/ContactAdmin" class="status-tab <?php echo !$status_filter ? 'active' : ''; ?>">
        All <span class="status-badge" style="background: #dfe6e9;"><?php echo array_sum($message_counts); ?></span>
    </a>
    <a href="/ContactAdmin?status=new" class="status-tab <?php echo $status_filter === 'new' ? 'active' : ''; ?>">
        New <span class="status-badge badge-new"><?php echo $message_counts['new']; ?></span>
    </a>
    <a href="/ContactAdmin?status=read" class="status-tab <?php echo $status_filter === 'read' ? 'active' : ''; ?>">
        Read <span class="status-badge badge-read"><?php echo $message_counts['read']; ?></span>
    </a>
    <a href="/ContactAdmin?status=responded" class="status-tab <?php echo $status_filter === 'responded' ? 'active' : ''; ?>">
        Responded <span class="status-badge badge-responded"><?php echo $message_counts['responded']; ?></span>
    </a>
    <a href="/ContactAdmin?status=closed" class="status-tab <?php echo $status_filter === 'closed' ? 'active' : ''; ?>">
        Closed <span class="status-badge badge-closed"><?php echo $message_counts['closed']; ?></span>
    </a>
</div>

<!-- Messages List -->
<div class="messages-grid">
    <?php if (empty($messages)): ?>
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
            <h3>No messages</h3>
            <p>No contact messages in this category</p>
        </div>
    <?php else: ?>
        <?php foreach ($messages as $msg): ?>
            <div class="message-card">
                <div class="message-header">
                    <div class="message-from">
                        <div class="message-from-name">
                            <?php echo htmlspecialchars($msg['sender_name']); ?>
                        </div>
                        <div class="message-from-email">
                            <?php echo htmlspecialchars($msg['sender_email']); ?>
                        </div>
                    </div>
                    <span class="status-badge badge-<?php echo $msg['status']; ?>">
                        <?php echo ucfirst($msg['status']); ?>
                    </span>
                </div>

                <div class="message-subject">
                    <?php echo htmlspecialchars($msg['subject']); ?>
                </div>

                <div class="message-body">
                    <?php echo htmlspecialchars($msg['message']); ?>
                </div>

                <small style="color: #5b6775;">
                    Received: <?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?>
                </small>

                <?php if ($msg['admin_reply']): ?>
                    <div class="message-body message-reply">
                        <strong style="color: #00b894;">Admin Reply:</strong><br>
                        <?php echo htmlspecialchars($msg['admin_reply']); ?>
                        <br><small>Replied: <?php echo date('M d, Y H:i', strtotime($msg['admin_replied_at'])); ?></small>
                    </div>
                <?php endif; ?>

                <!-- Reply Form -->
                <form method="POST" class="reply-form">
                    <input type="hidden" name="action" value="reply">
                    <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">

                    <div class="form-group">
                        <label for="reply_<?php echo $msg['id']; ?>">Your Reply:</label>
                        <textarea id="reply_<?php echo $msg['id']; ?>" name="reply" rows="4" placeholder="Type your reply here..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="status_<?php echo $msg['id']; ?>">Status:</label>
                        <select id="status_<?php echo $msg['id']; ?>" name="status" onchange="updateStatus(<?php echo $msg['id']; ?>, this.value)">
                            <option value="new" <?php echo $msg['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                            <option value="read" <?php echo $msg['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                            <option value="responded" <?php echo $msg['status'] === 'responded' ? 'selected' : ''; ?>>Responded</option>
                            <option value="closed" <?php echo $msg['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">Send Reply</button>
                        <button type="button" class="btn btn-secondary" onclick="deleteMessage(<?php echo $msg['id']; ?>)">Delete</button>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
    function updateStatus(messageId, newStatus) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
        <input type="hidden" name="action" value="update_status">
        <input type="hidden" name="message_id" value="${messageId}">
        <input type="hidden" name="status" value="${newStatus}">
    `;
        document.body.appendChild(form);
        form.submit();
    }

    function deleteMessage(messageId) {
        if (confirm('Are you sure you want to delete this message?')) {
            // TODO: Implement delete functionality via API
            alert('Delete functionality to be implemented');
        }
    }
</script>

</main>
</body>

</html>