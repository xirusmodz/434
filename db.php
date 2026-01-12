<?php
// Wasmer build stabilization
if (php_sapi_name() === 'cli' && !isset($_SERVER['REMOTE_ADDR'])) { return; }

$host = "mysql-saurabhxmodpanel.alwaysdata.net";
$user = "442850_key";
$pass = "saurabh";
$dbname = "saurabhxmod_key";

$conn = mysqli_init();
mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 5); 

if (!mysqli_real_connect($conn, $host, $user, $pass, $dbname, 3306)) {
    die(json_encode(["status" => false, "msg" => "Database Connection Failed"]));
}

$conn->set_charset("utf8mb4");
date_default_timezone_set('Asia/Kolkata');
?>