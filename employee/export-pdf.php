<?php
/**
 * Export Suggestion to PDF
 * Generates a PDF-friendly HTML page that can be printed/saved as PDF
 */

require_once '../config/db.php';
require_once '../config/constants.php';

// Check if user is logged in as employee
requireRole(['employee']);

// Get suggestion ID
$suggestion_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($suggestion_id <= 0) {
    redirect('/employee/review.php');
}

// Get suggestion details
$query = "
    SELECT s.*, u.name as author_name, u.email as author_email,
           c.name as category_name, COUNT(DISTINCT v.id) as vote_count
    FROM suggestions s
    INNER JOIN users u ON s.user_id = u.id
    INNER JOIN categories c ON s.category_id = c.id
    LEFT JOIN votes v ON s.id = v.suggestion_id
    WHERE s.id = ?
    GROUP BY s.id
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $suggestion_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    redirect('/employee/review.php');
}

$suggestion = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suggestion Report - <?php echo sanitize($suggestion['title']); ?></title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo {
            max-width: 150px;
            margin-bottom: 10px;
        }

        h1 {
            color: #0d6efd;
            margin: 10px 0;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e9ecef;
        }

        .info-row {
            display: flex;
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            width: 150px;
        }

        .info-value {
            flex: 1;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-pending {
            background-color: #ffc107;
            color: #000;
        }

        .badge-reviewed {
            background-color: #0dcaf0;
            color: #000;
        }

        .badge-forwarded {
            background-color: #198754;
            color: #fff;
        }

        .badge-rejected {
            background-color: #dc3545;
            color: #fff;
        }

        .description-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #0d6efd;
            margin-top: 10px;
        }

        .suggestion-image {
            max-width: 100%;
            height: auto;
            margin-top: 10px;
            border: 1px solid #ddd;
            padding: 5px;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
            text-align: center;
            color: #6c757d;
            font-size: 12px;
        }

        .print-btn {
            background-color: #0d6efd;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 20px auto;
            display: block;
        }

        .print-btn:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>
    <!-- Print Button -->
    <button onclick="window.print()" class="print-btn no-print">
        Print / Save as PDF
    </button>

    <!-- Header -->
    <div class="header">
        <img src="/assets/images/logo.png" alt="CommunityVoice Logo" class="logo">
        <h1>CommunityVoice</h1>
        <p>Community Suggestion Report</p>
    </div>

    <!-- Suggestion Title -->
    <div class="section">
        <h2 style="color: #0d6efd; margin: 0;">
            <?php echo sanitize($suggestion['title']); ?>
        </h2>
    </div>

    <!-- Basic Information -->
    <div class="section">
        <div class="section-title">Suggestion Information</div>

        <div class="info-row">
            <div class="info-label">Suggestion ID:</div>
            <div class="info-value">#<?php echo $suggestion['id']; ?></div>
        </div>

        <div class="info-row">
            <div class="info-label">Author:</div>
            <div class="info-value"><?php echo sanitize($suggestion['author_name']); ?></div>
        </div>

        <div class="info-row">
            <div class="info-label">Author Email:</div>
            <div class="info-value"><?php echo sanitize($suggestion['author_email']); ?></div>
        </div>

        <div class="info-row">
            <div class="info-label">Category:</div>
            <div class="info-value"><?php echo sanitize($suggestion['category_name']); ?></div>
        </div>

        <div class="info-row">
            <div class="info-label">Status:</div>
            <div class="info-value">
                <span class="badge badge-<?php echo $suggestion['status']; ?>">
                    <?php echo ucfirst($suggestion['status']); ?>
                </span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Total Votes:</div>
            <div class="info-value"><?php echo $suggestion['vote_count']; ?></div>
        </div>

        <div class="info-row">
            <div class="info-label">Submitted Date:</div>
            <div class="info-value"><?php echo formatDateTime($suggestion['created_at']); ?></div>
        </div>
    </div>

    <!-- Description -->
    <div class="section">
        <div class="section-title">Description</div>
        <div class="description-box">
            <?php echo nl2br(sanitize($suggestion['description'])); ?>
        </div>
    </div>

    <!-- Image -->
    <?php if ($suggestion['image_path']): ?>
    <div class="section">
        <div class="section-title">Supporting Image</div>
        <img src="<?php echo UPLOAD_URL . $suggestion['image_path']; ?>"
             alt="Suggestion Image" class="suggestion-image">
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="footer">
        <p>
            <strong>CommunityVoice</strong> - Community Feedback Platform<br>
            Generated on <?php echo date('F d, Y \a\t h:i A'); ?><br>
            This is an official report generated by an authorized employee.
        </p>
    </div>

    <script>
        // Auto-focus print dialog can be enabled if needed
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
