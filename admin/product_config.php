<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) { redirect('login.php'); }

$id = $_GET['id'];
$product = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$product->execute([$id]);
$product = $product->fetch();

if (!$product) { die("Ürün bulunamadı."); }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_group'])) {
    $group_id = $_POST['group_id'];
    $stmt = $pdo->prepare("INSERT IGNORE INTO product_option_groups (product_id, group_id) VALUES (?, ?)");
    $stmt->execute([$id, $group_id]);
}

$all_groups = $pdo->query("SELECT * FROM option_groups").fetchAll();
$assigned_groups = $pdo->prepare("SELECT g.* FROM option_groups g JOIN product_option_groups pg ON g.id = pg.group_id WHERE pg.product_id = ?");
$assigned_groups->execute([$id]);
$assigned_groups = $assigned_groups->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Yapılandırma - Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Yapılandır: <?php echo $product['name']; ?></h2>
        <a href="products.php" class="btn btn-secondary mb-3">Geri</a>

        <div class="row">
            <div class="col-md-6">
                <h4>Atanmış Seçenek Grupları</h4>
                <ul class="list-group">
                    <?php foreach($assigned_groups as $g): ?>
                        <li class="list-group-item"><?php echo $g['name']; ?> (<?php echo $g['display_type']; ?>)</li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-md-6">
                <h4>Yeni Grup Ata</h4>
                <form method="POST">
                    <select name="group_id" class="form-control mb-2">
                        <?php foreach($all_groups as $g): ?>
                            <option value="<?php echo $g['id']; ?>"><?php echo $g['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="assign_group" class="btn btn-primary">Grubu Ata</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
