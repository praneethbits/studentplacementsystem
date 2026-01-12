<?php
include '../includes/db.php';
include '../includes/auth.php';

// Redirect if not logged in or not an admin
if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../index.html");
    exit();
}

if (isset($_GET['log_id'])) {
    $log_id = intval($_GET['log_id']);
    
    $query = "SELECT * FROM email_logs WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $log_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $log = $result->fetch_assoc();
        
        echo '<div class="row mb-3">';
        echo '<div class="col-md-4"><strong>Recipient:</strong></div>';
        echo '<div class="col-md-8">' . htmlspecialchars($log['recipient']) . '</div>';
        echo '</div>';
        
        echo '<div class="row mb-3">';
        echo '<div class="col-md-4"><strong>Subject:</strong></div>';
        echo '<div class="col-md-8">' . htmlspecialchars($log['subject']) . '</div>';
        echo '</div>';
        
        echo '<div class="row mb-3">';
        echo '<div class="col-md-4"><strong>Status:</strong></div>';
        echo '<div class="col-md-8">' . htmlspecialchars($log['status']) . '</div>';
        echo '</div>';
        
        echo '<div class="row mb-3">';
        echo '<div class="col-md-4"><strong>Sent At:</strong></div>';
        echo '<div class="col-md-8">' . date('M j, Y g:i A', strtotime($log['sent_at'])) . '</div>';
        echo '</div>';
        
        echo '<div class="row mb-3">';
        echo '<div class="col-12"><strong>Email Content:</strong></div>';
        echo '<div class="col-12"><div class="border p-3 bg-light">' . nl2br(htmlspecialchars($log['body'])) . '</div></div>';
        echo '</div>';
    } else {
        echo '<p class="text-center">Log not found</p>';
    }
} else {
    echo '<p class="text-center">Log ID not specified</p>';
}
?>