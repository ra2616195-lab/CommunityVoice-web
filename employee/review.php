<?php
/**
 * Review Suggestions Page
 * Employees can review, update status, and export suggestions to PDF
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as employee
requireRole(['employee']);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $suggestion_id = intval($_POST['suggestion_id']);
    $new_status = sanitize($_POST['status']);

    // Validate status
    $valid_statuses = ['pending', 'reviewed', 'forwarded', 'rejected'];
    if (in_array($new_status, $valid_statuses)) {
        $stmt = $conn->prepare("UPDATE suggestions SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $suggestion_id);

        if ($stmt->execute()) {
            setFlash('success', 'Suggestion status updated successfully');
        } else {
            setFlash('error', 'Failed to update status');
        }
        $stmt->close();
    }

    redirect('/employee/review.php');
}

// Check if viewing specific suggestion
$view_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($view_id > 0) {
    // Get specific suggestion details
    $query = "
        SELECT s.*, u.name as author_name, u.email as author_email,
               c.name as category_name, COUNT(DISTINCT v.id) as vote_count
        FROM suggestions s
        INNER JOIN users u ON s.user_id = u.id
        INNER JOIN categories c ON s.category_id = c.id
        LEFT JOIN votes v ON s.id = v.suggestion_id
        WHERE s.id = ?
        GROUP BY s.id
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $view_id);
    $stmt->execute();
    $suggestion_result = $stmt->get_result();
    $viewing_suggestion = $suggestion_result->fetch_assoc();
}

// Get all pending suggestions
$pending_query = "
    SELECT s.*, u.name as author_name, c.name as category_name, COUNT(DISTINCT v.id) as vote_count
    FROM suggestions s
    INNER JOIN users u ON s.user_id = u.id
    INNER JOIN categories c ON s.category_id = c.id
    LEFT JOIN votes v ON s.id = v.suggestion_id
    WHERE s.status = 'pending'
    GROUP BY s.id
    ORDER BY vote_count DESC, s.created_at DESC
";
$pending_suggestions = $conn->query($pending_query);

$page_title = 'Review Suggestions';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
    <div class="row">
        <!-- Sidebar: Pending Suggestions List -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Pending Suggestions</h5>
                </div>
                <div class="card-body p-0" style="max-height: 70vh; overflow-y: auto;">
                    <?php if ($pending_suggestions->num_rows > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php while ($item = $pending_suggestions->fetch_assoc()): ?>
                                <a href="review.php?id=<?php echo $item['id']; ?>"
                                   class="list-group-item list-group-item-action <?php echo ($view_id == $item['id']) ? 'active' : ''; ?>">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?php echo sanitize($item['title']); ?></h6>
                                            <small>
                                                by <?php echo sanitize($item['author_name']); ?><br>
                                                <i class="bi bi-hand-thumbs-up"></i> <?php echo $item['vote_count']; ?> votes
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0">No pending suggestions</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Content: Suggestion Details -->
        <div class="col-md-8">
            <?php if ($view_id > 0 && isset($viewing_suggestion)): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">Review Suggestion</h4>
                            <a href="export-pdf.php?id=<?php echo $viewing_suggestion['id']; ?>"
                               class="btn btn-sm btn-outline-danger" target="_blank">
                                <i class="bi bi-file-pdf"></i> Export PDF
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Suggestion Image -->
                        <?php if ($viewing_suggestion['image_path']): ?>
                            <div class="mb-4">
                                <img src="<?php echo UPLOAD_URL . $viewing_suggestion['image_path']; ?>"
                                     class="img-fluid rounded" alt="Suggestion Image">
                            </div>
                        <?php endif; ?>

                        <!-- Title -->
                        <h3 class="mb-3"><?php echo sanitize($viewing_suggestion['title']); ?></h3>

                        <!-- Metadata -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong><i class="bi bi-person"></i> Author:</strong><br>
                                    <?php echo sanitize($viewing_suggestion['author_name']); ?><br>
                                    <small class="text-muted"><?php echo sanitize($viewing_suggestion['author_email']); ?></small>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong><i class="bi bi-calendar"></i> Submitted:</strong><br>
                                    <?php echo formatDateTime($viewing_suggestion['created_at']); ?>
                                </p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong><i class="bi bi-tag"></i> Category:</strong><br>
                                    <span class="badge bg-secondary"><?php echo sanitize($viewing_suggestion['category_name']); ?></span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong><i class="bi bi-hand-thumbs-up"></i> Total Votes:</strong><br>
                                    <span class="badge bg-success"><?php echo $viewing_suggestion['vote_count']; ?></span>
                                </p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <strong><i class="bi bi-file-text"></i> Description:</strong>
                            <div class="p-3 bg-light rounded mt-2">
                                <?php echo nl2br(sanitize($viewing_suggestion['description'])); ?>
                            </div>
                        </div>

                        <!-- Current Status -->
                        <div class="mb-4">
                            <strong>Current Status:</strong>
                            <?php echo getStatusBadge($viewing_suggestion['status']); ?>
                        </div>

                        <!-- Update Status Form -->
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">Update Status</h5>
                                <form method="POST" action="">
                                    <input type="hidden" name="suggestion_id" value="<?php echo $viewing_suggestion['id']; ?>">

                                    <div class="mb-3">
                                        <label for="status" class="form-label">New Status</label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="pending" <?php echo $viewing_suggestion['status'] == 'pending' ? 'selected' : ''; ?>>
                                                Pending
                                            </option>
                                            <option value="reviewed" <?php echo $viewing_suggestion['status'] == 'reviewed' ? 'selected' : ''; ?>>
                                                Reviewed
                                            </option>
                                            <option value="forwarded" <?php echo $viewing_suggestion['status'] == 'forwarded' ? 'selected' : ''; ?>>
                                                Forwarded
                                            </option>
                                            <option value="rejected" <?php echo $viewing_suggestion['status'] == 'rejected' ? 'selected' : ''; ?>>
                                                Rejected
                                            </option>
                                        </select>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" name="update_status" class="btn btn-primary">
                                            <i class="bi bi-check-circle"></i> Update Status
                                        </button>
                                        <a href="review.php" class="btn btn-outline-secondary">
                                            Back to List
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- No suggestion selected -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-arrow-left-circle" style="font-size: 4rem; color: #ddd;"></i>
                        <h4 class="mt-3">Select a Suggestion</h4>
                        <p class="text-muted">Choose a suggestion from the list to review its details and update its status</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
