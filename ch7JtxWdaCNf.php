<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();
    
    if($_SESSION["role"]!="admin") {
        header("Location: login.php");
    }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firma Yönetimi - BulBilet Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php include_once 'inc/navbar.php'; ?>

    <main>
        <div class="container">
            <a href="dCrr2hbXG2Rp.php" class="back-link">← Kullanıcı Yönetimine Dön</a>
            <div class="page-header">
                <h2 class="page-title">Firma Yönetimi</h2>
                <div class="header-actions">
                    <form action="" method="POST" enctype="multipart/form-data">
                    <input type="text" name="firmname" class="search-box" placeholder="Firma adı giriniz.">
                    <label class="file-upload-label" for="photo">
                        📷 Fotoğraf Seç
                    </label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                    <input type="submit" name="submit" class="btn btn-primary" value="+ Yeni Firma Ekle">
                    <?php
                    if($_POST["submit"] ?? false) {
                        $file = $_FILES["photo"];
                        $filename = $file["name"];
                        $tmp_name = $file["tmp_name"];
                        $file_size = $file["size"];
                        $file_type = $file["type"];
                        $allowed_types = ["image/png", "image/jpeg", "image/gif"];
                        $max_size = 5 * 1024 * 1024; // 5MB
                        if (!in_array($file_type, $allowed_types)) {
                            echo "Sadece JPG, PNG, GIF kabul edilir!";
                            exit;
                        }
                        if ($file_size > $max_size) {
                            echo "Dosya çok büyük! Max 5MB";
                            exit;
                        }
                        
                        $new_filename = uniqid() . "_" . time() . ".jpg";
                        $upload_dir = "companyimg/";
                        $file_path = $upload_dir . $new_filename;
                        if (move_uploaded_file($tmp_name, $file_path)) {
                            $firmname = htmlspecialchars(trim($_POST["firmname"]), ENT_QUOTES, 'UTF-8');
                            $insert = $db->prepare("INSERT INTO `bus_company` (`name`, `photo_path`) VALUES (:names, :photo_path)");
                            $insert->bindParam(":names", $firmname);
                            $insert->bindParam(":photo_path", $file_path);
                            $insert->execute();
                        }
                    }
                    ?>
                    </form>
                </div>
            </div>

            <!-- Companies Grid -->
            <div class="companies-container">
                <!-- Company Card 1 -->
                <?php
                $companys = $db->prepare("SELECT * FROM `bus_company` ORDER BY `id` DESC");
                $companys->execute();
                while($company = $companys->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <div class="company-card">
                    <div class="company-header">
                        <img class="company-logo" src="<?= $company["logo_path"] ?>">
                        <div class="company-title-section">
                            <div class="company-name"><?= $company["name"] ?></div>
                        </div>
                        <div class="company-title-section">
                            <div class="company-name">Şirket id: <?= $company["id"] ?></div>
                        </div>
                    </div>
                    <div class="company-body">
                        <div class="company-info-row">
                            <span class="company-info-label">Durum:</span>
                            <span class="status-badge status-active">✓ Aktif</span>
                        </div>
                        <div class="company-info-row">
                            <span class="company-info-label">Kayıt Tarihi:</span>
                            <span class="company-info-value"><?= $company["created_at"] ?></span>
                        </div>

                        <div class="divider"></div>

                        <div class="company-actions">
                            <a href="#"><button class="action-btn">✏️ Düzenle</button></a>
                            <a href="delete.php?company=<?= $company["id"] ?>"><button class="action-btn danger">🗑️ Sil</button></a>
                        </div>
                    </div>
                </div>
                <?php } ?>
                </div>
            </div>
        </div>
    </main>
    <?php include_once 'inc/footer.php'; ?>
</body>
</html>