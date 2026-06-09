<?php
require_once 'config/db.php';
include 'includes/header.php';
include 'includes/navbar.php';

// SQL Ödevindeki JOIN sorgusunun benzeriyle verileri çekiyoruz
try {
    $sql = "SELECT T.*, U.usr_username, C.cat_name 
            FROM THREAD T
            INNER JOIN USER U ON T.usr_id = U.usr_id
            INNER JOIN CATEGORY C ON T.cat_id = C.cat_id
            ORDER BY T.thr_created_at DESC";
    $stmt = $db->query($sql);
    $threads = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Veri çekme hatası: " . $e->getMessage());
}
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Tartışma Başlıkları</h2>
        <?php if (isset($_SESSION['usr_id'])): ?>
            <a href="create-thread.php" class="btn btn-primary">+ Yeni Konu Aç</a>
        <?php else: ?>
            <span class="text-muted small">Konu açmak için giriş yapmalısınız.</span>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?php if (count($threads) > 0): ?>
                <?php foreach ($threads as $thread): ?>
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($thread['cat_name']); ?></span>
                                <h5 class="card-title mb-1">
                                  <a href="view-thread.php?id=<?php echo $thread['thr_id']; ?>" class="text-decoration-none text-dark fw-bold">
                                     <?php echo htmlspecialchars($thread['thr_title']); ?>
                                 </a>
                                </h5>
                                <small class="text-muted">@<?php echo htmlspecialchars($thread['usr_username']); ?> tarafından <?php echo $thread['thr_created_at']; ?> tarihinde açıldı.</small>
                            </div>
                            
                            <?php if (isset($_SESSION['usr_id']) && $_SESSION['usr_id'] == $thread['usr_id']): ?>
                                <div>
                                    <a href="edit-thread.php?id=<?php echo $thread['thr_id']; ?>" class="btn btn-sm btn-outline-warning me-1">Düzenle</a>
                                    <a href="delete-thread.php?id=<?php echo $thread['thr_id']; ?>" class="btn btn-sm btn-outline-danger">Sil</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info text-center">Henüz açılmış bir tartışma başlığı bulunmuyor.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>