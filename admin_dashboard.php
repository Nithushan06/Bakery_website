<?php
session_start();
require_once 'config.php';

// Debug session data
error_log("Session Data: " . print_r($_SESSION, true));

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Get current admin data - FIXED VERSION
$admin_id = $_SESSION['admin_id'] ?? null;
$admin_data = [];

error_log("Admin ID from session: " . $admin_id);

if (!$admin_id) {
    $_SESSION['error_message'] = "Admin session expired. Please login again.";
    header("Location: login.php");
    exit();
}

try {
    // Check if table exists and get correct column names
    $stmt = $db->prepare("SHOW COLUMNS FROM admin_users LIKE 'password_hash'");
    $stmt->execute();
    $password_column_exists = $stmt->fetch();
    
    // Use correct column name based on your database structure
    $password_column = $password_column_exists ? 'password_hash' : 'password';
    error_log("Using password column: " . $password_column);
    
    // Fetch admin data with correct column names
    $query = "SELECT id, username, " . $password_column . " as password, email, full_name, phone, address, birth_date FROM admin_users WHERE id = ?";
    error_log("Query: " . $query);
    
    $stmt = $db->prepare($query);
    $stmt->execute([$admin_id]);
    $admin_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    error_log("Admin data fetched: " . print_r($admin_data, true));
    
    if (!$admin_data) {
        throw new Exception("Admin data not found for ID: " . $admin_id);
    }
    
    // Store user name in session for easy access
    $_SESSION['user_name'] = $admin_data['full_name'] ?? $admin_data['username'];
    
} catch (Exception $e) {
    error_log("Admin data fetch error: " . $e->getMessage());
    $_SESSION['error_message'] = "Error loading admin data: " . $e->getMessage();
}

// Handle profile update
if (isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $birth_date = $_POST['birth_date'] ?? '';
    
    try {
        $stmt = $db->prepare("UPDATE admin_users SET full_name = ?, email = ?, phone = ?, address = ?, birth_date = ? WHERE id = ?");
        $stmt->execute([$full_name, $email, $phone, $address, $birth_date, $admin_id]);
        
        $_SESSION['success_message'] = "Profile updated successfully!";
        $_SESSION['user_name'] = $full_name;
        
        // Refresh admin data
        $password_column = 'password_hash'; // Use your actual column name
        $stmt = $db->prepare("SELECT id, username, " . $password_column . " as password, email, full_name, phone, address, birth_date FROM admin_users WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error updating profile: " . $e->getMessage();
        error_log("Profile update error: " . $e->getMessage());
    }
    
    header("Location: admin_dashboard.php");
    exit();
}

// Handle password change - FIXED VERSION
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Debug information
    error_log("=== PASSWORD CHANGE ATTEMPT ===");
    error_log("Admin ID: " . $admin_id);
    error_log("Current password provided: " . $current_password);
    error_log("Admin data exists: " . (isset($admin_data['password']) ? 'Yes' : 'No'));
    
    if (isset($admin_data['password'])) {
        error_log("Stored hash: " . $admin_data['password']);
    }
    
    // First, verify we have admin data
    if (!isset($admin_data['password'])) {
        $_SESSION['error_message'] = "Admin data not loaded properly. Please refresh the page.";
        error_log("ERROR: Admin password data not available");
        header("Location: admin_dashboard.php");
        exit();
    }
    
    // Verify current password - FIXED
    error_log("Verifying password...");
    $password_verified = password_verify($current_password, $admin_data['password']);
    error_log("Password verification result: " . ($password_verified ? "SUCCESS" : "FAILED"));
    
    if (!$password_verified) {
        $_SESSION['error_message'] = "Current password is incorrect!";
        error_log("ERROR: Password verification failed");
    }
    // Check if new password meets length requirement
    elseif (strlen($new_password) < 8) {
        $_SESSION['error_message'] = "New password must be at least 8 characters long!";
    }
    // Check if new passwords match
    elseif ($new_password !== $confirm_password) {
        $_SESSION['error_message'] = "New passwords do not match!";
    }
    else {
        // Update password - Use correct column name
        try {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            error_log("New password hashed successfully");
            
            // Use the correct column name for your database
            $password_column = 'password_hash'; // Change to 'password' if different
            
            $stmt = $db->prepare("UPDATE admin_users SET " . $password_column . " = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $admin_id]);
            
            $_SESSION['success_message'] = "Password changed successfully!";
            error_log("SUCCESS: Password changed for admin ID: " . $admin_id);
            
            // Update local admin data
            $admin_data['password'] = $hashed_password;
            
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Error changing password: " . $e->getMessage();
            error_log("Password change error: " . $e->getMessage());
        }
    }
    
    header("Location: admin_dashboard.php");
    exit();
}

// Get dashboard statistics
try {
    // Total orders
    $stmt = $db->query("SELECT COUNT(*) as count FROM orders");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_orders = $result['count'] ?? 0;
    
    // Total products
    $stmt = $db->query("SELECT COUNT(*) as count FROM products");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_products = $result['count'] ?? 0;
    
    // Total messages
    $stmt = $db->query("SELECT COUNT(*) as count FROM contact_messages");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_messages = $result['count'] ?? 0;
    
    // Pending orders
    $stmt = $db->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $pending_orders = $result['count'] ?? 0;
    
    // Recent orders
    $recent_orders = $db->query("
        SELECT 
            order_id, 
            customer_name, 
            email,
            phone,
            order_details,
            quantity,
            total_amount,
            status,
            pickup_date,
            pickup_time
        FROM orders 
        ORDER BY id DESC 
        LIMIT 1
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Recent messages
    $recent_messages = $db->query("
        SELECT 
            id,
            name,
            email,
            subject,
            message,
            status,
            submitted_at
        FROM contact_messages 
        ORDER BY submitted_at DESC 
        LIMIT 1
    ")->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
    $total_orders = $total_products = $total_messages = $pending_orders = 0;
    $recent_orders = $recent_messages = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Baker Best</title>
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
        
        .settings-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-size: 1.25rem;
            cursor: pointer;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .settings-btn:hover {
            color: var(--accent-primary);
            background-color: rgba(255, 255, 255, 0.1);
            transform: rotate(90deg);
            border-color: var(--accent-primary);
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
        
        /* Welcome Message */
        .welcome-message {
            background: var(--gradient-black);
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .welcome-message::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s infinite;
        }
        
        .welcome-message h2 {
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
            position: relative;
            z-index: 1;
            font-weight: 600;
        }
        
        .welcome-message p {
            color: var(--text-secondary);
            position: relative;
            z-index: 1;
            font-size: 1.1rem;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .quick-action-btn {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 2rem 1rem;
            border-radius: 12px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            box-shadow: var(--shadow-card);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .quick-action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .quick-action-btn:hover {
            border-color: var(--accent-primary);
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }
        
        .quick-action-btn:hover::before {
            left: 100%;
        }
        
        .quick-action-btn i {
            font-size: 2rem;
            color: var(--accent-primary);
            transition: all 0.3s ease;
        }
        
        .quick-action-btn:hover i {
            transform: scale(1.2);
            color: var(--success-color);
        }
        
        .quick-action-btn span {
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background-color: var(--bg-card);
            padding: 2.5rem 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-color);
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow);
        }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--accent-primary);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover .stat-icon {
            transform: scale(1.2) rotate(5deg);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--accent-primary);
            margin-bottom: 0.5rem;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        }
        
        .stat-label {
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        @media (max-width: 968px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .content-card {
            background-color: var(--bg-card);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-color);
            position: relative;
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.8s ease-out;
        }
        
        .content-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 16px 16px 0 0;
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .view-all {
            color: var(--accent-primary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 8px 16px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
        }
        
        .view-all:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        /* Recent Items List */
        .recent-list {
            list-style: none;
        }
        
        .recent-item {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }
        
        .recent-item:hover {
            background-color: rgba(255, 255, 255, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        
        .recent-item:last-child {
            border-bottom: none;
        }
        
        .item-info h4 {
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .item-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        
        .item-info small {
            color: var(--text-muted);
            font-size: 0.8rem;
        }
        
        .item-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            min-width: 80px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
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
        
        .status-unread {
            background: rgba(93, 173, 226, 0.1);
            color: var(--accent-primary);
            border: 1px solid var(--accent-primary);
        }
        
        .status-read {
            background: rgba(84, 153, 199, 0.1);
            color: var(--info-color);
            border: 1px solid var(--info-color);
        }
        
        .status-replied {
            background: rgba(88, 214, 141, 0.1);
            color: var(--success-color);
            border: 1px solid var(--success-color);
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
        
        /* Profile Modal Styles */
        .settings-modal {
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
        
        .settings-content {
            background-color: var(--bg-card);
            margin: 5% auto;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            max-height: 85vh;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: scaleIn 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .settings-header {
            background: var(--gradient-primary);
            padding: 1.5rem 2rem;
            color: var(--bg-primary);
            flex-shrink: 0;
        }
        
        .settings-header h2 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .settings-body {
            padding: 2rem;
            overflow-y: auto;
            flex-grow: 1;
            max-height: calc(85vh - 200px);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 500;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-input:disabled {
            background-color: var(--bg-surface);
            color: var(--text-secondary);
            cursor: not-allowed;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }
        
        textarea.form-input {
            resize: vertical;
            min-height: 80px;
        }
        
        .divider {
            border: none;
            height: 1px;
            background-color: var(--border-color);
            margin: 1.5rem 0;
        }
        
        .password-requirements {
            margin-top: -0.5rem;
            margin-bottom: 1rem;
        }
        
        .password-requirements small {
            color: var(--text-secondary);
        }
        
        .settings-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            flex-shrink: 0;
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            color: var(--bg-primary);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
        }
        
        .btn-edit {
            background: var(--warning-color);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 170, 0, 0.3);
        }
        
        .btn-edit:hover {
            background: #e67e22;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 170, 0, 0.4);
        }
        
        .btn-change-password {
            background: var(--gradient-primary);
            color: var(--bg-primary);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
        }
        
        .btn-change-password:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3);
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        
        .profile-info {
            background-color: var(--bg-surface);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border-color);
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: var(--text-secondary);
            font-weight: 500;
        }
        
        .info-value {
            color: var(--text-primary);
            font-weight: 400;
        }
        
        /* Custom Alert Modal */
        .custom-alert-modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
        }
        
        .custom-alert-content {
            background-color: var(--bg-card);
            margin: 20% auto;
            border-radius: 16px;
            width: 90%;
            max-width: 400px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            overflow: hidden;
            text-align: center;
            animation: scaleIn 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .custom-alert-header {
            background: var(--gradient-danger);
            padding: 1.5rem 2rem;
            color: white;
        }
        
        .custom-alert-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }
        
        .custom-alert-body {
            padding: 2rem;
            color: var(--text-primary);
        }
        
        .custom-alert-footer {
            padding: 1rem 2rem 2rem;
        }
        
        .custom-alert-btn {
            background: var(--gradient-primary);
            color: var(--bg-primary);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            min-width: 100px;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
        }
        
        .custom-alert-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3);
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: 1fr 1fr;
            }
            
            .admin-info {
                gap: 1rem;
            }
            
            .admin-name {
                display: none;
            }
            
            .settings-content {
                margin: 5% auto;
                width: 95%;
                max-height: 85vh;
            }
            
            .settings-body {
                padding: 1.5rem;
                max-height: calc(85vh - 160px);
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        @media (max-width: 480px) {
            .quick-actions {
                grid-template-columns: 1fr;
            }
            
            .content-card {
                padding: 1.5rem;
            }
            
            .settings-content {
                margin: 2% auto;
                width: 98%;
            }
            
            .settings-body {
                padding: 1rem;
            }
            
            .settings-footer {
                padding: 1rem;
                flex-direction: column;
            }
            
            .settings-footer button {
                width: 100%;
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
                <span class="admin-name">Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></span>
                <div class="header-actions">
                    <!-- <button class="settings-btn" id="settingsBtn" title="Profile Settings">
                        <i class="fas fa-user-cog"></i>
                    </button> -->
                    <a href="logout.php" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </header>
    
    <nav class="dashboard-nav">
        <div class="nav-inner">
            <ul class="nav-links">
                <li><a href="admin_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="manage_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="manage_messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="manage_products.php"><i class="fas fa-cookie-bite"></i> Products</a></li>
            </ul>
        </div>
    </nav>
    
    <main class="dashboard-main">
        <h1 class="page-title">Admin Dashboard</h1>

        <!-- Display Messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['success_message']; ?>
                <?php unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $_SESSION['error_message']; ?>
                <?php unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <!-- Welcome Message -->
        <div class="welcome-message">
            <h2>Hello, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?>! 👋</h2>
            <p>Welcome to your bakery management dashboard. Here are today's updates.</p>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="manage_orders.php" class="quick-action-btn">
                <i class="fas fa-shopping-cart"></i>
                <span>Manage Orders</span>
            </a>
            <a href="manage_products.php" class="quick-action-btn">
                <i class="fas fa-box"></i>
                <span>Manage Products</span>
            </a>
            <a href="manage_messages.php" class="quick-action-btn">
                <i class="fas fa-envelope"></i>
                <span>View Messages</span>
            </a>
            <a href="#" class="quick-action-btn" id="quickProfileBtn">
                <i class="fas fa-user-cog"></i>
                <span>My Profile</span>
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card fade-in" style="animation-delay: 0.1s">
                <div class="stat-icon">📦</div>
                <div class="stat-number"><?php echo $total_orders; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            
            <div class="stat-card fade-in" style="animation-delay: 0.2s">
                <div class="stat-icon">🍰</div>
                <div class="stat-number"><?php echo $total_products; ?></div>
                <div class="stat-label">Total Products</div>
            </div>
            
            <div class="stat-card fade-in" style="animation-delay: 0.3s">
                <div class="stat-icon">💬</div>
                <div class="stat-number"><?php echo $total_messages; ?></div>
                <div class="stat-label"> Total Messages</div>
            </div>
            
            <div class="stat-card fade-in" style="animation-delay: 0.4s">
                <div class="stat-icon">⏳</div>
                <div class="stat-number"><?php echo $pending_orders; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="content-grid">
            <!-- Recent Orders -->
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">Recent Orders</h3>
                    <a href="manage_orders.php" class="view-all">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <ul class="recent-list">
                    <?php if (!empty($recent_orders)): ?>
                        <?php foreach ($recent_orders as $order): ?>
                            <li class="recent-item">
                                <div class="item-info">
                                    <h4><?php echo htmlspecialchars($order['customer_name'] ?? 'Unknown Customer'); ?></h4>
                                    <p>
                                        <?php 
                                        $order_details = $order['order_details'] ?? '';
                                        $product_name = 'Order Items';
                                        if (!empty($order_details)) {
                                            $product_name = trim($order_details);
                                            if (strlen($product_name) > 30) {
                                                $product_name = substr($product_name, 0, 30) . '...';
                                            }
                                        }
                                        echo htmlspecialchars($product_name); 
                                        ?> 
                                        - Qty: <?php echo $order['quantity'] ?? 1; ?> 
                                        - Rs. <?php echo number_format($order['total_amount'] ?? 0, 2); ?>
                                    </p>
                                    <small>
                                        <?php 
                                        $pickup_date = $order['pickup_date'] ?? '';
                                        if (!empty($pickup_date)) {
                                            echo 'Pickup: ' . date('M j, Y', strtotime($pickup_date));
                                        } else {
                                            echo 'Date: N/A';
                                        }
                                        ?>
                                    </small>
                                </div>
                                <span class="item-status status-<?php echo strtolower($order['status'] ?? 'pending'); ?>">
                                    <?php echo ucfirst($order['status'] ?? 'Pending'); ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="recent-item">
                            <div class="item-info">
                                <h4>No Recent Orders</h4>
                                <p>No orders to display at the moment.</p>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Recent Messages -->
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">Recent Messages</h3>
                    <a href="manage_messages.php" class="view-all">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <ul class="recent-list">
                    <?php if (!empty($recent_messages)): ?>
                        <?php foreach ($recent_messages as $message): ?>
                            <li class="recent-item">
                                <div class="item-info">
                                    <h4><?php echo htmlspecialchars($message['name'] ?? 'Unknown'); ?></h4>
                                    <p>
                                        <?php 
                                        $message_text = $message['message'] ?? 'No message content';
                                        echo htmlspecialchars(substr($message_text, 0, 50)); 
                                        if (strlen($message_text) > 50) {
                                            echo '...';
                                        }
                                        ?>
                                    </p>
                                    <small>
                                        <?php 
                                        $message_date = $message['submitted_at'] ?? '';
                                        if (!empty($message_date)) {
                                            echo date('M j, Y g:i A', strtotime($message_date));
                                        } else {
                                            echo 'Recently';
                                        }
                                        ?>
                                    </small>
                                </div>
                                <span class="item-status status-<?php echo strtolower($message['status'] ?? 'unread'); ?>">
                                    <?php 
                                    $status = $message['status'] ?? 'unread';
                                    if ($status === 'unread') {
                                        echo 'Unread';
                                    } elseif ($status === 'read') {
                                        echo 'Read';
                                    } elseif ($status === 'replied') {
                                        echo 'Replied';
                                    } else {
                                        echo ucfirst($status);
                                    }
                                    ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="recent-item">
                            <div class="item-info">
                                <h4>No Recent Messages</h4>
                                <p>No messages to display at the moment.</p>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </main>

    <!-- Profile Modal -->
    <div id="profileModal" class="settings-modal">
        <div class="settings-content">
            <button class="settings-btn" id="settingsBtn" title="Profile Settings">
                        <i class="fas fa-user-cog"></i>
                    </button>
            
            <form id="profileForm" method="POST" action="admin_dashboard.php">
                <div class="settings-body">
                    <!-- Profile Information Display -->
                    <?php if (isset($admin_data) && !empty($admin_data)): ?>
                    <div class="profile-info">
                        <div class="info-item">
                            <span class="info-label">Full Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($admin_data['full_name'] ?? 'Not set'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($admin_data['email'] ?? 'Not set'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone:</span>
                            <span class="info-value"><?php echo htmlspecialchars($admin_data['phone'] ?? 'Not set'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Address:</span>
                            <span class="info-value"><?php echo htmlspecialchars($admin_data['address'] ?? 'Not set'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Birth Date:</span>
                            <span class="info-value">
                                <?php 
                                if (!empty($admin_data['birth_date'])) {
                                    echo date('d/m/Y', strtotime($admin_data['birth_date']));
                                } else {
                                    echo 'Not set';
                                }
                                ?>
                            </span>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        Admin data not available. Please refresh the page.
                    </div>
                    <?php endif; ?>

                    <!-- Edit Form (Hidden by default) -->
                    <div id="editForm" style="display: none;">
                        <div class="form-group">
                            <label for="adminName">Full Name</label>
                            <input type="text" id="adminName" name="full_name" 
                                   value="<?php echo htmlspecialchars($admin_data['full_name'] ?? ''); ?>" 
                                   class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="adminEmail">Email Address</label>
                            <input type="email" id="adminEmail" name="email" 
                                   value="<?php echo htmlspecialchars($admin_data['email'] ?? ''); ?>" 
                                   class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="adminPhone">Phone Number</label>
                            <input type="tel" id="adminPhone" name="phone" 
                                   value="<?php echo htmlspecialchars($admin_data['phone'] ?? ''); ?>"
                                   class="form-input" placeholder="Enter your phone number">
                        </div>
                        
                        <div class="form-group">
                            <label for="adminAddress">Address</label>
                            <textarea id="adminAddress" name="address" 
                                      class="form-input" 
                                      placeholder="Enter your address" 
                                      rows="3"><?php echo htmlspecialchars($admin_data['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="adminBirthDate">Birth Date</label>
                            <input type="date" id="adminBirthDate" name="birth_date" 
                                   value="<?php echo htmlspecialchars($admin_data['birth_date'] ?? ''); ?>"
                                   class="form-input">
                        </div>
                    </div>

                    <!-- Change Password Button -->
                    <button type="button" class="btn-change-password" id="changePasswordBtn">
                        <i class="fas fa-lock"></i> Change Password
                    </button>
                </div>
                
                <div class="settings-footer">
                    <button type="button" class="btn-secondary" id="closeProfile">Cancel</button>
                    <div class="action-buttons">
                        <button type="button" class="btn-edit" id="editProfile">Edit Profile</button>
                        <button type="submit" class="btn-primary" id="saveProfile" name="update_profile" style="display: none;">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div id="passwordModal" class="settings-modal">
        <div class="settings-content">
            <div class="settings-header">
                <h2><i class="fas fa-lock"></i> Change Password</h2>
            </div>
            
            <form id="passwordForm" method="POST" action="admin_dashboard.php">
                <div class="settings-body">
                    <div class="form-group">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword" name="current_password" 
                               class="form-input" placeholder="Enter current password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="new_password" 
                               class="form-input" placeholder="Enter new password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword" name="confirm_password" 
                               class="form-input" placeholder="Re-enter new password" required>
                    </div>
                    
                    <div class="password-requirements">
                        <small>
                            <i class="fas fa-info-circle"></i> 
                            Password must be at least 8 characters long
                        </small>
                    </div>
                </div>
                
                <div class="settings-footer">
                    <button type="button" class="btn-secondary" id="closePassword">Cancel</button>
                    <button type="submit" class="btn-primary" name="change_password">Change Password</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Alert Modal -->
    <div id="customAlertModal" class="custom-alert-modal">
        <div class="custom-alert-content">
            <div class="custom-alert-header">
                <h3 id="alertTitle">localhost says</h3>
            </div>
            <div class="custom-alert-body">
                <p id="alertMessage"></p>
            </div>
            <div class="custom-alert-footer">
                <button type="button" class="custom-alert-btn" id="closeAlert">OK</button>
            </div>
        </div>
    </div>

    <script>
        // Profile Modal Functionality
        const settingsBtn = document.getElementById('settingsBtn');
        const quickProfileBtn = document.getElementById('quickProfileBtn');
        const profileModal = document.getElementById('profileModal');
        const closeProfile = document.getElementById('closeProfile');
        const editProfile = document.getElementById('editProfile');
        const saveProfile = document.getElementById('saveProfile');
        const profileForm = document.getElementById('profileForm');
        const editForm = document.getElementById('editForm');
        const profileInfo = document.querySelector('.profile-info');
        
        // Password Modal Elements
        const changePasswordBtn = document.getElementById('changePasswordBtn');
        const passwordModal = document.getElementById('passwordModal');
        const closePassword = document.getElementById('closePassword');
        const passwordForm = document.getElementById('passwordForm');

        // Custom Alert Modal Elements
        const customAlertModal = document.getElementById('customAlertModal');
        const alertTitle = document.getElementById('alertTitle');
        const alertMessage = document.getElementById('alertMessage');
        const closeAlert = document.getElementById('closeAlert');

        // Show custom alert function
        function showAlert(title, message) {
            alertTitle.textContent = title;
            alertMessage.textContent = message;
            customAlertModal.style.display = 'block';
        }

        // Close custom alert
        function closeCustomAlert() {
            customAlertModal.style.display = 'none';
        }

        // Open profile modal
        function openProfileModal() {
            profileModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
            setEditMode(false);
        }

        // Close profile modal
        function closeProfileModal() {
            profileModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            setEditMode(false);
        }

        // Open password modal
        function openPasswordModal() {
            passwordModal.style.display = 'block';
            closeProfileModal();
        }

        // Close password modal
        function closePasswordModal() {
            passwordModal.style.display = 'none';
            document.getElementById('currentPassword').value = '';
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
        }

        // Set edit mode
        function setEditMode(isEdit) {
            if (isEdit) {
                profileInfo.style.display = 'none';
                editForm.style.display = 'block';
                changePasswordBtn.style.display = 'none';
                editProfile.style.display = 'none';
                saveProfile.style.display = 'block';
            } else {
                profileInfo.style.display = 'block';
                editForm.style.display = 'none';
                changePasswordBtn.style.display = 'block';
                editProfile.style.display = 'block';
                saveProfile.style.display = 'none';
            }
        }

        // Event listeners for profile modal
        settingsBtn.addEventListener('click', openProfileModal);
        quickProfileBtn.addEventListener('click', openProfileModal);
        closeProfile.addEventListener('click', closeProfileModal);
        editProfile.addEventListener('click', () => setEditMode(true));

        // Event listeners for password modal
        changePasswordBtn.addEventListener('click', openPasswordModal);
        closePassword.addEventListener('click', closePasswordModal);

        // Event listener for custom alert
        closeAlert.addEventListener('click', closeCustomAlert);

        // Enhanced form validation for password
        passwordForm.addEventListener('submit', function(e) {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Check if current password is entered
            if (!currentPassword) {
                e.preventDefault();
                showAlert('localhost says', 'Please enter your current password!');
                return;
            }
            
            // Check password length
            if (newPassword.length < 8) {
                e.preventDefault();
                showAlert('localhost says', 'New password must be at least 8 characters long!');
                return;
            }
            
            // Check if passwords match
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                showAlert('localhost says', 'New passwords do not match!');
                return;
            }
        });

        // Close modals when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === profileModal) {
                closeProfileModal();
            }
            if (event.target === passwordModal) {
                closePasswordModal();
            }
            if (event.target === customAlertModal) {
                closeCustomAlert();
            }
        });

        // Close modals with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeProfileModal();
                closePasswordModal();
                closeCustomAlert();
            }
        });

        // Simple animations for stat cards
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Trigger animations
            setTimeout(() => {
                statCards.forEach(card => {
                    card.style.opacity = '1';
                });
            }, 100);
        });

        // Add loading animation to quick action buttons
        document.querySelectorAll('.quick-action-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                }
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Real-time password validation with visual feedback
        const newPasswordInput = document.getElementById('newPassword');
        const confirmPasswordInput = document.getElementById('confirmPassword');

        if (newPasswordInput && confirmPasswordInput) {
            // Real-time validation for new password
            newPasswordInput.addEventListener('input', function() {
                const password = this.value;
                
                if (password.length === 0) {
                    this.style.borderColor = 'var(--border-color)';
                } else if (password.length < 8) {
                    this.style.borderColor = 'var(--warning-color)';
                } else {
                    this.style.borderColor = 'var(--success-color)';
                }
                
                // Also validate confirm password when new password changes
                validatePasswordMatch();
            });

            // Real-time validation for confirm password
            confirmPasswordInput.addEventListener('input', validatePasswordMatch);

            function validatePasswordMatch() {
                const newPassword = newPasswordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                
                if (confirmPassword.length === 0) {
                    confirmPasswordInput.style.borderColor = 'var(--border-color)';
                } else if (newPassword !== confirmPassword) {
                    confirmPasswordInput.style.borderColor = 'var(--error-color)';
                } else {
                    confirmPasswordInput.style.borderColor = 'var(--success-color)';
                }
            }
        }

        // Prevent form submission if there are validation errors
        profileForm.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = 'var(--error-color)';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showAlert('localhost says', 'Please fill all required fields!');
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
    </script>
</body>
</html>