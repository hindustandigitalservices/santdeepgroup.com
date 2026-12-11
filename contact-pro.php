<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/POP3.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/SMTP.php';

// Check if form is submitted
if (isset($_POST['Submit'])) {

    // Get form data
    $name = $_POST['name'];
    $company = $_POST['company'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $product = $_POST['product'];
    $city = $_POST['city'];
    $message = $_POST['message'];

    // Create an instance of PHPMailer
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';       
        $mail->SMTPAuth = true;
        $mail->Username = 'rohanshinde4242@gmail.com';
        $mail->Password = 'lysk lszj uqsv yzip';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email headers
        $mail->setFrom(' santdeeprmcsales@gmail.com', 'Website Message Santdeep RMC'); 
        $mail->addReplyTo($email, $name); // So you can reply directly
        $mail->addAddress(' santdeeprmcsales@gmail.com');

        // Email body
        $mail->isHTML(true);
        $mail->Subject = "New Inquiry from Website Santdeep RMC - $name";
        $mail->Body = "
            <h3>New Message Details</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Company:</strong> $company</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Product:</strong> $product</p>
            <p><strong>City:</strong> $city</p>
            <p><strong>Message:</strong><br>$message</p>
        ";

      if ($mail->send()) {
    echo "<script>
            alert('Your message has been sent successfully!');
            window.location.href = 'index.php';
          </script>";
    exit();
} else {
    echo "<script>
            alert('Message could not be sent. Please try again.');
            window.history.back();
          </script>";
}


    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
