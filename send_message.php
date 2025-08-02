<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$servername = "localhost";
$username = "root";      // Default XAMPP username
$password = "";          // Default XAMPP password (empty)
$dbname = "barber_shop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate required fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        die("Error: All fields are required");
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format");
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    // Execute the statement
    if ($stmt->execute()) {
        // Send confirmation email to admin
        $to = "info@shodwebarbershop.com";
        $email_subject = "New Message: $subject";
        $email_message = "You have received a new message from your website contact form.\n\n";
        $email_message .= "Name: $name\n";
        $email_message .= "Email: $email\n";
        $email_message .= "Subject: $subject\n";
        $email_message .= "Message:\n$message\n";
        $headers = "From: $email";
        
        mail($to, $email_subject, $email_message, $headers);

        // Send confirmation email to user
        $user_subject = "Thank you for contacting SHODWE Barbershop";
        $user_message = "Dear $name,\n\nThank you for reaching out to us. We have received your message and will get back to you shortly.\n\n";
        $user_message .= "Your message:\n$message\n\n";
        $user_message .= "Best regards,\nThe SHODWE Barbershop Team";
        $user_headers = "From: info@shodwebarbershop.com";
        
        mail($email, $user_subject, $user_message, $user_headers);

        // Redirect to thank you page
        header("Location: thank-you.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
} else {
    // Not a POST request
    header("Location: index.html");
    exit();
}

// Close connection
$conn->close();
?>