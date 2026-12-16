<?php
/**
 * Admin Users Management
 * CRUD operations for users
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as admin
requireRole(['admin']);

// Handle Delete User
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    // Prevent admin from deleting themselves
    if ($delete_id == $_SESSION['user_id']) {
        setFlash('error', 'You cannot delete your own account');
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            setFlash('success', 'User deleted successfully');
        } else {
            setFlash('error', 'Failed to delete user');
        }
        $stmt->close();
    }
    redirect('/admin/users.php');
}

// Handle Add/Edit User
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $role = sanitize($_POST['role']);
    $password = $_POST['password'];

    // Validate input
    if (empty($name) || empty($email) || empty($role)) {
        setFlash('error', 'Please fill in all required fields');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Please enter a valid email address');
    } else {
        if ($user_id > 0) {
            // Update existing user
            if (!empty($password)) {
                // Update with new password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ?, password = ? WHERE id = ?");
                $stmt->bind_param("ssssi", $name, $email, $role, $hashed_password, $user_id);
            } else {
                // Update without changing password
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
                $stmt->bind_param("sssi", $name, $email, $role, $user_id);
            }

            if ($stmt->execute()) {
                setFlash('success', 'User updated successfully');
            } else {
                setFlash('error', 'Failed to update user');
            }
        } else {
            // Add new user
            if (empty($password)) {
                setFlash('error', 'Password is required for new users');
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

                if ($stmt->execute()) {
                    setFlash('success', 'User added successfully');
                } else {
                    if ($conn->errno === 1062) {
                        setFlash('error', 'Email already exists');
                    } else {
                        setFlash('error', 'Failed to add user');
                    }
                }
            }
        }
        $stmt->close();
    }

    redirect('/admin/users.php');
}

// Get all users
$users_query = "SELECT * FROM users ORDER BY created_at DESC";
$users = $conn->query($users_query);

// Get user for editing if edit ID is provided
$editing_user = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editing_user = $result->fetch_assoc();
    $stmt->close();
}

$page_title = 'Manage Users';
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Manage Users</h2>
            <p class="text-muted">Add, edit, or remove users from the system</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
            <i class="bi bi-plus-circle"></i> Add New User
        </button>
    </div>

    <!-- Users Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo sanitize($user['name']); ?></td>
                                <td><?php echo sanitize($user['email']); ?></td>
                                <td>
                                    <?php
                                    $role_badges = [
                                        'admin' => '<span class="badge bg-danger">Admin</span>',
                                        'employee' => '<span class="badge bg-info">Employee</span>',
                                        'citizen' => '<span class="badge bg-secondary">Citizen</span>'
                                    ];
                                    echo $role_badges[$user['role']];
                                    ?>
                                </td>
                                <td><?php echo formatDate($user['created_at']); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="users.php?edit=<?php echo $user['id']; ?>"
                                           class="btn btn-sm btn-outline-primary"
                                           data-bs-toggle="modal"
                                           data-bs-target="#userModal">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <a href="users.php?delete=<?php echo $user['id']; ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this user?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <?php echo $editing_user ? 'Edit User' : 'Add New User'; ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <?php if ($editing_user): ?>
                        <input type="hidden" name="user_id" value="<?php echo $editing_user['id']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?php echo $editing_user ? sanitize($editing_user['name']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?php echo $editing_user ? sanitize($editing_user['email']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="citizen" <?php echo ($editing_user && $editing_user['role'] == 'citizen') ? 'selected' : ''; ?>>
                                Citizen
                            </option>
                            <option value="employee" <?php echo ($editing_user && $editing_user['role'] == 'employee') ? 'selected' : ''; ?>>
                                Employee
                            </option>
                            <option value="admin" <?php echo ($editing_user && $editing_user['role'] == 'admin') ? 'selected' : ''; ?>>
                                Admin
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password
                            <?php if ($editing_user): ?>
                                <small class="text-muted">(Leave blank to keep current password)</small>
                            <?php endif; ?>
                        </label>
                        <input type="password" class="form-control" id="password" name="password"
                               <?php echo !$editing_user ? 'required' : ''; ?>>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <?php echo $editing_user ? 'Update User' : 'Add User'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($editing_user): ?>
<script>
// Auto-open modal if editing
window.addEventListener('DOMContentLoaded', function() {
    var userModal = new bootstrap.Modal(document.getElementById('userModal'));
    userModal.show();
});
</script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
