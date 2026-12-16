<?php
/**
 * Admin Categories Management
 * CRUD operations for categories
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as admin
requireRole(['admin']);

// Handle Delete Category
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    // Check if category has suggestions
    $check_query = "SELECT COUNT(*) as count FROM suggestions WHERE category_id = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['count'];

    if ($count > 0) {
        setFlash('error', 'Cannot delete category with existing suggestions');
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $delete_id);

        if ($stmt->execute()) {
            setFlash('success', 'Category deleted successfully');
        } else {
            setFlash('error', 'Failed to delete category');
        }
    }

    $stmt->close();
    redirect('/admin/categories.php');
}

// Handle Add/Edit Category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
    $name = sanitize($_POST['name']);

    // Validate input
    if (empty($name)) {
        setFlash('error', 'Category name is required');
    } else {
        if ($category_id > 0) {
            // Update existing category
            $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $stmt->bind_param("si", $name, $category_id);

            if ($stmt->execute()) {
                setFlash('success', 'Category updated successfully');
            } else {
                if ($conn->errno === 1062) {
                    setFlash('error', 'Category name already exists');
                } else {
                    setFlash('error', 'Failed to update category');
                }
            }
        } else {
            // Add new category
            $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->bind_param("s", $name);

            if ($stmt->execute()) {
                setFlash('success', 'Category added successfully');
            } else {
                if ($conn->errno === 1062) {
                    setFlash('error', 'Category name already exists');
                } else {
                    setFlash('error', 'Failed to add category');
                }
            }
        }

        $stmt->close();
    }

    redirect('/admin/categories.php');
}

// Get all categories with suggestion count
$categories_query = "
    SELECT c.*, COUNT(s.id) as suggestion_count
    FROM categories c
    LEFT JOIN suggestions s ON c.id = s.category_id
    GROUP BY c.id
    ORDER BY c.name ASC
";
$categories = $conn->query($categories_query);

// Get category for editing if edit ID is provided
$editing_category = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editing_category = $result->fetch_assoc();
    $stmt->close();
}

$page_title = 'Manage Categories';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Manage Categories</h2>
            <p class="text-muted">Organize suggestions into categories</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
            <i class="bi bi-plus-circle"></i> Add New Category
        </button>
    </div>

    <!-- Categories Grid -->
    <div class="row">
        <?php if ($categories->num_rows > 0): ?>
            <?php while ($category = $categories->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-tag text-primary"></i>
                                    <?php echo sanitize($category['name']); ?>
                                </h5>
                                <div class="btn-group" role="group">
                                    <a href="categories.php?edit=<?php echo $category['id']; ?>"
                                       class="btn btn-sm btn-outline-primary"
                                       data-bs-toggle="modal"
                                       data-bs-target="#categoryModal">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="categories.php?delete=<?php echo $category['id']; ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to delete this category?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="d-flex align-items-center text-muted">
                                <i class="bi bi-lightbulb me-2"></i>
                                <span><?php echo $category['suggestion_count']; ?> suggestion(s)</span>
                            </div>

                            <div class="text-muted small mt-2">
                                <i class="bi bi-calendar"></i>
                                Created <?php echo formatDate($category['created_at']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-tags" style="font-size: 4rem; color: #ddd;"></i>
                        <h4 class="mt-3">No Categories Yet</h4>
                        <p class="text-muted">Add your first category to organize suggestions</p>
                        <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#categoryModal">
                            <i class="bi bi-plus-circle"></i> Add Category
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <?php echo $editing_category ? 'Edit Category' : 'Add New Category'; ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <?php if ($editing_category): ?>
                        <input type="hidden" name="category_id" value="<?php echo $editing_category['id']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?php echo $editing_category ? sanitize($editing_category['name']) : ''; ?>"
                               placeholder="e.g., Environmental, Healthcare, Education" required>
                    </div>

                    <div class="alert alert-info mb-0">
                        <small>
                            <i class="bi bi-info-circle"></i>
                            Categories help organize suggestions and make them easier to browse
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <?php echo $editing_category ? 'Update Category' : 'Add Category'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($editing_category): ?>
<script>
// Auto-open modal if editing
window.addEventListener('DOMContentLoaded', function() {
    var categoryModal = new bootstrap.Modal(document.getElementById('categoryModal'));
    categoryModal.show();
});
</script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
