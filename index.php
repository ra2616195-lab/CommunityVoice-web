<?php
/**
 * Public Homepage
 * Landing page for CommunityVoice application
 */

require_once 'config/db.php';
require_once 'config/constants.php';

// Redirect logged-in users to their dashboard
if (isLoggedIn()) {
    $role = $_SESSION['user_role'];
    if ($role === 'admin') {
        redirect('/admin/dashboard.php');
    } elseif ($role === 'employee') {
        redirect('/employee/dashboard.php');
    } elseif ($role === 'citizen') {
        redirect('/citizen/dashboard.php');
    }
}

// Get statistics for homepage
$total_suggestions_query = "SELECT COUNT(*) as count FROM suggestions";
$total_suggestions = $conn->query($total_suggestions_query)->fetch_assoc()['count'];

$total_votes_query = "SELECT COUNT(*) as count FROM votes";
$total_votes = $conn->query($total_votes_query)->fetch_assoc()['count'];

$total_citizens_query = "SELECT COUNT(*) as count FROM users WHERE role = 'citizen'";
$total_citizens = $conn->query($total_citizens_query)->fetch_assoc()['count'];

$page_title = 'Home';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Make Your Voice Heard</h1>
                <p class="lead mb-4">
                    CommunityVoice is a platform where citizens can share suggestions,
                    vote on ideas, and help shape a better community together.
                </p>
                <div class="d-flex gap-3">
                    <?php if (isLoggedIn()): ?>
                        <a href="/citizen/add-suggestion.php" class="btn btn-light btn-lg">
                            <i class="bi bi-plus-circle"></i> Add Suggestion
                        </a>
                        <a href="/citizen/suggestions.php" class="btn btn-outline-light btn-lg">
                            Browse Ideas
                        </a>
                    <?php else: ?>
                        <a href="/auth/register.php" class="btn btn-light btn-lg">
                            Get Started
                        </a>
                        <a href="/auth/login.php" class="btn btn-outline-light btn-lg">
                            Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <img src="/assets/images/logo.png" alt="CommunityVoice Logo" class="img-fluid" style="max-width: 350px;">
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-5">
                        <i class="bi bi-lightbulb text-primary" style="font-size: 3rem;"></i>
                        <h3 class="mt-3 mb-2 fw-bold"><?php echo $total_suggestions; ?></h3>
                        <p class="text-muted mb-0">Suggestions Submitted</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-5">
                        <i class="bi bi-hand-thumbs-up text-success" style="font-size: 3rem;"></i>
                        <h3 class="mt-3 mb-2 fw-bold"><?php echo $total_votes; ?></h3>
                        <p class="text-muted mb-0">Total Votes Cast</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-5">
                        <i class="bi bi-people text-info" style="font-size: 3rem;"></i>
                        <h3 class="mt-3 mb-2 fw-bold"><?php echo $total_citizens; ?></h3>
                        <p class="text-muted mb-0">Active Citizens</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<?php if (!isLoggedIn()): ?>
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Ready to Make a Difference?</h2>
        <p class="lead text-muted mb-4">
            Join thousands of citizens working together to build a better community.
        </p>
        <a href="/auth/register.php" class="btn btn-primary btn-lg">
            Register Now - It's Free
        </a>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
