<?php
include '../includes/db.php';
include '../includes/auth.php';
include '../includes/send-email.php';

// Redirect if not logged in or not an admin
if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../index.html");
    exit();
}

// Get email statistics
$email_status = getEmailStatus();

// Handle manual email sending
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_test_email'])) {
    $test_email = filter_var($_POST['test_email'], FILTER_VALIDATE_EMAIL);
    if ($test_email) {
        $replacements = [
            'name' => 'Test User',
            'subject' => 'Test Email from Placement System',
            'message' => 'This is a test email to verify that the email system is working correctly.',
            'college_name' => 'Test College'
        ];
        
        $success = sendPlacementEmail('status_update', $test_email, $replacements);
        if ($success) {
            $_SESSION['success'] = 'Test email sent successfully!';
        } else {
            $_SESSION['error'] = 'Failed to send test email. Check error logs.';
        }
    } else {
        $_SESSION['error'] = 'Invalid email address provided.';
    }
    
    header("Location: admin-email.php");
    exit();
}

// Get recent email logs
$logs_query = "SELECT * FROM email_logs ORDER BY sent_at DESC LIMIT 50";
$logs_result = $conn->query($logs_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Management - Placement Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body data-user-role="<?php echo $_SESSION['role'] ?? ''; ?>">
    <?php include '../includes/navbar.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="admin-dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin-students.php">
                                <i class="bi bi-people me-2"></i>
                                Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin-companies.php">
                                <i class="bi bi-buildings me-2"></i>
                                Companies
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin-jobs.php">
                                <i class="bi bi-briefcase me-2"></i>
                                Jobs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin-reports.php">
                                <i class="bi bi-bar-chart me-2"></i>
                                Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="admin-email.php">
                                <i class="bi bi-envelope me-2"></i>
                                Email System
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin-logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Email Management</h1>
                </div>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                
                <!-- Email Statistics -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card dashboard-card success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title text-muted">Sent Successfully</h6>
                                        <h3 class="mb-0"><?php echo $email_status['sent']; ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-check-circle fs-1 text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card dashboard-card warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title text-muted">Failed</h6>
                                        <h3 class="mb-0"><?php echo $email_status['failed']; ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-exclamation-circle fs-1 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card dashboard-card danger">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title text-muted">Errors</h6>
                                        <h3 class="mb-0"><?php echo $email_status['error']; ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-x-circle fs-1 text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Test Email Form -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Test Email System</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="test_email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="test_email" name="test_email" 
                                           placeholder="Enter email to test" required>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" name="send_test_email" class="btn btn-primary w-100">
                                        <i class="bi bi-send me-1"></i> Send Test Email
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Email Logs -->
                <div class="card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Email Logs</h5>
                        <span class="badge bg-primary"><?php echo $logs_result->num_rows; ?> Logs</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Recipient</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Sent At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($logs_result->num_rows > 0): ?>
                                        <?php while ($log = $logs_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $log['recipient']; ?></td>
                                            <td><?php echo $log['subject']; ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo (stripos($log['status'], 'sent') !== false) ? 'success' : 
                                                         ((stripos($log['status'], 'fail') !== false) ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php echo $log['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M j, Y g:i A', strtotime($log['sent_at'])); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info view-log" data-log-id="<?php echo $log['id']; ?>">
                                                    <i class="bi bi-eye"></i> View
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No email logs found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <!-- Log Detail Modal -->
    <div class="modal fade" id="logDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Email Log Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="logDetails">
                        <!-- Log details will be loaded here via AJAX -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    <script>
        // View log details
        document.querySelectorAll('.view-log').forEach(button => {
            button.addEventListener('click', function() {
                const logId = this.getAttribute('data-log-id');
                
                // Load log details via AJAX
                fetch('get-email-log.php?log_id=' + logId)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('logDetails').innerHTML = data;
                        const modal = new bootstrap.Modal(document.getElementById('logDetailModal'));
                        modal.show();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        document.getElementById('logDetails').innerHTML = '<p class="text-center">Error loading log details</p>';
                    });
            });
        });
    </script>
</body>
</html>