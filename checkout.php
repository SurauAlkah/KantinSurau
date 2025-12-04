<?php
session_start();

// Redirect jika belum login
if (!isset($_SESSION['user_name'])) {
    header('Location: index.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;

// Hitung total
foreach ($cart as $item) {
    $item_total = $item['price'] * $item['quantity'];
    if ($item['addon']) {
        $item_total += $item['addon_price'] * $item['quantity'];
    }
    $total += $item_total;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Kantin Alkah Jakarta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto+Slab:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo-container">
                <i class="fas fa-utensils logo"></i>
                <h1>Kantin Alkah Jakarta</h1>
            </div>
            <p class="tagline">Nikmati hidangan lezat dan minuman segar setiap hari</p>
        </div>
    </header>

    <div class="container">
        <section class="checkout-section">
            <h2 class="section-title">Checkout Pesanan</h2>
            
            <!-- Ringkasan Pesanan -->
            <div class="order-summary">
                <h3><i class="fas fa-receipt"></i> Ringkasan Pesanan</h3>
                <div class="summary-content">
                    <div class="customer-info">
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                    </div>
                    
                    <div class="order-items">
                        <h4>Items Pesanan:</h4>
                        <?php if (empty($cart)): ?>
                            <p class="empty-cart">Keranjang Anda kosong.</p>
                        <?php else: ?>
                            <table class="order-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Add-on</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart as $item): ?>
                                    <?php 
                                    $subtotal = $item['price'] * $item['quantity'];
                                    if ($item['addon']) {
                                        $subtotal += $item['addon_price'] * $item['quantity'];
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo $item['name']; ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>
                                            <?php if ($item['addon']): ?>
                                                <?php echo $item['addon_name']; ?> (+Rp <?php echo number_format($item['addon_price'], 0, ',', '.'); ?>)
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                        <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="total-label"><strong>Total:</strong></td>
                                        <td class="total-amount"><strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Metode Pembayaran -->
            <div class="payment-section">
                <h3><i class="fas fa-credit-card"></i> Metode Pembayaran</h3>
                <form method="POST" action="confirm.php">
                    <div class="payment-options">
                        <div class="payment-option">
                            <input type="radio" id="cash" name="payment_method" value="Cash" checked required>
                            <label class="payment-label" for="cash">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>Cash</span>
                                <p>Bayar langsung di kantin</p>
                            </label>
                        </div>
                        
                        <div class="payment-option">
                            <input type="radio" id="qris" name="payment_method" value="QRIS" required>
                            <label class="payment-label" for="qris">
                                <i class="fas fa-qrcode"></i>
                                <span>QRIS</span>
                                <p>Scan QR Code untuk pembayaran</p>
                            </label>
                        </div>
                    </div>
                    
                    <!-- QRIS Image (akan muncul saat dipilih) -->
                    <div class="qris-image" id="qris-image" style="display: none;">
                        <p><strong>QRIS Kantin Alkah Jakarta</strong></p>
                        <!-- Ganti dengan gambar QRIS Anda -->
                        <img src="images/qris-placeholder.png" alt="QRIS Kantin Alkah" style="width: 250px; max-width: 100%;">
                        <p style="font-size: 0.9rem; margin-top: 10px;">Scan QR di atas untuk pembayaran</p>
                    </div>
                    
                    <div class="button-group">
                        <a href="index.php" class="btn btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali ke Menu
                        </a>
                        <button type="submit" name="confirm_order" class="btn btn-whatsapp">
                            Konfirmasi Pesanan <i class="fab fa-whatsapp"></i>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <script>
        // Tampilkan QRIS image saat dipilih
        document.addEventListener('DOMContentLoaded', function() {
            const qrisRadio = document.getElementById('qris');
            const qrisImage = document.getElementById('qris-image');
            const cashRadio = document.getElementById('cash');
            
            qrisRadio.addEventListener('change', function() {
                if (this.checked) {
                    qrisImage.style.display = 'block';
                }
            });
            
            cashRadio.addEventListener('change', function() {
                if (this.checked) {
                    qrisImage.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>