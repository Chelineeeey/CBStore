// Global Variables
let selectedProduct = null;
let selectedPayment = null;

// Format Rupiah
function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Generate Order ID
function generateOrderID() {
    const date = new Date();
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const random = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
    return `RBX${year}${month}${day}${random}`;
}

// Show Modal
function showModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// Close Modal
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Select Product
function selectProduct(productId) {
    fetch(`get_product.php?id=${productId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                selectedProduct = data.product;
                document.getElementById('modal-product-name').textContent = data.product.name;
                document.getElementById('modal-robux-amount').textContent = data.product.robux_amount + ' Robux';
                document.getElementById('modal-price').textContent = formatRupiah(data.product.price);
                document.getElementById('product-id-input').value = productId;
                showModal('orderModal');
            }
        })
        .catch(error => console.error('Error:', error));
}

// Select Payment Method
function selectPaymentMethod(element, methodId, methodName) {
    // Remove selected class from all payment methods
    document.querySelectorAll('.payment-method').forEach(pm => {
        pm.classList.remove('selected');
    });
    
    // Add selected class to clicked element
    element.classList.add('selected');
    
    selectedPayment = {
        id: methodId,
        name: methodName
    };
    
    document.getElementById('payment-method-input').value = methodName;
}

// Submit Order
function submitOrder(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    // Validasi
    if (!selectedPayment) {
        alert('Silakan pilih metode pembayaran!');
        return;
    }
    
    // Generate Order ID
    const orderId = generateOrderID();
    formData.append('order_id', orderId);
    
    // Show loading
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Memproses...';
    submitBtn.disabled = true;
    
    fetch('process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeModal('orderModal');
            showOrderSuccess(data.order);
            form.reset();
            selectedPayment = null;
        } else {
            alert(data.message || 'Terjadi kesalahan, silakan coba lagi');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan, silakan coba lagi');
    })
    .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
}

// Show Order Success
function showOrderSuccess(order) {
    // Redirect to payment instruction page
    const paymentUrl = `payment-instruction.php?order_id=${order.order_id}&payment=${order.payment_method}&amount=${order.amount}`;
    window.location.href = paymentUrl;
}

// Check Order Status
function checkOrderStatus() {
    const orderId = document.getElementById('check-order-id').value;
    
    if (!orderId) {
        alert('Masukkan Order ID!');
        return;
    }
    
    fetch(`check_order.php?order_id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showOrderStatus(data.order);
            } else {
                alert(data.message || 'Order tidak ditemukan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan, silakan coba lagi');
        });
}

// Show Order Status
function showOrderStatus(order) {
    const statusColors = {
        'pending': 'warning',
        'processing': 'info',
        'completed': 'success',
        'cancelled': 'danger'
    };
    
    const statusTexts = {
        'pending': 'Menunggu Pembayaran',
        'processing': 'Sedang Diproses',
        'completed': 'Selesai',
        'cancelled': 'Dibatalkan'
    };
    
    const statusHtml = `
        <div class="alert alert-${statusColors[order.status]}">
            <h3>Status Pesanan</h3>
            <p><strong>Order ID:</strong> ${order.order_id}</p>
            <p><strong>Username Roblox:</strong> ${order.username_roblox}</p>
            <p><strong>Status:</strong> ${statusTexts[order.status]}</p>
            <p><strong>Total:</strong> ${formatRupiah(order.amount)}</p>
            <p><strong>Tanggal:</strong> ${order.created_at}</p>
            <button onclick="this.parentElement.remove()" class="btn btn-primary" style="margin-top: 1rem;">OK</button>
        </div>
    `;
    
    const container = document.querySelector('.container');
    container.insertAdjacentHTML('afterbegin', statusHtml);
    
    closeModal('checkOrderModal');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    console.log('Website Top Up Roblox Loaded!');
});
