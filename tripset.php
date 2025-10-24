<?php
   error_reporting(0);

    require_once 'inc/db.php';

    session_start();

    if(empty($_SESSION["company"])) {
        header("Location: login.php");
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
    <title>Sefer Düzenleme - BulBilet</title>
    <link rel="stylesheet" href="css/tripset.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php
    include_once 'inc/navbar.php';
    if(empty($_GET["trip"])) {
        ?>
        <script>
            window.location.href = "company.php";
        </script>
        <?php
    }
    $id = $_GET["trip"];
    $trips = $db->prepare("SELECT * FROM `trips` WHERE `id` = $id");
	$trips->execute();
	$trip = $trips->fetch(PDO::FETCH_ASSOC);
    $depdate = date('Y-m-d', strtotime($trip["departure_time"]));
    $deptime = date('H:i', strtotime($trip["departure_time"]));
    $arrdate = date('Y-m-d', strtotime($trip["arrival_time"]));
    $arrtime = date('H:i', strtotime($trip["arrival_time"]));
    ?>
    <main>
        <div class="container">
            <a href="company.php" class="back-link">← Sefer Yönetimine Dön</a>
            <div class="edit-container">
                <h2 class="form-title">✏️ Sefer Bilgilerini Düzenle</h2>
                <form action="" method="POST">
                    <div class="form-section">
                        <div class="section-title">
                            <span class="section-icon">🗺️</span>
                            Güzergah Bilgileri
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Kalkış Şehri</label>
                                <select name="dep-city">
                                <?php foreach($provinces as $name): ?>
                                    <option <?php
                                        if(empty($trip["departure_city"])) { if($name=="İstanbul") { echo 'selected'; } } elseif($name==$trip["departure_city"]) { echo 'selected'; } ?>><?= $name ?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Varış Şehri</label>
                                <select name="des-city">
                                <?php foreach($provinces as $name): ?>
                                    <option <?php
                                        if(empty($trip["destination_city"])) { if($name=="Ankara") { echo 'selected'; } } elseif($name==$trip["destination_city"]) { echo 'selected'; } ?>><?= $name ?></option>
                                <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-title">
                            <span class="section-icon">📅</span>
                            Tarih ve Saat
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Kalkış Tarihi</label>
                                <input name="departure_date" type="date" value="<?= $depdate ?>">
                            </div>
                            <div class="form-group">
                                <label>Kalkış Saati</label>
                                <input name="departure_hour" type="time" value="<?= $deptime ?>">
                            </div>
                            <div class="form-group">
                                <label>Varış Tarihi</label>
                                <input name="arrival_date" type="date" value="<?= $arrdate ?>">
                            </div>
                            <div class="form-group">
                                <label>Varış Saati</label>
                                <input name="arrival_hour" type="time" value="<?= $arrtime ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Bilet Fiyatı -->
                    <div class="form-section">
                        <div class="section-title">
                            <span class="section-icon">💳</span>
                            Bilet ve Fiyatlandırma
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Bilet Fiyatı (₺)</label>
                                <input type="number" name="price" value="<?= $trip["price"] ?>" min="0" step="0.01">
                            </div>
                            <div class="form-group">
                                <label>Toplam Koltuk Sayısı</label>
                                <input type="number" name="capacity" value="<?= $trip["capacity"] ?>" placeholder="Yalnızca sayı giriniz." min="1" step="1">
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="form-buttons">
                        <button type="button" class="btn btn-secondary">İptal</button></a>
                        <input type="submit" name="submit" class="btn btn-primary" value="Değişiklikleri Kaydet">
                    </div>
                    <?php
                        if($_POST["submit"]) {
                            $dep = htmlspecialchars(trim($_POST["dep-city"]), ENT_QUOTES, 'UTF-8');
                            $dest = htmlspecialchars(trim($_POST["des-city"]), ENT_QUOTES, 'UTF-8');
                            $departuref = new DateTime($_POST["departure_date"] . " " . $_POST["departure_hour"]);
                            $arrivalf = new DateTime($_POST["arrival_date"] . " " . $_POST["arrival_hour"]);
                            $departure = $departuref->format('Y-m-d H:i:s');
                            $arrival = $arrivalf->format('Y-m-d H:i:s');
                            $price = htmlspecialchars(trim($_POST["price"]), ENT_QUOTES, 'UTF-8');
                            $capacity = htmlspecialchars(trim($_POST["capacity"]), ENT_QUOTES, 'UTF-8');

                            $update = $db->prepare("UPDATE `trips` 
                                                SET `departure_city` = :dep,
                                                    `destination_city` = :dest,
                                                    `departure_time` = :departure,
                                                    `arrival_time` = :arrival,
                                                    `price` = :price,
                                                    `capacity` = :capacity
                                                WHERE id = :id");
                            
                            $update->bindParam(":dep", $dep);
                            $update->bindParam(":dest", $dest);
                            $update->bindParam(":departure", $departure);
                            $update->bindParam(":arrival", $arrival);
                            $update->bindParam(":price", $price, PDO::PARAM_INT);
                            $update->bindParam(":capacity", $capacity, PDO::PARAM_INT);
                            $update->bindParam(":id", $id, PDO::PARAM_INT);
                            if($update->execute()) {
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

            <div class="passengers-section">
                <div class="section-header">
                    <h2 class="passengers-title">👥 Bilet Alan Yolcular</h2>
                </div>
                <table class="passengers-table">
                    <thead>
                        <tr>
                            <th>Yolcu Adı</th>
                            <th>E-Mail</th>
                            <th>Bilet Durumu</th>
                            <th>Bilet Tarihi</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT *, t.id as ticket_id FROM tickets t, trips tr, user u
                                    WHERE t.trip_id = tr.id
                                    AND t.user_id = u.id
                                    AND tr.id = :trip_id ORDER BY t.created_at DESC";

                        $passengers = $db->prepare($query);
                        $passengers->bindParam(":trip_id", $id, PDO::PARAM_INT);
                        $passengers->execute();

                        while ($row = $passengers->fetch(PDO::FETCH_ASSOC)) {
                            $depdate = date('Y-m-d', strtotime($trip["created_at"]));
                            if($row["status"]=="active") {
                                $text="paid";
                                $text2="Aktif";
                            } else {
                                $text="cancelled";
                                $text2="İptal Edildi";
                            }
                        ?>
                        <tr>
                            <td class="passenger-name"><?= $row["full_name"] ?></td>
                            <td><?= $row["email"] ?></td>
                            <td><span class="payment-status status-<?= $text ?>"><?= $text2 ?></span></td>
                            <td class="booking-date"><?= $depdate ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="ticket.php?i=<?= $row["ticket_id"] ?>"><button type="button" class="action-btn">📋 Detay</button></a>
                                    <button type="button" class="action-btn cancel">❌ İptal</button>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <?php include_once 'inc/footer.php'; ?>
</body>
</html>