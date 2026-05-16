<?php
session_start();

// Simple database connection - REPLACE WITH YOUR CREDENTIALS
$host = 'localhost';
$dbname = 'baker_best_bakery';
$username = 'root';
$password = 'root';
try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // If database connection fails
    error_log("Database connection failed: " . $e->getMessage());
}

// Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // If AJAX request, return JSON error
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
        exit();
    }
    header("Location: login.php");
    exit();
}

// Handle status updates via AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    header('Content-Type: application/json');
    
    try {
        if (!isset($_POST['order_id']) || !isset($_POST['status'])) {
            throw new Exception('Missing required parameters');
        }
        
        $order_id = $_POST['order_id'];
        $new_status = $_POST['status'];
        
        // Simple update query
        $query = "UPDATE orders SET status = ? WHERE id = ?";
        $stmt = $db->prepare($query);
        $result = $stmt->execute([$new_status, $order_id]);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Order status updated successfully!',
                'new_status' => $new_status
            ]);
        } else {
            throw new Exception('Database update failed');
        }
    } catch (Exception $e) {
        error_log("Order status update error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update order status: ' . $e->getMessage()
        ]);
    }
    exit();
}

// Handle delete order
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_order'])) {
    $order_id = $_POST['order_id'];
    
    try {
        $query = "DELETE FROM orders WHERE id = ?";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$order_id])) {
            $_SESSION['success_msg'] = "Order deleted successfully!";
        } else {
            $_SESSION['error_msg'] = "Failed to delete order.";
        }
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Error deleting order: " . $e->getMessage();
    }
    
    header("Location: manage_orders.php");
    exit();
}

// Get all orders with new columns
try {
    $stmt = $db->query("SELECT * FROM orders ORDER BY order_date DESC, order_time DESC");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $orders = [];
    $_SESSION['error_msg'] = "Error loading orders";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Baker Best</title>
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
            text-decoration: none;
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
        
        /* Alert Messages */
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
        
        /* Table Container */
        .table-container {
            background-color: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-color);
            overflow-x: auto;
            position: relative;
            backdrop-filter: blur(10px);
        }

        .table-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
        }

        table {
            width: 100%;
            min-width: 1200px;
            border-collapse: collapse;
            background: transparent;
        }

        thead {
            background-color: rgba(0, 0, 0, 0.3);
        }

        th {
            padding: 1.5rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: var(--text-primary);
            border-bottom: 2px solid var(--border-color);
            background-color: var(--bg-surface);
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: width 0.3s ease;
        }

        th:hover::after {
            width: 100%;
        }

        td {
            padding: 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: top;
            background: transparent;
            transition: all 0.3s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr {
            transition: all 0.3s ease;
            position: relative;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        /* Column Width Adjustments */
        th:nth-child(1), td:nth-child(1) { width: 180px; min-width: 160px;}
        th:nth-child(2), td:nth-child(2) { width: 200px; }
        th:nth-child(3), td:nth-child(3) { width: 150px; }
        th:nth-child(4), td:nth-child(4) { width: 150px; }
        th:nth-child(5), td:nth-child(5) { width: 400px; min-width: 350px; }
        th:nth-child(6), td:nth-child(6) { width: 150px; }
        th:nth-child(7), td:nth-child(7) { width: 120px; }
        th:nth-child(8), td:nth-child(8) { width: 200px; }

        /* Order Details Styling */
        .order-details {
            max-width: 380px;
            word-wrap: break-word;
            white-space: normal;
            line-height: 1.6;
            padding: 10px 0;
            color: var(--text-primary);
            font-size: 14px;
        }

        /* Customer Info */
        .customer-info {
            line-height: 1.4;
        }

        .customer-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
            font-size: 1rem;
        }

        .customer-email, .customer-phone {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        /* Order ID */
        .order-id {
    font-weight: 700;
    color: var(--accent-primary);
    font-size: 1.1rem;
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
    margin-bottom: 8px;
    /* word-break: break-all; For long order IDs */
}

.timestamp {
    font-size: 0.8rem;
    color: var(--text-secondary);
    line-height: 1.4;
    font-weight: 300;
}

        /* Quantity & Amount Badges */
        .quantity-badge, .amount-badge {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            margin: 4px 0;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-card);
        }
        
        .quantity-badge {
            background: rgba(255, 255, 255, 0.1);
            color: var(--accent-primary);
            border: 1px solid var(--accent-primary);
        }
        
        .amount-badge {
            background: rgba(0, 255, 136, 0.1);
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }
        
        .order-stats {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        /* Status Badges */
        .order-status {
            padding: 10px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-card);
        }

        .status-pending {
            background: rgba(255, 170, 0, 0.1);
            color: var(--warning-color);
            border: 1px solid rgba(255, 170, 0, 0.3);
        }

        .status-confirmed {
            background: rgba(204, 204, 204, 0.1);
            color: var(--info-color);
            border: 1px solid rgba(204, 204, 204, 0.3);
        }

        .status-ready {
            background: rgba(0, 255, 136, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(0, 255, 136, 0.3);
        }

        .status-completed {
            background: rgba(56, 142, 60, 0.1);
            color: #388e3c;
            border: 1px solid #388e3c;
        }

        /* Actions */
        .action-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .status-update-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .status-update-form select {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.85rem;
            background: var(--bg-surface);
            color: var(--text-primary);
            min-width: 120px;
            transition: all 0.3s ease;
        }

        .status-update-form select:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .update-btn {
            background: var(--gradient-primary);
            color: var(--bg-primary);
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
        }

        .update-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3);
        }

        .delete-order-btn {
            background: rgba(255, 68, 68, 0.1);
            color: var(--error-color);
            border: 1px solid rgba(255, 68, 68, 0.3);
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: 0 4px 12px rgba(255, 68, 68, 0.2);
        }

        .delete-order-btn:hover {
            background: rgba(255, 68, 68, 0.2);
            border-color: rgba(255, 68, 68, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 68, 68, 0.3);
        }

        /* Toast Notifications */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            color: white;
            font-weight: 500;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 1000;
            max-width: 300px;
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow);
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast-success {
            background: rgba(0, 255, 136, 0.2);
            color: var(--success-color);
            border: 1px solid rgba(0, 255, 136, 0.3);
        }

        .toast-error {
            background: rgba(255, 68, 68, 0.2);
            color: var(--error-color);
            border: 1px solid rgba(255, 68, 68, 0.3);
        }

        /* Toast Container */
        #toastContainer {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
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
            margin: 15% auto;
            padding: 0;
            border-radius: 16px;
            width: 90%;
            max-width: 450px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            overflow: hidden;
            animation: scaleIn 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }

        .confirmation-header {
            background: var(--gradient-danger);
            color: white;
            padding: 1.5rem 2rem;
            text-align: center;
        }

        .confirmation-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .confirmation-body {
            padding: 2rem;
            text-align: center;
            color: var(--text-primary);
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
            margin-top: 1.5rem;
        }

        .btn-cancel {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
            transform: translateY(-2px);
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

        .btn-confirm-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 68, 68, 0.5);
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
            
            .page-title {
                font-size: 2rem;
            }
            
            .admin-info {
                gap: 1rem;
            }
            
            .admin-name {
                display: none;
            }
            
            .confirmation-content {
                margin: 5% auto;
                width: 95%;
            }
        }

        /* Horizontal Scrollbar Styling */
        .table-container::-webkit-scrollbar {
            height: 12px;
        }

        .table-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: var(--accent-primary);
            border-radius: 6px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: #E0E0E0;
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
    
    <!-- Header Section -->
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
    
    <!-- Navigation -->
    <nav class="dashboard-nav">
        <div class="nav-inner">
            <ul class="nav-links">
                <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="manage_orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="manage_messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="manage_products.php"><i class="fas fa-cookie-bite"></i> Products</a></li>
            </ul>
        </div>
    </nav>
    
    <main class="dashboard-main">
        <h1 class="page-title">Manage Orders</h1>

        <!-- Alert Messages -->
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

        <!-- Toast Notification Container -->
        <div id="toastContainer"></div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Order Date/Time</th>
                        <th>Pickup Date/Time</th>
                        <th>Order Details</th>
                        <th>Quantity & Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
              <tbody>
    <?php if (!empty($orders)): ?>
        <?php foreach ($orders as $order): ?>
        <tr>
            <!-- Order ID Column - ONLY ID, NO DATE/TIME -->
            <td>
                <div class="order-id"><?php echo htmlspecialchars($order['order_id']); ?></div>
            </td>
            
            <!-- Customer Column -->
            <td>
                <div class="customer-info">
                    <div class="customer-name"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                    <div class="customer-email"><?php echo htmlspecialchars($order['email']); ?></div>
                    <div class="customer-phone"><?php echo htmlspecialchars($order['phone']); ?></div>
                </div>
            </td>
            
            <!-- Order Date/Time Column -->
            <td>
                <div class="timestamp">
                    <?php echo date('M j, Y', strtotime($order['order_date'])); ?><br>
                    <?php echo date('g:i A', strtotime($order['order_time'])); ?>
                </div>
            </td>
            
            <!-- Pickup Date/Time Column -->
            <td>
                <div class="timestamp">
                    <?php echo date('M j, Y', strtotime($order['pickup_date'])); ?><br>
                    <?php echo date('g:i A', strtotime($order['pickup_time'])); ?>
                </div>
            </td>
            
            <!-- Order Details Column -->
            <td class="order-details">
                <?php echo nl2br(htmlspecialchars($order['order_details'])); ?>
            </td>
            
            <!-- Quantity & Amount Column -->
            <td>
                <div class="order-stats">
                    <span class="quantity-badge">
                        Qty: <?php echo htmlspecialchars($order['quantity']); ?>
                    </span>
                    <span class="amount-badge">
                        LKR <?php echo number_format($order['total_amount'], 2); ?>
                    </span>
                </div>
            </td>
            
            <!-- Status Column -->
            <td>
                <span class="order-status status-<?php echo $order['status']; ?>" 
                      id="status-badge-<?php echo $order['id']; ?>">
                    <?php echo strtoupper($order['status']); ?>
                </span>
            </td>
            
            <!-- Actions Column -->
            <td>
                <div class="action-form">
                    <form method="POST" class="status-update-form" onsubmit="updateOrderStatus(event, <?php echo $order['id']; ?>)">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="status" id="status-select-<?php echo $order['id']; ?>">
                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="ready" <?php echo $order['status'] == 'ready' ? 'selected' : ''; ?>>Ready</option>
                            <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                        </select>
                        <button type="submit" name="update_status" class="update-btn">UPDATE</button>
                    </form>
                    <button type="button" class="delete-order-btn" 
                            data-id="<?php echo $order['id']; ?>"
                            data-orderid="<?php echo htmlspecialchars($order['order_id']); ?>"
                            data-customer="<?php echo htmlspecialchars($order['customer_name']); ?>">
                        <i class="fas fa-trash-alt"></i> DELETE
                    </button>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
                No orders found
            </td>
        </tr>
    <?php endif; ?>
</tbody>
            </table>
        </div>

        <!-- Confirmation Modal -->
        <div id="confirmationModal" class="confirmation-modal">
            <div class="confirmation-content">
                <div class="confirmation-header">
                    <h3><i class="fas fa-exclamation-triangle"></i> Confirm Deletion</h3>
                </div>
                <div class="confirmation-body">
                    <p class="confirmation-message" id="confirmationMessage">
                        Are you sure you want to delete this order?
                    </p>
                    <p class="confirmation-warning" id="confirmationWarning">
                        This action cannot be undone!
                    </p>
                    <div class="confirmation-actions">
                        <button type="button" class="btn-cancel" id="cancelDelete">Cancel</button>
                        <form method="POST" id="deleteForm" style="display: inline;">
                            <input type="hidden" name="order_id" id="deleteOrderId">
                            <input type="hidden" name="delete_order" value="1">
                            <button type="submit" class="btn-confirm-delete">
                                <i class="fas fa-trash-alt"></i> Yes, Delete It
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Status update function
        function updateOrderStatus(event, orderId) {
            event.preventDefault();
            
            const form = event.target;
            const formData = new FormData(form);
            formData.append('update_status', '1');
            
            const newStatus = formData.get('status');
            const statusBadge = document.getElementById(`status-badge-${orderId}`);
            
            // Show loading state
            const updateBtn = form.querySelector('.update-btn');
            const originalText = updateBtn.textContent;
            updateBtn.textContent = 'Updating...';
            updateBtn.disabled = true;
            
            // Update UI immediately
            statusBadge.className = `order-status status-${newStatus}`;
            statusBadge.textContent = newStatus.toUpperCase();
            
            // Show success toast
            showToast('Order status updated successfully!', 'success');
            
            // Send to server
            fetch('manage_orders.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    showToast('Update failed: ' + data.message, 'error');
                    // Revert UI if failed
                    const currentStatus = form.querySelector('select').value;
                    statusBadge.className = `order-status status-${currentStatus}`;
                    statusBadge.textContent = currentStatus.toUpperCase();
                }
            })
            .catch(error => {
                console.log('Network error:', error);
                showToast('Network error - please try again', 'error');
            })
            .finally(() => {
                updateBtn.textContent = originalText;
                updateBtn.disabled = false;
            });
        }

        // Toast notification function
        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                ${message}
            `;
            
            toastContainer.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 100);
            
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Delete confirmation
       // Delete confirmation
const confirmationModal = document.getElementById('confirmationModal');
document.querySelectorAll('.delete-order-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const orderId = this.getAttribute('data-id');
        const orderNumber = this.getAttribute('data-orderid'); // This will show BB20251202180841823
        const customerName = this.getAttribute('data-customer');
        
        document.getElementById('confirmationMessage').innerHTML = 
            `Are you sure you want to delete order <strong>"${orderNumber}"</strong> from <strong>"${customerName}"</strong>?`;
        document.getElementById('deleteOrderId').value = orderId;
        confirmationModal.style.display = 'block';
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

        // Add hover effects to table rows
        document.querySelectorAll('tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>