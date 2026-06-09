<?php
require_once 'config/db.php';

$thr_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 1. ADIM: Konu başlığı bilgilerini veritabanından çekiyoruz
$stmt = $db->prepare("SELECT T.*, U.usr_username, C.cat_name 
                      FROM THREAD T 
                      INNER JOIN USER U ON T.usr_id = U.usr_id 
                      INNER JOIN CATEGORY C ON T.cat_id = C.cat_id 
                      WHERE T.thr_id = :id LIMIT 1");
$stmt->execute([':id' => $thr_id]);
$thread = $stmt->fetch();

// Konu yoksa ana sayfaya postala
if (!$thread) {
    header("Location: index.php");
    exit;
}

// 2. ADIM: Form gönderildiyse (Yeni Mesaj Yazma - POST Tablosuna CREATE işlemi)
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['usr_id'])) {
    $content = trim($_POST['pst_content']);
    $usr_id  = $_SESSION['usr_id'];

    if (!empty($content)) {
        try {
            $sql = "INSERT INTO POST (thr_id, usr_id, pst_content) VALUES (:thr_id, :usr_id, :content)";
            $insertStmt = $db->prepare($sql);
            $insertStmt->execute([
                ':thr_id'  => $thr_id,
                ':usr_id'  => $usr_id,
                ':content' => $content
            ]);
            
            // Sayfa yenilenmesinde formun tekrar gönderilmesini engellemek için sayfayı yeniden yüklüyoruz (PRG)
            header("Location: view-thread.php?id=" . $thr_id);
            exit;
        } catch (PDOException $e) {
            $message = "Mesaj gönderilirken hata oluştu: " . $e->getMessage();
        }
    }
}

// 3. ADIM: Bu konuya ait yazılmış tüm mesajları çekiyoruz (POST Tablosundan READ işlemi)
$postStmt = $db->prepare("SELECT P.*, U.usr_username 
                          FROM POST P 
                          INNER JOIN USER U ON P.usr_id = U.usr_id 
                          WHERE P.thr_id = :thr_id 
                          ORDER BY P.pst_created_at ASC");
$postStmt->execute([':thr_id' => $thr_id]);
$posts = $postStmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($thread['cat_name']); ?></span>
            <h2 class="fw-bold"><?php echo htmlspecialchars($thread['thr_title']); ?></h2>
            <small class="text-muted">@<?php echo htmlspecialchars($thread['usr_username']); ?> tarafından açıldı | Tarih: <?php echo $thread['thr_created_at']; ?></small>
            <div class="mt-3">
                <a href="index.php" class="btn btn-sm btn-outline-secondary"><- Ana Sayfaya Dön</a>
            </div>
        </div>
    </div>

    <h4 class="mb-3">Mesajlar (<?php echo count($posts); ?>)</h4>
    <?php if (count($posts) > 0): ?>
        <?php foreach ($posts as $post): ?>
    <div class="card mb-3 border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <div>
                    <strong class="text-primary">@<?php echo htmlspecialchars($post['usr_username']); ?></strong>
                    <small class="text-muted ms-2"><?php echo $post['pst_created_at']; ?></small>
                </div>
                
                <?php if (isset($_SESSION['usr_id']) && $_SESSION['usr_id'] == $post['usr_id']): ?>
                    <div>
                        <a href="delete-post.php?id=<?php echo $post['pst_id']; ?>&thr_id=<?php echo $thr_id; ?>" 
                           class="btn btn-sm btn-outline-danger py-0 px-2" > Sil
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            <p class="mb-0 text-dark"><?php echo nl2br(htmlspecialchars($post['pst_content'])); ?></p>
        </div>
    </div>
<?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-light border text-center py-4">Bu konuya henüz hiç mesaj yazılmamış. İlk mesajı siz yazın!</div>
    <?php endif; ?>

    <?php if (isset($_SESSION['usr_id'])): ?>
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-dark text-white">Konuya Cevap Yaz</div>
            <div class="card-body">
                <?php if(!empty($message)): ?> <div class="alert alert-danger"><?php echo $message; ?></div> <?php endif; ?>
                
                <form action="view-thread.php?id=<?php echo $thr_id; ?>" method="POST">
                    <div class="mb-3">
                        <label for="pst_content" class="form-label">Mesajınız</label>
                        <textarea class="form-control" id="pst_content" name="pst_content" rows="4" placeholder="Fikirlerinizi buraya yazabilirsiniz..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Mesajı Gönder</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center mt-4">Cevap yazabilmek için lütfen <a href="login.php" class="alert-link">giriş yapın</a>.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>