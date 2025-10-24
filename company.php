<?php
    //error_reporting(0);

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
    <title>Sefer Yönetimi - BulBilet</title>
    <link rel="stylesheet" href="css/company.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php include_once 'inc/navbar.php'; ?>

    <!-- Main Content -->
    <main>
        <div class="container">
            <div class="content-wrapper">
                <!-- Sidebar -->
                <aside class="sidebar">
                    <!-- Admin Card -->
                    <div class="admin-card">
                        <?php
                        	$companys = $db->prepare("SELECT * FROM `bus_company` WHERE id = :id");
                            $companys->bindParam(":id", $_SESSION["company"], PDO::PARAM_INT);
                            $companys->execute();
                            $company = $companys->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <div class="company-logo"><?= $company["logo_path"] ?></div>
                        <div class="company-name"><?= $company["name"] ?></div>
                        <div class="company-contact"><?= $account["email"] ?></div>
                        <div class="company-status">
                            <span class="status-dot"></span>
                            Aktif
                        </div>
                    </div>

                    <!-- Menu -->
                    <div class="admin-menu">
                        <a href="company.php" class="menu-item active">
                            <span class="menu-icon">📊</span>
                            Sefer Yönetimi
                        </a>
                        <a href="#" class="menu-item">
                            <span class="menu-icon">🏷️</span>
                            Kuponlar
                        </a>
                        <a href="logout.php" class="menu-item logout-btn">
                            <span class="menu-icon">🚪</span>
                            Çıkış Yap
                        </a>
                    </div>
                </aside>

                <div class="main-content">
                    <div class="page-header">
                        <h2 class="page-title">Seferlerim</h2>
                        <a href="newtrip.php"><button class="add-trip-btn">+ Yeni Sefer Ekle</button></a>
                    </div>

                    <div class="trips-container">
                        <table class="trips-table">
                            <thead>
                                <tr>
                                    <th>Güzergah</th>
                                    <th>Tarih</th>
                                    <th>Kalkış Saati</th>
                                    <th>Koltuklar</th>
                                    <th>Fiyat</th>
                                    <th>Durum</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    date_default_timezone_set('Europe/Istanbul');
                                    $now = time();
                                    $trips = $db->prepare("SELECT * FROM `trips` WHERE company_id = :company_id ORDER BY departure_time DESC");
                                    $trips->bindParam(":company_id", $company["id"], PDO::PARAM_INT);
                                    $trips->execute();
                                    while ($trip = $trips->fetch(PDO::FETCH_ASSOC)) {
                                        $departure = strtotime($trip["departure_time"]);
                                        $diffs = $departure - $now;
                                        $diffd = floor($diffs / 60);
                                        if($diffd <= 0) {
                                            $text = "filled";
                                            $text2 = "Kalktı";
                                        } else {
                                            $text = "active";
                                            $text2 = "Aktif";
                                        }
                                ?>
                                <tr>
                                    <td class="route-cell"><?= $trip["departure_city"]; ?> → <?= $trip["destination_city"]; ?></td>
                                    <td class="date-cell"><?= date('d.m.Y', strtotime($trip["departure_time"])) ?></td>
                                    <td><?= date('H.i', strtotime($trip["departure_time"])) ?></td>
                                    <td><span class="seats-cell"><?= $trip["capacity"] ?> Kişilik</span></td>
                                    <td class="price-cell"><?= $trip["price"] ?> TL</td>
                                    <td><span class="status-cell status-<?= $text ?>"><?= $text2 ?></span></td>
                                    <td class="actions-cell">
                                        <?php if($text2!="Kalktı") { ?>
                                        <a href="tripset.php?trip=<?= $trip["id"] ?>"><button class="action-btn">✏️ Düzenle</button></a>
                                        <?php } ?>
                                        <?php if($text2!="Kalktı") { ?>
                                        <form action="" method="POST">
                                            <input type="submit" name="submit" class="action-btn delete" value="🗑️ Sil">
                                            <?php if($_POST["submit"] || $diffd >= 60) {
                                                $tickets = $db->prepare("SELECT * FROM `tickets` WHERE trip_id = :trip_id");
                                                $tickets->bindParam(":trip_id", $trip["id"], PDO::PARAM_INT);
                                                $tickets->execute();
                                                while ($ticket = $tickets->fetch(PDO::FETCH_ASSOC)) {
                                                    $deleteSeats = $db->prepare("DELETE FROM `booked_seats` WHERE ticket_id = :ticket_id");
                                                    $deleteSeats->bindParam(":ticket_id", $ticket["id"], PDO::PARAM_INT);
                                                    if($deleteSeats->execute()) {
                                                        $getTicket = $db->prepare("SELECT * FROM `tickets` WHERE id = :ticket_id AND `status` = 'active'");
                                                        $getTicket->bindParam(":ticket_id", $ticket["id"], PDO::PARAM_INT);
                                                        $getTicket->execute();
                                                        while($gticket = $getTicket->fetch(PDO::FETCH_ASSOC)) {
                                                            $refund_amount = $ticket["total_price"];
                                                            $refund = $db->prepare("UPDATE `user` SET `balance` = `balance` + :refund WHERE id = :user_id");
                                                            $refund->bindParam(":refund", $refund_amount, PDO::PARAM_STR);
                                                            $refund->bindParam(":user_id", $gticket["user_id"], PDO::PARAM_INT);
                                                            if($refund->execute()) {
                                                                $updateTicket = $db->prepare("UPDATE `tickets` SET `status` = 'cancelled' WHERE id = :ticket_id");
                                                                $updateTicket->bindParam(":ticket_id", $ticket["id"], PDO::PARAM_INT);
                                                                $updateTicket->execute();
                                                            }
                                                        }
                                                    }
                                                }
                                                $deletetrips = $db->prepare("DELETE FROM `trips` WHERE id = :id");
                                                $deletetrips->bindParam(":id", $trip["id"], PDO::PARAM_INT);
                                                $deletetrips->execute();
                                                ?><script>
                                                    window.location.href = "company.php?i=cancelled";
                                                </script><?php
                                            } ?>
                                        </form>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include_once 'inc/footer.php'; ?>
</body>
</html>