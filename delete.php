<?php
    error_reporting(0);

    require_once 'inc/db.php';

    session_start();
    
    if($_SESSION["role"]!="admin") {
        header("Location: login.php");
    } elseif($_GET["user"]) {
        $delete = $db->prepare("DELETE FROM `user` WHERE id = :id");
        $delete->bindParam(":id", $_GET["user"], PDO::PARAM_INT);
        if($delete->execute()) {
            ?>
            <script>
                window.location.href = "dCrr2hbXG2Rp.php?del=true";
            </script>
            <?php
        }
    } elseif($_GET["company"]) {
        $delete = $db->prepare("DELETE FROM `bus_company` WHERE id = :id");
        $delete->bindParam(":id", $_GET["company"], PDO::PARAM_INT);
        if($delete->execute()) {
            ?>
            <script>
                window.location.href = "ch7JtxWdaCNf.php?del=true";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            window.location.href = "ch7JtxWdaCNf.php?del=false";
        </script>
        <?php
    }
?>