<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$slug = $_GET['slug'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ?");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) { redirect('index.php'); }

$stmt = $pdo->prepare("SELECT g.* FROM option_groups g JOIN product_option_groups pg ON g.id = pg.group_id WHERE pg.product_id = ?");
$stmt->execute([$product['id']]);
$option_groups = $stmt->fetchAll();

include 'templates/header.php';
?>

<div class="bg-light py-3">
    <div class="container small">
        <a href="index.php" class="text-muted">Ana Sayfa</a> / <a href="category.php?id=<?php echo $product['category_id']; ?>" class="text-muted">Ürünler</a> / <?php echo $product['name']; ?>
    </div>
</div>

<main class="container my-5">
    <div class="row">
        <div class="col-md-6 mb-4">
            <img src="<?php echo $product['image_url'] ?: 'https://via.placeholder.com/600'; ?>" class="img-fluid rounded" alt="...">
        </div>
        <div class="col-md-6">
            <h1><?php echo $product['name']; ?></h1>
            <div class="h3 text-success mb-4" id="calculated-price"><?php echo formatPrice($product['base_price']); ?></div>

            <form id="calculator-form" class="bg-light p-4 rounded border">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" id="base_price" value="<?php echo $product['base_price']; ?>">

                <div class="row mb-3">
                    <div class="col">
                        <label class="small font-weight-bold">Genişlik (cm)</label>
                        <input type="number" id="width" name="width" class="form-control" value="100" min="<?php echo $product['min_width']; ?>" max="<?php echo $product['max_width']; ?>">
                    </div>
                    <div class="col">
                        <label class="small font-weight-bold">Yükseklik (cm)</label>
                        <input type="number" id="height" name="height" class="form-control" value="100" min="<?php echo $product['min_height']; ?>" max="<?php echo $product['max_height']; ?>">
                    </div>
                </div>

                <?php foreach($option_groups as $group): ?>
                <div class="mb-3">
                    <label class="small font-weight-bold"><?php echo $group['name']; ?></label>
                    <?php if($group['display_type'] == 'select'): ?>
                        <select name="options[<?php echo $group['id']; ?>]" class="form-control option-input" data-group-id="<?php echo $group['id']; ?>">
                            <?php
                            $stmt = $pdo->prepare("SELECT * FROM options WHERE group_id = ?");
                            $stmt->execute([$group['id']]);
                            foreach($stmt->fetchAll() as $opt):
                            ?>
                                <option value="<?php echo $opt['id']; ?>" data-price="<?php echo $opt['price_modifier']; ?>" data-type="<?php echo $opt['modifier_type']; ?>"><?php echo $opt['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <div class="d-flex flex-wrap">
                            <?php
                            $stmt = $pdo->prepare("SELECT * FROM options WHERE group_id = ?");
                            $stmt->execute([$group['id']]);
                            $first = true;
                            foreach($stmt->fetchAll() as $opt):
                            ?>
                                <div class="form-check mr-3 mb-2">
                                    <input class="form-check-input option-input" type="radio" name="options[<?php echo $group['id']; ?>]" value="<?php echo $opt['id']; ?>" <?php echo $first ? 'checked' : ''; ?> data-price="<?php echo $opt['price_modifier']; ?>" data-type="<?php echo $opt['modifier_type']; ?>">
                                    <label class="form-check-label small"><?php echo $opt['name']; ?></label>
                                </div>
                            <?php $first = false; endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>

                <button type="submit" class="btn btn-primary btn-lg btn-block mt-4">Sepete Ekle</button>
            </form>
        </div>
    </div>
</main>

<script src="assets/js/calculator.js"></script>
<?php include 'templates/footer.php'; ?>
