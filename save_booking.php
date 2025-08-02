<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barber_shop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Verify form submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Error: Form not submitted");
}

// Validate required fields
$required = ['name', 'phone', 'service', 'date', 'time'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        die("Error: Missing required field - $field");
    }
}

// Get form data with sanitization
$name = $conn->real_escape_string($_POST['name']);
$phone = $conn->real_escape_string($_POST['phone']);
$email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : NULL;
$service = $conn->real_escape_string($_POST['service']);
$date = $conn->real_escape_string($_POST['date']);
$time = $conn->real_escape_string($_POST['time']);
$notes = isset($_POST['notes']) ? $conn->real_escape_string($_POST['notes']) : NULL;

// Prepare statement
$sql = "INSERT INTO bookings (name, phone, email, service, date, time, notes) 
        VALUES ('$name', '$phone', '$email', '$service', '$date', '$time', '$notes')";

if ($conn->query($sql) === TRUE) {
    $booking_id = $conn->insert_id;
    
    // Create confirmation message
    $message = "Thank you for booking with SHODWE Barbershop!\n\n";
    $message .= "Booking Details:\n";
    $message .= "Name: $name\n";
    $message .= "Service: $service\n";
    $message .= "Date: $date\n";
    $message .= "Time: $time\n\n";
    $message .= "To cancel this appointment:\n";
    $message .= "1. Open the booking page\n";
    $message .= "2. Click the 'Cancel Appointment' button\n";
    $message .= "3. Enter this Booking ID: $booking_id\n";
    $message .= "4. Enter your email address\n\n";
    $message .= "We look forward to serving you!";

    // For local testing, just output the message
    echo "Booking saved successfully! Here are your details:\n\n";
    echo nl2br($message); // Convert newlines to <br> for HTML display
    
    // If you want to test email functionality later:
    /*
    if ($email) {
        $to = $email;
        $subject = "SHODWE Barbershop - Booking Confirmation";
        $headers = "From: bookings@shodwebarbershop.com";
        mail($to, $subject, $message, $headers);
        echo "<br><br>A confirmation has been sent to your email.";
    }
    */
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>