<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilet Seçimi - BulBilet</title>
    <link rel="stylesheet" href="css/choose.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php include_once 'inc/navbar.php'; ?>

    <main>
        <div class="container">
            <a href="result.php" class="back-link">← Geri Dön</a>

            <?php
                if(empty($_GET["trip"])) {
                    ?>
                    <script>
                        window.location.href = "result.php";
                    </script>
                    <?php
                }
                $trips = $db->prepare('SELECT trips.*, bus_company.name FROM `trips` JOIN bus_company ON trips.company_id = bus_company.id WHERE trips.id = :id');
                $trips->bindParam(":id", $_GET["trip"], PDO::PARAM_STR);
                $trips->execute();
                $trip = $trips->fetch(PDO::FETCH_ASSOC);
            ?>
            <div class="trip-info">
                <div class="info-item">
                    <span class="info-label">Güzergah</span>
                    <span class="info-value"><?= $trip["departure_city"]; ?> → <?= $trip["destination_city"]; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kalkış Saati</span>
                    <span class="info-value"><?= date('H.i', strtotime($trip["departure_time"])) ?></span>
                    <span class="info-label">Varış Saati</span>
                    <span class="info-value"><?= date('H.i', strtotime($trip["arrival_time"])) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kalkış Tarih</span>
                    <span class="info-value"><?= date('d.m.Y', strtotime($trip["departure_time"])) ?></span>
                    <span class="info-label">Varış Tarih</span>
                    <span class="info-value"><?= date('d.m.Y', strtotime($trip["arrival_time"])) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Firma</span>
                    <span class="info-value"><?= $trip['name']; ?></span>
                    <span class="info-label">Fiyat</span>
                    <span class="info-value"><?= $trip['price']; ?> TL</span>
                </div>
            </div>

            <div class="content-wrapper">
                <div class="bus-section">
                    <h2>Koltuk Seçimi</h2>

                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-seat available"></div>
                            <span class="legend-text">Boş Koltuk</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-seat selected">✓</div>
                            <span class="legend-text">Seçili</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-seat booked"></div>
                            <span class="legend-text">Dolu</span>
                        </div>
                    </div>

                    <div class="bus-front">ÖN TARAF</div>

                    <div class="seats-container">
                        <div>
                        <form method="POST">
                            <?php
                                $book = $db->prepare("SELECT b.ticket_id, b.seat_number 
                                        FROM `booked_seats` b
                                        INNER JOIN `tickets` t ON b.ticket_id = t.id
                                        WHERE t.trip_id = :trip_id
                                        ORDER BY b.ticket_id");
                                $book->bindParam(":trip_id", $_GET["trip"], PDO::PARAM_INT);
                                $book->execute();
                                $booked = $book->fetchAll(PDO::FETCH_ASSOC);

                                for ($i =1; $i <= $trip["capacity"]; $i++) {
                            ?>
                            <div class="seat-row">
                                <div class="seats-grid left">
                                    <?php
                                        $isBooked = false;
                                        foreach ($booked as $j) {
                                            if($j["seat_number"] == $i) {
                                                $isBooked = true;
                                                break; // ← Döngüyü kır
                                            }
                                        }
                                    ?>
                                    <input type="checkbox" id="seat<?= $i ?>" name="seat[]" value="<?= $isBooked ? '' : $i ?>">
                                    <label for="seat<?= $i ?>" class="seat<?= $isBooked ? ' booked' : '' ?>"><?= $i ?></label>
                                </div>
                                <?php
                                    $i = $i+1;
                                    if($i>=$trip["capacity"]) {
                                        ?>
                                            <div class="aisle"></div>
                                            <div class="seats-grid right">
                                            <input type="checkbox" id="seat" value="">
                                            <label for="seat" class="seat booked">X</label>
                                            <input type="checkbox" id="seat" value="">
                                            <label for="seat" class="seat booked">X</label>
                                        <?php
                                        break;
                                    }
                                ?>
                                <div class="aisle"></div>
                                <div class="seats-grid right">
                                    <?php
                                        $isBooked = false;
                                        foreach ($booked as $j) {
                                            if($j["seat_number"] == $i) {
                                                $isBooked = true;
                                                break;
                                            }
                                        }
                                    ?>
                                    <input type="checkbox" id="seat<?= $i ?>" name="seat[]" value="<?= $isBooked ? '' : $i ?>">
                                    <label for="seat<?= $i ?>" class="seat<?= $isBooked ? ' booked' : '' ?>"><?= $i ?></label>
                                    <?php
                                        $i = $i+1;
                                        if($i>=$trip["capacity"]) {
                                            ?>
                                                <input type="checkbox" id="seat" value="">
                                                <label for="seat" class="seat booked">X</label>
                                            <?php
                                            break;
                                        }
                                    ?>
                                    <?php
                                        $isBooked = false;
                                        foreach ($booked as $j) {
                                            if($j["seat_number"] == $i) {
                                                $isBooked = true;
                                                break;
                                            }
                                        }
                                    ?>
                                    <input type="checkbox" id="seat<?= $i ?>" name="seat[]" value="<?= $isBooked ? '' : $i ?>">
                                    <label for="seat<?= $i ?>" class="seat<?= $isBooked ? ' booked' : '' ?>"><?= $i ?></label>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <input type="submit" name ="submit" class="btn btn-primary" value="Devam Et">
                        </form>
                    <?php
                        if($_POST["submit"] && count($_POST["seat"])>0) {
                            date_default_timezone_set('Europe/Istanbul');
                            $now = time();
                            $departure = strtotime($trip["departure_time"]);
                            $diffs = $departure - $now;
                            $diffd = floor($diffs / 60);
                            if(empty($_SESSION["user"])) {
                                ?>
                                <script>
                                    window.location.href = "login.php";
                                </script>
                                <?php
                            } elseif($diffd >= 0) {
                                $selectedseats = $_POST['seat'];
                                $tutar = count($selectedseats) * $trip["price"];
                                if($account["balance"]>=$tutar && $account["role"]=="user") {
                                    $db->beginTransaction();
                                    $ticket = $db->prepare("INSERT INTO `tickets` (`trip_id`, `user_id`, `total_price`) VALUES (:trip_id, :user_id, :total_price)");
                                    $ticket->bindParam(":trip_id", $trip["id"], PDO::PARAM_INT);
                                    $ticket->bindParam(":user_id", $_SESSION["user"], PDO::PARAM_STR);
                                    $ticket->bindParam(":total_price", $tutar, PDO::PARAM_STR);
                                    if($ticket->execute()) {
                                        $ticketid = $db->lastInsertId();
                                        foreach ($selectedseats as $seatf) {
                                            $seatnumber = $db->prepare("INSERT INTO `booked_seats` (`ticket_id`, `seat_number`) VALUES (:ticket_id, :seat_number)");
                                            $seatnumber->bindParam(":ticket_id", $ticketid, PDO::PARAM_INT);
                                            $seatnumber->bindParam(":seat_number", $seatf, PDO::PARAM_STR);
                                            if($seatnumber->execute()) {
                                            } else {
                                                $db->rollback();
                                                ?>
                                                <script>
                                                    window.location.href = "choose.php?e=unk";
                                                </script>
                                                <?php
                                                exit;
                                            }
                                        }
                                        $newm = $account["balance"]-$tutar;
                                        $newmoney = $db->prepare("UPDATE `user` SET `balance` = :balance WHERE id = :id");
                                        $newmoney->bindParam(":balance", $newm, PDO::PARAM_INT);
                                        $newmoney->bindParam(":id", $account["id"], PDO::PARAM_INT);
                                        if($newmoney->execute()) {
                                            $db->commit();
                                            ?>
                                            <script>
                                                window.location.href = "ticket.php?i=<?= $ticketid ?>&n=true";
                                            </script>
                                            <?php
                                        } else {
                                            $db->rollback();
                                            ?>
                                            <script>
                                                window.location.href = "choose.php?e=unk";
                                            </script>
                                            <?php
                                        }
                                    } else {
                                        $db->rollback();
                                        ?>
                                        <script>
                                            window.location.href = "choose.php?e=unk";
                                        </script>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <script>
                                        window.location.href = "account.php?e=moneyoruser";
                                    </script>
                                    <?php
                                }
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
    </main>
    <?php include_once 'inc/footer.php'; ?>
</body>
</html>