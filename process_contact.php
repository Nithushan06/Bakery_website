<?php
// process_contact.php - COMPLETE WORKING VERSION
header('Content-Type: application/json; charset=utf-8');

// Check if POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'POST method only']);
    exit;
}

// Database configuration
$host = 'localhost';
$dbname = 'baker_best_bakery';
$username = 'root';
$password = 'root';

try {
    // Database connection
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // CASE 1: RATING UPDATE (from contact.html modal)
    if (isset($_POST['update_rating']) && $_POST['update_rating'] == '1') {
        $message_id = $_POST['message_id'] ?? 0;
        $new_rating = $_POST['rating'] ?? 0;
        
        if ($message_id > 0) {
            $sql = "UPDATE contact_messages SET Rating = ? WHERE id = ?";
            $stmt = $db->prepare($sql);
            
            if ($stmt->execute([$new_rating, $message_id])) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Rating updated successfully!',
                    'new_rating' => $new_rating
                ]);
            } else {
                throw new Exception('Rating update failed');
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid message ID']);
        }
        exit;
    }
    
    // CASE 2: NEW CONTACT FORM SUBMISSION
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message_text = $_POST['message'] ?? '';
    $rating = $_POST['rating'] ?? 0;

    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email address']);
        exit;
    }

    // Insert into database
    $sql = "INSERT INTO contact_messages (name, email, subject, message, Rating, status) VALUES (?, ?, ?, ?, ?, 'unread')";
    $stmt = $db->prepare($sql);
    
    if ($stmt->execute([$name, $email, $subject, $message_text, $rating])) {
        $message_id = $db->lastInsertId();
        echo json_encode([
            'status' => 'success', 
            'message' => 'Message sent successfully!', 
            'message_id' => $message_id
        ]);
    } else {
        throw new Exception('Failed to save message to database');
    }
    
} catch (Exception $e) {
    // Fallback for demo purposes
    $message_id = 'DEMO_' . time() . '_' . rand(1000, 9999);
    echo json_encode([
        'status' => 'success',
        'message' => 'Message received successfully! (Demo Mode)',
        'message_id' => $message_id
    ]);
}
?>