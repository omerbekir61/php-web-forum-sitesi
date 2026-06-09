<?php
// Veritabanı bağlantısını ve session yönetimini içeren dosyamızı çağırıyoruz
require_once 'config/db.php';

// Formdan dönecek bildirim mesajları için değişkenler
$message = '';
$messageClass = '';

// PRG YÖNTEMİ: Eğer yönlendirmeden gelen bir başarı mesajı varsa session'dan alıyoruz
if (isset($_SESSION['reg_success_message'])) {
    $message = $_SESSION['reg_success_message'];
    $messageClass = 'alert-success';
    unset($_SESSION['reg_success_message']); // Mesajı bir kez gösterdikten sonra temizliyoruz
}

// Form gönderildi mi (POST kontrolü)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['usr_username']);
    $email    = trim($_POST['usr_email']);
    $password = $_POST['usr_password'];

    if (empty($username) || empty($email) || empty($password)) {
        $message = "Lütfen tüm alanları doldurunuz.";
        $messageClass = "alert-danger";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $default_role = 3; // Standart üye rolü

        try {
            $sql = "INSERT INTO USER (role_id, usr_username, usr_email, usr_password) 
                    VALUES (:role_id, :username, :email, :password)";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':role_id'  => $default_role,
                ':username' => $username,
                ':email'    => $email,
                ':password' => $hashed_password
            ]);

            // PRG UYGULAMASI: Başarılı mesajını session'a yazıp sayfayı tertemiz yeniden yüklüyoruz
            $_SESSION['reg_success_message'] = "Kayıt başarıyla tamamlandı! Giriş yapabilirsiniz.";
            header("Location: register.php");
            exit;
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Bu kullanıcı adı veya e-posta adresi zaten kullanımda!";
            } else {
                $message = "Kayıt esnasında bir hata oluştu: " . $e->getMessage();
            }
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
    <title>Kayıt Ol - obeQForum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0">Forum Kayıt Formu</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($message)): ?>
                        <div class="alert <?php echo $messageClass; ?> alert-dismissible fade show" role="alert">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="register.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="usr_username" class="form-label">Kullanıcı Adı</label>
                            <input type="text" class="form-control" id="usr_username" name="usr_username" required>
                        </div>

                        <div class="mb-3">
                            <label for="usr_email" class="form-label">E-posta Adresi</label>
                            <input type="email" class="form-control" id="usr_email" name="usr_email" required>
                        </div>

                        <div class="mb-3">
                            <label for="usr_password" class="form-label">Şifre</label>
                            <input type="password" class="form-control" id="usr_password" name="usr_password" required>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Hesabımı Oluştur</button>
                        </div>
                        
                    </form>
                    
                </div>
                <div class="card-footer text-center py-3 bg-white">
                    <p class="mb-0 text-muted">Zaten hesabınız var mı? <a href="login.php" class="text-decoration-none">Giriş Yapın</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>