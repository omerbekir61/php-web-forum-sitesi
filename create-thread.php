<?php
require_once 'config/db.php';

// Oturum kontrolü: Giriş yapmayanlar konu açamaz
if (!isset($_SESSION['usr_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$messageClass = '';

// Kategorileri listelemek için çekiyoruz
$categories = $db->query("SELECT * FROM CATEGORY")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['thr_title']);
    $cat_id = intval($_POST['cat_id']);
    $usr_id = $_SESSION['usr_id'];

    if (empty($title) || empty($cat_id)) {
        $message = "Lütfen başlık ve kategori alanlarını doldurunuz.";
        $messageClass = "alert-danger";
    } else {
        try {
            $sql = "INSERT INTO THREAD (cat_id, usr_id, thr_title) VALUES (:cat_id, :usr_id, :title)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':cat_id' => $cat_id,
                ':usr_id' => $usr_id,
                ':title'  => $title
            ]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $message = "Hata oluştu: " . $e->getMessage();
            $messageClass = "alert-danger";
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Yeni Tartışma Başlığı Oluştur</h5>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($message)): ?>
                        <div class="alert <?php echo $messageClass; ?>"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <form action="create-thread.php" method="POST">
                        <div class="mb-3">
                            <label for="cat_id" class="form-label">Kategori Seçin</label>
                            <select class="form-select" id="cat_id" name="cat_id" required>
                                <option value="">Seçiniz...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['cat_id']; ?>"><?php echo htmlspecialchars($cat['cat_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="thr_title" class="form-label">Başlık</label>
                            <input type="text" class="form-control" id="thr_title" name="thr_title" placeholder="Konu başlığını net ifade edin" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Başlığı Yayınla</button>
                        <a href="index.php" class="btn btn-light">İptal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>