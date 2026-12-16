<?php
/**
 * Vote API Endpoint
 * Handles AJAX voting requests
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Set JSON header
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to vote']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get suggestion ID
$suggestion_id = isset($_POST['suggestion_id']) ? intval($_POST['suggestion_id']) : 0;
$user_id = $_SESSION['user_id'];

if ($suggestion_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid suggestion ID']);
    exit();
}

// Check if user already voted
$check_query = "SELECT id FROM votes WHERE user_id = ? AND suggestion_id = ?";
$stmt = $conn->prepare($check_query);
$stmt->bind_param("ii", $user_id, $suggestion_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'You have already voted for this suggestion']);
    exit();
}

// Insert vote
$insert_query = "INSERT INTO votes (user_id, suggestion_id) VALUES (?, ?)";
$stmt = $conn->prepare($insert_query);
$stmt->bind_param("ii", $user_id, $suggestion_id);

if ($stmt->execute()) {
    // Get updated vote count
    $count_query = "SELECT COUNT(*) as count FROM votes WHERE suggestion_id = ?";
    $stmt = $conn->prepare($count_query);
    $stmt->bind_param("i", $suggestion_id);
    $stmt->execute();
    $vote_count = $stmt->get_result()->fetch_assoc()['count'];

    echo json_encode([
        'success' => true,
        'message' => 'Vote recorded successfully',
        'vote_count' => $vote_count
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to record vote']);
}

$stmt->close();
$conn->close();
?>
