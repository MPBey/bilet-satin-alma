<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();

    if($_GET["i"] == "success") {
        if($_SESSION["email"]) {
            $login = $db->prepare("SELECT * FROM `user` WHERE `email` = :email");
            $login->bindParam(":email", $_SESSION["email"], PDO::PARAM_STR);
            $login->execute();
            $log = $login->fetch(PDO::FETCH_ASSOC);
            $_SESSION["user"] = $log["id"];
        }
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
    <title>BulBilet - Otobüs Bilet Satış</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php include_once 'inc/navbar.php'; ?>

    <section class="hero">
        <div class="container">
            <h2>Nereye Gitmek İstiyorsunuz?</h2>
            <p>Türkiye'nin her yerine otobüs biletleri</p>
        </div>
    </section>

    <div class="container">
        <form action="" method="POST" class="search-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="from">Nereden</label>
                    <select name="departure" id="from" required>
                        <?php foreach($provinces as $name): ?>
                            <option <?php
                                if(empty($_SESSION["departure"])) { if($name=="İstanbul") { echo 'selected'; } } elseif($name==$_SESSION["departure"]) { echo 'selected'; } ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="to">Nereye</label>
                    <select name="destination" id="to" required>
                        <?php foreach($provinces as $name): ?>
                            <option <?php
                                if(empty($_SESSION["destination"])) { if($name=="Ankara") { echo 'selected'; } } elseif($name==$_SESSION["destination"]) { echo 'selected'; } ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="date">Tarih</label>
                    <input name="date" type="date" id="date" value="<?php $_SESSION["date"] ?>" required>
                </div>
                <div class="form-group">
                    <label for="passengers">Yolcu Sayısı</label>
                    <input name="passenger" type="number" id="passengers" value="<?php
                    if($_SESSION["passenger"]) { echo $_SESSION["passenger"]; } else { echo "1"; }
                    ?>" min="1" max="9" required>
                </div>
            </div>
            <input name="submit" type="submit" class="search-btn" value="Ara">
            <?php
            if($_POST["submit"]) {
                $_SESSION["departure"] = $_POST["departure"];
                $_SESSION["destination"] = $_POST["destination"];
                $_SESSION["date"] = $_POST["date"];
                $_SESSION["passenger"] = $_POST["passenger"];
                ?>
                <script>
                    window.location.href = "result.php";
                </script>
                <?php
            }
            ?>
        </form>
    </div>

    <div class="container">
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Güvenli Ödeme</h3>
                <p>SSL şifreleme ile 100% güvenli ödeme işlemleri.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>En Uygun Fiyatlar</h3>
                <p>En düşük fiyatlarda en kaliteli otobüs hizmetleri sağlıyoruz.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Hızlı Rezervasyon</h3>
                <p>Saniyeler içinde bilet satın alın.</p>
            </div>
        </div>
    </div>

    <div class="container">
        <section class="trips-section">
            <h2>Son eklenen Seferler</h2>
            <?php
                $trips = $db->prepare('SELECT trips.*, bus_company.name FROM `trips` JOIN bus_company ON trips.company_id = bus_company.id ORDER BY trips.id DESC LIMIT 3');
                $trips->execute();
                while($trip = $trips->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div class="trip-card">
                <div class="trip-info">
                    <h3><?= $trip["departure_city"]; ?> → <?= $trip["destination_city"]; ?></h3>
                    <p>
                        <?= $trip['name']; ?>
                    </p>
                </div>
                <div class="trip-time">
                    <h4><?= $trip["departure_time"]; ?><br><?= $trip["arrival_time"];?></h4>
                    <p>
                        <?php
                            $start = new DateTime($trip["departure_time"]);
                            $end = new DateTime($trip["arrival_time"]);
                            $fark = $start->diff($end);
                            echo $fark->format('%D gün %H Saat %i Dakika');
                        ?>
                    </p>
                </div>
                <div class="trip-price">
                    <p>Koltuk Sayısı: <?= $trip["capacity"]; ?></p>
                    <div class="price"><?= $trip["price"]; ?> TL</div>
                </div>
                <a href="choose.php?trip=<?= $trip["id"]; ?>"><button class="book-btn">Satın Al</button></a>
            </div>
            <?php } ?>
        </section>
    </div>

    <section class="companies-section">
        <div class="container">
            <h2>Önde Gelen Otobüs Firmaları</h2>
            <div class="company-grid">
                <div class="company-card">
                    <div class="company-logo">🚌</div>
                    <h3>Metro Seyahat</h3>
                    <p>15+ yıl deneyim</p>
                </div>
                <div class="company-card">
                    <div class="company-logo">🚌</div>
                    <h3>Has Pamukkale</h3>
                    <p>20+ yıl deneyim</p>
                </div>
                <div class="company-card">
                    <div class="company-logo">🚌</div>
                    <h3>Kamil Turizm</h3>
                    <p>30+ yıl deneyim</p>
                </div>
                <div class="company-card">
                    <div class="company-logo">🚌</div>
                    <h3>Varan Koç</h3>
                    <p>25+ yıl deneyim</p>
                </div>
            </div>
        </div>
    </section>

    <?php include_once 'inc/footer.php'; ?>
</body>
</html>