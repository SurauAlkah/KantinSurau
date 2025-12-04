<?php
session_start();

// Redirect jika belum login
if (!isset($_SESSION['user_name']) || !isset($_SESSION['cart'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {
    $payment_method = $_POST['payment_method'];
    
    // Hitung total
    $cart = $_SESSION['cart'];
    $total = 0;
    $items_detail = "";
    
    foreach ($cart as $item) {
        $item_total = $item['price'] * $item['quantity'];
        if ($item['addon']) {
            $item_total += $item['addon_price'] * $item['quantity'];
        }
        $total += $item_total;
        
        // Format detail item untuk WhatsApp
        $addon_text = $item['addon'] ? " + {$item['addon_name']}" : "";
        $items_detail .= "• {$item['name']}{$addon_text} × {$item['quantity']}\n";
    }
    
    // Format pesan WhatsApp
    $whatsapp_message = "Halo Kantin Alkah Jakarta,\n\n";
    $whatsapp_message .= "Saya " . $_SESSION['user_name'] . " ingin memesan:\n\n";
    $whatsapp_message .= $items_detail . "\n";
    $whatsapp_message .= "Total: Rp " . number_format($total, 0, ',', '.') . "\n";
    $whatsapp_message .= "Metode Pembayaran: " . $payment_method . "\n\n";
    $whatsapp_message .= "Terima kasih!";
    
    // Encode pesan untuk URL
    $encoded_message = urlencode($whatsapp_message);
    $phone_number = "6289666664656";
    $whatsapp_url = "https://wa.me/{$phone_number}?text={$encoded_message}";
    
    // Simpan data untuk ditampilkan
    $order_data = [
        'user_name' => $_SESSION['user_name'],
        'items' => $cart,
        'total' => $total,
        'payment_method' => $payment_method,
        'whatsapp_url' => $whatsapp_url
    ];
    
    // Hapus session setelah konfirmasi
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi - Kantin Alkah Jakarta</title>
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
        <section class="confirmation-section">
            <div class="confirmation-card">
                <div class="confirmation-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Pesanan Berhasil!</h2>
                <p class="confirmation-message">
                    Terima kasih <strong><?php echo htmlspecialchars($order_data['user_name']); ?></strong> telah memesan di Kantin Alkah Jakarta.
                </p>
                
                <div class="order-details">
                    <h3>Detail Pesanan:</h3>
                    <div class="details-grid">
                        <?php foreach ($order_data['items'] as $item): ?>
                        <div class="detail-item">
                            <span class="item-name"><?php echo $item['name']; ?> × <?php echo $item['quantity']; ?></span>
                            <span class="item-price">
                                <?php 
                                $item_total = $item['price'] * $item['quantity'];
                                if ($item['addon']) {
                                    $item_total += $item['addon_price'] * $item['quantity'];
                                }
                                echo 'Rp ' . number_format($item_total, 0, ',', '.');
                                ?>
                            </span>
                            <?php if ($item['addon']): ?>
                            <small class="addon-info">+ <?php echo $item['addon_name']; ?></small>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="total-section">
                        <span>Total Pembayaran:</span>
                        <span class="total-amount">Rp <?php echo number_format($order_data['total'], 0, ',', '.'); ?></span>
                    </div>
                    
                    <div class="payment-method">
                        <span>Metode Pembayaran:</span>
                        <span class="method"><?php echo $order_data['payment_method']; ?></span>
                    </div>
                </div>
                
                <div class="whatsapp-instruction">
                    <p><i class="fab fa-whatsapp"></i> Klik tombol di bawah untuk mengirim pesan konfirmasi ke WhatsApp kami:</p>
                </div>
                
                <div class="button-group">
                    <a href="<?php echo $order_data['whatsapp_url']; ?>" 
                       target="_blank" 
                       class="btn btn-whatsapp btn-large">
                        <i class="fab fa-whatsapp"></i> Kirim via WhatsApp
                    </a>
                    <a href="index.php" class="btn btn-back">
                        <i class="fas fa-home"></i> Pesan Lagi
                    </a>
                </div>
                
                <div class="additional-info">
                    <p><i class="fas fa-info-circle"></i> Pesanan Anda akan diproses setelah konfirmasi via WhatsApp.</p>
                    <p><i class="fas fa-clock"></i> Estimasi penyajian: 10-15 menit</p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>