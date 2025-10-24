<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();

    if(empty($_SESSION["user"])) {
		header("Location: login.php");
	}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hesabım - BulBilet</title>
    <link rel="stylesheet" href="css/account.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php include_once 'inc/navbar.php'; ?>

    <main>
        <div class="container">
            <div class="content-wrapper">
                <aside class="sidebar">
                    <div class="profile-card">
                        <div class="profile-avatar">👤</div>
                        <div class="profile-name"><?= $account["full_name"] ?></div>
                        <div class="profile-email"><?= $account["email"] ?></div>
                        <div class="profile-status">
                            <span class="status-dot"></span>
                            Aktif Üye
                        </div>
                    </div>

                    <div class="menu-list">
                        <a href="#" class="menu-item">
                            <span class="menu-icon">🎫</span>
                            Biletlerim
                        </a>
                        <a href="#" class="menu-item">
                            <span class="menu-icon">⚙️</span>
                            Ayarlar
                        </a>
                        <a href="#" class="menu-item">
                            <span class="menu-icon">ℹ️</span>
                            Yardım & Destek
                        </a>
                        <a href="logout.php" class="menu-item logout-btn">
                            <span class="menu-icon">🚪</span>
                            Çıkış Yap
                        </a>
                    </div>
                </aside>
                <div class="main-content">
                    <div class="tab-content">
                        <!-- Recent Tickets -->
                        <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 15px; color: #333;">Geçmiş Yolculuklarım</h3>
                        <div class="tickets-list">
                            <?php
                            date_default_timezone_set('Europe/Istanbul');
                            $now = time();
                            $query = "SELECT t.id AS ticket_id,
                                            t.*,
                                            tr.id AS trip_id,
                                            tr.*,
                                            bc.id AS company_id,
                                            bc.*
                                    FROM `tickets` t
                                    INNER JOIN `trips` tr ON t.trip_id = tr.id
                                    INNER JOIN `bus_company` bc ON tr.company_id = bc.id
                                    WHERE t.user_id = :user_id
                                    ORDER BY tr.departure_time DESC";

                            $datas = $db->prepare($query);
                            $datas->bindParam(":user_id", $_SESSION["user"], PDO::PARAM_INT);
                            $datas->execute();
                            while($data = $datas->fetch(PDO::FETCH_ASSOC)) {
                                $departure = strtotime($data["departure_time"]);
                                $diffs = $departure - $now;
                                $diffd = floor($diffs / 60);
                                if($departure<$now) {
                                    $cancel = 1;
                                    $status = "completed";
                                    $text = "✓ Tamamlandı";
                                } elseif($diffd < 60) {
                                    $cancel = 1;
                                    $status = "upcoming";
                                    $text = "🔵 Yaklaşan";
                                } else {
                                    $cancel = 0;
                                    $status = "upcoming";
                                    $text = "🔵 Yaklaşan";
                                }
                                if($data["status"]=="cancelled") {
                                    $text = "🔴 İptal Edildi";
                                    $status = "";
                                }
                            ?>
                            <div class="ticket-item">
                                <div class="ticket-route">
                                    <h4><?= $data["departure_city"]; ?> → <?= $data["destination_city"]; ?></h4>
                                    <p><?= $data["name"] ?></p>
                                </div>
                                <div class="ticket-date">
                                    <h4><?= date('d.m.Y', strtotime($data["departure_time"])) ?></h4>
                                    <p><?= date('H.i', strtotime($data["departure_time"])) ?> - <?= date('H.i', strtotime($data["arrival_time"])) ?></p>
                                </div>
                                <div class="ticket-status">
                                    <h4>Durum</h4>
                                    <span class="status-badge status-<?= $status ?>"><?= $text ?></span>
                                </div>
                                <div class="ticket-actions">
                                    <?php
                                    if($cancel!=1 && $data["status"] == "active") {
                                    ?>
                                    <form action="" method="POST">
                                        <input type="submit" name="submit" class="action-btn" value="İptal">
                                        <?php
                                            if($_POST["submit"]) {
                                                $updateTicket = $db->prepare("UPDATE `tickets` SET `status` = 'cancelled' WHERE id = :ticket_id");
                                                $updateTicket->bindParam(":ticket_id", $data["ticket_id"], PDO::PARAM_INT);
                                                if($updateTicket->execute()) {
                                                    $deleteSeats = $db->prepare("DELETE FROM `booked_seats` WHERE ticket_id = :ticket_id");
                                                    $deleteSeats->bindParam(":ticket_id", $data["ticket_id"], PDO::PARAM_INT);
                                                    if($deleteSeats->execute()) {
                                                        $refund_amount = $data["total_price"];
                                                        $refund = $db->prepare("UPDATE `user` SET `balance` = `balance` + :refund WHERE id = :user_id");
                                                        $refund->bindParam(":refund", $refund_amount, PDO::PARAM_STR);
                                                        $refund->bindParam(":user_id", $_SESSION["user"], PDO::PARAM_INT);
                                                        if($refund->execute()) {
                                                            ?><script>
                                                                window.location.href = "account.php?i=cancelled";
                                                            </script><?php
                                                        }
                                                    }
                                                }
                                            }
                                        ?>
                                    </form>
                                    <?php } ?>
                                    <a href="ticket.php?i=<?= $data["ticket_id"] ?>"><button class="action-btn">Detay</button></a>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include_once 'inc/footer.php'; ?>
</body>
</html>