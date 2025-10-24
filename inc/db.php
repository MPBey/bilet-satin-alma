<?php

header("Content-Type: text/html; charset=utf-8");
setlocale(LC_ALL, 'tr_TR.UTF-8', 'tr_TR', 'tr', 'turkish');

define("_HOST", "db");
define("_DBUSER", "root");
define("_DBPASS", "THItHe?");
define("_DBNAME", "bulbilet");

try {
    $db = new PDO("mysql:host="._HOST.";dbname="._DBNAME."", _DBUSER, _DBPASS);
} catch(PDOException $ex) {
    echo $ex->getMessage();
}
$db->exec("SET NAMES 'utf8'; SET CHARSET 'utf8'");
define("_URL", "mysql");
        
?>