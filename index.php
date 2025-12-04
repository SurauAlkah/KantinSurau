<?php
session_start();

// Data menu
$menu_items = [
    'makanan' => [
        ['id' => 1, 'name' => 'Mie Rebus', 'price' => 7000],
        ['id' => 2, 'name' => 'Mie Goreng', 'price' => 7000]
    ],
    'minuman' => [
        ['id' => 3, 'name' => 'Kopi ABC', 'price' => 3000],
        ['id' => 4, 'name' => 'Kopi Kapal Api', 'price' => 3000],
        ['id' => 5, 'name' => 'Kopi Liong', 'price' => 3000],
        ['id' => 6, 'name' => 'Kopi Indocafe Mix', 'price' => 3000],
        ['id' => 7, 'name' => 'Susu Jahe', 'price' => 3000],
        ['id' => 8, 'name' => 'GoodDay Cappucino', 'price' => 3000],
        ['id' => 9, 'name' => 'Kopi Nescafe', 'price' => 3000],
        ['id' => 10, 'name' => 'Susu Frisian Flag', 'price' => 3000],
        ['id' => 11, 'name' => 'Jahe Anget Susu', 'price' => 3000],
        ['id' => 12, 'name' => 'Drink Beng Beng', 'price' => 3000],
        ['id' => 13, 'name' => 'Susu Milo', 'price' => 3000],
        ['id' => 14, 'name' => 'Teh Anget', 'price' => 3000]
    ]
];

// Harga add-on
$addon_prices = [
    'makanan' => ['name' => 'Telur', 'price' => 5000],
    'minuman' => ['name' => 'Es/Dingin', 'price' => 1000]
];

// Inisialisasi sesi jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Alkah Jakarta</title>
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
        <?php if (!isset($_SESSION['user_name'])): ?>
        <!-- Form Input Nama -->
        <section class="user-info-section">
            <h2><i class="fas fa-user"></i> Informasi Pelanggan</h2>
            <form method="POST" action="process.php">
                <div class="form-group">
                    <label for="user_name">Masukkan Nama Anda:</label>
                    <input type="text" id="user_name" name="user_name" placeholder="Nama lengkap" required>
                </div>
                <button type="submit" name="start_order" class="btn btn-next">
                    Mulai Pesanan <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </section>
        <?php else: ?>
        <!-- Menu Section -->
        <section class="menu-section active">
            <h2 class="section-title">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p class="welcome-message">Silakan pilih menu favorit Anda</p>
            
            <div class="category-tabs">
                <button class="tab active" data-category="makanan">Makanan</button>
                <button class="tab" data-category="minuman">Minuman</button>
            </div>
            
            <form method="POST" action="process.php" id="order-form">
                <!-- Makanan Menu -->
                <div id="makanan-menu" class="menu-category">
                    <div class="menu-grid">
                        <?php foreach ($menu_items['makanan'] as $item): ?>
                        <div class="menu-card">
                            <div class="menu-header">
                                <div class="menu-name"><?php echo $item['name']; ?></div>
                                <div class="menu-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                            </div>
                            <div class="menu-body">
                                <div class="addon-option">
                                    <div class="checkbox-container">
                                        <input type="checkbox" id="addon-<?php echo $item['id']; ?>" 
                                               name="addon[<?php echo $item['id']; ?>]"
                                               data-price="<?php echo $addon_prices['makanan']['price']; ?>">
                                        <label for="addon-<?php echo $item['id']; ?>">
                                            <?php echo $addon_prices['makanan']['name']; ?>
                                            <span class="addon-price">(+Rp <?php echo number_format($addon_prices['makanan']['price'], 0, ',', '.'); ?>)</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="quantity-control">
                                    <button type="button" class="quantity-btn minus-btn" data-id="<?php echo $item['id']; ?>">-</button>
                                    <input type="number" name="quantity[<?php echo $item['id']; ?>]" 
                                           id="quantity-<?php echo $item['id']; ?>" 
                                           class="quantity-input" value="0" min="0" readonly>
                                    <button type="button" class="quantity-btn plus-btn" data-id="<?php echo $item['id']; ?>">+</button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Minuman Menu -->
                <div id="minuman-menu" class="menu-category" style="display: none;">
                    <div class="menu-grid">
                        <?php foreach ($menu_items['minuman'] as $item): ?>
                        <div class="menu-card">
                            <div class="menu-header">
                                <div class="menu-name"><?php echo $item['name']; ?></div>
                                <div class="menu-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                            </div>
                            <div class="menu-body">
                                <div class="addon-option">
                                    <div class="checkbox-container">
                                        <input type="checkbox" id="addon-<?php echo $item['id']; ?>" 
                                               name="addon[<?php echo $item['id']; ?>]"
                                               data-price="<?php echo $addon_prices['minuman']['price']; ?>">
                                        <label for="addon-<?php echo $item['id']; ?>">
                                            <?php echo $addon_prices['minuman']['name']; ?>
                                            <span class="addon-price">(+Rp <?php echo number_format($addon_prices['minuman']['price'], 0, ',', '.'); ?>)</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="quantity-control">
                                    <button type="button" class="quantity-btn minus-btn" data-id="<?php echo $item['id']; ?>">-</button>
                                    <input type="number" name="quantity[<?php echo $item['id']; ?>]" 
                                           id="quantity-<?php echo $item['id']; ?>" 
                                           class="quantity-input" value="0" min="0" readonly>
                                    <button type="button" class="quantity-btn plus-btn" data-id="<?php echo $item['id']; ?>">+</button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="button-group">
                    <a href="process.php?action=reset" class="btn btn-back" onclick="return confirm('Yakin ingin kembali? Pesanan akan direset.')">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" name="add_to_cart" class="btn btn-next">
                        Lanjut ke Pembayaran <i class="fas fa-shopping-cart"></i>
                    </button>
                </div>
            </form>
        </section>
        <?php endif; ?>
    </div>

    <script>
        // JavaScript untuk interaksi
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show selected category
                    document.getElementById('makanan-menu').style.display = 
                        category === 'makanan' ? 'block' : 'none';
                    document.getElementById('minuman-menu').style.display = 
                        category === 'minuman' ? 'block' : 'none';
                });
            });
            
            // Quantity buttons
            document.querySelectorAll('.quantity-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const input = document.getElementById('quantity-' + id);
                    const isMinus = this.classList.contains('minus-btn');
                    
                    let value = parseInt(input.value) || 0;
                    if (isMinus && value > 0) {
                        value--;
                    } else if (!isMinus) {
                        value++;
                    }
                    input.value = value;
                });
            });
        });
    </script>
</body>
</html>