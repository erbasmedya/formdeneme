<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $width = (int)$_POST['width'];
    $height = (int)$_POST['height'];
    $selected_options = isset($_POST['options']) ? $_POST['options'] : [];

    // Server-side price recalculation for security
    $price = calculatePrice($product_id, $width, $height, $selected_options);

    $item = [
        'product_id' => $product_id,
        'width' => $width,
        'height' => $height,
        'options' => $selected_options,
        'price' => $price
    ];
    $_SESSION['cart'][] = $item;
    redirect('cart.php');
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

include 'templates/header.php';
?>

<main class="container my-5">
    <h2>Sepetim</h2>
    <?php if(empty($cart)): ?>
        <p>Sepetiniz boş.</p>
        <a href="index.php" class="btn btn-primary">Alışverişe Başla</a>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Ürün</th><th>Ölçüler</th><th>Fiyat</th></tr></thead>
            <tbody>
                <?php foreach($cart as $item):
                    $p = $pdo->prepare("SELECT name FROM products WHERE id = ?");
                    $p->execute([$item['product_id']]);
                    $p = $p->fetch();
                ?>
                <tr>
                    <td><?php echo $p['name']; ?></td>
                    <td><?php echo $item['width']; ?>x<?php echo $item['height']; ?> cm</td>
                    <td><?php echo $item['price']; ?> ₺</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="checkout.php" class="btn btn-success float-right">Ödeme Yap</a>
    <?php endif; ?>
</main>

<?php include 'templates/footer.php'; ?>
