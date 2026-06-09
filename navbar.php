<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">obeQForum</a>
        <button class="navbar-expand-lg navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Ana Sayfa</a></li>
                <?php if (isset($_SESSION['usr_id'])): ?>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="#">Hoş Geldin, <?php echo htmlspecialchars($_SESSION['usr_username']); ?></a></li>
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-outline-danger" href="logout.php">Oturumu Kapat</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Giriş Yap</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-primary" href="register.php">Kayıt Ol</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>