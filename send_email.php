<?php
header('Access-Control-Allow-Origin: *');

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. VERIFY CAPTCHA (Set RECAPTCHA_SECRET_KEY in your server environment)
    $recaptcha_secret = getenv('RECAPTCHA_SECRET_KEY') ?: '';
    if (empty($recaptcha_secret)) {
        http_response_code(500);
        echo "Server configuration error: missing captcha secret.";
        exit;
    }
    $recaptcha_response = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';

    if (empty($recaptcha_response)) {
        http_response_code(400);
        echo "Please complete the captcha.";
        exit;
    }

    $verify_url = "https://www.google.com/recaptcha/api/siteverify?secret=" . urlencode($recaptcha_secret) . "&response=" . urlencode($recaptcha_response);
    $verify_response = @file_get_contents($verify_url);
    $response_data = $verify_response !== false ? json_decode($verify_response) : null;

    if (!$response_data || empty($response_data->success)) {
        http_response_code(400);
        echo "Captcha verification failed. You might be a robot.";
        exit;
    }

    // 2. GET FORM DATA
    $name = strip_tags(trim($_POST["name"]));
    $phone = strip_tags(trim($_POST["phone"]));
    $message = strip_tags(trim($_POST["message"]));

    // 3. EMAIL SETTINGS
    $to = "vijay@fbhindia.com, varun@fbhindia.com, palak@fbhindia.com, siya@fbhindia.com, nishant@fbhindia.com, pawanharish2@gmail.com"; // Replace with your receiving email
    $subject = "New Inquiry from FBH Website";
    
    $email_content = "Name: $name\n";
    $email_content .= "Phone: $phone\n";
    $email_content .= "Message:\n$message\n";

    $headers = "From: noreply@fbhindia.com\r\n"; // Ensure this domain matches your hosting

    // 4. SEND EMAIL
    if (mail($to, $subject, $email_content, $headers)) {
        http_response_code(200);
        echo "Message sent successfully.";
    } else {
        http_response_code(500);
        echo "Failed to send email.";
    }

} else {
    // Not a POST request
    http_response_code(403);
    echo "There was a problem with your submission, please try again.";
}
?>