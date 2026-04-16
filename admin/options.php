<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) { redirect('login.php'); }

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($action == 'add_group' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = cleanInput($_POST['name']);
    $type = $_POST['display_type'];
    $stmt = $pdo->prepare("INSERT INTO option_groups (name, display_type) VALUES (?, ?)");
    $stmt->execute([$name, $type]);
}

if ($action == 'add_option' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $group_id = $_POST['group_id'];
    $name = cleanInput($_POST['name']);
    $price = $_POST['price_modifier'];
    $type = $_POST['modifier_type'];
    $stmt = $pdo->prepare("INSERT INTO options (group_id, name, price_modifier, modifier_type) VALUES (?, ?, ?, ?)");
    $stmt->execute([$group_id, $name, $price, $type]);
}

$groups = $pdo->query("SELECT * FROM option_groups").fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Seçenek Yönetimi - Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Seçenekler ve Gruplar</h2>
        <a href="index.php" class="btn btn-secondary mb-3">Geri</a>

        <div class="card mb-4">
            <div class="card-header">Yeni Seçenek Grubu (Örn: Cam Tipi, Renk)</div>
            <div class="card-body">
                <form method="POST" action="?action=add_group" class="form-inline">
                    <input type="text" name="name" class="form-control mr-2" placeholder="Grup Adı" required>
                    <select name="display_type" class="form-control mr-2">
                        <option value="radio">Radio</option>
                        <option value="select">Select</option>
                        <option value="checkbox">Checkbox</option>
                    </select>
                    <button type="submit" class="btn btn-success">Grup Ekle</button>
                </form>
            </div>
        </div>

        <?php foreach($groups as $g): ?>
        <div class="card mb-3">
            <div class="card-header">
                <strong><?php echo $g['name']; ?></strong> (<?php echo $g['display_type']; ?>)
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead><tr><th>Seçenek</th><th>Fiyat Etkisi</th><th>Tip</th></tr></thead>
                    <tbody>
                        <?php
                        $opts = $pdo->prepare("SELECT * FROM options WHERE group_id = ?");
                        $opts->execute([$g['id']]);
                        foreach($opts->fetchAll() as $o):
                        ?>
                        <tr>
                            <td><?php echo $o['name']; ?></td>
                            <td><?php echo $o['price_modifier']; ?></td>
                            <td><?php echo $o['modifier_type']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <hr>
                <h6>Yeni Seçenek Ekle</h6>
                <form method="POST" action="?action=add_option" class="form-inline">
                    <input type="hidden" name="group_id" value="<?php echo $g['id']; ?>">
                    <input type="text" name="name" class="form-control form-control-sm mr-2" placeholder="Seçenek Adı" required>
                    <input type="number" step="0.01" name="price_modifier" class="form-control form-control-sm mr-2" placeholder="0.00" required>
                    <select name="modifier_type" class="form-control form-control-sm mr-2">
                        <option value="fixed">Sabit (₺)</option>
                        <option value="percent">Yüzde (%)</option>
                        <option value="per_m2">m² Başına</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Ekle</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
