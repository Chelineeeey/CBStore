<?php
require_once 'config/database.php';

// Get Products
$query = "SELECT * FROM products WHERE status = 'active' ORDER BY robux_amount ASC";
$products = mysqli_query($conn, $query);

// Get Payment Methods
$query_payment = "SELECT * FROM payment_methods WHERE status = 'active'";
$payment_methods = mysqli_query($conn, $query_payment);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CB Top Up - Top Up Robux Cepat & Terpercaya</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">
                🎮 CB Top Up
            </a>
            <ul class="nav-links">
                <li><a href="#products">Produk</a></li>
                <li><a href="#" onclick="showModal('checkOrderModal'); return false;">Cek Pesanan</a></li>
                <li><a href="admin/login.php">Admin</a></li>
            </ul>
        </nav>
    </header>

    <!-- Main Container -->
    <div class="container">
        <!-- Hero Section -->
        <section class="hero">
            <h1>🎮 CB Top Up - Robux Mudah & Cepat!</h1>
            <p>Dapatkan Robux untuk akun Roblox kamu dengan harga terbaik dan proses tercepat</p>
            <div style="margin-top: 2rem;">
                <span style="display: inline-block; margin: 0 1rem;">✅ Proses Instan</span>
                <span style="display: inline-block; margin: 0 1rem;">✅ Harga Terjangkau</span>
                <span style="display: inline-block; margin: 0 1rem;">✅ 100% Aman</span>
            </div>
        </section>

        <!-- Products Section -->
        <section class="products-section" id="products">
            <h2 class="section-title">Pilih Paket Robux</h2>
            
            <div class="products-grid">
                <?php while($product = mysqli_fetch_assoc($products)): ?>
                    <?php
                        // price = harga setelah diskon (harga final)
                        // original_price = harga sebelum diskon (untuk ditampilkan dicoret)
                        $final_price = $product['price'];
                        $original_price = $product['original_price'];
                    ?>
                    <div class="product-card" onclick="selectProduct(<?php echo $product['id']; ?>)">
                        <?php if($product['discount'] > 0): ?>
                            <div class="discount-badge">-<?php echo $product['discount']; ?>%</div>
                        <?php endif; ?>
                        
                        <h3><?php echo $product['name']; ?></h3>
                        <div class="robux-amount">
                            💎 <?php echo number_format($product['robux_amount']); ?>
                        </div>
                        
                        <div class="price">
                            <?php if($product['discount'] > 0 && $original_price): ?>
                                <span class="original-price">Rp <?php echo number_format($original_price, 0, ',', '.'); ?></span>
                            <?php endif; ?>
                            <strong>Rp <?php echo number_format($final_price, 0, ',', '.'); ?></strong>
                        </div>
                        
                        <p><?php echo $product['description']; ?></p>
                        
                        <button class="btn">Beli Sekarang</button>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <!-- Price List Section -->
        <section class="products-section">
            <h2 class="section-title">📋 Daftar Harga Robux</h2>
            
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <th style="padding: 1rem; text-align: left; border: 1px solid #ddd;">Paket</th>
                            <th style="padding: 1rem; text-align: center; border: 1px solid #ddd;">Jumlah Robux</th>
                            <th style="padding: 1rem; text-align: right; border: 1px solid #ddd;">Harga Normal</th>
                            <th style="padding: 1rem; text-align: center; border: 1px solid #ddd;">Diskon</th>
                            <th style="padding: 1rem; text-align: right; border: 1px solid #ddd;">Harga Promo</th>
                            <th style="padding: 1rem; text-align: right; border: 1px solid #ddd;">Hemat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($products, 0); // Reset pointer
                        while($product = mysqli_fetch_assoc($products)): 
                            $final_price = $product['price'];
                            $original_price = $product['original_price'] ?: $product['price'];
                            $saving = $original_price - $final_price;
                        ?>
                            <tr style="background: white; border-bottom: 1px solid #ddd;">
                                <td style="padding: 1rem; font-weight: bold; border: 1px solid #ddd;">
                                    <?php echo $product['name']; ?>
                                </td>
                                <td style="padding: 1rem; text-align: center; border: 1px solid #ddd;">
                                    <strong style="color: #764ba2;">💎 <?php echo number_format($product['robux_amount']); ?></strong>
                                </td>
                                <td style="padding: 1rem; text-align: right; border: 1px solid #ddd;">
                                    <?php if($product['discount'] > 0): ?>
                                        <span style="text-decoration: line-through; color: #999;">
                                            Rp <?php echo number_format($original_price, 0, ',', '.'); ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #666;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 1rem; text-align: center; border: 1px solid #ddd;">
                                    <?php if($product['discount'] > 0): ?>
                                        <span style="background: #e74c3c; color: white; padding: 0.3rem 0.8rem; border-radius: 15px; font-weight: bold; font-size: 0.9rem;">
                                            -<?php echo $product['discount']; ?>%
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #999;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 1rem; text-align: right; border: 1px solid #ddd;">
                                    <strong style="color: #27ae60; font-size: 1.1rem;">
                                        Rp <?php echo number_format($final_price, 0, ',', '.'); ?>
                                    </strong>
                                </td>
                                <td style="padding: 1rem; text-align: right; border: 1px solid #ddd;">
                                    <?php if($saving > 0): ?>
                                        <span style="color: #e74c3c; font-weight: bold;">
                                            Rp <?php echo number_format($saving, 0, ',', '.'); ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #999;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 2rem; padding: 1.5rem; background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%); border-radius: 15px; color: white; text-align: center;">
                <h3 style="margin-bottom: 1rem;">💡 Semakin Banyak Beli, Semakin Hemat!</h3>
                <p style="font-size: 1.1rem;">Dapatkan diskon hingga <strong>25%</strong> untuk pembelian paket besar</p>
            </div>
        </section>

        <!-- How to Order Section -->
        <section class="products-section">
            <h2 class="section-title">Cara Pemesanan</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; text-align: center;">
                <div>
                    <div style="font-size: 3rem; margin-bottom: 1rem;">1️⃣</div>
                    <h3>Pilih Paket</h3>
                    <p>Pilih paket Robux yang sesuai dengan kebutuhan kamu</p>
                </div>
                <div>
                    <div style="font-size: 3rem; margin-bottom: 1rem;">2️⃣</div>
                    <h3>Isi Data</h3>
                    <p>Masukkan username Roblox dan pilih metode pembayaran</p>
                </div>
                <div>
                    <div style="font-size: 3rem; margin-bottom: 1rem;">3️⃣</div>
                    <h3>Bayar</h3>
                    <p>Lakukan pembayaran sesuai metode yang dipilih</p>
                </div>
                <div>
                    <div style="font-size: 3rem; margin-bottom: 1rem;">4️⃣</div>
                    <h3>Selesai</h3>
                    <p>Robux akan masuk ke akun kamu dalam waktu singkat</p>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 CB Top Up. All Rights Reserved.</p>
        <p>Layanan Top Up Robux Terpercaya di Indonesia</p>
    </footer>

    <!-- Order Modal -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('orderModal')">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: var(--dark);">Form Pemesanan</h2>
            
            <div style="background: #f8f9fa; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
                <h3 id="modal-product-name" style="color: var(--primary);"></h3>
                <p id="modal-robux-amount" style="font-size: 1.5rem; font-weight: bold; margin: 0.5rem 0;"></p>
                <p id="modal-price" style="font-size: 1.3rem; color: var(--success);"></p>
            </div>
            
            <form onsubmit="submitOrder(event)">
                <input type="hidden" id="product-id-input" name="product_id">
                <input type="hidden" id="payment-method-input" name="payment_method">
                
                <div class="form-group">
                    <label for="user-id">User ID Roblox *</label>
                    <input type="text" id="user-id" name="user_id" required placeholder="Masukkan User ID Roblox">
                    <small style="color: #666;">Contoh: 1234567890</small>
                </div>
                
                <div class="form-group">
                    <label for="username-roblox">Username Roblox *</label>
                    <input type="text" id="username-roblox" name="username_roblox" required placeholder="Masukkan Username Roblox">
                    <small style="color: #666;">Pastikan username benar!</small>
                </div>
                
                <div class="form-group">
                    <label>Pilih Metode Pembayaran *</label>
                    <div class="payment-methods">
                        <?php 
                        mysqli_data_seek($payment_methods, 0);
                        while($payment = mysqli_fetch_assoc($payment_methods)): 
                        ?>
                            <div class="payment-method" onclick="selectPaymentMethod(this, <?php echo $payment['id']; ?>, '<?php echo $payment['name']; ?>')">
                                <div style="font-size: 2rem; margin-bottom: 0.5rem;">
                                    <?php 
                                    $icons = [
                                        'BCA' => '🏦',
                                        'Mandiri' => '🏦',
                                        'BRI' => '🏦',
                                        'OVO' => '💳',
                                        'DANA' => '💰',
                                        'GoPay' => '🟢',
                                        'QRIS' => '📱'
                                    ];
                                    echo $icons[$payment['name']] ?? '💳';
                                    ?>
                                </div>
                                <strong><?php echo $payment['name']; ?></strong>
                                <?php if($payment['type'] == 'bank'): ?>
                                    <small style="display: block; margin-top: 0.3rem; color: #666;">
                                        <?php echo substr($payment['account_number'], 0, 4); ?>***
                                    </small>
                                <?php elseif($payment['type'] == 'qris'): ?>
                                    <small style="display: block; margin-top: 0.3rem; color: #666; font-weight: bold;">
                                        Scan QR
                                    </small>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                    Buat Pesanan
                </button>
            </form>
        </div>
    </div>

    <!-- Check Order Modal -->
    <div id="checkOrderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('checkOrderModal')">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: var(--dark);">Cek Status Pesanan</h2>
            
            <div class="form-group">
                <label for="check-order-id">Order ID</label>
                <input type="text" id="check-order-id" placeholder="Masukkan Order ID (contoh: RBX20240210001)">
            </div>
            
            <button onclick="checkOrderStatus()" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                Cek Status
            </button>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
