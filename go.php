<?php
session_start();
$links = [
    1 => "https://vplink.in/kBzO3",
    2 => "https://earnlinks.in/hYfv",
    3 => "https://alpharede.com/oGyF3vrGWzS"
];
if (isset($_GET['id']) && isset($links[$_GET['id']])) {
    $_SESSION['verified'] = false; // Reset for new session
    $_SESSION['flow'] = true;
    header("Location: " . $links[$_GET['id']]);
    exit;
}
?>