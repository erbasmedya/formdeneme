<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

include 'templates/header.php';
?>

<main class="container my-5">
    <section class="populer-categories mb-5">
        <h4 class="text-center mb-4">Popüler Kategoriler</h4>
        <div class="row">
            <?php
            if ($pdo) {
                $categories = $pdo->query("SELECT * FROM categories LIMIT 6")->fetchAll();
                foreach($categories as $cat):
            ?>
            <div class="col-6 col-md-2">
                <a href="category.php?slug=<?php echo $cat['slug']; ?>" class="text-decoration-none">
                    <div class="category-card p-3">
                        <img src="<?php echo $cat['icon_url'] ?: 'https://via.placeholder.com/80'; ?>" alt="<?php echo $cat['name']; ?>">
                        <h6 class="text-dark small"><?php echo $cat['name']; ?></h6>
                    </div>
                </a>
            </div>
            <?php endforeach; } else { ?>
                <div class="col-12 text-center">Veritabanı bağlı değil, lütfen db_schema.sql dosyasını import edin.</div>
            <?php } ?>
        </div>
    </section>

    <section class="most-calculated">
        <h4 class="mb-4">En Çok Hesaplanan Pencereler</h4>
        <div class="row">
            <?php
            if ($pdo) {
                $products = $pdo->query("SELECT * FROM products LIMIT 4")->fetchAll();
                foreach($products as $p):
            ?>
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <img src="<?php echo $p['image_url'] ?: 'https://via.placeholder.com/300'; ?>" class="card-img-top" alt="...">
                    <div class="card-body text-center">
                        <h6 class="card-title"><?php echo $p['name']; ?></h6>
                        <div class="price mb-3"><?php echo formatPrice($p['base_price']); ?></div>
                        <a href="product.php?slug=<?php echo $p['slug']; ?>" class="btn btn-primary btn-block">Hesaplayıcıyı aç</a>
                    </div>
                </div>
            </div>
            <?php endforeach; } ?>
        </div>
    </section>
</main>

<?php include 'templates/footer.php'; ?>
