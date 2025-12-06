<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
include 'db.php'; // ✅ Database connection

$messageStatus = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name'] ?? '');
    $email   = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    // ✅ Store in Database
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    $stmt->execute();
    $stmt->close();

    // ✅ Send Email via PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nikitapawar986@gmail.com';   // ✅ Your Gmail
        $mail->Password   = 'nodb qpxf nqxk mlqs';        // ✅ Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // ✅ Send to Admin
        $mail->setFrom('nikitapawar986@gmail.com', 'Pose Perfect');
        $mail->addAddress('nikitapawar986@gmail.com', 'Pose Perfect Admin');
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Contact Form: $subject";
        $mail->Body    = "
            <h3>New message from $name</h3>
            <p><b>Email:</b> $email</p>
            <p><b>Message:</b><br>$message</p>";
        $mail->AltBody = "Name: $name\nEmail: $email\nMessage:\n$message";

        $mail->send();

        // ✅ Auto-Reply to User
        $autoReply = new PHPMailer(true);
        $autoReply->isSMTP();
        $autoReply->Host       = 'smtp.gmail.com';
        $autoReply->SMTPAuth   = true;
        $autoReply->Username   = 'nikitapawar986@gmail.com';   // Same Gmail
        $autoReply->Password   = 'nodb qpxf nqxk mlqs';        // Same App Password
        $autoReply->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $autoReply->Port       = 587;

        $autoReply->setFrom('nikitapawar986@gmail.com', 'Pose Perfect');
        $autoReply->addAddress($email, $name);

        $autoReply->isHTML(true);
        $autoReply->Subject = "✅ We received your message - PosePerfect";
        $autoReply->Body    = "
            <p>Hi <b>$name</b>,</p>
            <p>Thank you for contacting <b>PosePerfect</b>. We have received your message and will get back to you soon.</p>
            <hr>
            <p><b>Your message:</b></p>
            <p>$message</p>
            <br>
            <p>Best regards,<br>PosePerfect Team</p>";
        $autoReply->AltBody = "Hi $name,\n\nThank you for contacting PosePerfect. We will get back to you soon.\n\nYour message:\n$message\n\n- PosePerfect Team";

        $autoReply->send();

        $messageStatus = "<p class='alert alert-success'>✅ Message sent successfully and saved in database! A confirmation email has been sent to you.</p>";
    } catch (Exception $e) {
        $messageStatus = "<p class='alert alert-warning'>⚠️ Saved in database, but email could not be sent. Error: {$mail->ErrorInfo}</p>";
    }
}
?>

<?php include 'partials/header.php'; ?>

<div class="container" style="max-width:600px; margin:40px auto;">
    <h2>Contact Us</h2>
    <?= $messageStatus ?>
    <form method="POST" action="">
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" required class="form-control">
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" required class="form-control">
        </div>
        <div class="mb-3">
            <label>Subject:</label>
            <input type="text" name="subject" required class="form-control">
        </div>
        <div class="mb-3">
            <label>Message:</label>
            <textarea name="message" required class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</div>

<?php include 'partials/footer.php'; ?>
