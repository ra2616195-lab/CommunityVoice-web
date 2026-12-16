<?php
/**
 * Admin Dashboard
 * Shows statistics and charts for the entire system
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as admin
requireRole(['admin']);

// Get overall statistics
$total_users_query = "SELECT COUNT(*) as count FROM users";
$total_users = $conn->query($total_users_query)->fetch_assoc()['count'];

$total_suggestions_query = "SELECT COUNT(*) as count FROM suggestions";
$total_suggestions = $conn->query($total_suggestions_query)->fetch_assoc()['count'];

$total_votes_query = "SELECT COUNT(*) as count FROM votes";
$total_votes = $conn->query($total_votes_query)->fetch_assoc()['count'];

$total_categories_query = "SELECT COUNT(*) as count FROM categories";
$total_categories = $conn->query($total_categories_query)->fetch_assoc()['count'];

// Get suggestions by status
$pending_count_query = "SELECT COUNT(*) as count FROM suggestions WHERE status = 'pending'";
$pending_count = $conn->query($pending_count_query)->fetch_assoc()['count'];

// Get suggestions by category for chart
$suggestions_by_category_query = "
    SELECT c.name, COUNT(s.id) as count
    FROM categories c
    LEFT JOIN suggestions s ON c.id = s.category_id
    GROUP BY c.id, c.name
    ORDER BY count DESC
";
$suggestions_by_category = $conn->query($suggestions_by_category_query);

// Get top voted suggestions
$top_voted_query = "
    SELECT s.title, COUNT(v.id) as vote_count
    FROM suggestions s
    LEFT JOIN votes v ON s.id = v.suggestion_id
    GROUP BY s.id
    ORDER BY vote_count DESC
    LIMIT 5
";
$top_voted = $conn->query($top_voted_query);

$page_title = 'Admin Dashboard';
$include_charts = true;
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <!-- Welcome Section -->
    <div class="mb-4">
        <h2>Admin Dashboard</h2>
        <p class="text-muted">System overview and analytics</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Users</h6>
                            <h3 class="mb-0"><?php echo $total_users; ?></h3>
                        </div>
                        <div>
                            <i class="bi bi-people" style="font-size: 2.5rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="users.php" class="text-white text-decoration-none small">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Suggestions</h6>
                            <h3 class="mb-0"><?php echo $total_suggestions; ?></h3>
                        </div>
                        <div>
                            <i class="bi bi-lightbulb" style="font-size: 2.5rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="suggestions.php" class="text-white text-decoration-none small">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Total Votes</h6>
                            <h3 class="mb-0"><?php echo $total_votes; ?></h3>
                        </div>
                        <div>
                            <i class="bi bi-hand-thumbs-up" style="font-size: 2.5rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <small>Community engagement metric</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Pending Review</h6>
                            <h3 class="mb-0"><?php echo $pending_count; ?></h3>
                        </div>
                        <div>
                            <i class="bi bi-clock-history" style="font-size: 2.5rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <small>Awaiting employee review</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Suggestions by Category Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Suggestions by Category</h5>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Voted Suggestions -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Top Voted Suggestions</h5>
                </div>
                <div class="card-body">
                    <canvas id="topVotedChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Quick Actions</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="users.php" class="btn btn-primary">
                            <i class="bi bi-people"></i> Manage Users
                        </a>
                        <a href="suggestions.php" class="btn btn-success">
                            <i class="bi bi-lightbulb"></i> Manage Suggestions
                        </a>
                        <a href="categories.php" class="btn btn-info text-white">
                            <i class="bi bi-tags"></i> Manage Categories
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts -->
<script>
// Prepare data for charts
const categoryData = <?php
    $categories = [];
    $category_counts = [];
    $suggestions_by_category->data_seek(0);
    while ($row = $suggestions_by_category->fetch_assoc()) {
        $categories[] = $row['name'];
        $category_counts[] = $row['count'];
    }
    echo json_encode(['labels' => $categories, 'data' => $category_counts]);
?>;

const topVotedData = <?php
    $titles = [];
    $votes = [];
    while ($row = $top_voted->fetch_assoc()) {
        $titles[] = $row['title'];
        $votes[] = $row['vote_count'];
    }
    echo json_encode(['labels' => $titles, 'data' => $votes]);
?>;

// Category Chart (Bar Chart)
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'bar',
    data: {
        labels: categoryData.labels,
        datasets: [{
            label: 'Number of Suggestions',
            data: categoryData.data,
            backgroundColor: 'rgba(13, 110, 253, 0.6)',
            borderColor: 'rgba(13, 110, 253, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Top Voted Chart (Horizontal Bar Chart)
const topVotedCtx = document.getElementById('topVotedChart').getContext('2d');
new Chart(topVotedCtx, {
    type: 'bar',
    data: {
        labels: topVotedData.labels,
        datasets: [{
            label: 'Number of Votes',
            data: topVotedData.data,
            backgroundColor: 'rgba(255, 193, 7, 0.6)',
            borderColor: 'rgba(255, 193, 7, 1)',
            borderWidth: 1
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>
