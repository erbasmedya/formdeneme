<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$slug = $_GET['slug'];
$stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) { redirect('index.php'); }

$stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ?");
$stmt->execute([$category['id']]);
$products = $stmt->fetchAll();

include 'templates/header.php';
?>

<div class="bg-light py-3">
    <div class="container small">
        <a href="index.php" class="text-muted">Ana Sayfa</a> / <?php echo $category['name']; ?>
    </div>
</div>

<main class="container my-5">
    <h2 class="mb-4"><?php echo $category['name']; ?></h2>
    <div class="row">
        <?php foreach($products as $p): ?>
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
        <?php endforeach; ?>
    </div>
</main>

<?php include 'templates/footer.php'; ?>
