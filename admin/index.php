<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Simple stats for dashboard
$counts = [
    'categories' => 0,
    'products' => 0,
    'orders' => 0
];

if ($pdo) {
    $counts['categories'] = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $counts['products'] = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $counts['orders'] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - BiPencere Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        body { display: flex; }
        #sidebar { min-width: 250px; max-width: 250px; min-height: 100vh; background: #343a40; color: #fff; transition: all 0.3s; }
        #sidebar .sidebar-header { padding: 20px; background: #2c3136; }
        #sidebar ul.components { padding: 20px 0; }
        #sidebar ul li a { padding: 10px 20px; font-size: 1.1em; display: block; color: #fff; text-decoration: none; }
        #sidebar ul li a:hover { background: #454d55; }
        #content { width: 100%; padding: 20px; }
        .card-counter{ box-shadow: 2px 2px 10px #DADADA; margin: 5px; padding: 20px 10px; background-color: #fff; height: 100px; border-radius: 5px; transition: .3s linear all; }
        .card-counter:hover{ box-shadow: 4px 4px 20px #DADADA; transition: .3s linear all; }
        .card-counter.primary{ background-color: #007bff; color: #FFF; }
        .card-counter.danger{ background-color: #ef5350; color: #FFF; }
        .card-counter.success{ background-color: #66bb6a; color: #FFF; }
        .card-counter i{ font-size: 5em; opacity: 0.2; }
        .card-counter .count-numbers{ position: absolute; right: 35px; top: 20px; font-size: 32px; display: block; }
        .card-counter .count-name{ position: absolute; right: 35px; top: 65px; font-style: italic; text-transform: capitalize; opacity: 0.5; display: block; font-size: 18px; }
    </style>
</head>
<body>
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3>BiPencere Admin</h3>
        </div>
        <ul class="list-unstyled components">
            <li class="active"><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="categories.php"><i class="fas fa-list"></i> Kategoriler</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Ürünler</a></li>
            <li><a href="options.php"><i class="fas fa-cog"></i> Seçenekler</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Siparişler</a></li>
            <li><a href="settings.php"><i class="fas fa-sliders-h"></i> Ayarlar</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Çıkış Yap</a></li>
        </ul>
    </nav>

    <div id="content">
        <h2>Dashboard Özet</h2>
        <hr>
        <div class="row">
            <div class="col-md-4">
                <div class="card-counter primary">
                    <i class="fas fa-list"></i>
                    <span class="count-numbers"><?php echo $counts['categories']; ?></span>
                    <span class="count-name">Kategoriler</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-counter danger">
                    <i class="fas fa-box"></i>
                    <span class="count-numbers"><?php echo $counts['products']; ?></span>
                    <span class="count-name">Ürünler</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-counter success">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="count-numbers"><?php echo $counts['orders']; ?></span>
                    <span class="count-name">Siparişler</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
