<?php
session_start();
if (!isset($_GET['token']) || $_GET['token'] !== "XIRUS" || !isset($_SESSION['flow_started'])) {
    header("Location: index.php"); exit;
}
$_SESSION['verified'] = true;
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <style>
        .progress-container { width:100%; height:10px; background:#111; border-radius:20px; margin:25px 0; border:1px solid #00f2ff; overflow:hidden; }
        .progress-bar { width:0%; height:100%; background:#00f2ff; box-shadow:0 0 15px #00f2ff; animation: fill 3s forwards; }
        @keyframes fill { 100% { width: 100%; } }
        #final-action { display:none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="neon-card" style="border-color:#00ff41;">
            <img src="logo.png" class="logo-glow" style="width:80px; height:80px; border-color:#00ff41;">
            <h2 id="status-title">SCANNING...</h2>
            <div id="loading-box">
                <div class="progress-container"><div class="progress-bar"></div></div>
                <p style="font-size:12px; color:#aaa;">Verifying your access...</p>
            </div>
            <div id="final-action">
                <div style="font-size:50px; color:#00ff41; margin-bottom:15px;">✔</div>
                <form action="index.php" method="POST">
                    <button name="generate_final" class="btn-gradient">GENERATE KEY</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('loading-box').style.display='none';
            document.getElementById('final-action').style.display='block';
            document.getElementById('status-title').innerText='SECURED';
        }, 3000);
    </script>
</body>
</html>