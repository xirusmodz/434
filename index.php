<?php
session_start();
include 'db.php';

// Maintenance Check
$m_query = $conn->query("SELECT config_value FROM settings WHERE config_name = 'maintenance_mode'");
$m_status = ($m_query) ? $m_query->fetch_assoc()['config_value'] : 'OFF';

if($m_status === 'ON'){
    echo "<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'></head><body><div class='container'><div class='neon-card' style='border-color:#ff0055;'><img src='logo.png' class='logo-glow' style='border-color:#ff0055;'><h1>SYSTEM OFFLINE</h1><p>We are currently under maintenance.</p></div></div></body></html>";
    exit;
}

$u_ip = $_SERVER['REMOTE_ADDR'];
$is_key = false; $k_val = "";

$check = $conn->query("SELECT * FROM ip_logs WHERE user_ip = '$u_ip' ORDER BY id DESC LIMIT 1");
if($r = $check->fetch_assoc()) { $k_val = $r['generated_key']; $is_key = true; }

if (isset($_POST['generate_final']) && isset($_SESSION['verified'])) {
    $k_val = "XIRUS_" . strtoupper(bin2hex(random_bytes(3)));
    $conn->query("INSERT INTO ip_logs (user_ip, generated_key) VALUES ('$u_ip', '$k_val')");
    $is_key = true; unset($_SESSION['verified']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>XIRUS MODZ</title>
</head>
<body>
    <div class="container">
        <div class="neon-card">
            <img src="logo.png" class="logo-glow">
            <h1>XIRUS MODZ</h1>
            
            <div class="log-box" style="height:65px; margin-bottom:20px;">
                <div>[SYSTEM] IP: <?php echo $u_ip; ?></div>
                <div>[STATUS] <?php echo $is_key ? "VERIFIED" : "PENDING"; ?></div>
            </div>

            <?php if(!$is_key): ?>
                <form action="go.php" method="GET">
                    <select name="id" class="custom-input" style="width:100%; background:#050510; color:#fff; border:1px solid #00f2ff; padding:12px; border-radius:8px; margin-bottom:15px;">
                        <option value="1">SERVER 01 [FAST]</option>
                        <option value="2">SERVER 02 [STABLE]</option>
                    </select>
                    <button type="submit" class="btn-gradient">START VERIFICATION</button>
                </form>
            <?php else: ?>
                <div style="border:1px dashed #00ff41; padding:20px; border-radius:12px; background:rgba(0,255,65,0.05);">
                    <p style="color:#00ff41; font-size:10px;">ACCESS GRANTED</p>
                    <h2 style="letter-spacing:3px; font-family:'Orbitron';"><?php echo $k_val; ?></h2>
                    <button onclick="navigator.clipboard.writeText('<?php echo $k_val; ?>'); alert('Key Copied!')" class="btn-primary">COPY KEY</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>