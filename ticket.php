<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();
    
    if(empty($_SESSION["company"])) {
        header("Location: login.php");
    }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilet Alındı - BulBilet</title>
    <link rel="stylesheet" href="css/ticket.css">
</head>
<body>
    <?php
        if(empty($_GET["i"])) {
            ?>
            <script>
                window.location.href = "result.php";
            </script>
            <?php
        } else {
            $biletbul = $db->prepare("SELECT * FROM `tickets` WHERE id = :id");
            $biletbul->bindParam(":id", $_GET["i"], PDO::PARAM_INT);
            $biletbul->execute();
            $bbul = $biletbul->fetch(PDO::FETCH_ASSOC);
        }

        $book = $db->prepare('SELECT * FROM `booked_seats` WHERE ticket_id = :ticket_id ORDER BY `seat_number` ASC');
        $book->bindParam(":ticket_id", $bbul["id"], PDO::PARAM_STR);
        $book->execute();
        $booked = $book->fetchAll(PDO::FETCH_ASSOC);

        $trips = $db->prepare('SELECT * FROM `trips` WHERE id = :id');
        $trips->bindParam(":id", $bbul["trip_id"], PDO::PARAM_STR);
        $trips->execute();
        $trip = $trips->fetch(PDO::FETCH_ASSOC);

        $companys = $db->prepare('SELECT * FROM `bus_company` WHERE id = :id');
        $companys->bindParam(":id", $trip["company_id"], PDO::PARAM_STR);
        $companys->execute();
        $company = $companys->fetch(PDO::FETCH_ASSOC);

        $userid = $bbul["user_id"];
        $users = $db->prepare("SELECT * FROM `user` WHERE `id` = $userid");
        $users->execute();
        $user = $users->fetch(PDO::FETCH_ASSOC);

        if($_SESSION["user"]!=$bbul["user_id"] && $_SESSION["company"]!=$trip["company_id"]) {
            ?>
            <script>
                window.location.href = "login.php";
            </script>
            <?php
        }

        $seats = array_column($booked, 'seat_number');
        $tutar = count($seats) * $trip["price"];
        if(empty($_SESSION["discount"])) {
            $discount = 0;
            $tutarf = $tutar;
        } else {
            $discount = $tutar * ($_SESSION["discount"]/100);
            $tutarf = $tutar - $discount;
            unset($_SESSION["discount"]);
        }
    ?>
    <div class="confirmation-container">
        <?php if($_GET["n"]=="true") {?>
        <div class="success-header">
            <div class="success-icon">✓</div>
            <h1 class="success-title">Bilet Alındı!</h1>
            <p class="success-subtitle">Biletiniz başarıyla satın alınmıştır</p>
        </div>
        <?php } ?>

        <div class="confirmation-content">
            <div class="confirmation-steps">
                <div class="step">
                    <span class="step-icon">✓</span>
                    <span>Ödeme Başarılı</span>
                </div>
                <div class="step">
                    <span class="step-icon">✓</span>
                    <span>Bilet Oluşturuldu</span>
                </div>
            </div>

            <!-- Ticket Number -->
            <div class="ticket-number">
                <div class="ticket-number-label">📋 Bilet Numarası</div>
                <div class="ticket-number-value">BT-<?= $bbul["id"] ?></div>
            </div>

            <!-- Trip Details -->
            <div class="info-section">
                <div class="section-title">🚌 Seyahat Bilgileri</div>
                <div class="trip-details">
                    <div class="location">
                        <div class="location-time"><?= date('H.i', strtotime($trip["departure_time"])) ?></div>
                        <div class="location-place"><?= $trip["departure_city"]; ?></div>
                        <div class="location-date"><?= date('d.m.Y', strtotime($trip["departure_time"])) ?></div>
                    </div>
                    <div class="arrow">→</div>
                    <div class="location">
                        <div class="location-time"><?= date('H.i', strtotime($trip["arrival_time"])) ?></div>
                        <div class="location-place"><?= $trip["destination_city"]; ?></div>
                        <div class="location-date"><?= date('d.m.Y', strtotime($trip["arrival_time"])) ?></div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <div class="section-title">🎫 Bilet Detayları</div>
                <div class="ticket-info-grid">
                    <div class="info-item">
                        <div class="info-label">Otobüs Firması</div>
                        <div class="info-value"><?= $company["name"] ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Koltuk Numaraları</div>
                        <div class="info-value seats"><?= implode(", ", $seats) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Yolcu Sayısı</div>
                        <div class="info-value"><?= count($seats) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Seyahat Süresi</div>
                        <div class="info-value">
                            <?php
                                $start = new DateTime($trip["departure_time"]);
                                $end = new DateTime($trip["arrival_time"]);
                                $fark = $start->diff($end);
                                echo $fark->format('%D gün %H Saat %i Dakika');
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <div class="section-title">👤 Bilet Sahibi</div>
                <div class="passenger-details">
                    <div class="passenger-name"><?= $user["full_name"] ?></div>
                </div>
            </div>

            <div class="info-section">
                <div class="section-title">💳 Ödeme Özeti</div>
                <div class="price-summary">
                    <div class="price-row">
                        <span class="price-label">Bilet Fiyatı (<?= count($seats) ?>x <?= $trip["price"] ?>)</span>
                        <span class="price-value"><?= $tutar ?></span>
                    </div>
                    <div class="price-row">
                        <span class="price-label">İndirim</span>
                        <span class="price-value"><?= $discount ?></span>
                    </div>
                    <div class="price-row total">
                        <span class="price-label">Toplam Ödeme</span>
                        <span class="price-value"><?= $tutarf ?></span>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <div class="important-note">
                    <span class="note-icon">ℹ️</span>
                    <strong>Önemli:</strong> Seyahat tarihinden 1 saat önce terminal'de olunuz. Bilet numaranızı mutlaka saklayınız.
                </div>
            </div>

            <div class="button-group">
                <button onclick="window.print()" class="btn btn-primary">📥 Bilet İndir</button>
                <a href="index.php" class="btn btn-secondary">🏠 Anasayfaya Dön</a>
            </div>
        </div>
    </div>
</body>
</html>