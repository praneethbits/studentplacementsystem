<?php
// Email sending functionality using PHPMailer
require_once 'vendor/autoload.php'; // Include PHPMailer autoload

function sendEmail($to, $subject, $template, $replacements) {
    // Create a new PHPMailer instance
    $mail = new PHPMailer\PHPMailer\PHPMailer();
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Set the SMTP server to send through
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com'; // SMTP username
        $mail->Password   = 'your_app_password'; // SMTP password
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('placement@college.edu', 'Placement Cell');
        $mail->addAddress($to);
        
        // Read the template file
        $templatePath = "../emails/" . $template;
        if (file_exists($templatePath)) {
            $body = file_get_contents($templatePath);
            
            // Replace placeholders with actual values
            foreach ($replacements as $key => $value) {
                $body = str_replace('{' . $key . '}', $value, $body);
            }
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = strip_tags($body); // Plain text version for non-HTML mail clients
            
            // Send the email
            if ($mail->send()) {
                return true;
            } else {
                error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
                return false;
            }
        } else {
            error_log("Email template not found: $templatePath");
            return false;
        }
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

// Example usage:
// $replacements = array(
//     'student_name' => 'John Doe',
//     'college_name' => 'ABC College of Engineering',
//     'login_url' => 'https://yourdomain.com/student/student-login.php'
// );
// sendEmail('student@example.com', 'Account Approved', 'student_approved.html', $replacements);
?>