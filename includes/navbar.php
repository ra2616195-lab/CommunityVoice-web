<?php
/**
 * Navigation Bar Component
 * Shows different menu items based on user role
 */
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container-fluid">
        <!-- Logo and Brand -->
        <a class="navbar-brand d-flex align-items-center" href="/index.php">
            <img src="/assets/images/logo.png" alt="Logo" height="40" class="me-2">
            <span class="fw-bold text-primary">CommunityVoice</span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>

                    <!-- Admin Menu -->
                    <?php if (hasRole('admin')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/dashboard.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/users.php">
                                <i class="bi bi-people"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/suggestions.php">
                                <i class="bi bi-lightbulb"></i> Suggestions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/categories.php">
                                <i class="bi bi-tags"></i> Categories
                            </a>
                        </li>

                    <!-- Employee Menu -->
                    <?php elseif (hasRole('employee')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/employee/dashboard.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/employee/review.php">
                                <i class="bi bi-clipboard-check"></i> Review Suggestions
                            </a>
                        </li>

                    <!-- Citizen Menu -->
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/citizen/dashboard.php">
                                <i class="bi bi-house-door"></i> Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/citizen/suggestions.php">
                                <i class="bi bi-lightbulb"></i> All Suggestions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/citizen/my-suggestions.php">
                                <i class="bi bi-file-earmark-text"></i> My Suggestions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/citizen/add-suggestion.php">
                                <i class="bi bi-plus-circle"></i> Add Suggestion
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- User Dropdown (for all logged in users) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/auth/logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a></li>
                        </ul>
                    </li>

                <?php else: ?>
                    <!-- Guest Menu -->
                    <li class="nav-item">
                        <a class="nav-link" href="/index.php">
                            <i class="bi bi-house-door"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/auth/login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white ms-2" href="/auth/register.php">
                            Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Flash Message Display -->
<?php
$flash = getFlash();
if ($flash):
    $alertClass = '';
    switch ($flash['type']) {
        case 'success':
            $alertClass = 'alert-success';
            break;
        case 'error':
            $alertClass = 'alert-danger';
            break;
        case 'warning':
            $alertClass = 'alert-warning';
            break;
        case 'info':
            $alertClass = 'alert-info';
            break;
        default:
            $alertClass = 'alert-info';
    }
?>
<div class="container">
    <div class="alert <?php echo $alertClass; ?> alert-dismissible fade show" role="alert">
        <?php echo $flash['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
