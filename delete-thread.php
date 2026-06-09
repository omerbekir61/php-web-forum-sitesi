<?php
require_once 'config/db.php';

// Giriş kontrolü
if (!isset($_SESSION['usr_id'])) {
    header("Location: login.php");
    exit;
}

$thr_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    // Sadece konunun sahibi silebilsin diye AND kısıtlaması ekliyoruz (Güvenlik Önlemi)
    $sql = "DELETE FROM THREAD WHERE thr_id = :thr_id AND usr_id = :usr_id";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':thr_id' => $thr_id,
        ':usr_id' => $_SESSION['usr_id']
    ]);
    
    header("Location: index.php");
    exit;
} catch (PDOException $e) {
    die("Silme işlemi başarısız oldu: " . $e->getMessage());
}
?>