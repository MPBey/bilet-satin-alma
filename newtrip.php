<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();

    if(empty($_SESSION["company"])) {
        header("login.php");
    }

    $provinces = [
        1 => 'Adana',
        2 => 'Adıyaman',
        3 => 'Afyon',
        4 => 'Ağrı',
        5 => 'Amasya',
        6 => 'Ankara',
        7 => 'Antalya',
        8 => 'Artvin',
        9 => 'Aydın',
        10 => 'Balıkesir',
        11 => 'Bilecik',
        12 => 'Bingöl',
        13 => 'Bitlis',
        14 => 'Bolu',
        15 => 'Burdur',
        16 => 'Bursa',
        17 => 'Çanakkale',
        18 => 'Çankırı',
        19 => 'Çorum',
        20 => 'Denizli',
        21 => 'Diyarbakır',
        22 => 'Edirne',
        23 => 'Elazığ',
        24 => 'Erzincan',
        25 => 'Erzurum',
        26 => 'Eskişehir',
        27 => 'Gaziantep',
        28 => 'Giresun',
        29 => 'Gümüşhane',
        30 => 'Hakkari',
        31 => 'Hatay',
        32 => 'Isparta',
        33 => 'İçel (Mersin)',
        34 => 'İstanbul',
        35 => 'İzmir',
        36 => 'Kars',
        37 => 'Kastamonu',
        38 => 'Kayseri',
        39 => 'Kırklareli',
        40 => 'Kırşehir',
        41 => 'Kocaeli',
        42 => 'Konya',
        43 => 'Kütahya',
        44 => 'Malatya',
        45 => 'Manisa',
        46 => 'Kahramanmaraş',
        47 => 'Mardin',
        48 => 'Muğla',
        49 => 'Muş',
        50 => 'Nevşehir',
        51 => 'Niğde',
        52 => 'Ordu',
        53 => 'Rize',
        54 => 'Sakarya',
        55 => 'Samsun',
        56 => 'Siirt',
        57 => 'Sinop',
        58 => 'Sivas',
        59 => 'Tekirdağ',
        60 => 'Tokat',
        61 => 'Trabzon',
        62 => 'Tunceli',
        63 => 'Şanlıurfa',
        64 => 'Uşak',
        65 => 'Van',
        66 => 'Yozgat',
        67 => 'Zonguldak',
        68 => 'Aksaray',
        69 => 'Bayburt',
        70 => 'Karaman',
        71 => 'Kırıkkale',
        72 => 'Batman',
        73 => 'Şırnak',
        74 => 'Bartın',
        75 => 'Ardahan',
        76 => 'Iğdır',
        77 => 'Yalova',
        78 => 'Karabük',
        79 => 'Kilis',
        80 => 'Osmaniye',
        81 => 'Düzce'
    ];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Sefer Ekle - BulBilet</title>
    <link rel="stylesheet" href="css/newtrip.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php include_once 'inc/navbar.php'; ?>

    <main>
        <div class="container">
            <a href="company.php" class="back-link">← Sefer Yönetimine Dön</a>
            <div class="form-container">
                <div class="form-header">
                    <h2 class="form-title">📋 Yeni Sefer Oluştur</h2>
                </div>
                <form action="" method="POST">
                    <div class="form-section">
                        <div class="section-title">
                            <span class="section-icon">🗺️</span>
                            Güzergah Bilgileri
                        </div>
                        <div class="form-grid two-col">
                            <div class="form-group">
                                <label>Kalkış Şehri <span class="required">*</span></label>
                                <select name="departure" required>
                                <?php foreach($provinces as $name): ?>
                                    <option <?php
                                        if(empty($_SESSION["departure"])) { if($name=="İstanbul") { echo 'selected'; } } elseif($name==$_SESSION["departure"]) { echo 'selected'; } ?>><?= $name ?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Varış Şehri <span class="required">*</span></label>
                                <select name="destination" required>
                                <?php foreach($provinces as $name): ?>
                                    <option <?php
                                        if(empty($_SESSION["destination"])) { if($name=="Ankara") { echo 'selected'; } } elseif($name==$_SESSION["destination"]) { echo 'selected'; } ?>><?= $name ?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                    <div class="form-section">
                        <div class="section-title">
                            <span class="section-icon">📅</span>
                            Tarih ve Saat Bilgileri
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Kalkış Tarihi <span class="required">*</span></label>
                                <input name="departure_date" type="date" required>
                                <span class="help-text">Seferin yapılacağı tarih</span>
                            </div>

                            <div class="form-group">
                                <label>Kalkış Saati <span class="required">*</span></label>
                                <input name="departure_hour" type="time" required>
                                <span class="help-text">Otobüsün kalkacağı saat (örn: 08:00)</span>
                            </div>

                            <div class="form-group">
                                <label>Varış Tarihi <span class="required">*</span></label>
                                <input name="arrival_date" type="date" required>
                                <span class="help-text">Seferin yapılacağı tarih</span>
                            </div>

                            <div class="form-group">
                                <label>Varış Saati <span class="required">*</span></label>
                                <input name="arrival_time" type="time" required>
                                <span class="help-text">Otobüsün varacağı tahmini saat</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-title">
                            <span class="section-icon">🎫</span>
                            Bilet ve Kapasite Bilgileri
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Bilet Fiyatı (₺) <span class="required">*</span></label>
                                <input type="number" name="price" placeholder="Yalnızca sayı giriniz." min="0" step="0.01" required>
                                <span class="help-text">Bir biletin satış fiyatı</span>
                            </div>

                            <div class="form-group">
                                <label>Toplam Koltuk Sayısı <span class="required">*</span></label>
                                <input type="number" name="capacity" placeholder="Yalnızca sayı giriniz." min="1" step="1" required>
                                <span class="help-text">Otobüsün toplam koltuk kapasitesi</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="company.php" class="btn btn-secondary">← Vazgeç</a>
                        <input type="submit" name="submit" class="btn btn-primary" value="Sefer Ekle ✓">
                    </div>
                    <?php
                        if($_POST["submit"]) {
                            $dep = htmlspecialchars(trim($_POST["departure"]), ENT_QUOTES, 'UTF-8');
                            $dest = htmlspecialchars(trim($_POST["destination"]), ENT_QUOTES, 'UTF-8');
                            $departuref = new DateTime($_POST["departure_date"] . " " . $_POST["departure_hour"]);
                            $arrivalf = new DateTime($_POST["arrival_date"] . " " . $_POST["arrival_time"]);
                            $departure = $departuref->format('Y-m-d H:i:s');
                            $arrival = $arrivalf->format('Y-m-d H:i:s');
                            $price = htmlspecialchars(trim($_POST["price"]), ENT_QUOTES, 'UTF-8');
                            $capacity = htmlspecialchars(trim($_POST["capacity"]), ENT_QUOTES, 'UTF-8');
                            $insert = $db->prepare("INSERT INTO `trips` 
                                                    (`departure_time`, `arrival_time`, `departure_city`, `destination_city`, `price`, `capacity`, `company_id`) 
                                                    VALUES (:departure_time, :arrival_time, :departure_city, :arrival_city, :price, :capacity, :company_id)");
                            
                            $insert->bindParam(":departure_time", $departure);
                            $insert->bindParam(":arrival_time", $arrival);
                            $insert->bindParam(":departure_city", $dep);
                            $insert->bindParam(":arrival_city", $dest);
                            $insert->bindParam(":price", $price, PDO::PARAM_INT);
                            $insert->bindParam(":capacity", $capacity, PDO::PARAM_INT);
                            $insert->bindParam(":company_id", $_SESSION["company"], PDO::PARAM_INT);
                            if($insert->execute()) {
                                ?>
                                <script>
                                    window.location.href = "company.php?i=success";
                                </script>
                                <?php
                            }
                        }
                    ?>
                </form>
            </div>
        </div>
    </main>
    <?php include_once 'inc/footer.php'; ?>
</body>
</html>