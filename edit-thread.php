<?php
require_once 'config/db.php';

if (!isset($_SESSION['usr_id'])) {
    header("Location: login.php");
    exit;
}

$thr_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Konunun mevcut bilgilerini ve sahibi doğrulamak için çekiyoruz
$stmt = $db->prepare("SELECT * FROM THREAD WHERE thr_id = :thr_id LIMIT 1");
$stmt->execute([':thr_id' => $thr_id]);
$thread = $stmt->fetch();

// Konu yoksa veya giriş yapan kişiye ait değilse düzenleme engellenir
if (!$thread || $thread['usr_id'] != $_SESSION['usr_id']) {
    header("Location: index.php");
    exit;
}

$categories = $db->query("SELECT * FROM CATEGORY")->fetchAll();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['thr_title']);
    $cat_id = intval($_POST['cat_id']);

    if (!empty($title) && !empty($cat_id)) {
        try {
            $sql = "UPDATE THREAD SET thr_title = :title, cat_id = :cat_id WHERE thr_id = :thr_id";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':title'  => $title,
                ':cat_id' => $cat_id,
                ':thr_id' => $thr_id
            ]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $message = "Güncelleme hatası: " . $e->getMessage();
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
                <div class="card-header bg-warning text-dark fw-bold">Konu Başlığını Düzenle</div>
                <div class="card-body">
                    <?php if(!empty($message)): ?> <div class="alert alert-danger"><?php echo $message; ?></div> <?php endif; ?>
                    
                    <form action="edit-thread.php?id=<?php echo $thr_id; ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="cat_id" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['cat_id']; ?>" <?php echo ($cat['cat_id'] == $thread['cat_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['cat_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Başlık</label>
                            <input type="text" class="form-control" name="thr_title" value="<?php echo htmlspecialchars($thread['thr_title']); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-warning">Değişiklikleri Kaydet</button>
                        <a href="index.php" class="btn btn-light">Vazgeç</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>