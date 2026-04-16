<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) { redirect('login.php'); }

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';

if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = cleanInput($_POST['name']);
    $slug = cleanInput($_POST['slug']);
    $cat_id = $_POST['category_id'];
    $base_price = $_POST['base_price'];
    $image_url = handleUpload($_FILES['image']);

    $stmt = $pdo->prepare("INSERT INTO products (category_id, name, slug, base_price, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$cat_id, $name, $slug, $base_price, $image_url]);
    $message = "Ürün başarıyla eklendi.";
    $action = 'list';
}

$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id").fetchAll();
$categories = $pdo->query("SELECT * FROM categories").fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Yönetimi - Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Ürünler</h2>
        <a href="index.php" class="btn btn-secondary mb-3">Geri</a>
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addModal">Yeni Ürün Ekle</button>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ürün Adı</th>
                    <th>Kategori</th>
                    <th>Baz Fiyat</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo $p['name']; ?></td>
                    <td><?php echo $p['category_name']; ?></td>
                    <td><?php echo formatPrice($p['base_price']); ?></td>
                    <td>
                        <a href="product_config.php?id=<?php echo $p['id']; ?>" class="btn btn-info btn-sm">Yapılandır</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1">
      <div class="modal-dialog">
        <form method="POST" action="?action=add" enctype="multipart/form-data">
          <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Yeni Ürün</h5></div>
            <div class="modal-body">
                <div class="form-group"><label>Kategori</label>
                    <select name="category_id" class="form-control">
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>Adı</label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" required></div>
                <div class="form-group"><label>Baz Fiyat</label><input type="number" step="0.01" name="base_price" class="form-control" required></div>
                <div class="form-group"><label>Görsel</label><input type="file" name="image" class="form-control"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Kaydet</button></div>
          </div>
        </form>
      </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
