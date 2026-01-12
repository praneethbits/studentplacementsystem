<?php
// Email configuration for InfinityFree
// Since InfinityFree has restrictions on mail() function, we use alternative approaches

class EmailSystem {
    private $use_smtp = false;
    private $smtp_host = '';
    private $smtp_port = 587;
    private $smtp_username = '';
    private $smtp_password = '';
    private $from_email = 'noreply@yourdomain.com';
    private $from_name = 'Placement System';
    
    public function __construct() {
        // Check if we're on InfinityFree
        $this->use_smtp = (strpos($_SERVER['HTTP_HOST'], 'infinityfree.net') !== false);
        
        if ($this->use_smtp) {
            // Load SMTP configuration (you should set these up in your InfinityFree control panel)
            $this->smtp_host = 'smtp-relay.brevo.com'; // Replace with your SMTP server
            $this->smtp_username = '97718a002@smtp-brevo.com'; // Replace with your email
            $this->smtp_password = '0jvR6qPhnC8pLIyX'; // Replace with your SMTP password
            $this->from_email = 'poojithabommanapelli@gmail.com'; // Should match SMTP username
        }
    }
    
    public function sendEmail($to, $subject, $template, $replacements) {
        if ($this->use_smtp) {
            return $this->sendViaSMTP($to, $subject, $template, $replacements);
        } else {
            return $this->sendViaMail($to, $subject, $template, $replacements);
        }
    }
    
    private function sendViaMail($to, $subject, $template, $replacements) {
        // Read template file
        $template_path = "../emails/" . $template;
        if (!file_exists($template_path)) {
            error_log("Email template not found: $template_path");
            return false;
        }
        
        $body = file_get_contents($template_path);
        
        // Replace placeholders
        foreach ($replacements as $key => $value) {
            $body = str_replace('{' . $key . '}', $value, $body);
        }
        
        // Extract plain text version for email
        $plain_text = strip_tags($body);
        
        // Set headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . $this->from_name . " <" . $this->from_email . ">" . "\r\n";
        $headers .= "Reply-To: " . $this->from_email . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        // Try to send email
        try {
            $success = mail($to, $subject, $body, $headers);
            if (!$success) {
                error_log("Email sending failed to: $to");
                $this->logEmail($to, $subject, $body, 'Failed');
            } else {
                $this->logEmail($to, $subject, $body, 'Sent');
            }
            return $success;
        } catch (Exception $e) {
            error_log("Email error: " . $e->getMessage());
            $this->logEmail($to, $subject, $body, 'Error: ' . $e->getMessage());
            return false;
        }
    }
    
    private function sendViaSMTP($to, $subject, $template, $replacements) {
        // Read template file
        $template_path = "../emails/" . $template;
        if (!file_exists($template_path)) {
            error_log("Email template not found: $template_path");
            return false;
        }
        
        $body = file_get_contents($template_path);
        
        // Replace placeholders
        foreach ($replacements as $key => $value) {
            $body = str_replace('{' . $key . '}', $value, $body);
        }
        
        // Use PHPMailer for SMTP (you need to include PHPMailer library)
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            // Fallback to mail() if PHPMailer not available
            return $this->sendViaMail($to, $subject, $template, $replacements);
        }
        
        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host       = $this->smtp_host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->smtp_username;
            $mail->Password   = $this->smtp_password;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $this->smtp_port;
            
            // Recipients
            $mail->setFrom($this->from_email, $this->from_name);
            $mail->addAddress($to);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = strip_tags($body);
            
            $mail->send();
            $this->logEmail($to, $subject, $body, 'Sent via SMTP');
            return true;
        } catch (Exception $e) {
            error_log("SMTP Email error: " . $e->getMessage());
            $this->logEmail($to, $subject, $body, 'SMTP Error: ' . $e->getMessage());
            
            // Fallback to regular mail()
            return $this->sendViaMail($to, $subject, $template, $replacements);
        }
    }
    
    private function logEmail($to, $subject, $body, $status) {
        // Log email attempts to database for debugging
        try {
            include 'db.php';
            
            $log_query = "INSERT INTO email_logs (recipient, subject, body, status, sent_at) 
                         VALUES (?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($log_query);
            $stmt->bind_param("ssss", $to, $subject, $body, $status);
            $stmt->execute();
        } catch (Exception $e) {
            error_log("Failed to log email: " . $e->getMessage());
        }
    }
    
    // Alternative email sending using third-party services
    public function sendViaWebhook($to, $subject, $template, $replacements) {
        // This is a placeholder for using external email services
        // like SendGrid, Mailgun, or Elastic Email via their APIs
        
        // Read template file
        $template_path = "../emails/" . $template;
        if (!file_exists($template_path)) {
            error_log("Email template not found: $template_path");
            return false;
        }
        
        $body = file_get_contents($template_path);
        
        // Replace placeholders
        foreach ($replacements as $key => $value) {
            $body = str_replace('{' . $key . '}', $value, $body);
        }
        
        // Here you would implement the API call to your preferred email service
        // This is just a placeholder implementation
        
        $this->logEmail($to, $subject, $body, 'Webhook method not implemented');
        return false;
    }
}

// Create email log table if it doesn't exist
function createEmailLogTable() {
    include 'db.php';
    
    $table_query = "CREATE TABLE IF NOT EXISTS email_logs (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        recipient VARCHAR(255) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        body TEXT,
        status VARCHAR(50) NOT NULL,
        sent_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($table_query) {
        return true;
    } else {
        error_log("Failed to create email_logs table: " . $conn->error);
        return false;
    }
}

// Initialize email system
$emailSystem = new EmailSystem();

// Create log table if it doesn't exist (run once)
// createEmailLogTable();
?>