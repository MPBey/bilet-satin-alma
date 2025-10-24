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
    <title>Kayıt Ol - BulBilet</title>
    <link rel="stylesheet" href="css/signup.css">
</head>
<body>
    <div class="register-container">
        <div class="info-section">
            <div class="logo">🚌</div>
            <h1>BulBilet</h1>
            <p>Katılın ve Türkiye'nin en uygun otobüs biletlerinden faydalanmaya başlayın. Hızlı, güvenli ve kolay.</p>
            
            <ul class="benefits-list">
                <li>Haftada 1000+ Bilet Satışı</li>
                <li>₺100 İlk Yolculuk İndirimi</li>
                <li>Puan Sistemi ile Ekstra Tasarruf</li>
                <li>Anında Onay ve E-Bilet</li>
            </ul>
        </div>

        <div class="form-section">
            <a class="back-link" href="index.php">← Ana Sayfa</a>
            <h2>Kayıt Ol</h2>
            <p class="form-subtitle">Hemen ücretsiz hesap oluşturun</p>

            <form action="" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstname">Ad</label>
                        <input type="text" id="firstname" name="name" placeholder="Adınız" required>
                    </div>
                    <div class="form-group">
                        <label for="lastname">Soyad</label>
                        <input type="text" id="lastname" name="surname" placeholder="Soyadınız" required>
                    </div>
                </div>

                <div class="form-group form-row full">
                    <label for="email">E-Mail Adresi</label>
                    <input type="email" id="email" name="email" placeholder="ornek@email.com" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Cinsiyet</label>
                        <select id="gender" name="gender" required>
                            <option value="">Seçiniz</option>
                            <option value="male">Erkek</option>
                            <option value="female">Kadın</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="birthdate">Doğum Tarihi</label>
                        <input type="date" id="birthdate" name="birthdate" required>
                    </div>
                </div>

                <div class="form-group form-row full">
                    <label for="password">Şifre</label>
                    <input type="password" id="password" name="passwd" placeholder="Güçlü bir şifre oluşturun" required>
                    <div class="strength-text">En az 8 karakter, harf, sayı ve sembol içermelidir</div>
                </div>

                <div class="form-group form-row full">
                    <label for="confirm-password">Şifre Doğrulama</label>
                    <input type="password" id="confirm-password" name="passwdr" placeholder="Şifrenizi tekrar girin" required>
                </div>

                <div class="agreement">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        <a href="#">Kullanım Şartları</a> ve <a href="#">Gizlilik Politikası</a>'nı okudum ve kabul ediyorum
                    </label>
                </div>
                <input type="submit" class="register-btn" name="submit" value="Hesap Oluştur">
                <?php
                    if($_POST["submit"]) {
                        $name = htmlspecialchars(trim($_POST["name"]), ENT_QUOTES, 'UTF-8');
                        $surname = htmlspecialchars(trim($_POST["surname"]), ENT_QUOTES, 'UTF-8');
                        $email = htmlspecialchars(trim($_POST["email"]), ENT_QUOTES, 'UTF-8');
                        $passwd = htmlspecialchars(trim($_POST["passwd"]), ENT_QUOTES, 'UTF-8');
                        $passwdr = htmlspecialchars(trim($_POST["passwdr"]), ENT_QUOTES, 'UTF-8');
                        $fullname = $name . " " . $surname;

                        $select = $db->prepare("SELECT * FROM `user`");
                        $select->execute();
                        $row = $select->fetch(PDO::FETCH_ASSOC);

                        if($email == $row["email"]) {
                            ?>
                            <script>
                                window.location.href = "signup.php?e=email";
                            </script>
                            <?php
                        } elseif($passwd != $passwdr) {
                            ?>
                            <script>
                                window.location.href = "signup.php?e=passwd";
                            </script>
                            <?php
                        } else {
                            $ekle = $db->prepare("INSERT INTO `user` (`full_name`, `gender`, `email`, `password`) VALUES (:full_name, :gender, :email, :passwd)");
                            $ekle->bindParam(":full_name", $fullname, PDO::PARAM_STR);
                            $ekle->bindParam(":gender", $_POST["gender"], PDO::PARAM_STR);
                            $ekle->bindParam(":email", $email, PDO::PARAM_STR);
                            $ekle->bindParam(":passwd", $passwd, PDO::PARAM_STR);

                            if($ekle->execute()) {
                                $_SESSION["email"] = $email;
                                ?>
                                <script>
                                    window.location.href = "index.php?i=success";
                                </script>
                                <?php
                            } else {
                                ?>
                                <script>
                                    window.location.href = "signup.php?e=error";
                                </script>
                                <?php
                            }
                        }
                    }
                ?>
            </form>

            <div class="divider">
                <span>veya</span>
            </div>

            <div class="social-signup">
                <button class="social-btn">
                    <span class="social-icon">f</span>
                    Facebook
                </button>
                <button class="social-btn">
                    <span class="social-icon">G</span>
                    Google
                </button>
            </div>

            <div class="login-link">
                Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a>
            </div>
        </div>
    </div>
</body>
</html>