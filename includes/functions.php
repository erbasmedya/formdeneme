<?php
// Global functions for BiPencere Clone

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function formatPrice($price) {
    return number_format($price, 2, ',', '.') . ' ₺';
}

function getSetting($key, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function calculatePrice($product_id, $width, $height, $selected_options) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    if (!$product) return 0;

    $total = (float)$product['base_price'];
    $w_m = (float)$width / 100;
    $h_m = (float)$height / 100;
    $area = $w_m * $h_m;

    if (!empty($selected_options)) {
        foreach ($selected_options as $group_id => $option_id) {
            $stmt = $pdo->prepare("SELECT * FROM options WHERE id = ? AND group_id = ?");
            $stmt->execute([$option_id, $group_id]);
            $opt = $stmt->fetch();
            if ($opt) {
                $modifier = (float)$opt['price_modifier'];
                if ($opt['modifier_type'] == 'fixed') {
                    $total += $modifier;
                } elseif ($opt['modifier_type'] == 'percent') {
                    $total += (float)$product['base_price'] * ($modifier / 100);
                } elseif ($opt['modifier_type'] == 'per_m2') {
                    $total += $modifier * $area;
                }
            }
        }
    }
    return round($total, 2);
}

function handleUpload($file, $target_dir = "../assets/uploads/") {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;

    $filename = time() . '_' . basename($file["name"]);
    $target_file = $target_dir . $filename;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image
    $check = getimagesize($file["tmp_name"]);
    if($check === false) return null;

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "svg" && $imageFileType != "webp") {
        return null;
    }

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return "assets/uploads/" . $filename;
    } else {
        return null;
    }
}
?>
