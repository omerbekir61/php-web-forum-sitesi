<?php
require_once 'config/db.php';

// Oturum kontrolü: Giriş yapmayan hiç kimse bu dosyayı tetiklemeyebilir
if (!isset($_SESSION['usr_id'])) {
    header("Location: login.php");
    exit;
}

// URL'den gelen mesaj ID'sini ve geri döneceğimiz konu ID'sini alıyoruz
$pst_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$thr_id = isset($_GET['thr_id']) ? intval($_GET['thr_id']) : 0;

try {
    // GÜVENLİK: Sadece mesajı yazan kişi silebilsin diye AND usr_id kontrolü ekliyoruz
    $sql = "DELETE FROM POST WHERE pst_id = :pst_id AND usr_id = :usr_id";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':pst_id' => $pst_id,
        ':usr_id' => $_SESSION['usr_id']
    ]);
    
    // Silme işleminden sonra kullanıcının kaldığı konunun detay sayfasına pürüzsüzce geri dönüyoruz
    if ($thr_id > 0) {
        header("Location: view-thread.php?id=" . $thr_id);
    } else {
        header("Location: index.php");
    }
    exit;
} catch (PDOException $e) {
    die("Mesaj silme işlemi başarısız oldu: " . $e->getMessage());
}
?>