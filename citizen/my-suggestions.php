<?php
/**
 * My Suggestions Page
 * Shows citizen's own suggestions with status and votes
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as citizen
requireRole(['citizen']);

$user_id = $_SESSION['user_id'];

// Get user's suggestions with vote counts
$suggestions_query = "
    SELECT s.*, c.name as category_name, COUNT(DISTINCT v.id) as vote_count
    FROM suggestions s
    INNER JOIN categories c ON s.category_id = c.id
    LEFT JOIN votes v ON s.id = v.suggestion_id
    WHERE s.user_id = ?
    GROUP BY s.id
    ORDER BY s.created_at DESC
";
$stmt = $conn->prepare($suggestions_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$suggestions = $stmt->get_result();

$page_title = 'My Suggestions';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>My Suggestions</h2>
            <p class="text-muted">Track your submitted ideas and their status</p>
        </div>
        <a href="add-suggestion.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New
        </a>
    </div>

    <!-- Suggestions List -->
    <?php if ($suggestions->num_rows > 0): ?>
        <?php
        // Store all suggestions in an array for later modal generation
        $suggestions_array = [];
        while ($suggestion = $suggestions->fetch_assoc()) {
            $suggestions_array[] = $suggestion;
        }
        ?>

        <div class="row">
            <?php foreach ($suggestions_array as $suggestion): ?>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <!-- Image -->
                        <?php if ($suggestion['image_path']): ?>
                            <img src="<?php echo UPLOAD_URL . $suggestion['image_path']; ?>"
                                 class="card-img-top" alt="Suggestion Image"
                                 style="height: 200px; object-fit: cover;">
                        <?php endif; ?>

                        <div class="card-body">
                            <!-- Category Badge -->
                            <div class="mb-2">
                                <span class="badge bg-secondary">
                                    <?php echo sanitize($suggestion['category_name']); ?>
                                </span>
                            </div>

                            <!-- Title -->
                            <h5 class="card-title"><?php echo sanitize($suggestion['title']); ?></h5>

                            <!-- Description -->
                            <p class="card-text text-muted">
                                <?php
                                $desc = sanitize($suggestion['description']);
                                echo strlen($desc) > 150 ? substr($desc, 0, 150) . '...' : $desc;
                                ?>
                            </p>

                            <!-- Stats -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <i class="bi bi-hand-thumbs-up text-success"></i>
                                    <strong><?php echo $suggestion['vote_count']; ?></strong> votes
                                </div>
                                <div>
                                    <?php echo getStatusBadge($suggestion['status']); ?>
                                </div>
                            </div>

                            <!-- Date -->
                            <div class="text-muted small">
                                <i class="bi bi-calendar"></i> Submitted on <?php echo formatDate($suggestion['created_at']); ?>
                            </div>
                        </div>

                        <div class="card-footer bg-white">
                            <button class="btn btn-sm btn-outline-primary view-btn"
                                    data-id="<?php echo $suggestion['id']; ?>"
                                    data-title="<?php echo htmlspecialchars($suggestion['title'], ENT_QUOTES); ?>"
                                    data-category="<?php echo htmlspecialchars($suggestion['category_name'], ENT_QUOTES); ?>"
                                    data-status="<?php echo $suggestion['status']; ?>"
                                    data-description="<?php echo htmlspecialchars($suggestion['description'], ENT_QUOTES); ?>"
                                    data-votes="<?php echo $suggestion['vote_count']; ?>"
                                    data-created="<?php echo formatDateTime($suggestion['created_at']); ?>"
                                    data-image="<?php echo $suggestion['image_path'] ? UPLOAD_URL . $suggestion['image_path'] : ''; ?>">
                                <i class="bi bi-eye"></i> View Details
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="modalImage" style="display: none;">
                            <img src="" class="img-fluid rounded mb-3" alt="Suggestion Image">
                        </div>

                        <div class="mb-3">
                            <strong>Category:</strong>
                            <span class="badge bg-secondary" id="modalCategory"></span>
                        </div>

                        <div class="mb-3">
                            <strong>Status:</strong>
                            <span id="modalStatus"></span>
                        </div>

                        <div class="mb-3">
                            <strong>Description:</strong>
                            <p id="modalDescription"></p>
                        </div>

                        <div class="mb-3">
                            <strong>Votes Received:</strong>
                            <span class="badge bg-success" id="modalVotes"></span>
                        </div>

                        <div class="text-muted small" id="modalCreated"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ddd;"></i>
                <h4 class="mt-3">No Suggestions Yet</h4>
                <p class="text-muted">You haven't submitted any suggestions. Start sharing your ideas!</p>
                <a href="add-suggestion.php" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle"></i> Add Your First Suggestion
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- View Modal Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewModal = document.getElementById('viewModal');
    const statusBadges = {
        'pending': '<span class="badge bg-warning text-dark">Pending</span>',
        'reviewed': '<span class="badge bg-info">Reviewed</span>',
        'forwarded': '<span class="badge bg-success">Forwarded</span>',
        'rejected': '<span class="badge bg-danger">Rejected</span>'
    };

    document.querySelectorAll('.view-btn').forEach(button => {
        button.addEventListener('click', function() {
            const title = this.getAttribute('data-title');
            const category = this.getAttribute('data-category');
            const status = this.getAttribute('data-status');
            const description = this.getAttribute('data-description');
            const votes = this.getAttribute('data-votes');
            const created = this.getAttribute('data-created');
            const image = this.getAttribute('data-image');

            // Populate modal
            document.getElementById('viewModalLabel').textContent = title;
            document.getElementById('modalCategory').textContent = category;
            document.getElementById('modalStatus').innerHTML = statusBadges[status] || status;
            document.getElementById('modalDescription').innerHTML = description.replace(/\n/g, '<br>');
            document.getElementById('modalVotes').textContent = votes;
            document.getElementById('modalCreated').textContent = 'Submitted on ' + created;

            // Handle image
            const modalImage = document.getElementById('modalImage');
            if (image) {
                modalImage.style.display = 'block';
                modalImage.querySelector('img').src = image;
            } else {
                modalImage.style.display = 'none';
            }

            // Show modal
            const modal = new bootstrap.Modal(viewModal);
            modal.show();
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>
