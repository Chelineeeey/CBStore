<?php
session_start();
require_once '../config/database.php';

// Check if logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get Statistics
$stats = [];

// Total Transactions
$query = "SELECT COUNT(*) as total FROM transactions";
$result = mysqli_query($conn, $query);
$stats['total_transactions'] = mysqli_fetch_assoc($result)['total'];

// Pending Transactions
$query = "SELECT COUNT(*) as total FROM transactions WHERE status = 'pending'";
$result = mysqli_query($conn, $query);
$stats['pending'] = mysqli_fetch_assoc($result)['total'];

// Completed Transactions
$query = "SELECT COUNT(*) as total FROM transactions WHERE status = 'completed'";
$result = mysqli_query($conn, $query);
$stats['completed'] = mysqli_fetch_assoc($result)['total'];

// Total Revenue
$query = "SELECT SUM(amount) as total FROM transactions WHERE status = 'completed'";
$result = mysqli_query($conn, $query);
$stats['revenue'] = mysqli_fetch_assoc($result)['total'] ?? 0;

// Recent Transactions
$query = "SELECT t.*, p.name as product_name 
          FROM transactions t 
          JOIN products p ON t.product_id = p.id 
          ORDER BY t.created_at DESC 
          LIMIT 10";
$recent_transactions = mysqli_query($conn, $query);

// Get all products
$query_products = "SELECT * FROM products ORDER BY robux_amount ASC";
$products = mysqli_query($conn, $query_products);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CB Top Up</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .admin-header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 1rem;
        }
        
        .table-container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table th {
            background: var(--dark);
            color: white;
            padding: 1rem;
            text-align: left;
        }
        
        table td {
            padding: 1rem;
            border-bottom: 1px solid #ddd;
        }
        
        table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-processing {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-small {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }
        
        .nav-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #ddd;
        }
        
        .nav-tab {
            padding: 1rem 2rem;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            font-weight: 600;
            color: #666;
            transition: all 0.3s;
        }
        
        .nav-tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <?php echo $_SESSION['admin_username']; ?>!</p>
            </div>
            <div>
                <a href="../index.php" class="btn" style="margin-right: 1rem;">Lihat Website</a>
                <a href="logout.php" class="btn btn-primary">Logout</a>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-value"><?php echo number_format($stats['total_transactions']); ?></div>
                <div class="stat-label">Total Transaksi</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-value"><?php echo number_format($stats['pending']); ?></div>
                <div class="stat-label">Pending</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-value"><?php echo number_format($stats['completed']); ?></div>
                <div class="stat-label">Selesai</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-value">Rp <?php echo number_format($stats['revenue'], 0, ',', '.'); ?></div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
        </div>
        
        <!-- Navigation Tabs -->
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showTab('transactions')">Transaksi</button>
            <button class="nav-tab" onclick="showTab('products')">Produk</button>
        </div>
        
        <!-- Transactions Tab -->
        <div id="transactions-tab" class="tab-content active">
            <div class="table-container">
                <h2 style="margin-bottom: 1.5rem;">Transaksi Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Username Roblox</th>
                            <th>Produk</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($transaction = mysqli_fetch_assoc($recent_transactions)): ?>
                            <tr>
                                <td><strong><?php echo $transaction['order_id']; ?></strong></td>
                                <td><?php echo $transaction['username_roblox']; ?></td>
                                <td><?php echo $transaction['product_name']; ?></td>
                                <td>Rp <?php echo number_format($transaction['amount'], 0, ',', '.'); ?></td>
                                <td><?php echo $transaction['payment_method']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $transaction['status']; ?>">
                                        <?php 
                                        $status_text = [
                                            'pending' => 'Pending',
                                            'processing' => 'Diproses',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan'
                                        ];
                                        echo $status_text[$transaction['status']];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($transaction['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if($transaction['status'] == 'pending'): ?>
                                            <button onclick="updateStatus('<?php echo $transaction['order_id']; ?>', 'processing')" 
                                                    class="btn btn-small" style="background: #3498db; color: white;">
                                                Proses
                                            </button>
                                        <?php endif; ?>
                                        
                                        <?php if($transaction['status'] == 'processing'): ?>
                                            <button onclick="updateStatus('<?php echo $transaction['order_id']; ?>', 'completed')" 
                                                    class="btn btn-small" style="background: #27ae60; color: white;">
                                                Selesai
                                            </button>
                                        <?php endif; ?>
                                        
                                        <?php if($transaction['status'] != 'completed' && $transaction['status'] != 'cancelled'): ?>
                                            <button onclick="updateStatus('<?php echo $transaction['order_id']; ?>', 'cancelled')" 
                                                    class="btn btn-small" style="background: #e74c3c; color: white;">
                                                Batal
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Products Tab -->
        <div id="products-tab" class="tab-content">
            <div class="table-container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h2>Manajemen Produk</h2>
                    <button onclick="showAddProduct()" class="btn btn-primary">+ Tambah Produk</button>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Robux</th>
                            <th>Harga</th>
                            <th>Diskon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($product = mysqli_fetch_assoc($products)): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td><strong><?php echo $product['name']; ?></strong></td>
                                <td><?php echo number_format($product['robux_amount']); ?> Robux</td>
                                <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td><?php echo $product['discount']; ?>%</td>
                                <td>
                                    <span class="status-badge <?php echo $product['status'] == 'active' ? 'status-completed' : 'status-cancelled'; ?>">
                                        <?php echo $product['status'] == 'active' ? 'Aktif' : 'Nonaktif'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button onclick="editProduct(<?php echo $product['id']; ?>)" class="btn btn-small">Edit</button>
                                        <button onclick="toggleProductStatus(<?php echo $product['id']; ?>, '<?php echo $product['status']; ?>')" 
                                                class="btn btn-small" style="background: #f39c12; color: white;">
                                            <?php echo $product['status'] == 'active' ? 'Nonaktifkan' : 'Aktifkan'; ?>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all nav tabs
            document.querySelectorAll('.nav-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
        }
        
        function updateStatus(orderId, newStatus) {
            if (confirm('Apakah Anda yakin ingin mengubah status pesanan ini?')) {
                fetch('update_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `order_id=${orderId}&status=${newStatus}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Status berhasil diupdate!');
                        location.reload();
                    } else {
                        alert(data.message || 'Gagal mengupdate status');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }
        
        function toggleProductStatus(productId, currentStatus) {
            const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
            
            fetch('toggle_product.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Status produk berhasil diupdate!');
                    location.reload();
                } else {
                    alert(data.message || 'Gagal mengupdate status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }
        
        function showAddProduct() {
            alert('Fitur tambah produk akan segera hadir! Untuk saat ini, Anda bisa menambahkan produk melalui database.');
        }
        
        function editProduct(productId) {
            alert('Fitur edit produk akan segera hadir! Untuk saat ini, Anda bisa mengedit produk melalui database.');
        }
    </script>
</body>
</html>
