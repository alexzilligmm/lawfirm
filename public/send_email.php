<?php
header('Content-Type: application/json');

// Allow CORS if needed (adjust origin as necessary for production)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get JSON input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Sanitize and validate input
    $name = filter_var($data['full-name'] ?? '', FILTER_SANITIZE_STRING);
    $email = filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $newClient = filter_var($data['new-client'] ?? '', FILTER_SANITIZE_STRING);
    $phone = filter_var($data['phone'] ?? '', FILTER_SANITIZE_STRING);
    $message = filter_var($data['message'] ?? '', FILTER_SANITIZE_STRING);

    if (empty($name) || empty($email) || empty($message)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Please fill in all required fields."]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Invalid email format."]);
        exit;
    }

    // Email configuration
    $to = "studiolegalecarpentieriroma@gmail.com";
    $subject = "New Contact Request from LawFirm Website";

    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "New Client: " . ($newClient === 'yes' ? 'Yes' : 'No') . "\n";
    $email_content .= "Phone: " . ($phone ?: 'Not provided') . "\n\n";
    $email_content .= "Message:\n$message\n";

    // Use domain email for From (more reliable on shared hosting)
    // Customer email is in Reply-To so you can respond directly
    $headers = "From: Studio Legale Carpentieri <noreply@yourdomain.com>\r\n";
    $headers .= "Reply-To: $name <$email>\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Send email
    if (mail($to, $subject, $email_content, $headers)) {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Message sent successfully!"]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Failed to send message. Please try again later."]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed."]);
}
?>