<?php
require_once 'src/Exception.php';
require_once 'src/PHPMailer.php';
require_once 'src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ContactController {
    public function send() {
        // Sử dụng 'full_name' thay vì 'name' nếu đó là trường trong $_SESSION['user']
        $name = isset($_SESSION['user']) && isset($_SESSION['user']['full_name']) ? $_SESSION['user']['full_name'] : ($_POST['name'] ?? '');
        $email = isset($_SESSION['user']) && isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : ($_POST['email'] ?? '');
        $subject = $_POST['subject'] ?? '';
        $message = $_POST['message'] ?? '';

        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $error = 'Vui lòng điền đầy đủ thông tin.';
            $pageTitle = "Liên hệ - Happy Fresh";
            require 'views/contact.php';
            return;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'Huyencham10042k4@gmail.com';
            $mail->Password = 'pcsz nxeo wuen qnto';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->CharSet = 'UTF-8';
            $mail->setFrom($email, $name);
            $mail->addAddress('Huyencham10042k4@gmail.com');
            $mail->addReplyTo($email, $name);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = "
                <strong>Tên:</strong> $name<br>
                <strong>Email:</strong> $email<br><br>
                <strong>Nội dung:</strong><br>
                <p>$message</p>
            ";

            $mail->send();
            $success = 'Gửi liên hệ thành công. Cảm ơn bạn!';
        } catch (Exception $e) {
            $error = "Không thể gửi email. Lỗi: {$mail->ErrorInfo}";
        }

        $pageTitle = "Liên hệ - Happy Fresh";
        require 'views/contact.php';
    }
}