<?php
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $username_roblox = mysqli_real_escape_string($conn, $_POST['username_roblox']);
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Get Product Info
    $query = "SELECT * FROM products WHERE id = '$product_id' AND status = 'active'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        
        // Gunakan harga yang sudah dipotong diskon (price sudah final)
        $amount = $product['price'];
        
        // Insert Transaction
        $insert_query = "INSERT INTO transactions 
                        (order_id, user_id, username_roblox, product_id, amount, payment_method, status) 
                        VALUES 
                        ('$order_id', '$user_id', '$username_roblox', '$product_id', '$amount', '$payment_method', 'pending')";
        
        if (mysqli_query($conn, $insert_query)) {
            echo json_encode([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat',
                'order' => [
                    'order_id' => $order_id,
                    'username_roblox' => $username_roblox,
                    'product_name' => $product['name'],
                    'amount' => $amount,
                    'payment_method' => $payment_method
                ]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal membuat pesanan: ' . mysqli_error($conn)
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Produk tidak ditemukan'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Metode request tidak valid'
    ]);
}
?>
