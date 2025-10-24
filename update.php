<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();
    
    if($_SESSION["role"]!="admin") {
        header("Location: login.php");
    } elseif($_GET["user"]) {
        if($_SESSION["update-compid"]) {
            $update = $db->prepare("UPDATE `user` SET `role` = :roles, `company_id` = :compid  WHERE id = :upid");
            $update->bindParam(":roles", $_SESSION["update-role"], PDO::PARAM_STR);
            $update->bindParam(":compid", $_SESSION["update-compid"], PDO::PARAM_INT);
            $update->bindParam(":upid", $_GET["user"], PDO::PARAM_INT);
        } else {
        $update = $db->prepare("UPDATE `user` SET `role` = :roles WHERE id = :upid");
        $update->bindParam(":roles", $_SESSION["update-role"], PDO::PARAM_STR);
        }
        $update->bindParam(":upid", $_GET["user"], PDO::PARAM_INT);
        if($update->execute()) {
            ?>
            <script>
                window.location.href = "dCrr2hbXG2Rp.php?upd=true";
            </script>
            <?php
        } else {
            ?>
            <script>
                window.location.href = "dCrr2hbXG2Rp.php?upd=false";
            </script>
            <?php
        }
    }
?>