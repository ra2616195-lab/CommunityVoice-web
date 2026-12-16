<?php
/**
 * All Suggestions Page
 * Browse, filter, search, and vote on community suggestions
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as citizen
requireRole(['citizen']);

$user_id = $_SESSION['user_id'];

// Get filter and search parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Build query with filters
$query = "
    SELECT s.*, u.name as author_name, c.name as category_name,
           COUNT(DISTINCT v.id) as vote_count,
           MAX(CASE WHEN v.user_id = ? THEN 1 ELSE 0 END) as user_voted
    FROM suggestions s
    INNER JOIN users u ON s.user_id = u.id
    INNER JOIN categories c ON s.category_id = c.id
    LEFT JOIN votes v ON s.id = v.suggestion_id
    WHERE 1=1
";

$params = [$user_id];
$types = "i";

// Add search filter
if (!empty($search)) {
    $query .= " AND (s.title LIKE ? OR s.description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

// Add category filter
if ($category_filter > 0) {
    $query .= " AND s.category_id = ?";
    $params[] = $category_filter;
    $types .= "i";
}

$query .= " GROUP BY s.id ORDER BY vote_count DESC, s.created_at DESC";

// Execute query
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$suggestions = $stmt->get_result();

// Get categories for filter dropdown
$categories_query = "SELECT * FROM categories ORDER BY name ASC";
$categories = $conn->query($categories_query);

$page_title = 'All Suggestions';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <h2>Browse Community Suggestions</h2>
        <p class="text-muted">Explore ideas and vote for the ones you support</p>
    </div>

    <!-- Search and Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-6">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search"
                           placeholder="Search by title or description..."
                           value="<?php echo $search; ?>">
                </div>

                <div class="col-md-4">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="0">All Categories</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>"
                                    <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo sanitize($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Suggestions Grid -->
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
                            <!-- Category and Status -->
                            <div class="mb-2 d-flex justify-content-between align-items-center">
                                <span class="badge bg-secondary">
                                    <?php echo sanitize($suggestion['category_name']); ?>
                                </span>
                                <?php echo getStatusBadge($suggestion['status']); ?>
                            </div>

                            <!-- Title -->
                            <h5 class="card-title"><?php echo sanitize($suggestion['title']); ?></h5>

                            <!-- Author -->
                            <p class="text-muted small mb-2">
                                <i class="bi bi-person"></i> by <?php echo sanitize($suggestion['author_name']); ?>
                            </p>

                            <!-- Description Preview -->
                            <p class="card-text text-muted">
                                <?php
                                $desc = sanitize($suggestion['description']);
                                echo strlen($desc) > 120 ? substr($desc, 0, 120) . '...' : $desc;
                                ?>
                            </p>

                            <!-- Vote Count and Button -->
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-hand-thumbs-up text-success"></i>
                                    <strong id="vote-count-<?php echo $suggestion['id']; ?>">
                                        <?php echo $suggestion['vote_count']; ?>
                                    </strong> votes
                                </div>

                                <div>
                                    <?php if ($suggestion['user_voted']): ?>
                                        <button class="btn btn-sm btn-success" disabled>
                                            <i class="bi bi-check-circle"></i> Voted
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-primary vote-btn"
                                                data-suggestion-id="<?php echo $suggestion['id']; ?>">
                                            <i class="bi bi-hand-thumbs-up"></i> Vote
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> <?php echo formatDate($suggestion['created_at']); ?>
                                </small>
                                <button class="btn btn-sm btn-outline-secondary detail-btn"
                                        data-id="<?php echo $suggestion['id']; ?>"
                                        data-title="<?php echo htmlspecialchars($suggestion['title'], ENT_QUOTES); ?>"
                                        data-author="<?php echo htmlspecialchars($suggestion['author_name'], ENT_QUOTES); ?>"
                                        data-category="<?php echo htmlspecialchars($suggestion['category_name'], ENT_QUOTES); ?>"
                                        data-status="<?php echo $suggestion['status']; ?>"
                                        data-description="<?php echo htmlspecialchars($suggestion['description'], ENT_QUOTES); ?>"
                                        data-votes="<?php echo $suggestion['vote_count']; ?>"
                                        data-created="<?php echo formatDateTime($suggestion['created_at']); ?>"
                                        data-image="<?php echo $suggestion['image_path'] ? UPLOAD_URL . $suggestion['image_path'] : ''; ?>">
                                    <i class="bi bi-eye"></i> Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Single Detail Modal (outside the loop) -->
        <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="modalImage" style="display: none;">
                            <img src="" class="img-fluid rounded mb-3" alt="Suggestion Image">
                        </div>

                        <div class="mb-3">
                            <strong>Author:</strong> <span id="modalAuthor"></span>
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
                            <strong>Total Votes:</strong>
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
        <!-- No Results -->
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-search" style="font-size: 4rem; color: #ddd;"></i>
                <h4 class="mt-3">No Suggestions Found</h4>
                <p class="text-muted">Try adjusting your search or filter criteria</p>
                <a href="suggestions.php" class="btn btn-outline-primary">Clear Filters</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Vote and Detail Modal Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle vote button clicks
    document.querySelectorAll('.vote-btn').forEach(button => {
        button.addEventListener('click', function() {
            const suggestionId = this.getAttribute('data-suggestion-id');
            const voteCountElement = document.getElementById('vote-count-' + suggestionId);

            // Send AJAX request to vote
            fetch('/citizen/vote.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'suggestion_id=' + suggestionId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update vote count
                    voteCountElement.textContent = data.vote_count;

                    // Change button to "Voted"
                    this.className = 'btn btn-sm btn-success';
                    this.disabled = true;
                    this.innerHTML = '<i class="bi bi-check-circle"></i> Voted';
                } else {
                    alert(data.message || 'Failed to vote');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while voting');
            });
        });
    });

    // Handle detail modal
    const detailModal = document.getElementById('detailModal');
    const statusBadges = {
        'pending': '<span class="badge bg-warning text-dark">Pending</span>',
        'reviewed': '<span class="badge bg-info">Reviewed</span>',
        'forwarded': '<span class="badge bg-success">Forwarded</span>',
        'rejected': '<span class="badge bg-danger">Rejected</span>'
    };

    document.querySelectorAll('.detail-btn').forEach(button => {
        button.addEventListener('click', function() {
            const title = this.getAttribute('data-title');
            const author = this.getAttribute('data-author');
            const category = this.getAttribute('data-category');
            const status = this.getAttribute('data-status');
            const description = this.getAttribute('data-description');
            const votes = this.getAttribute('data-votes');
            const created = this.getAttribute('data-created');
            const image = this.getAttribute('data-image');

            // Populate modal
            document.getElementById('detailModalLabel').textContent = title;
            document.getElementById('modalAuthor').textContent = author;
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
            const modal = new bootstrap.Modal(detailModal);
            modal.show();
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>
