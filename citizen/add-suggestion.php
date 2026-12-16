<?php
/**
 * Add New Suggestion Page
 * Allows citizens to submit new suggestions with image upload
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as citizen
requireRole(['citizen']);

// Get all categories for dropdown
$categories_query = "SELECT * FROM categories ORDER BY name ASC";
$categories = $conn->query($categories_query);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $category_id = intval($_POST['category_id']);
    $user_id = $_SESSION['user_id'];

    // Validate input
    if (empty($title) || empty($description) || empty($category_id)) {
        setFlash('error', 'Please fill in all required fields');
    } else {
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload_result = uploadImage($_FILES['image']);
            if ($upload_result['success']) {
                $image_path = $upload_result['filename'];
            } else {
                setFlash('error', $upload_result['error']);
                header("Location: add-suggestion.php");
                exit();
            }
        }

        // Insert suggestion into database
        $stmt = $conn->prepare("INSERT INTO suggestions (user_id, title, description, category_id, image_path, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("issis", $user_id, $title, $description, $category_id, $image_path);

        if ($stmt->execute()) {
            setFlash('success', 'Suggestion submitted successfully! It will be reviewed soon.');
            redirect('/citizen/my-suggestions.php');
        } else {
            setFlash('error', 'Failed to submit suggestion. Please try again.');
        }

        $stmt->close();
    }
}

$page_title = 'Add Suggestion';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Page Header -->
            <div class="mb-4">
                <h2>Submit a New Suggestion</h2>
                <p class="text-muted">Share your ideas to improve our community</p>
            </div>

            <!-- Suggestion Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                Suggestion Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="title" name="title"
                                   placeholder="Enter a clear, descriptive title" required maxlength="255">
                            <small class="text-muted">Give your suggestion a clear, concise title</small>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">
                                Category <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                <?php while ($category = $categories->fetch_assoc()): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo sanitize($category['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <small class="text-muted">Choose the category that best fits your suggestion</small>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="6"
                                      placeholder="Describe your suggestion in detail..." required></textarea>
                            <small class="text-muted">Explain your idea clearly and provide details about why it's important</small>
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label">
                                Upload Image <span class="text-muted">(Optional)</span>
                            </label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="text-muted">Upload an image to support your suggestion (JPG, PNG, GIF - Max 2MB)</small>
                        </div>

                        <!-- Image Preview -->
                        <div class="mb-3" id="imagePreview" style="display: none;">
                            <label class="form-label">Image Preview:</label>
                            <div>
                                <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Submit Suggestion
                            </button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Guidelines -->
            <div class="card border-0 bg-light mt-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle"></i> Guidelines for Submissions</h6>
                    <ul class="mb-0 small">
                        <li>Be specific and clear about your suggestion</li>
                        <li>Explain how it benefits the community</li>
                        <li>Provide relevant details and context</li>
                        <li>Use respectful and constructive language</li>
                        <li>One idea per submission</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Preview Script -->
<script>
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').style.display = 'none';
    }
});
</script>

<?php include '../includes/footer.php'; ?>
