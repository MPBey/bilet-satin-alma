<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();
    
    if($_SESSION["role"]!="admin") {
        header("Location: login.php");
    }
    $pagerr = $db->prepare("SELECT * FROM `user` ORDER BY `id` DESC");
	$pagerr->execute();
	$pager = $pagerr->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Yönetimi - BulBilet Admin</title>
    <link rel="stylesheet" href="css/admint.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <?php include_once 'inc/navbar.php'; ?>
    <main>
        <div class="container">
            <a href="ch7JtxWdaCNf.php" class="back-link">← Firma Yönetimine Dön</a>
            <div class="table-container">
                <div class="table-scroll">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Ad Soyad</th>
                                <th>Email</th>
                                <th>Bakiye</th>
                                <th>Role</th>
                                <th>Firma ID</th>
                                <th></th>
                                <th>Kayıt Tarihi</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead0>
                        <tbody>
                            <?php
                            $sayfada = 6;

                            $page = $_GET["page"];
                            $toplamsayfa = ceil($pager["id"] / $sayfada);
                            if(empty($page)) {
                                $page = 1;
                            } elseif($page > $toplamsayfa) {
                                ?>
                                <script>
                                    window.location.href = "dCrr2hbXG2Rp.php";
                                </script>
                                <?php
                            }

                            $limit = ($page - 1) * 6;
                            $users = $db->prepare('SELECT * FROM `user` ORDER BY `id` DESC LIMIT ' . $limit . ', ' . $sayfada);
                            $users->execute();
                            while($user = $users->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                            <tr>
                                <td><?= $user["full_name"] ?></td>
                                <td><?= $user["email"] ?></td>
                                <td><?= $user["balance"] ?> TL</td>
                                <td>
                                <form action="" method="POST">
                                <select name="role">
                                    <option <?php if($user["role"]=="user") { echo "selected"; } ?> value="user">user</option>
                                    <option <?php if($user["role"]=="companyw") { echo "selected"; } ?> value="companyw">companyw</option>
                                    <option <?php if($user["role"]=="admin") { echo "selected"; } ?> value="admin">admin</option>
                                </select>
                                </td>
                                <td>
                                <?php
                                    if($user["role"]=="companyw") {
                                        ?>
                                        <input type="number" name="company_id" value="<?= $user["company_id"] ?>">
                                        <?php
                                    }
                                ?>
                                </td>
                                <td></td>
                                <td><?= $user["created_at"] ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <input type="submit" name="submit" class="action-btn" value="Güncelle">
                                        </form>
                                        <?php 
                                            if($_POST["submit"]) {
                                                $_SESSION["update-role"] = $_POST["role"];
                                                if($user["role"]=="companyw") {
                                                    $_SESSION["update-compid"] = $_POST["company_id"];
                                                }
                                                ?>
                                                <script>
                                                    window.location.href = "update.php?user=<?= $user["id"] ?>";
                                                </script>
                                                <?php
                                            }
                                        ?>
                                        <a href="delete.php?user=<?= $user["id"] ?>"><button class="action-btn danger">Sil</button></a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class ="pagination">
                    <?php if($page > 1) { ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page - 1 ?>">Önceki</a>
                    <?php } if($page >= 4) { ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page - 3 ?>"><?= $page - 3 ?></a>
                    <?php } if($page >= 3) { ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page - 2 ?>"><?= $page - 2 ?></a>
                    <?php } if($page >= 2) { ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page - 1 ?>"><?= $page - 1 ?></a>
                    <?php } ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page ?>">[<?= $page ?>]</a>
                    <?php if($page + 1 <= $toplamsayfa) { ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page + 1 ?>"><?= $page + 1 ?></a>
                    <?php } if($page + 2 <= $toplamsayfa) { ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page + 2 ?>"><?= $page + 2 ?></a>
                    <?php } if($page + 3 <= $toplamsayfa) { ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page + 3 ?>"><?= $page + 3 ?></a>
                    <?php } if($toplamsayfa != $page) { ?>
                    <a class="pagination-btn" href="dCrr2hbXG2Rp.php?page=<?= $page + 1 ?>">Sonraki</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>
    <?php include_once 'inc/footer.php'; ?>
</body>
</html>