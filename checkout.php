<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (empty($_SESSION['cart'])) { redirect('index.php'); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    $address = cleanInput($_POST['address']);

    $total = 0;
    foreach($_SESSION['cart'] as $item) { $total += $item['price']; }

    $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_price) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $address, $total]);
    $order_id = $pdo->lastInsertId();

    foreach($_SESSION['cart'] as $item) {
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, dimensions, price) VALUES (?, ?, ?, ?, ?)");
        // Simplified
        $stmt->execute([$order_id, $item['product_id'], 'Ürün', $item['width'].'x'.$item['height'], $item['price']]);
    }

    unset($_SESSION['cart']);
    $success = true;
}

include 'templates/header.php';
?>

<main class="container my-5">
    <?php if(isset($success)): ?>
        <div class="alert alert-success">Siparişiniz başarıyla alındı! Teşekkür ederiz.</div>
        <a href="index.php" class="btn btn-primary">Anasayfa</a>
    <?php else: ?>
        <h2>Ödeme Bilgileri</h2>
        <form method="POST">
            <div class="form-group"><label>Ad Soyad</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label>E-posta</label><input type="email" name="email" class="form-control" required></div>
            <div class="form-group"><label>Telefon</label><input type="text" name="phone" class="form-control" required></div>
            <div class="form-group"><label>Adres</label><textarea name="address" class="form-control" required></textarea></div>
            <button type="submit" class="btn btn-success btn-lg">Siparişi Tamamla</button>
        </form>
    <?php endif; ?>
</main>

<?php include 'templates/footer.php'; ?>
