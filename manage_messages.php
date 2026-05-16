<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Simple database connection
$host = 'localhost';
$dbname = 'baker_best_bakery';
$username = 'root';
$password = 'root';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Handle message status updates via AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    header('Content-Type: application/json');
    
    try {
        if (!isset($_POST['message_id']) || !isset($_POST['status'])) {
            throw new Exception('Missing required parameters');
        }
        
        $message_id = $_POST['message_id'];
        $new_status = $_POST['status'];
        
        $query = "UPDATE contact_messages SET status = ? WHERE id = ?";
        $stmt = $db->prepare($query);
        $result = $stmt->execute([$new_status, $message_id]);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Message status updated successfully!',
                'new_status' => $new_status
            ]);
        } else {
            throw new Exception('Database update failed');
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update message status: ' . $e->getMessage()
        ]);
    }
    exit();
}

// Handle delete message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_message'])) {
    $message_id = $_POST['message_id'];
    
    $query = "DELETE FROM contact_messages WHERE id = ?";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute([$message_id])) {
        $_SESSION['success_msg'] = "Message deleted successfully!";
    } else {
        $_SESSION['error_msg'] = "Failed to delete message.";
    }
    
    header("Location: manage_messages.php");
    exit();
}

// Get all contact messages
try {
    $stmt = $db->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $messages = [];
    $_SESSION['error_msg'] = "Error loading messages";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages - Baker Best</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #000000;
            --bg-surface: #0A0A0A;
            --bg-card: #111111;
            --text-primary: #FFFFFF;
            --text-secondary: #A0A0A0;
            --text-muted: #666666;
            --accent-primary: #FFFFFF;
            --accent-secondary: #E0E0E0;
            --info-color: #CCCCCC;
            --error-color: #FF4444;
            --success-color: #00FF88;
            --warning-color: #FFAA00;
            --border-color: #333333;
            --shadow: 0 20px 40px rgba(0, 0, 0, 0.8);
            --shadow-card: 0 8px 24px rgba(0, 0, 0, 0.6);
            --gradient-primary: linear-gradient(135deg, #FFFFFF, #E0E0E0);
            --gradient-danger: linear-gradient(135deg, #FF4444, #CC0000);
            --gradient-black: linear-gradient(135deg, #000000, #333333);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 15% 25%, rgba(255, 255, 255, 0.03) 0%, transparent 55%),
                radial-gradient(circle at 85% 75%, rgba(255, 255, 255, 0.02) 0%, transparent 55%);
            overflow-x: hidden;
        }
        
        /* Animated Background Elements */
        .floating-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .particle:nth-child(1) {
            width: 100px;
            height: 100px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
            background: rgba(255, 255, 255, 0.03);
        }
        
        .particle:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 60%;
            left: 80%;
            animation-delay: 1s;
            background: rgba(255, 255, 255, 0.02);
        }
        
        .particle:nth-child(3) {
            width: 80px;
            height: 80px;
            top: 80%;
            left: 20%;
            animation-delay: 2s;
            background: rgba(255, 255, 255, 0.04);
        }
        
        .particle:nth-child(4) {
            width: 120px;
            height: 120px;
            top: 30%;
            left: 70%;
            animation-delay: 3s;
            background: rgba(255, 255, 255, 0.03);
        }
        
        .smoke-effect {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            opacity: 0.4;
        }
        
        .smoke {
            position: absolute;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            border-radius: 50%;
            filter: blur(40px);
            animation: smokeFlow 15s linear infinite;
        }
        
        .smoke-1 {
            width: 300px;
            height: 200px;
            top: 10%;
            left: -100px;
            animation-delay: 0s;
        }
        
        .smoke-2 {
            width: 400px;
            height: 250px;
            top: 50%;
            right: -100px;
            animation-delay: 5s;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
        }
        
        .smoke-3 {
            width: 350px;
            height: 180px;
            bottom: 10%;
            left: 20%;
            animation-delay: 10s;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.04), transparent);
        }
        
        /* Header Styles */
        .dashboard-header {
            background-color: rgba(10, 10, 10, 0.95);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--gradient-primary);
            animation: shimmer 3s infinite;
        }
        
        .header-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
        }
        
       .logo-rotating {
    width: 100px;
    height: 100px;
    position: relative;
    animation: pendulumSwing 8s ease-in-out infinite; /* 3s -> 5s */
    filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.3));
    margin: 0 auto 1rem auto;
    transform-origin: top center;
}

/* @keyframes pendulumSwing {
    0%, 100% { 
        transform: rotate(-15deg);
    }
    50% { 
        transform: rotate(15deg);
    }
} */

        
        .logo-rotating::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: var(--gradient-primary);
            border-radius: 50%;
            z-index: -1;
            animation: pulseGlow 3s ease-in-out infinite;
        }
        
        .logo-rotating img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--bg-surface);
            transition: all 0.5s ease;
        }
        
        .logo-rotating:hover {
            animation-duration: 5s;
        }
        
        .logo-rotating:hover img {
            transform: scale(1.1);
            filter: brightness(1.2) drop-shadow(0 0 30px rgba(255, 255, 255, 0.5));
        }
        
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .logo-text:hover {
            transform: translateY(-2px);
            text-shadow: 0 0 40px rgba(255, 255, 255, 0.5);
        }
        
        .admin-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .admin-name {
            color: var(--text-secondary);
            font-weight: 500;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
        
        .btn-logout {
            background: var(--gradient-danger);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 68, 68, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-logout:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 20px rgba(255, 68, 68, 0.5);
        }
        
        /* Navigation Styles */
        .dashboard-nav {
            background-color: rgba(10, 10, 10, 0.95);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
            position: relative;
            backdrop-filter: blur(10px);
        }
        
        .nav-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        
        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            padding: 1rem 0;
            font-weight: 500;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-links a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: -100%;
            width: 100%;
            height: 2px;
            background: var(--gradient-primary);
            transition: left 0.4s ease;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            color: var(--text-primary);
        }
        
        .nav-links a:hover::before,
        .nav-links a.active::before {
            left: 0;
        }
        
        /* Main Content */
        .dashboard-main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            animation: fadeIn 0.8s ease-out;
        }
        
        .page-title {
            font-family: 'Inter', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
        }
        
        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
            animation: slideIn 0.8s ease-out;
        }
        
        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            border-left: 4px solid;
            background-color: rgba(255, 255, 255, 0.05);
            animation: slideInFromTop 0.5s ease-out;
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-card);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            color: var(--success-color);
            border-left-color: var(--success-color);
            background: rgba(0, 255, 136, 0.1);
        }
        
        .alert-error {
            color: var(--error-color);
            border-left-color: var(--error-color);
            background: rgba(255, 68, 68, 0.1);
        }
        
        /* Table Styles */
        .table-container {
            background-color: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-color);
            overflow-x: auto;
            animation: fadeInUp 0.6s ease-out;
            backdrop-filter: blur(10px);
        }
        
        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 1.2rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }
        
        th {
            background-color: rgba(0, 0, 0, 0.5);
            font-weight: 600;
            color: var(--text-primary);
            position: relative;
            overflow: hidden;
        }
        
        th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }
        
        th:hover::after {
            transform: scaleX(1);
        }
        
        tr {
            transition: all 0.3s ease;
        }
        
        tr:hover {
            background-color: rgba(255, 255, 255, 0.03);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        
        /* Customer Info */
        .customer-info {
            min-width: 150px;
        }
        
        .customer-name {
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .customer-email {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }
        
        /* Message Content */
        .message-subject {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .message-content {
            color: var(--text-secondary);
            font-size: 0.9rem;
            line-height: 1.5;
            max-width: 400px;
        }
        
        /* Timestamp */
        .timestamp {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }
        
        /* Rating Styles */
        .rating-display {
            text-align: center;
            padding: 10px;
        }
        
        .rating-display .stars {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .rating-star {
            color: var(--text-muted);
            transition: all 0.3s ease;
        }
        
        .rating-star.active {
            color: var(--warning-color);
            text-shadow: 0 0 8px rgba(255, 170, 0, 0.5);
        }
        
        .rating-display .value {
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        /* Status Badges */
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            min-width: 80px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            animation: pulse 2s infinite;
        }
        
        .status-unread {
            background: rgba(255, 170, 0, 0.1);
            color: var(--warning-color);
            border: 1px solid rgba(255, 170, 0, 0.3);
        }
        
        .status-read {
            background: rgba(204, 204, 204, 0.1);
            color: var(--info-color);
            border: 1px solid rgba(204, 204, 204, 0.3);
        }
        
        .status-replied {
            background: rgba(0, 255, 136, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(0, 255, 136, 0.3);
        }
        
        /* Action Forms */
        .action-form {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            min-width: 150px;
        }
        
        .status-update-form {
            display: flex;
            gap: 0.5rem;
        }
        
        .status-update-form select {
            flex: 1;
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: var(--bg-surface);
            color: var(--text-primary);
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        
        .status-update-form select:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }
        
        .update-btn {
            background: var(--gradient-primary);
            color: black;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }
        
        .update-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3);
        }
        
        .delete-message-btn {
            background: rgba(255, 68, 68, 0.1);
            color: var(--error-color);
            border: 1px solid rgba(255, 68, 68, 0.3);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: 0 4px 12px rgba(255, 68, 68, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        
        .delete-message-btn:hover {
            background: rgba(255, 68, 68, 0.2);
            border-color: rgba(255, 68, 68, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 68, 68, 0.3);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
            animation: fadeIn 0.8s ease-out;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--text-muted);
            opacity: 0.7;
        }
        
        /* Toast Notifications */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            color: black;
            font-weight: 500;
            transform: translateX(400px);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            z-index: 1000;
            max-width: 300px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .toast.show {
            transform: translateX(0);
        }
        
        .toast-success {
            background: rgba(0, 255, 136, 0.9);
            border-left: 4px solid var(--success-color);
        }
        
        .toast-error {
            background: rgba(255, 68, 68, 0.9);
            border-left: 4px solid var(--error-color);
        }
        
        /* Confirmation Modal */
        .confirmation-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease-out;
        }
        
        .confirmation-content {
            background-color: var(--bg-card);
            margin: 10% auto;
            padding: 0;
            border-radius: 16px;
            width: 90%;
            max-width: 450px;
            height: 320px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: scaleIn 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .confirmation-header {
            background: var(--gradient-danger);
            color: white;
            padding: 20px;
            text-align: center;
            flex-shrink: 0;
        }
        
        .confirmation-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .confirmation-body {
            padding: 25px;
            text-align: center;
            color: var(--text-primary);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .confirmation-message {
            font-size: 1.1rem;
            margin-bottom: 10px;
            line-height: 1.5;
        }
        
        .confirmation-warning {
            font-size: 0.9rem;
            color: var(--error-color);
            font-weight: 500;
            margin-top: 10px;
        }
        
        .confirmation-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
        }
        
        .btn-cancel {
            background: var(--text-secondary);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(160, 160, 160, 0.3);
        }
        
        .btn-confirm-delete {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(255, 68, 68, 0.3);
        }
        
        .btn-cancel:hover {
            background: #666666;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(160, 160, 160, 0.4);
        }
        
        .btn-confirm-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 68, 68, 0.4);
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from { 
                opacity: 0; 
                transform: translateY(30px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        
        @keyframes slideInFromTop {
            from { 
                opacity: 0; 
                transform: translateY(-30px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        
        @keyframes slideIn {
            from { width: 0; }
            to { width: 60px; }
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @keyframes scaleIn {
            from { 
                opacity: 0; 
                transform: scale(0.8); 
            }
            to { 
                opacity: 1; 
                transform: scale(1); 
            }
        }
        
        /* New Animations for Logo and Background */
        @keyframes rotateRightToLeft {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes pulseGlow {
            0%, 100% { 
                opacity: 0.5;
                transform: scale(1);
            }
            50% { 
                opacity: 0.8;
                transform: scale(1.1);
            }
        }
        
        @keyframes float {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg);
            }
            50% { 
                transform: translateY(-20px) rotate(180deg);
            }
        }
        
        @keyframes smokeFlow {
            0% { 
                transform: translateX(-100%) scale(1);
                opacity: 0;
            }
            50% { 
                opacity: 0.3;
            }
            100% { 
                transform: translateX(100vw) scale(1.2);
                opacity: 0;
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-main {
                padding: 1rem;
            }
            
            .header-inner,
            .nav-inner {
                padding: 0 1rem;
            }
            
            .nav-links {
                gap: 1rem;
                overflow-x: auto;
            }
            
            .logo-container {
                flex-direction: column;
                gap: 10px;
            }
            
            .logo-rotating {
                width: 60px;
                height: 60px;
            }
            
            .logo-text {
                font-size: 1.5rem;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .action-form {
                min-width: 120px;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background Elements -->
    <div class="floating-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>
    
    <div class="smoke-effect">
        <div class="smoke smoke-1"></div>
        <div class="smoke smoke-2"></div>
        <div class="smoke smoke-3"></div>
    </div>
    
    <header class="dashboard-header">
        <div class="header-inner">
            <div class="logo-container">
                <div class="logo-rotating">
                    <img src="images/logo.jpg" alt="Baker Best Logo">
                </div>
                <a href="admin_dashboard.php" class="logo-text">
                    Baker Best Bakery
                </a>
            </div>
            <div class="admin-info">
                <span class="admin-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                <a href="logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>
    </header>
    
    <nav class="dashboard-nav">
        <div class="nav-inner">
            <ul class="nav-links">
                <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="manage_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="manage_messages.php" class="active"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="manage_products.php"><i class="fas fa-cookie-bite"></i> Products</a></li>
            </ul>
        </div>
    </nav>
    
    <main class="dashboard-main">
        <h1 class="page-title">Manage Messages</h1>

        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_msg'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?>
            </div>
        <?php endif; ?>

        <div id="toastContainer"></div>

        <div class="table-container">
            <?php if (empty($messages)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>No Messages Yet</h3>
                    <p>There are no contact messages to display.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Subject & Message</th>
                            <th>Date</th>
                            <th>Customer Rating</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                        <tr>
                            <td>
                                <div class="customer-info">
                                    <div class="customer-name"><?php echo htmlspecialchars($message['name']); ?></div>
                                    <div class="customer-email"><?php echo htmlspecialchars($message['email']); ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="message-subject"><?php echo htmlspecialchars($message['subject']); ?></div>
                                <div class="message-content"><?php echo nl2br(htmlspecialchars($message['message'])); ?></div>
                            </td>
                            <td>
                                <div class="timestamp">
                                    <?php echo date('M j, Y', strtotime($message['submitted_at'])); ?><br>
                                    <?php echo date('g:i A', strtotime($message['submitted_at'])); ?>
                                </div>
                            </td>
                            <td>
                                <div class="rating-display">
                                    <div class="stars">
                                        <?php 
                                        $currentRating = $message['Rating'] ?? 0;
                                        for ($i = 1; $i <= 5; $i++): 
                                        ?>
                                            <span class="rating-star <?php echo ($i <= $currentRating) ? 'active' : ''; ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="value">
                                        <?php 
                                        if ($currentRating > 0) {
                                            echo $currentRating . '/5 stars';
                                        } else {
                                            echo 'Not rated';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $message['status'] ?? 'unread'; ?>" 
                                      id="status-badge-<?php echo $message['id']; ?>">
                                    <?php echo ucfirst($message['status'] ?? 'unread'); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-form">
                                    <form method="POST" class="status-update-form" onsubmit="updateStatus(event, <?php echo $message['id']; ?>)">
                                        <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                        <select name="status" id="status-select-<?php echo $message['id']; ?>">
                                            <option value="unread" <?php echo ($message['status'] ?? 'unread') == 'unread' ? 'selected' : ''; ?>>Unread</option>
                                            <option value="read" <?php echo ($message['status'] ?? 'unread') == 'read' ? 'selected' : ''; ?>>Read</option>
                                            <option value="replied" <?php echo ($message['status'] ?? 'unread') == 'replied' ? 'selected' : ''; ?>>Replied</option>
                                        </select>
                                        <button type="submit" name="update_status" class="update-btn">Update</button>
                                    </form>
                                    
                                    <div class="delete-form">
                                        <button type="button" class="delete-message-btn" 
                                                data-id="<?php echo $message['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($message['name']); ?>"
                                                data-subject="<?php echo htmlspecialchars($message['subject']); ?>">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div id="confirmationModal" class="confirmation-modal">
            <div class="confirmation-content">
                <div class="confirmation-header">
                    <h3><i class="fas fa-exclamation-triangle"></i> Confirm Deletion</h3>
                </div>
                <div class="confirmation-body">
                    <p id="confirmationMessage">Are you sure you want to delete this message?</p>
                    <p class="confirmation-warning">This action cannot be undone!</p>
                    <div class="confirmation-actions">
                        <button type="button" class="btn-cancel" id="cancelDelete">Cancel</button>
                        <form method="POST" id="deleteForm" style="display: inline;">
                            <input type="hidden" name="message_id" id="deleteMessageId">
                            <input type="hidden" name="delete_message" value="1">
                            <button type="submit" class="btn-confirm-delete">Yes, Delete It</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Status update function
        function updateStatus(event, messageId) {
            event.preventDefault();
            
            const form = event.target;
            const formData = new FormData(form);
            formData.append('update_status', '1');
            
            const newStatus = formData.get('status');
            const statusBadge = document.getElementById(`status-badge-${messageId}`);
            
            // UI update with animation
            statusBadge.style.animation = 'none';
            setTimeout(() => {
                statusBadge.style.animation = 'pulse 2s infinite';
            }, 10);
            
            statusBadge.className = `status-badge status-${newStatus}`;
            statusBadge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
            
            showToast('Status updated successfully!', 'success');
            
            // Send to server
            fetch('manage_messages.php', {
                method: 'POST',
                body: formData
            }).then(response => response.json())
              .then(data => {
                  if (!data.success) {
                      showToast('Update failed: ' + data.message, 'error');
                      // Revert UI changes if failed
                      const currentStatus = form.querySelector('select').value;
                      statusBadge.className = `status-badge status-${currentStatus}`;
                      statusBadge.textContent = currentStatus.charAt(0).toUpperCase() + currentStatus.slice(1);
                  }
              }).catch(error => {
                  console.log('Network error: ', error);
                  showToast('Network error - please try again', 'error');
              });
        }

        // Toast notification function
        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            toast.innerHTML = `
                <i class="fas ${icon}"></i>
                <span>${message}</span>
            `;
            
            toastContainer.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 100);
            
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400);
            }, 4000);
        }

        // Delete confirmation
        const confirmationModal = document.getElementById('confirmationModal');
        document.querySelectorAll('.delete-message-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const messageId = this.getAttribute('data-id');
                const customerName = this.getAttribute('data-name');
                const subject = this.getAttribute('data-subject');
                
                document.getElementById('deleteMessageId').value = messageId;
                document.getElementById('confirmationMessage').textContent = 
                    `Are you sure you want to delete message from "${customerName}" - "${subject}"?`;
                
                confirmationModal.style.display = 'flex';
            });
        });

        document.getElementById('cancelDelete').addEventListener('click', function() {
            confirmationModal.style.display = 'none';
        });

        window.addEventListener('click', function(event) {
            if (event.target === confirmationModal) {
                confirmationModal.style.display = 'none';
            }
        });

        // Add hover effects to table rows
        document.querySelectorAll('tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.3)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });

        // Create additional floating particles dynamically
        function createParticles() {
            const container = document.querySelector('.floating-particles');
            for (let i = 0; i < 8; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.width = `${Math.random() * 80 + 40}px`;
                particle.style.height = particle.style.width;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.animationDelay = `${Math.random() * 6}s`;
                particle.style.background = `rgba(255, 255, 255, ${Math.random() * 0.03 + 0.02})`;
                container.appendChild(particle);
            }
        }

        // Initialize particles on load
        document.addEventListener('DOMContentLoaded', createParticles);
    </script>
</body>
</html>