<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();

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
    <title>Arama Sonuçları - BulBilet</title>
    <link rel="stylesheet" href="css/result.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php include_once 'inc/navbar.php'; ?>

    <div class="container">
        <br><br><br><br>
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
                    <input name="date" type="date" id="date" value="<?= $_SESSION["date"] ?>" required>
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

        <!-- Results Container -->
        <div class="results-container">

            <div class="trip-list">
                <?php
                    $trips = $db->prepare('SELECT trips.*, bus_company.name, bus_company.logo_path FROM `trips` JOIN bus_company ON trips.company_id = bus_company.id WHERE trips.destination_city = ? AND trips.departure_city = ? AND DATE(trips.departure_time) = ? ORDER BY trips.price ASC, trips.id DESC');
                    $trips->execute([$_SESSION["destination"], $_SESSION["departure"], $_SESSION["date"]]);
                    $trips->execute();
                    while($trip = $trips->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <div class="trip-item">
                    <div class="trip-item-header">
                        <div class="company-info">
                            <div class="company-logo">
                                <img src="<?= $trip["logo_path"] ?>" alt="">
                            </div>
                            <div class="company-details">
                                <h3><?= $trip["name"] ?></h3>
                                <p>Direkt Sefer</p>
                            </div>
                        </div>
                        <div class="trip-times">
                            <div class="time"><?= date('H.i', strtotime($trip["departure_time"])) ?> - <?= date('H.i', strtotime($trip["arrival_time"])) ?></div>
                            <div class="duration">
                                <?php
                                    $start = new DateTime($trip["departure_time"]);
                                    $end = new DateTime($trip["arrival_time"]);
                                    $fark = $start->diff($end);
                                    echo $fark->format('%D gün %H Saat %i Dakika');
                                ?>
                            </div>
                        </div>
                        <div class="trip-details">

                        </div>
                        <div class="trip-price-section">
                            <div class="price"><?= $trip["price"] ?> TL</div>
                            <div class="seats-left"><?= $trip["capacity"] ?> Kişilik</div>
                            <a href="choose.php?trip=<?= $trip["id"] ?>"><button class="book-btn">Bilet Al</button></a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <br><br>
    <?php include_once 'inc/footer.php'; ?>
</body>
</html>