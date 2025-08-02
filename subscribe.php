<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$servername = "localhost";
$username = "root";      // Change to your MySQL username
$password = "";          // Change to your MySQL password
$dbname = "barber_shop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    // Sanitize and validate email
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Please enter a valid email address'
        ]);
        exit();
    }

    try {
        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'This email is already subscribed'
            ]);
        } else {
            // Insert new subscriber
            $insert_stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
            $insert_stmt->bind_param("s", $email);
            
            if ($insert_stmt->execute()) {
                // Send confirmation email (optional)
                /*
                $to = $email;
                $subject = "Thanks for subscribing to SHODWE Barbershop";
                $message = "Hello,\n\nThank you for subscribing to our newsletter!\n\n";
                $message .= "You'll receive updates on our latest services and promotions.\n\n";
                $message .= "Best regards,\nThe SHODWE Team";
                $headers = "From: newsletter@shodwebarbershop.com";
                
                mail($to, $subject, $message, $headers);
                */
                echo json_encode([
                    'success' => true,
                    'message' => 'Thank you for subscribing!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Subscription failed. Please try again.'
                ]);
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'An error occurred: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}

$conn->close();
?>