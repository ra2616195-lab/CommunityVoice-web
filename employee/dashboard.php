<?php
/**
 * Employee Dashboard
 * Overview of suggestions pending review
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as employee
requireRole(['employee']);

// Get statistics
$pending_query = "SELECT COUNT(*) as count FROM suggestions WHERE status = 'pending'";
$pending_count = $conn->query($pending_query)->fetch_assoc()['count'];

$reviewed_query = "SELECT COUNT(*) as count FROM suggestions WHERE status IN ('reviewed', 'forwarded', 'rejected')";
$reviewed_count = $conn->query($reviewed_query)->fetch_assoc()['count'];

$total_query = "SELECT COUNT(*) as count FROM suggestions";
$total_count = $conn->query($total_query)->fetch_assoc()['count'];

// Get recent pending suggestions
$recent_pending_query = "
    SELECT s.*, u.name as author_name, c.name as category_name, COUNT(DISTINCT v.id) as vote_count
    FROM suggestions s
    INNER JOIN users u ON s.user_id = u.id
    INNER JOIN categories c ON s.category_id = c.id
    LEFT JOIN votes v ON s.id = v.suggestion_id
    WHERE s.status = 'pending'
    GROUP BY s.id
    ORDER BY s.created_at DESC
    LIMIT 10
";
$recent_pending = $conn->query($recent_pending_query);

$page_title = 'Employee Dashboard';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
    <!-- Welcome Section -->
    <div class="mb-4">
        <h2>Welcome, <?php echo sanitize($_SESSION['user_name']); ?>!</h2>
        <p class="text-muted">Review and manage community suggestions</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pending Review</h6>
                            <h3 class="mb-0 text-warning"><?php echo $pending_count; ?></h3>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-clock-history" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Reviewed</h6>
                            <h3 class="mb-0 text-success"><?php echo $reviewed_count; ?></h3>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-check-circle" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Suggestions</h6>
                            <h3 class="mb-0"><?php echo $total_count; ?></h3>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-lightbulb" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Quick Actions</h5>
                    <a href="review.php" class="btn btn-primary">
                        <i class="bi bi-clipboard-check"></i> Review Pending Suggestions
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Suggestions Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Recent Pending Suggestions</h5>
        </div>
        <div class="card-body">
            <?php if ($recent_pending->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Votes</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $recent_pending->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo sanitize($row['title']); ?></td>
                                    <td><?php echo sanitize($row['author_name']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo sanitize($row['category_name']); ?></span></td>
                                    <td><i class="bi bi-hand-thumbs-up text-success"></i> <?php echo $row['vote_count']; ?></td>
                                    <td><?php echo formatDate($row['created_at']); ?></td>
                                    <td>
                                        <a href="review.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> Review
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($pending_count > 10): ?>
                    <div class="text-center mt-3">
                        <a href="review.php" class="btn btn-outline-primary">View All Pending Suggestions</a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2">No pending suggestions at the moment!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
