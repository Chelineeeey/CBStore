<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Pembayaran - CB Top Up</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .payment-instruction {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .qr-code-container {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 15px;
            margin: 2rem 0;
        }
        
        .qr-code-placeholder {
            width: 300px;
            height: 300px;
            margin: 0 auto;
            background: white;
            border: 3px dashed #667eea;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 2rem;
        }
        
        .bank-info {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin: 1rem 0;
        }
        
        .bank-info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #ddd;
        }
        
        .bank-info-row:last-child {
            border-bottom: none;
        }
        
        .copy-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .copy-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-instruction">
            <h1 style="text-align: center; color: var(--dark); margin-bottom: 1rem;">
                Instruksi Pembayaran
            </h1>
            
            <div class="alert alert-info">
                <strong>Order ID:</strong> <span id="order-id">RBX2024...</span><br>
                <strong>Status:</strong> Menunggu Pembayaran
            </div>
            
            <!-- QRIS Section -->
            <div id="qris-section" style="display: none;">
                <h2 style="color: var(--dark); margin-top: 2rem;">Scan QR Code QRIS</h2>
                <p style="color: #666;">Gunakan aplikasi e-wallet apapun untuk scan QR Code di bawah</p>
                
                <div class="qr-code-container">
                    <div class="qr-code-placeholder">
                        <!-- QR Code QRIS Asli -->
                        <img src="assets/images/qris-official.png" alt="QR Code QRIS - Top Up Roblox" style="max-width: 100%; width: 350px; margin: 0 auto; display: block; border-radius: 10px;" id="qris-image">
                        <p style="color: #666; margin-top: 1rem; font-size: 0.95rem;">NMID: ID20200195811111</p>
                        <p style="color: #999; font-size: 0.85rem; margin-top: 0.3rem;">
                            Merchant: CB (A01)
                        </p>
                    </div>
                </div>
                
                <div class="alert alert-warning">
                    <strong>⚠️ Cara Pembayaran QRIS:</strong><br>
                    1. Buka aplikasi e-wallet (GoPay/OVO/DANA/ShopeePay/dll)<br>
                    2. Pilih menu "Scan QR" atau "Bayar"<br>
                    3. Scan QR Code di atas<br>
                    4. Masukkan nominal: <strong>Rp <span id="amount-qris">0</span></strong><br>
                    5. Konfirmasi pembayaran<br>
                    6. Screenshot bukti & kirim ke WhatsApp: <strong>+62 812-5936-6542</strong>
                </div>
            </div>
            
            <!-- Bank Transfer Section -->
            <div id="bank-section" style="display: none;">
                <h2 style="color: var(--dark); margin-top: 2rem;">Transfer Bank</h2>
                <p style="color: #666;">Transfer ke rekening di bawah ini</p>
                
                <div class="bank-info">
                    <div class="bank-info-row">
                        <span style="color: #666;">Bank:</span>
                        <strong id="bank-name">-</strong>
                    </div>
                    <div class="bank-info-row">
                        <span style="color: #666;">No. Rekening:</span>
                        <div>
                            <strong id="account-number">-</strong>
                            <button class="copy-btn" onclick="copyToClipboard('account-number')">Salin</button>
                        </div>
                    </div>
                    <div class="bank-info-row">
                        <span style="color: #666;">Atas Nama:</span>
                        <strong id="account-name">-</strong>
                    </div>
                    <div class="bank-info-row">
                        <span style="color: #666;">Jumlah Transfer:</span>
                        <div>
                            <strong style="color: var(--primary); font-size: 1.2rem;" id="amount-bank">Rp 0</strong>
                            <button class="copy-btn" onclick="copyAmount()">Salin</button>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-warning">
                    <strong>⚠️ Penting:</strong><br>
                    • Transfer sesuai jumlah EXACT (termasuk digit unik jika ada)<br>
                    • Simpan bukti transfer<br>
                    • Konfirmasi pembayaran via WhatsApp: <strong>+62 812-5936-6542</strong>
                </div>
            </div>
            
            <!-- E-Wallet Section -->
            <div id="ewallet-section" style="display: none;">
                <h2 style="color: var(--dark); margin-top: 2rem;">E-Wallet Transfer</h2>
                <p style="color: #666;">Transfer ke nomor e-wallet di bawah</p>
                
                <div class="bank-info">
                    <div class="bank-info-row">
                        <span style="color: #666;">E-Wallet:</span>
                        <strong id="ewallet-name">-</strong>
                    </div>
                    <div class="bank-info-row">
                        <span style="color: #666;">Nomor:</span>
                        <div>
                            <strong id="ewallet-number">-</strong>
                            <button class="copy-btn" onclick="copyToClipboard('ewallet-number')">Salin</button>
                        </div>
                    </div>
                    <div class="bank-info-row">
                        <span style="color: #666;">Atas Nama:</span>
                        <strong id="ewallet-account-name">-</strong>
                    </div>
                    <div class="bank-info-row">
                        <span style="color: #666;">Jumlah Transfer:</span>
                        <div>
                            <strong style="color: var(--primary); font-size: 1.2rem;" id="amount-ewallet">Rp 0</strong>
                            <button class="copy-btn" onclick="copyAmount()">Salin</button>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-warning">
                    <strong>⚠️ Penting:</strong><br>
                    • Transfer sesuai jumlah yang tertera<br>
                    • Screenshot bukti transfer<br>
                    • Konfirmasi pembayaran via WhatsApp: <strong>+62 812-5936-6542</strong>
                </div>
            </div>
            
            <div style="margin-top: 2rem; text-align: center;">
                <a href="index.php" class="btn" style="margin-right: 1rem;">Kembali ke Beranda</a>
                <a href="https://wa.me/6281259366542" target="_blank" class="btn btn-primary">
                    💬 Konfirmasi via WhatsApp
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // Get URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const orderId = urlParams.get('order_id');
        const paymentMethod = urlParams.get('payment');
        const amount = urlParams.get('amount');
        
        // Display order ID
        if (orderId) {
            document.getElementById('order-id').textContent = orderId;
        }
        
        // Display payment instruction based on method
        if (paymentMethod) {
            // Format amount
            const formattedAmount = new Intl.NumberFormat('id-ID').format(amount);
            
            if (paymentMethod === 'QRIS') {
                document.getElementById('qris-section').style.display = 'block';
                document.getElementById('amount-qris').textContent = formattedAmount;
                // Load QRIS image if available
                // document.getElementById('qris-image').style.display = 'block';
            } else if (['BCA', 'Mandiri', 'BRI'].includes(paymentMethod)) {
                document.getElementById('bank-section').style.display = 'block';
                document.getElementById('bank-name').textContent = paymentMethod;
                document.getElementById('amount-bank').textContent = 'Rp ' + formattedAmount;
                
                // Set account info based on bank
                const bankAccounts = {
                    'BCA': { number: '1234567890', name: 'Top Up Roblox' },
                    'Mandiri': { number: '0987654321', name: 'Top Up Roblox' },
                    'BRI': { number: '5566778899', name: 'Top Up Roblox' }
                };
                
                if (bankAccounts[paymentMethod]) {
                    document.getElementById('account-number').textContent = bankAccounts[paymentMethod].number;
                    document.getElementById('account-name').textContent = bankAccounts[paymentMethod].name;
                }
            } else {
                document.getElementById('ewallet-section').style.display = 'block';
                document.getElementById('ewallet-name').textContent = paymentMethod;
                document.getElementById('ewallet-number').textContent = '081234567890';
                document.getElementById('ewallet-account-name').textContent = 'Top Up Store';
                document.getElementById('amount-ewallet').textContent = 'Rp ' + formattedAmount;
            }
        }
        
        // Copy to clipboard function
        function copyToClipboard(elementId) {
            const text = document.getElementById(elementId).textContent;
            navigator.clipboard.writeText(text).then(() => {
                alert('Berhasil disalin: ' + text);
            });
        }
        
        // Copy amount function
        function copyAmount() {
            const amount = urlParams.get('amount');
            navigator.clipboard.writeText(amount).then(() => {
                alert('Jumlah berhasil disalin: Rp ' + new Intl.NumberFormat('id-ID').format(amount));
            });
        }
    </script>
</body>
</html>
