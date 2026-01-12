<?php
include 'email-config.php';

function sendPlacementEmail($type, $to, $replacements) {
    global $emailSystem;
    
    $templates = [
        'student_approval_pending' => [
            'subject' => 'Registration Under Review - Placement System',
            'template' => 'student_approval_pending.html'
        ],
        'student_approved' => [
            'subject' => 'Account Approved - Placement System',
            'template' => 'student_approved.html'
        ],
        'company_approval_pending' => [
            'subject' => 'Registration Under Review - Placement System',
            'template' => 'company_approval_pending.html'
        ],
        'company_approved' => [
            'subject' => 'Account Approved - Placement System',
            'template' => 'company_approved.html'
        ],
        'job_applied' => [
            'subject' => 'Application Submitted - Placement System',
            'template' => 'job_applied.html'
        ],
        'status_update' => [
            'subject' => 'Application Status Update - Placement System',
            'template' => 'alternative_notification.html',
            'message' => 'Your application status has been updated to {status} for the position of {job_title} at {company_name}.'
        ]
    ];
    
    if (!isset($templates[$type])) {
        error_log("Unknown email type: $type");
        return false;
    }
    
    $email_info = $templates[$type];
    $subject = $email_info['subject'];
    $template = $email_info['template'];
    
    // Add custom message if provided
    if (isset($email_info['message'])) {
        $replacements['message'] = $email_info['message'];
    }
    
    return $emailSystem->sendEmail($to, $subject, $template, $replacements);
}

// Helper function to check email status in dashboard
function getEmailStatus() {
    include 'db.php';
    
    $query = "SELECT status, COUNT(*) as count FROM email_logs GROUP BY status";
    $result = $conn->query($query);
    
    $status = [
        'sent' => 0,
        'failed' => 0,
        'error' => 0
    ];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if (stripos($row['status'], 'sent') !== false) {
                $status['sent'] += $row['count'];
            } elseif (stripos($row['status'], 'fail') !== false) {
                $status['failed'] += $row['count'];
            } else {
                $status['error'] += $row['count'];
            }
        }
    }
    
    return $status;
}
?>