<?php
require_once '../includes/db.php';

if (!$pdo) {
    die("Lütfen önce includes/db.php dosyasındaki veritabanı ayarlarını yapın.");
}

$sql = file_get_contents('../db_schema.sql');
$queries = explode(';', $sql);

try {
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            $pdo->exec($query);
        }
    }

    // Create default admin user
    $username = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT IGNORE INTO admin_users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);

    echo "<h1>Kurulum Başarılı!</h1>";
    echo "<p>Tablolar oluşturuldu ve varsayılan yönetici hesabı eklendi.</p>";
    echo "<p>Kullanıcı Adı: admin <br> Şifre: admin123</p>";
    echo "<p><strong>GÜVENLİK UYARISI:</strong> Lütfen bu dosyayı (admin/setup.php) sunucudan silin ve giriş yaptıktan sonra şifrenizi değiştirin.</p>";
    echo "<a href='login.php'>Giriş Sayfasına Git</a>";

} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?>
