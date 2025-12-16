<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require admin access
include '../../routes/admin_routes.php';
requireAdminAccess();

include '../../config/db.php';
include '../../services/DownpaymentService.php';

$downpayment_service = new DownpaymentService($conn);

// Handle actions
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'approve_downpayment') {
            $payment_id = intval($_POST['payment_id']);
            $transaction_id = $_POST['transaction_id'] ?? '';
            $notes = $_POST['notes'] ?? '';

            $result = $downpayment_service->approveDownpayment($payment_id, $transaction_id, $notes);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'error';
        } elseif ($_POST['action'] === 'reject_downpayment') {
            $payment_id = intval($_POST['payment_id']);
            $reason = $_POST['reason'] ?? '';

            $result = $downpayment_service->rejectDownpayment($payment_id, $reason);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'error';
        }
    }
}

// Get search and filtering
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

if ($search) {
    $downpayments = $downpayment_service->searchDownpayments($search);
} elseif ($status_filter) {
    $downpayments = $downpayment_service->getAllDownpayments($status_filter);
} else {
    $downpayments = $downpayment_service->getAllDownpayments();
}

$stats = $downpayment_service->getStatistics();

$page_title = 'Customer Downpayments Admin';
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
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

    .stat-card.success {
        background: linear-gradient(135deg, #00BFA6, #008B8B);
    }

    .stat-card.warning {
        background: linear-gradient(135deg, #ff9800, #f57c00);
    }

    .stat-card.info {
        background: linear-gradient(135deg, #0284c7, #0369a1);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        font-family: 'Playfair Display', serif;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .controls {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 250px;
        padding: 0.75rem 1rem;
        border: 1px solid #e6ecf7;
        border-radius: 6px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #1A73E8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 6px;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #1A73E8;
        color: white;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn:hover {
        background: #1565C0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.3);
    }

    .btn.secondary {
        background: #e6ecf7;
        color: #1A73E8;
    }

    .btn.secondary:hover {
        background: #d0dce9;
    }

    .btn.success {
        background: #00BFA6;
    }

    .btn.success:hover {
        background: #008B8B;
    }

    .btn.danger {
        background: #E63946;
    }

    .btn.danger:hover {
        background: #d62828;
    }

    .btn.btn-small {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
    }

    .table-container {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #5b6775;
    }

    .empty-state h3 {
        color: #1A73E8;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #f5f8fe;
        border-bottom: 2px solid #e6ecf7;
    }

    th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #1A73E8;
        font-size: 0.95rem;
    }

    td {
        padding: 1rem;
        border-bottom: 1px solid #e6ecf7;
        color: #5b6775;
    }

    tr:hover {
        background: #f9fbfd;
    }

    .status-badge {
        display: inline-block;
        padding: 0.35rem 0.75rem;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-pending {
        background: #ffeaa7;
        color: #d63031;
    }

    .status-completed {
        background: #55efc4;
        color: #00b894;
    }

    .status-failed {
        background: #fab1a0;
        color: #d63031;
    }

    .status-processing {
        background: #81ecec;
        color: #0984e3;
    }

    .actions-cell {
        display: flex;
        gap: 0.5rem;
    }

    .amount {
        font-weight: 600;
        color: #00BFA6;
    }

    .modal {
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
        padding: 2rem;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        max-width: 500px;
        width: 100%;
        max-height: 80vh;
        overflow-y: auto;
    }

    .modal-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e6ecf7;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 1.3rem;
        color: #1A73E8;
        font-weight: 600;
        margin: 0;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #5b6775;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close-btn:hover {
        color: #1A73E8;
    }

    .modal form {
        padding: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #1A73E8;
        font-size: 0.95rem;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e6ecf7;
        border-radius: 6px;
        font-size: 0.95rem;
        font-family: inherit;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #1A73E8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }

    .modal-footer {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
    }
</style>

<h2 class="section-title">Customer Downpayments</h2>

<?php if ($message): ?>
    <div class="message-alert <?php echo $message_type === 'error' ? 'error' : ''; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?php echo $stats['total_customers']; ?></div>
        <div class="stat-label">Customers with Downpayments</div>
    </div>
    <div class="stat-card success">
        <div class="stat-number">₱<?php echo number_format($stats['total_amount'], 0); ?></div>
        <div class="stat-label">Total Collected</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-number"><?php echo $stats['pending_count']; ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card info">
        <div class="stat-number"><?php echo $stats['completed_count']; ?></div>
        <div class="stat-label">Approved</div>
    </div>
</div>

<!-- Controls -->
<div class="controls">
    <form style="display: flex; gap: 1rem; flex: 1; flex-wrap: wrap;">
        <input type="text" name="search" placeholder="Search by customer name or email..." class="search-input" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn">Search</button>
        <?php if ($search): ?>
            <a href="/CustomerDPAdmin" class="btn secondary">Clear</a>
        <?php endif; ?>
    </form>
</div>

<!-- Status Filter -->
<div style="margin-bottom: 2rem; display: flex; gap: 0.75rem; flex-wrap: wrap;">
    <a href="/CustomerDPAdmin" class="btn <?php echo !$status_filter ? '' : 'secondary'; ?>" style="<?php echo !$status_filter ? '' : 'background: #e6ecf7; color: #1A73E8;'; ?>">All</a>
    <a href="?status=pending" class="btn <?php echo $status_filter === 'pending' ? '' : 'secondary'; ?>" style="<?php echo $status_filter === 'pending' ? '' : 'background: #e6ecf7; color: #1A73E8;'; ?>">Pending</a>
    <a href="?status=completed" class="btn <?php echo $status_filter === 'completed' ? '' : 'secondary'; ?>" style="<?php echo $status_filter === 'completed' ? '' : 'background: #e6ecf7; color: #1A73E8;'; ?>">Approved</a>
    <a href="?status=failed" class="btn <?php echo $status_filter === 'failed' ? '' : 'secondary'; ?>" style="<?php echo $status_filter === 'failed' ? '' : 'background: #e6ecf7; color: #1A73E8;'; ?>">Rejected</a>
</div>

<!-- Downpayments Table -->
<div class="table-container">
    <?php if (empty($downpayments)): ?>
        <div class="empty-state">
            <h3>No downpayments found</h3>
            <p><?php echo $search ? 'Try a different search term' : 'No downpayments recorded yet'; ?></p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Booking</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($downpayments as $dp): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($dp['id']); ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($dp['name']); ?></strong><br>
                            <small><?php echo htmlspecialchars($dp['email']); ?></small>
                        </td>
                        <td>
                            <?php echo ucfirst(htmlspecialchars($dp['event_type'])); ?> Event<br>
                            <small><?php echo date('M d, Y', strtotime($dp['event_date'])); ?></small>
                        </td>
                        <td class="amount">₱<?php echo number_format($dp['amount'], 2); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo htmlspecialchars($dp['status']); ?>">
                                <?php echo ucfirst(htmlspecialchars($dp['status'])); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y H:i', strtotime($dp['created_at'])); ?></td>
                        <td>
                            <div class="actions-cell">
                                <?php if ($dp['status'] === 'pending'): ?>
                                    <button class="btn btn-small success" onclick="approveModal(<?php echo $dp['id']; ?>)">Approve</button>
                                    <button class="btn btn-small danger" onclick="rejectModal(<?php echo $dp['id']; ?>)">Reject</button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Approve Modal -->
<div id="approveModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Approve Downpayment</h3>
            <button class="close-btn" onclick="closeModal('approveModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="approve_downpayment">
            <input type="hidden" name="payment_id" id="approve_payment_id">

            <div class="form-group">
                <label for="transaction_id">Transaction ID:</label>
                <input type="text" id="transaction_id" name="transaction_id" placeholder="e.g., TRN-2025-001">
            </div>

            <div class="form-group">
                <label for="approve_notes">Notes:</label>
                <textarea id="approve_notes" name="notes" rows="3" placeholder="Add any additional notes..."></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn secondary" onclick="closeModal('approveModal')">Cancel</button>
                <button type="submit" class="btn success">Approve Payment</button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Reject Downpayment</h3>
            <button class="close-btn" onclick="closeModal('rejectModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="reject_downpayment">
            <input type="hidden" name="payment_id" id="reject_payment_id">

            <div class="form-group">
                <label for="reject_reason">Reason for Rejection:</label>
                <textarea id="reject_reason" name="reason" rows="3" placeholder="Explain why this downpayment is being rejected..." required></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn secondary" onclick="closeModal('rejectModal')">Cancel</button>
                <button type="submit" class="btn danger">Reject Payment</button>
            </div>
        </form>
    </div>
</div>

<script>
    function approveModal(paymentId) {
        document.getElementById('approve_payment_id').value = paymentId;
        document.getElementById('approveModal').classList.add('active');
    }

    function rejectModal(paymentId) {
        document.getElementById('reject_payment_id').value = paymentId;
        document.getElementById('rejectModal').classList.add('active');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        let approveModal = document.getElementById('approveModal');
        let rejectModal = document.getElementById('rejectModal');

        if (event.target == approveModal) {
            approveModal.classList.remove('active');
        }
        if (event.target == rejectModal) {
            rejectModal.classList.remove('active');
        }
    }
</script>

</main>
</body>

</html>