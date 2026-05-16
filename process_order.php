<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    // Get form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $pickup_date = $_POST['pickup_date'] ?? '';
    $pickup_time = $_POST['pickup_time'] ?? '';
    $order_details = $_POST['order_details'] ?? '';
    $quantity = $_POST['quantity'] ?? 1;
    $total_amount = $_POST['total_amount'] ?? 0;
    
    // Calculate quantity and total from selected items if available
    $selected_items = json_decode($_POST['selected_items'] ?? '[]', true);
    if (!empty($selected_items)) {
        $calculated_quantity = 0;
        $calculated_total = 0;
        
        foreach ($selected_items as $item) {
            $calculated_quantity += $item['quantity'];
            $calculated_total += ($item['price'] * $item['quantity']);
        }
        
        // Use calculated values if they make sense
        if ($calculated_quantity > 0) {
            $quantity = $calculated_quantity;
            $total_amount = $calculated_total;
        }
    }
    
    // Generate order ID
    $order_id = 'BB' . date('YmdHis') . rand(100, 999);
    
    try {
        // UPDATED INSERT QUERY with quantity and total_amount
        $query = "INSERT INTO orders (
                    order_id, customer_name, email, phone, 
                    pickup_date, pickup_time, order_details, 
                    quantity, total_amount, order_date, order_time
                  ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE(), CURTIME())";
        
        $stmt = $db->prepare($query);
        $success = $stmt->execute([
            $order_id, $name, $email, $phone, $pickup_date, 
            $pickup_time, $order_details, $quantity, $total_amount
        ]);
        
        if ($success) {
            echo json_encode([
                'status' => 'success',
                'order_id' => $order_id,
                'message' => 'Order placed successfully!',
                'quantity' => $quantity,
                'total_amount' => $total_amount
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to save order to database.'
            ]);
        }
        
    } catch (PDOException $e) {
        error_log("Order Processing Error: " . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
}
?>