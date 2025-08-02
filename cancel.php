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
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && isset($_POST['booking_id'])) {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $booking_id = filter_var(trim($_POST['booking_id']), FILTER_SANITIZE_NUMBER_INT);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Please enter a valid email address'
        ]);
        exit();
    }

    try {
        // Verify the booking belongs to this email
        $check_stmt = $conn->prepare("SELECT id FROM bookings WHERE id = ? AND email = ?");
        $check_stmt->bind_param("is", $booking_id, $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows == 0) {
            echo json_encode([
                'success' => false,
                'message' => 'No appointment found with these details'
            ]);
        } else {
            // Cancel the appointment
            $update_stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
            $update_stmt->bind_param("i", $booking_id);
            
            if ($update_stmt->execute()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Appointment cancelled successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to cancel appointment'
                ]);
            }
            $update_stmt->close();
        }
        $check_stmt->close();
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'An error occurred'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request'
    ]);
}

$conn->close();
?>