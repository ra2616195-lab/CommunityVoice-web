<?php
/**
 * Admin Suggestions Management
 * CRUD operations for suggestions
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as admin
requireRole(['admin']);

// Handle Delete Suggestion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM suggestions WHERE id = ?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        setFlash('success', 'Suggestion deleted successfully');
    } else {
        setFlash('error', 'Failed to delete suggestion');
    }

    $stmt->close();
    redirect('/admin/suggestions.php');
}

// Handle Status Update
if (isset($_POST['update_status'])) {
    $suggestion_id = intval($_POST['suggestion_id']);
    $new_status = sanitize($_POST['status']);

    $valid_statuses = ['pending', 'reviewed', 'forwarded', 'rejected'];
    if (in_array($new_status, $valid_statuses)) {
        $stmt = $conn->prepare("UPDATE suggestions SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $suggestion_id);

        if ($stmt->execute()) {
            setFlash('success', 'Status updated successfully');
        } else {
            setFlash('error', 'Failed to update status');
        }

        $stmt->close();
    }

    redirect('/admin/suggestions.php');
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Build query
$query = "
    SELECT s.*, u.name as author_name, c.name as category_name,
           COUNT(DISTINCT v.id) as vote_count
    FROM suggestions s
    INNER JOIN users u ON s.user_id = u.id
    INNER JOIN categories c ON s.category_id = c.id
    LEFT JOIN votes v ON s.id = v.suggestion_id
    WHERE 1=1
";

$params = [];
$types = "";

if (!empty($status_filter)) {
    $query .= " AND s.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

if ($category_filter > 0) {
    $query .= " AND s.category_id = ?";
    $params[] = $category_filter;
    $types .= "i";
}

$query .= " GROUP BY s.id ORDER BY s.created_at DESC";

// Execute query
if (!empty($params)) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $suggestions = $stmt->get_result();
} else {
    $suggestions = $conn->query($query);
}

// Get categories for filter
$categories_query = "SELECT * FROM categories ORDER BY name ASC";
$categories = $conn->query($categories_query);

$page_title = 'Manage Suggestions';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <h2>Manage Suggestions</h2>
        <p class="text-muted">View, filter, and manage all community suggestions</p>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="reviewed" <?php echo $status_filter == 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                        <option value="forwarded" <?php echo $status_filter == 'forwarded' ? 'selected' : ''; ?>>Forwarded</option>
                        <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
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

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="suggestions.php" class="btn btn-outline-secondary">
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Suggestions Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if ($suggestions->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Votes</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($suggestion = $suggestions->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $suggestion['id']; ?></td>
                                <td>
                                    <?php
                                    $title = sanitize($suggestion['title']);
                                    echo strlen($title) > 50 ? substr($title, 0, 50) . '...' : $title;
                                    ?>
                                </td>
                                <td><?php echo sanitize($suggestion['author_name']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo sanitize($suggestion['category_name']); ?></span></td>
                                <td><?php echo getStatusBadge($suggestion['status']); ?></td>
                                <td><i class="bi bi-hand-thumbs-up text-success"></i> <?php echo $suggestion['vote_count']; ?></td>
                                <td><?php echo formatDate($suggestion['created_at']); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary view-btn"
                                                data-id="<?php echo $suggestion['id']; ?>"
                                                data-title="<?php echo htmlspecialchars($suggestion['title']); ?>"
                                                data-author="<?php echo htmlspecialchars($suggestion['author_name']); ?>"
                                                data-category="<?php echo htmlspecialchars($suggestion['category_name']); ?>"
                                                data-status="<?php echo htmlspecialchars($suggestion['status']); ?>"
                                                data-votes="<?php echo htmlspecialchars($suggestion['vote_count']); ?>"
                                                data-date="<?php echo htmlspecialchars(formatDateTime($suggestion['created_at'])); ?>"
                                                data-description="<?php echo htmlspecialchars($suggestion['description']); ?>"
                                                data-image="<?php echo $suggestion['image_path'] ? UPLOAD_URL . $suggestion['image_path'] : ''; ?>">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        <button class="btn btn-sm btn-outline-info status-btn"
                                                data-id="<?php echo $suggestion['id']; ?>"
                                                data-title="<?php echo htmlspecialchars($suggestion['title']); ?>"
                                                data-status="<?php echo htmlspecialchars($suggestion['status']); ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <a href="suggestions.php?delete=<?php echo $suggestion['id']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Are you sure you want to delete this suggestion?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 4rem; color: #ddd;"></i>
                    <p class="text-muted mt-3">No suggestions found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ✅ Single Global View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img id="viewModalImage" src="" class="img-fluid rounded mb-3 d-none" alt="Suggestion Image">
                <p><strong>Author:</strong> <span id="viewAuthor"></span></p>
                <p><strong>Category:</strong> <span id="viewCategory" class="badge bg-secondary"></span></p>
                <p><strong>Status:</strong> <span id="viewStatus"></span></p>
                <p><strong>Votes:</strong> <span id="viewVotes"></span></p>
                <p><strong>Submitted:</strong> <span id="viewDate"></span></p>
                <hr>
                <p><strong>Description:</strong></p>
                <p id="viewDescription"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Single Global Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">Update Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="statusSuggestionId" name="suggestion_id" value="">
                    <p><strong>Suggestion:</strong> <span id="statusTitle"></span></p>
                    <div class="mb-3">
                        <label for="statusSelect" class="form-label">New Status</label>
                        <select class="form-select" id="statusSelect" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="reviewed">Reviewed</option>
                            <option value="forwarded">Forwarded</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ✅ JS Logic for Modals -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // View Modal
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('viewModalLabel').innerText = btn.dataset.title;
                document.getElementById('viewAuthor').innerText = btn.dataset.author;
                document.getElementById('viewCategory').innerText = btn.dataset.category;
                document.getElementById('viewStatus').innerText = btn.dataset.status;
                document.getElementById('viewVotes').innerText = btn.dataset.votes;
                document.getElementById('viewDate').innerText = btn.dataset.date;
                document.getElementById('viewDescription').innerText = btn.dataset.description;

                const img = document.getElementById('viewModalImage');
                if (btn.dataset.image) {
                    img.src = btn.dataset.image;
                    img.classList.remove('d-none');
                } else {
                    img.classList.add('d-none');
                }

                new bootstrap.Modal(document.getElementById('viewModal')).show();
            });
        });

        // Status Modal
        document.querySelectorAll('.status-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('statusSuggestionId').value = btn.dataset.id;
                document.getElementById('statusTitle').innerText = btn.dataset.title;
                document.getElementById('statusSelect').value = btn.dataset.status;

                new bootstrap.Modal(document.getElementById('statusModal')).show();
            });
        });
    });
</script>

<?php include '../includes/footer.php'; ?>
