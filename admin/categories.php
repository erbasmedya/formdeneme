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
    $icon_url = handleUpload($_FILES['icon']);

    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, icon_url) VALUES (?, ?, ?)");
    $stmt->execute([$name, $slug, $icon_url]);
    $message = "Kategori başarıyla eklendi.";
    $action = 'list';
}

if ($action == 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $message = "Kategori silindi.";
    $action = 'list';
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY sort_order ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kategori Yönetimi - Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Kategoriler</h2>
        <a href="index.php" class="btn btn-secondary mb-3">Geri</a>
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addModal">Yeni Kategori Ekle</button>

        <?php if($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Adı</th>
                    <th>Slug</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id']; ?></td>
                    <td><?php echo $cat['name']; ?></td>
                    <td><?php echo $cat['slug']; ?></td>
                    <td>
                        <a href="?action=delete&id=<?php echo $cat['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Emin misiniz?')">Sil</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
      <div class="modal-dialog">
        <form method="POST" action="?action=add" enctype="multipart/form-data">
          <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Yeni Kategori</h5></div>
            <div class="modal-body">
                <div class="form-group"><label>Adı</label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" required></div>
                <div class="form-group"><label>İkon</label><input type="file" name="icon" class="form-control"></div>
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
