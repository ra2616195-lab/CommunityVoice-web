<?php
/**
 * Citizen Dashboard
 * Main page for citizen users showing overview and recent suggestions
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as citizen
requireRole(['citizen']);

// Get user's statistics
$user_id = $_SESSION['user_id'];

// Count user's suggestions
$my_suggestions_query = "SELECT COUNT(*) as count FROM suggestions WHERE user_id = ?";
$stmt = $conn->prepare($my_suggestions_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$my_suggestions_count = $stmt->get_result()->fetch_assoc()['count'];

// Count user's votes
$my_votes_query = "SELECT COUNT(*) as count FROM votes WHERE user_id = ?";
$stmt = $conn->prepare($my_votes_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$my_votes_count = $stmt->get_result()->fetch_assoc()['count'];

// Get total votes received on user's suggestions
$votes_received_query = "
    SELECT COUNT(v.id) as count
    FROM votes v
    INNER JOIN suggestions s ON v.suggestion_id = s.id
    WHERE s.user_id = ?
";
$stmt = $conn->prepare($votes_received_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$votes_received_count = $stmt->get_result()->fetch_assoc()['count'];

// Get user's recent suggestions
$recent_suggestions_query = "
    SELECT s.*, c.name as category_name, COUNT(DISTINCT v.id) as vote_count
    FROM suggestions s
    INNER JOIN categories c ON s.category_id = c.id
    LEFT JOIN votes v ON s.id = v.suggestion_id
    WHERE s.user_id = ?
    GROUP BY s.id
    ORDER BY s.created_at DESC
    LIMIT 5
";
$stmt = $conn->prepare($recent_suggestions_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_suggestions = $stmt->get_result();

$page_title = 'Dashboard';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-3">Welcome, <?php echo sanitize($_SESSION['user_name']); ?>!</h2>
            <p class="text-muted">Here's an overview of your activity on CommunityVoice</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">My Suggestions</h6>
                            <h3 class="mb-0"><?php echo $my_suggestions_count; ?></h3>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-lightbulb" style="font-size: 2.5rem;"></i>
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
                            <h6 class="text-muted mb-1">Votes I've Cast</h6>
                            <h3 class="mb-0"><?php echo $my_votes_count; ?></h3>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-hand-thumbs-up" style="font-size: 2.5rem;"></i>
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
                            <h6 class="text-muted mb-1">Votes Received</h6>
                            <h3 class="mb-0"><?php echo $votes_received_count; ?></h3>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-star" style="font-size: 2.5rem;"></i>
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
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="add-suggestion.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add New Suggestion
                        </a>
                        <a href="suggestions.php" class="btn btn-outline-primary">
                            <i class="bi bi-lightbulb"></i> Browse All Suggestions
                        </a>
                        <a href="my-suggestions.php" class="btn btn-outline-secondary">
                            <i class="bi bi-file-earmark-text"></i> View My Suggestions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Suggestions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">My Recent Suggestions</h5>
                </div>
                <div class="card-body">
                    <?php if ($recent_suggestions->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Votes</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $recent_suggestions->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo sanitize($row['title']); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo sanitize($row['category_name']); ?></span></td>
                                            <td><?php echo getStatusBadge($row['status']); ?></td>
                                            <td><i class="bi bi-hand-thumbs-up text-success"></i> <?php echo $row['vote_count']; ?></td>
                                            <td><?php echo formatDate($row['created_at']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="my-suggestions.php" class="btn btn-sm btn-outline-primary">View All My Suggestions</a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ddd;"></i>
                            <p class="text-muted mt-2">You haven't submitted any suggestions yet.</p>
                            <a href="add-suggestion.php" class="btn btn-primary">Add Your First Suggestion</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
