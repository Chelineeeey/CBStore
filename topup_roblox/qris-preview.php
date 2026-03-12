<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview QR Code QRIS - CB Top Up</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .preview-container {
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .qr-display {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 15px;
            margin: 2rem 0;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid var(--primary);
        }
        
        .info-card h3 {
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        
        .info-card p {
            color: #666;
            margin: 0;
            font-size: 0.9rem;
        }
        
        .download-btn {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.8rem 2rem;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }
        
        .download-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="preview-container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="color: var(--dark);">📱 QR Code QRIS</h1>
                <p style="color: #666;">CB Top Up - Payment System</p>
            </div>
            
            <div class="alert alert-info">
                <strong>ℹ️ Info:</strong> Ini adalah preview QR Code QRIS yang akan ditampilkan ke customer saat memilih pembayaran QRIS.
            </div>
            
            <!-- QR Code Display -->
            <div class="qr-display">
                <img src="assets/images/qris-official.png" alt="QR Code QRIS" style="max-width: 100%; width: 400px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.2);">
                
                <div style="margin-top: 1.5rem; padding: 1rem; background: white; border-radius: 10px; display: inline-block;">
                    <p style="margin: 0; color: #666; font-size: 0.95rem;"><strong>NMID:</strong> ID20200195811111</p>
                    <p style="margin: 0.3rem 0 0 0; color: #666; font-size: 0.9rem;"><strong>Merchant:</strong> CB (A01)</p>
                </div>
            </div>
            
            <!-- Info Cards -->
            <div class="info-grid">
                <div class="info-card">
                    <h3>🏦 Jenis Pembayaran</h3>
                    <p>QRIS (Quick Response Code Indonesian Standard)</p>
                </div>
                
                <div class="info-card">
                    <h3>📱 Support E-Wallet</h3>
                    <p>GoPay, OVO, DANA, LinkAja, ShopeePay, dan semua e-wallet Indonesia</p>
                </div>
                
                <div class="info-card">
                    <h3>✅ Status</h3>
                    <p>Aktif & Siap Digunakan</p>
                </div>
                
                <div class="info-card">
                    <h3>💰 Fee</h3>
                    <p>Sesuai provider QRIS Anda</p>
                </div>
            </div>
            
            <!-- Instructions -->
            <div style="background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%); padding: 2rem; border-radius: 15px; color: white; margin: 2rem 0;">
                <h3 style="margin-bottom: 1rem;">📋 Cara Customer Menggunakan</h3>
                <ol style="margin-left: 1.5rem; line-height: 1.8;">
                    <li>Customer pilih paket Robux & metode pembayaran "QRIS"</li>
                    <li>Setelah submit order, customer akan diarahkan ke halaman payment</li>
                    <li>QR Code ini akan ditampilkan di halaman payment</li>
                    <li>Customer scan dengan e-wallet apapun</li>
                    <li>Customer bayar sesuai nominal</li>
                    <li>Customer konfirmasi via WhatsApp</li>
                    <li>Admin cek pembayaran & update status order</li>
                </ol>
            </div>
            
            <!-- Action Buttons -->
            <div style="text-align: center; margin-top: 2rem;">
                <a href="assets/images/qris-official.png" download class="download-btn">
                    📥 Download QR Code
                </a>
                <a href="index.php" class="btn" style="margin-left: 1rem;">
                    🏠 Kembali ke Beranda
                </a>
            </div>
            
            <!-- Technical Info -->
            <div style="margin-top: 3rem; padding: 1.5rem; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #3498db;">
                <h3 style="color: var(--dark); margin-bottom: 1rem;">🔧 Info Teknis</h3>
                <table style="width: 100%; font-size: 0.9rem;">
                    <tr>
                        <td style="padding: 0.5rem 0; color: #666;">File Location:</td>
                        <td style="padding: 0.5rem 0;"><code>assets/images/qris-official.png</code></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem 0; color: #666;">Display Page:</td>
                        <td style="padding: 0.5rem 0;"><code>payment-instruction.php</code></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem 0; color: #666;">NMID:</td>
                        <td style="padding: 0.5rem 0;"><code>ID20200195811111</code></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem 0; color: #666;">Merchant Code:</td>
                        <td style="padding: 0.5rem 0;"><code>CB - A01</code></td>
                    </tr>
                </table>
            </div>
            
            <!-- Test Link -->
            <div class="alert alert-warning" style="margin-top: 2rem;">
                <strong>🧪 Test QRIS:</strong><br>
                Untuk test, silakan buat order dummy dan pilih QRIS sebagai metode pembayaran.<br>
                <a href="index.php" style="color: var(--primary); font-weight: bold;">→ Buat Test Order</a>
            </div>
        </div>
    </div>
</body>
</html>
