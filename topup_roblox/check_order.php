<?php
require_once 'config/database.php';

header('Content-Type: application/json');

if (isset($_GET['order_id'])) {
    $order_id = mysqli_real_escape_string($conn, $_GET['order_id']);
    
    $query = "SELECT t.*, p.name as product_name, p.robux_amount 
              FROM transactions t 
              JOIN products p ON t.product_id = p.id 
              WHERE t.order_id = '$order_id'";
    
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $order = mysqli_fetch_assoc($result);
        
        echo json_encode([
            'success' => true,
            'order' => [
                'order_id' => $order['order_id'],
                'username_roblox' => $order['username_roblox'],
                'product_name' => $order['product_name'],
                'robux_amount' => $order['robux_amount'],
                'amount' => $order['amount'],
                'payment_method' => $order['payment_method'],
                'status' => $order['status'],
                'created_at' => date('d/m/Y H:i', strtotime($order['created_at']))
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Pesanan tidak ditemukan'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Order ID tidak valid'
    ]);
}
?>
