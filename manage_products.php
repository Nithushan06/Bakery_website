<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Handle product actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new product
    if (isset($_POST['add_product'])) {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $category = $_POST['category'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        // Image upload handling
        $image_path = '';
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
            $upload_dir = '../assets/products/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
            
            if (in_array($file_extension, $allowed_types)) {
                $filename = uniqid() . '.' . $file_extension;
                $target_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_path)) {
                    $image_path = 'assets/products/' . $filename;
                }
            }
        }
        
        try {
            $query = "INSERT INTO products (name, description, price, category, image_path, is_available) 
                      VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            $stmt->execute([$name, $description, $price, $category, $image_path, $is_available]);
            
            $_SESSION['success_msg'] = "✅ Product added successfully!";
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "❌ Error adding product: " . $e->getMessage();
        }
    }
    
    // Update product
    elseif (isset($_POST['update_product'])) {
        $product_id = $_POST['product_id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $category = $_POST['category'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        try {
            // Image upload handling for update
            if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
                $upload_dir = '../assets/products/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
                
                if (in_array($file_extension, $allowed_types)) {
                    $filename = uniqid() . '.' . $file_extension;
                    $target_path = $upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_path)) {
                        $image_path = 'assets/products/' . $filename;
                        $query = "UPDATE products SET name=?, description=?, price=?, category=?, image_path=?, is_available=? WHERE id=?";
                        $stmt = $db->prepare($query);
                        $stmt->execute([$name, $description, $price, $category, $image_path, $is_available, $product_id]);
                    } else {
                        throw new Exception("Failed to upload image");
                    }
                } else {
                    throw new Exception("Invalid file type. Allowed: JPG, PNG, GIF, WEBP");
                }
            } else {
                // No new image, update without image
                $query = "UPDATE products SET name=?, description=?, price=?, category=?, is_available=? WHERE id=?";
                $stmt = $db->prepare($query);
                $stmt->execute([$name, $description, $price, $category, $is_available, $product_id]);
            }
            
            $_SESSION['success_msg'] = "✅ Product updated successfully!";
        } catch (Exception $e) {
            $_SESSION['error_msg'] = "❌ Error updating product: " . $e->getMessage();
        }
    }
    
    // Delete product
    elseif (isset($_POST['delete_product'])) {
        $product_id = $_POST['product_id'];
        
        try {
            $query = "DELETE FROM products WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$product_id]);
            
            $_SESSION['success_msg'] = "✅ Product deleted successfully!";
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "❌ Error deleting product: " . $e->getMessage();
        }
    }
    
    // Toggle availability
    elseif (isset($_POST['toggle_availability'])) {
        $product_id = $_POST['product_id'];
        
        try {
            // Get current status safely
            $query = "SELECT is_available FROM products WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$product_id]);
            $current = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($current) {
                $new_status = $current['is_available'] ? 0 : 1;
                
                $query = "UPDATE products SET is_available = ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$new_status, $product_id]);
                
                $_SESSION['success_msg'] = "✅ Product availability updated!";
            }
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "❌ Error updating availability: " . $e->getMessage();
        }
    }
    
    header("Location: manage_products.php");
    exit();
}

// Get selected category from URL or default to 'All'
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'All';

// Get all products with category filter
try {
    if ($selected_category === 'All') {
        $query = "SELECT * FROM products ORDER BY created_at DESC";
        $stmt = $db->query($query);
    } else {
        $query = "SELECT * FROM products WHERE category = ? ORDER BY created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute([$selected_category]);
    }
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $products = [];
    $_SESSION['error_msg'] = "❌ Error loading products: " . $e->getMessage();
}

// Get product categories
$categories = ['Breads', 'Cakes', 'Pastries'];

// Get product counts for each category
try {
    $count_query = "SELECT category, COUNT(*) as count FROM products GROUP BY category";
    $count_stmt = $db->query($count_query);
    $category_counts = $count_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Convert to associative array for easy access
    $counts = [];
    foreach ($category_counts as $count) {
        $counts[$count['category']] = $count['count'];
    }
    
    // Get total count
    $total_count = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
} catch (PDOException $e) {
    $counts = [];
    $total_count = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Baker Best</title>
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
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-family: 'Inter', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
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
        
        .btn-primary {
            background: var(--gradient-primary);
            color: var(--bg-primary);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.3);
        }
        
        /* Category Filter Styles */
        .category-filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .category-filter-btn {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }
        
        .category-filter-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            transition: left 0.3s ease;
            z-index: -1;
        }
        
        .category-filter-btn:hover {
            color: var(--bg-primary);
            border-color: transparent;
        }
        
        .category-filter-btn:hover::before {
            left: 0;
        }
        
        .category-filter-btn.active {
            background: var(--gradient-primary);
            color: var(--bg-primary);
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
        }
        
        .category-count {
            background: rgba(0, 0, 0, 0.3);
            color: var(--bg-primary);
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 4px;
        }
        
        .category-filter-btn.active .category-count {
            background: rgba(0, 0, 0, 0.5);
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
        
        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .product-card {
            background-color: var(--bg-card);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-color);
            transition: all 0.4s ease;
            position: relative;
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.6s ease-out;
        }
        
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 16px 16px 0 0;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow);
            border-color: var(--accent-primary);
        }
        
        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.4s ease;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-details {
            padding: 1.5rem;
        }
        
        .product-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }
        
        .product-category {
            display: inline-block;
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--accent-primary);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.75rem;
            border: 1px solid var(--accent-primary);
            transition: all 0.3s ease;
        }
        
        .product-card:hover .product-category {
            background-color: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }
        
        .product-description {
            color: var(--text-secondary);
            margin-bottom: 1rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--accent-primary);
            margin-bottom: 1rem;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }
        
        .product-status {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        
        .status-available {
            background-color: rgba(0, 255, 136, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(0, 255, 136, 0.3);
        }
        
        .status-unavailable {
            background-color: rgba(255, 68, 68, 0.1);
            color: var(--error-color);
            border: 1px solid rgba(255, 68, 68, 0.3);
        }
        
        .product-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }
        
        .btn-success {
            background-color: var(--success-color);
            color: var(--bg-primary);
        }
        
        .btn-success:hover {
            background-color: #00CC70;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 255, 136, 0.4);
        }
        
        .delete-btn {
            background-color: var(--error-color);
            color: white;
        }
        
        .delete-btn:hover {
            background-color: #CC0000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 68, 68, 0.4);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
            background-color: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-card);
            backdrop-filter: blur(10px);
            grid-column: 1 / -1;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }
        
        /* Modal Styles */
        .modal {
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
        
        .modal-content {
            background-color: var(--bg-card);
            margin: 2% auto;
            padding: 0;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            position: relative;
            animation: scaleIn 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            font-size: 1.5rem;
            font-weight: 600;
            flex-shrink: 0;
            background: var(--gradient-black);
        }
        
        .modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 0;
        }
        
        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            flex-shrink: 0;
            background-color: var(--bg-surface);
        }
        
        /* Custom scrollbar */
        .modal-body::-webkit-scrollbar {
            width: 6px;
        }
        
        .modal-body::-webkit-scrollbar-track {
            background: var(--border-color);
            border-radius: 3px;
        }
        
        .modal-body::-webkit-scrollbar-thumb {
            background: var(--accent-primary);
            border-radius: 3px;
        }
        
        .modal-body::-webkit-scrollbar-thumb:hover {
            background: var(--accent-secondary);
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .close {
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-secondary);
            transition: color 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .close:hover {
            color: var(--error-color);
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }
        
        /* Form Styles - FIXED VERSION */
        .form-group {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .form-group:last-of-type {
            border-bottom: none;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: var(--bg-surface);
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        
        /* FIX: Ensure dropdown options have proper contrast */
        .form-group select option {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            padding: 10px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent-primary);
            background-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: var(--text-secondary);
            opacity: 0.7;
        }
        
        .form-group small {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: block;
        }
        
        .checkbox-label {
            border-bottom: none !important;
        }
        
        .checkbox-label label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }
        
        .checkbox-label input[type="checkbox"] {
            width: auto;
            transform: scale(1.2);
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
            transform: translateY(-2px);
        }
        
        /* ========== FIXED CONFIRMATION MODAL STYLES ========== */
        .confirmation-modal {
            display: none;
            position: fixed;
            z-index: 1001;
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
            margin: 5% auto;
            border-radius: 16px;
            width: 90%;
            max-width: 450px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            overflow: hidden;
            position: relative;
            top: -50px;
            animation: scaleIn 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .confirmation-header {
            background: var(--gradient-danger);
            color: var(--bg-primary);
            padding: 1.5rem;
            text-align: center;
        }
        
        .confirmation-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .confirmation-body {
            padding: 2rem;
            text-align: center;
        }
        
        .confirmation-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .confirmation-message {
            color: var(--text-primary);
            margin-bottom: 1rem;
            font-size: 1.2rem;
            font-weight: 500;
            line-height: 1.5;
        }
        
        .confirmation-product-name {
            color: var(--accent-primary);
            font-weight: 600;
            font-size: 1.3rem;
            margin: 0.5rem 0;
            display: block;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem;
            border-radius: 6px;
            border: 1px solid var(--accent-primary);
        }
        
        .confirmation-warning {
            color: var(--error-color);
            font-weight: 600;
            margin-bottom: 2rem;
            font-size: 1.1rem;
            background: rgba(255, 68, 68, 0.1);
            padding: 0.75rem;
            border-radius: 6px;
            border: 1px solid var(--error-color);
        }
        
        .confirmation-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .btn-cancel {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .btn-cancel:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
            transform: translateY(-2px);
        }
        
        .btn-confirm-delete {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(255, 68, 68, 0.3);
        }
        
        .btn-confirm-delete:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 20px rgba(255, 68, 68, 0.5);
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
            
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .admin-info {
                gap: 1rem;
            }
            
            .admin-name {
                display: none;
            }
            
            .modal-content {
                margin: 5% auto;
                width: 95%;
                max-height: 85vh;
            }
            
            .modal-body {
                padding: 1.5rem;
                max-height: calc(85vh - 160px);
            }
            
            .confirmation-content {
                margin: 10% auto;
                top: -30px;
            }
            
            .confirmation-actions {
                flex-direction: column;
            }
            
            .category-filters {
                gap: 0.5rem;
            }
            
            .category-filter-btn {
                padding: 10px 16px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .modal-content {
                margin: 2% auto;
                width: 98%;
            }
            
            .modal-body {
                padding: 1rem;
            }
            
            .modal-footer {
                padding: 1rem;
                flex-direction: column;
            }
            
            .modal-footer button {
                width: 100%;
            }
            
            .confirmation-content {
                margin: 5% auto;
                top: -20px;
                width: 95%;
            }
            
            .confirmation-body {
                padding: 1.5rem;
            }
            
            .category-filters {
                justify-content: center;
            }
            
            .category-filter-btn {
                flex: 1;
                min-width: 100px;
                justify-content: center;
                text-align: center;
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
                <li><a href="manage_messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="manage_products.php" class="active"><i class="fas fa-cookie-bite"></i> Products</a></li>
            </ul>
        </div>
    </nav>
    
    <main class="dashboard-main">
        <div class="page-header">
            <h1 class="page-title">Manage Products</h1>
            <button class="btn-primary" id="addProductBtn">
                <i class="fas fa-plus"></i> Add New Product
            </button>
        </div>

        <!-- Category Filter Buttons -->
        <div class="category-filters">
            <a href="?category=All" class="category-filter-btn <?php echo $selected_category === 'All' ? 'active' : ''; ?>">
                <i class="fas fa-layer-group"></i> All Products
                <span class="category-count"><?php echo $total_count; ?></span>
            </a>
            <a href="?category=Breads" class="category-filter-btn <?php echo $selected_category === 'Breads' ? 'active' : ''; ?>">
                <i class="fas fa-bread-slice"></i> Breads
                <span class="category-count"><?php echo $counts['Breads'] ?? 0; ?></span>
            </a>
            <a href="?category=Cakes" class="category-filter-btn <?php echo $selected_category === 'Cakes' ? 'active' : ''; ?>">
                <i class="fas fa-birthday-cake"></i> Cakes
                <span class="category-count"><?php echo $counts['Cakes'] ?? 0; ?></span>
            </a>
            <a href="?category=Pastries" class="category-filter-btn <?php echo $selected_category === 'Pastries' ? 'active' : ''; ?>">
                <i class="fas fa-cookie"></i> Pastries
                <span class="category-count"><?php echo $counts['Pastries'] ?? 0; ?></span>
            </a>
        </div>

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

        <!-- Products Grid -->
        <div class="products-grid">
            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <h3>No Products Found</h3>
                    <p>
                        <?php if ($selected_category === 'All'): ?>
                            No products have been added yet. Get started by adding your first product!
                        <?php else: ?>
                            No products found in the <?php echo $selected_category; ?> category.
                        <?php endif; ?>
                    </p>
                    <button class="btn-primary" id="addFirstProductBtn" style="margin-top: 20px;">
                        <i class="fas fa-plus"></i> Add New Product
                    </button>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img src="<?php echo !empty($product['image_path']) ? '../' . $product['image_path'] : '../assets/placeholder-product.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="product-image"
                         onerror="this.src='../assets/placeholder-product.jpg'">
                    <div class="product-details">
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                        <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                        <div class="product-price">LKR <?php echo number_format($product['price'], 2); ?></div>
                        <span class="product-status status-<?php echo $product['is_available'] ? 'available' : 'unavailable'; ?>">
                            <?php echo $product['is_available'] ? 'Available' : 'Unavailable'; ?>
                        </span>
                        <div class="product-actions">
                            <button class="btn-primary btn-sm edit-product" 
                                    data-id="<?php echo $product['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                    data-description="<?php echo htmlspecialchars($product['description']); ?>"
                                    data-price="<?php echo $product['price']; ?>"
                                    data-category="<?php echo $product['category']; ?>"
                                    data-available="<?php echo $product['is_available']; ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" name="toggle_availability" class="btn-success btn-sm">
                                    <i class="fas fa-toggle-<?php echo $product['is_available'] ? 'on' : 'off'; ?>"></i>
                                    <?php echo $product['is_available'] ? 'Make Unavailable' : 'Make Available'; ?>
                                </button>
                            </form>
                            <button type="button" class="delete-btn btn-sm delete-product-btn" 
                                    data-id="<?php echo $product['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($product['name']); ?>">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- ========== FIXED CONFIRMATION MODAL ========== -->
        <div id="confirmationModal" class="confirmation-modal">
            <div class="confirmation-content">
                <div class="confirmation-header">
                    <h3>⚠️ Confirm Deletion</h3>
                </div>
                <div class="confirmation-body">
                    <div class="confirmation-icon">🗑️</div>
                    <p class="confirmation-message">
                        Are you sure you want to delete this product?
                    </p>
                    <span class="confirmation-product-name" id="confirmationProductName">
                        Product Name
                    </span>
                    <p class="confirmation-warning" id="confirmationWarning">
                        This action cannot be undone!
                    </p>
                    <div class="confirmation-actions">
                        <button type="button" class="btn-cancel" id="cancelDelete">Cancel</button>
                        <form method="POST" id="deleteForm" style="display: inline;">
                            <input type="hidden" name="product_id" id="deleteProductId">
                            <button type="submit" name="delete_product" class="btn-confirm-delete">
                                Yes, Delete It
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Product Modal -->
        <div id="addProductModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-header">
                    <h2>Add New Product</h2>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data" id="addProductForm">
                        <div class="form-group">
                            <label for="name">Product Name *</label>
                            <input type="text" id="name" name="name" required placeholder="Enter product name">
                        </div>
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" required placeholder="Enter product description"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="price">Price (LKR) *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Breads" <?php echo $selected_category === 'Breads' ? 'selected' : ''; ?>>Breads</option>
                                <option value="Cakes" <?php echo $selected_category === 'Cakes' ? 'selected' : ''; ?>>Cakes</option>
                                <option value="Pastries" <?php echo $selected_category === 'Pastries' ? 'selected' : ''; ?>>Pastries</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="product_image">Product Image</label>
                            <input type="file" id="product_image" name="product_image" accept="image/*">
                            <small>Supported formats: JPG, PNG, GIF, WEBP</small>
                        </div>
                        <div class="form-group checkbox-label">
                            <label>
                                <input type="checkbox" name="is_available" checked> 
                                Available for sale
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModals()">Cancel</button>
                    <button type="submit" name="add_product" class="btn-primary" form="addProductForm">Add Product</button>
                </div>
            </div>
        </div>

        <!-- Edit Product Modal -->
        <div id="editProductModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div class="modal-header">
                    <h2>Edit Product</h2>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data" id="editProductForm">
                        <input type="hidden" id="edit_product_id" name="product_id">
                        <div class="form-group">
                            <label for="edit_name">Product Name *</label>
                            <input type="text" id="edit_name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_description">Description *</label>
                            <textarea id="edit_description" name="description" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="edit_price">Price (LKR) *</label>
                            <input type="number" id="edit_price" name="price" step="0.01" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_category">Category *</label>
                            <select id="edit_category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Breads">Breads</option>
                                <option value="Cakes">Cakes</option>
                                <option value="Pastries">Pastries</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_product_image">Product Image</label>
                            <input type="file" id="edit_product_image" name="product_image" accept="image/*">
                            <small>Leave empty to keep current image</small>
                        </div>
                        <div class="form-group checkbox-label">
                            <label>
                                <input type="checkbox" id="edit_is_available" name="is_available"> 
                                Available for sale
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModals()">Cancel</button>
                    <button type="submit" name="update_product" class="btn-primary" form="editProductForm">Update Product</button>
                </div>
            </div>
        </div>
    </main>

    <script>
        // ==================== FIXED CUSTOM CONFIRMATION MODAL ====================
        const confirmationModal = document.getElementById('confirmationModal');
        const confirmationProductName = document.getElementById('confirmationProductName');
        const deleteProductId = document.getElementById('deleteProductId');
        const deleteForm = document.getElementById('deleteForm');
        const cancelDeleteBtn = document.getElementById('cancelDelete');

        // Delete button click handler
        document.querySelectorAll('.delete-product-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                const productName = this.getAttribute('data-name');
                
                // Set confirmation message with better formatting
                confirmationProductName.textContent = `"${productName}"`;
                
                // Set product ID in hidden field
                deleteProductId.value = productId;
                
                // Show confirmation modal
                confirmationModal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });
        });

        // Close confirmation modal
        function closeConfirmationModal() {
            confirmationModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Cancel delete
        cancelDeleteBtn.addEventListener('click', closeConfirmationModal);

        // Close modal when clicking outside
        window.addEventListener('click', (event) => {
            if (event.target === confirmationModal) {
                closeConfirmationModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeConfirmationModal();
            }
        });

        // Set current product ID when opening edit modal
        function openEditModal(btn) {
            const productId = btn.getAttribute('data-id');
            
            const productName = btn.getAttribute('data-name');
            const productDescription = btn.getAttribute('data-description');
            const productPrice = btn.getAttribute('data-price');
            const productCategory = btn.getAttribute('data-category');
            const productAvailable = btn.getAttribute('data-available');

            document.getElementById('edit_product_id').value = productId;
            document.getElementById('edit_name').value = productName;
            document.getElementById('edit_description').value = productDescription;
            document.getElementById('edit_price').value = productPrice;
            document.getElementById('edit_category').value = productCategory;
            document.getElementById('edit_is_available').checked = productAvailable === '1';

            editModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        // ==================== EXISTING MODAL FUNCTIONALITY ====================
        const addModal = document.getElementById('addProductModal');
        const editModal = document.getElementById('editProductModal');
        const addBtn = document.getElementById('addProductBtn');
        const addFirstBtn = document.getElementById('addFirstProductBtn');
        const closeBtns = document.querySelectorAll('.close');
        const editBtns = document.querySelectorAll('.edit-product');

        // Open Add Modal
        function openAddModal() {
            addModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        // Close Modals
        function closeModals() {
            addModal.style.display = 'none';
            editModal.style.display = 'none';
            confirmationModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Event Listeners
        if (addBtn) addBtn.addEventListener('click', openAddModal);
        if (addFirstBtn) addFirstBtn.addEventListener('click', openAddModal);

        editBtns.forEach(btn => {
            btn.addEventListener('click', () => openEditModal(btn));
        });

        closeBtns.forEach(btn => {
            btn.addEventListener('click', closeModals);
        });

        // Close modal when clicking outside
        window.addEventListener('click', (event) => {
            if (event.target === addModal || event.target === editModal) {
                closeModals();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeModals();
                closeConfirmationModal();
            }
        });

        // Form validation
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const price = this.querySelector('input[name="price"]');
                const name = this.querySelector('input[name="name"]');
                
                if (price && parseFloat(price.value) < 0) {
                    e.preventDefault();
                    alert('❌ Price cannot be negative');
                    price.focus();
                    return;
                }
                
                if (name && name.value.trim().length < 2) {
                    e.preventDefault();
                    alert('❌ Product name must be at least 2 characters long');
                    name.focus();
                    return;
                }
                
                // Add loading state
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.textContent = 'Please Wait...';
                    submitBtn.classList.add('loading');
                }
            });
        });

        // Image preview (optional enhancement)
        const imageInputs = document.querySelectorAll('input[type="file"]');
        imageInputs.forEach(input => {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const maxSize = 5 * 1024 * 1024; // 5MB
                    if (file.size > maxSize) {
                        alert('❌ Image size must be less than 5MB');
                        this.value = '';
                    }
                }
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