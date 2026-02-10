<?php
// Replace these with your actual keys from Google reCAPTCHA
$recaptchaSecret = 'YOUR_SECRET_KEY';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name    = htmlspecialchars(trim($_POST['name']));
  $email   = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
  $message = htmlspecialchars(trim($_POST['message']));
  $captcha = $_POST['g-recaptcha-response'];

  // Validate fields
  if (empty($name) || empty($email) || empty($message) || empty($captcha)) {
    die('❌ Please fill out all fields and complete the CAPTCHA.');
  }

  // Validate email
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('❌ Invalid email address.');
  }

  // Verify CAPTCHA
  $verifyURL = "https://www.google.com/recaptcha/api/siteverify?secret={$recaptchaSecret}&response={$captcha}";
  $captchaVerify = json_decode(file_get_contents($verifyURL));

  if (!$captchaVerify->success) {
    die('❌ CAPTCHA validation failed. Please try again.');
  }

  // Send email (or store to DB, etc.)
  $to = 'enquiry@wcsltd.com.ng'; // change to your receiving email
  $subject = "New Contact Message from {$name}";
  $headers = "From: {$email}\r\nReply-To: {$email}\r\nContent-type: text/plain; charset=UTF-8\r\n";

  $body = "Name: {$name}\nEmail: {$email}\nMessage:\n{$message}";

  if (mail($to, $subject, $body, $headers)) {
    header('Location: contact.php?success=true');
    exit();
  } else {
    die('❌ Failed to send message. Please try again later.');
  }
} else {
  die('Invalid request method.');
}
?>
