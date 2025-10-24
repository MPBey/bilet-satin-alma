<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();

    if($_SESSION["user"]) {
		header("Location: index.php");
	}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - BulBilet</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="info-section">
            <div class="logo">🚌</div>
            <h1>BulBilet</h1>
            <p>Türkiye'nin her yerinde en ucuz otobüs biletleri. Konforlu ve güvenli yolculuğunuz için biz buradayız.</p>
            <ul class="features-list">
                <li>Milyonlarca memnun yolcu</li>
                <li>Güvenli ve hızlı ödeme</li>
                <li>7/24 müşteri destek</li>
                <li>En uygun fiyatlar garantili</li>
            </ul>
        </div>

        <div class="form-section">
            <a class="back-link" href="index.php">← Ana Sayfa</a>
            <h2>Giriş Yap</h2>
            <p class="form-subtitle">Hesabınıza giriş yaparak bilet satın almaya başlayın</p>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="email">E-Mail Adresi</label>
                    <input type="email" id="email" name="email" placeholder="ornek@email.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Şifre</label>
                    <input type="password" id="password" name="password" placeholder="Şifrenizi girin" required>
                </div>

                <div class="form-footer">
                    <a href="signup.php" class="forgot-password">Şifremi Unuttum</a>
                </div>

                <input type="submit" name="submit" class="login-btn" value="Giriş Yap">
                <?php
                    if($_POST["submit"]) {
                        $email = htmlspecialchars(trim($_POST["email"]), ENT_QUOTES, 'UTF-8');
                        $passwd = htmlspecialchars(trim($_POST["password"]), ENT_QUOTES, 'UTF-8');
                        
                        $login = $db->prepare("SELECT * FROM `user` WHERE `email` = :email");
                        $login->bindParam(":email", $email, PDO::PARAM_STR);
                        $login->execute();
                        $log = $login->fetch(PDO::FETCH_ASSOC);
                        
                        if($email == $log["email"]) {
						    if($passwd == $log["password"]) {
                                $_SESSION["user"] = $log["id"];
                                $_SESSION["role"] = $log["role"];
                                $_SESSION["fullname"] = $log["full_name"];
                                if($log["role"]=="companyw") {
                                    $_SESSION["company"] = $log["company_id"];
                                    ?>
                                    <script>
                                        window.location.href = "company.php";
                                    </script>
                                    <?php
                                } elseif($log["role"]=="admin") {
                                    ?>
                                    <script>
                                        window.location.href = "ch7JtxWdaCNf.php";
                                    </script>
                                    <?php
                                } else {
                                    ?>
                                    <script>
                                        window.location.href = "index.php";
                                    </script>
                                    <?php
                                }
                            } else {
                                ?>
                                <script>
                                    window.location.href = "login.php?e=passwd";
                                </script>
                                <?php
                            }
                        } else {
                            ?>
                            <script>
                                window.location.href = "login.php?e=email";
                            </script>
                            <?php
                        }
                    }
                ?>
            </form>

            <div class="divider">
                <span>veya</span>
            </div>

            <div class="social-login">
                <button class="social-btn">
                    <span class="social-icon">f</span>
                    Facebook
                </button>
                <button class="social-btn">
                    <span class="social-icon">G</span>
                    Google
                </button>
            </div>

            <div class="signup-link">
                Hesabınız yok mu? <a href="signup.php">Kayıt Ol</a>
            </div>
        </div>
    </div>
</body>
</html>