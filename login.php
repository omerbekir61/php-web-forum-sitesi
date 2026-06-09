<?php
// Veritabanı bağlantısı ve otomatik session_start() içeren yapı çağrılıyor
require_once 'config/db.php';

// Kullanıcı zaten giriş yapmışsa doğrudan ana sayfaya yönlendir
if (isset($_SESSION['usr_id'])) {
    header("Location: index.php");
    exit;
}

$message = '';
$messageClass = '';

// Form gönderildi mi kontrolü (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = trim($_POST['username_or_email']);
    $password          = $_POST['usr_password'];

    if (empty($username_or_email) || empty($password)) {
        $message = "Lütfen tüm alanları doldurunuz.";
        $messageClass = "alert-danger";
    } else {
        try {
            $sql = "SELECT * FROM USER WHERE usr_username = :username OR usr_email = :email LIMIT 1";
            $stmt = $db->prepare($sql);
    
            // İki parametreye de formdan gelen aynı değişken değerini bağlıyoruz
            $stmt->execute([
                ':username' => $username_or_email,
                ':email'    => $username_or_email
            ]);
            $user = $stmt->fetch();

            // Kullanıcı bulundu mu ve şifre veritabanındaki hash ile eşleşiyor mu kontrolü
            if ($user && password_verify($password, $user['usr_password'])) {
                
                // GÜVENLİK KURALI: Düz çerezler yerine kılavuza uygun PHP Session yapısı
                $_SESSION['usr_id']       = $user['usr_id'];
                $_SESSION['usr_username'] = $user['usr_username'];
                $_SESSION['role_id']      = $user['role_id'];
                
                // Başarılı giriş sonrası ana sayfaya yönlendirme
                header("Location: index.php");
                exit;
                
            } else {
                $message = "Hatalı kullanıcı adı, e-posta veya şifre!";
                $messageClass = "alert-danger";
            }
        } catch (PDOException $e) {
            $message = "Sistem hatası oluştu: " . $e->getMessage();
            $messageClass = "alert-danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - obeQForum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm mt-5">
                <div class="card-header bg-success text-white text-center py-3">
                    <h4 class="mb-0">Forum Üye Girişi</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($message)): ?>
                        <div class="alert <?php echo $messageClass; ?> alert-dismissible fade show" role="alert">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="username_or_email" class="form-label">Kullanıcı Adı veya E-posta</label>
                            <input type="text" class="form-control" id="username_or_email" name="username_or_email" required>
                        </div>

                        <div class="mb-3">
                            <label for="usr_password" class="form-label">Şifre</label>
                            <input type="password" class="form-control" id="usr_password" name="usr_password" required>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success">Giriş Yap</button>
                        </div>
                        
                    </form>
                    
                </div>
                <div class="card-footer text-center py-3 bg-white">
                    <p class="mb-0 text-muted">Henüz hesabınız yok mu? <a href="register.php" class="text-decoration-none">Kayıt Olun</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>