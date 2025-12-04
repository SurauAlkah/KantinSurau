<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['start_order'])) {
        // Simpan nama user ke session
        $_SESSION['user_name'] = $_POST['user_name'];
        $_SESSION['cart'] = [];
        header('Location: index.php');
        exit;
    }
    
    if (isset($_POST['add_to_cart'])) {
        // Proses pesanan dan simpan ke session
        $cart_items = [];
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
        
        // Gabungkan semua menu
        $all_items = array_merge($menu_items['makanan'], $menu_items['minuman']);
        
        // Proses setiap item
        foreach ($all_items as $item) {
            $id = $item['id'];
            $quantity = isset($_POST['quantity'][$id]) ? (int)$_POST['quantity'][$id] : 0;
            
            if ($quantity > 0) {
                $addon = isset($_POST['addon'][$id]) ? true : false;
                
                // Tentukan kategori
                $category = ($id <= 2) ? 'makanan' : 'minuman';
                $addon_price = ($category === 'makanan') ? 5000 : 1000;
                $addon_name = ($category === 'makanan') ? 'Telur' : 'Es/Dingin';
                
                $cart_items[] = [
                    'id' => $id,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $quantity,
                    'addon' => $addon,
                    'addon_name' => $addon_name,
                    'addon_price' => $addon_price,
                    'category' => $category
                ];
            }
        }
        
        $_SESSION['cart'] = $cart_items;
        header('Location: checkout.php');
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    session_destroy();
    header('Location: index.php');
    exit;
}

header('Location: index.php');
exit;
?>