<?php
session_start();
include 'db.php';

// 1. LOGIN LOGIC (Password: shashi977)
if(isset($_POST['login']) && $_POST['pass'] === "shashi977") { 
    $_SESSION['x_adm'] = true; 
}

// LOGOUT
if(isset($_GET['logout'])) { 
    session_destroy(); 
    header("Location: admin.php"); 
    exit; 
}

// ACCESS DENIED CHECK
if(!isset($_SESSION['x_adm'])) {
    echo "<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'><title>Admin Login</title></head>
    <body style='background:#050510; display:flex; justify-content:center; align-items:center; height:100vh;'>
        <div class='neon-card' style='border-color:#ff0055; box-shadow:0 0 20px rgba(255,0,85,0.3);'>
            <img src='logo.png' class='logo-glow' style='border-color:#ff0055; width:100px;'>
            <h2 style='color:#ff0055; font-family:\"Orbitron\";'>SYSTEM CORE</h2>
            <form method='POST'>
                <input type='password' name='pass' placeholder='Enter Secret Key' class='custom-input' style='text-align:center; border-color:#ff0055; margin-bottom:15px;'>
                <button name='login' class='btn-gradient' style='background:linear-gradient(90deg, #ff0055, #88002d);'>UNLOCK PANEL</button>
            </form>
        </div>
    </body></html>"; 
    exit;
}

// ⚙️ MAINTENANCE MODE TOGGLE
if(isset($_POST['toggle_mt'])) {
    $new_status = $_POST['mt_status'] === 'ON' ? 'OFF' : 'ON';
    $conn->query("UPDATE settings SET config_value = '$new_status' WHERE config_name = 'maintenance_mode'");
}

// 🔑 VIP KEY GENERATOR
if(isset($_POST['gen_vip'])) {
    $k = !empty($_POST['v_key']) ? $_POST['v_key'] : "VIP-" . strtoupper(bin2hex(random_bytes(3)));
    $d = (int)$_POST['v_days'];
    $m = (int)$_POST['v_dev'];
    $expiry = date('Y-m-d H:i:s', strtotime("+$d days"));
    $conn->query("INSERT INTO premium_keys (key_code, expiry_date, max_devices) VALUES ('$k', '$expiry', $m)");
}

// GET CURRENT MAINTENANCE STATUS
$mt_check = $conn->query("SELECT config_value FROM settings WHERE config_name = 'maintenance_mode'");
$mt_now = $mt_check->fetch_assoc()['config_value'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XIRUS | ADMIN PANEL</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { display: block; padding: 20px; overflow-y: auto; }
        .grid-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; max-width: 1200px; margin: auto; }
        .admin-card { background: #0a0a15; border: 1px solid #1f1f3a; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 12px; }
        th { background: #111; color: #00f2ff; padding: 10px; text-align: left; border-bottom: 1px solid #333; }
        td { padding: 10px; border-bottom: 1px solid #111; color: #ccc; }
        .status-badge { padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .bg-on { background: #00ff41; color: #000; }
        .bg-off { background: #444; color: #fff; }
    </style>
</head>
<body>

    <div style="max-width: 1200px; margin: 0 auto 20px auto; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="font-family: 'Orbitron'; font-size: 22px; color: #00f2ff; margin: 0;">ADMIN DASHBOARD</h1>
        <a href="?logout" class="btn-primary" style="width: auto; padding: 8px 20px; background: #ff0055; font-size: 12px;">LOGOUT</a>
    </div>

    <div class="grid-container">
        
        <div class="admin-card">
            <h3 style="color: #fff; font-size: 16px; margin-top: 0;">⚙️ SYSTEM SETTINGS</h3>
            <div style="display: flex; justify-content: space-between; align-items: center; background: #111; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <span>Maintenance Mode: <b style="color: <?php echo ($mt_now == 'ON' ? '#ff0055' : '#00ff41'); ?>;"><?php echo $mt_now; ?></b></span>
                <form method="POST">
                    <input type="hidden" name="mt_status" value="<?php echo $mt_now; ?>">
                    <button name="toggle_mt" class="btn-gradient" style="width: auto; padding: 5px 15px; font-size: 10px;"><?php echo ($mt_now == 'ON' ? 'TURN OFF' : 'TURN ON'); ?></button>
                </form>
            </div>
            
            <h3 style="color: #fff; font-size: 16px;">🔑 ADD VIP KEY</h3>
            <form method="POST">
                <input type="text" name="v_key" placeholder="Key Name (Optional)" class="custom-input" style="margin-bottom: 10px;">
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="number" name="v_days" placeholder="Days" class="custom-input" required>
                    <input type="number" name="v_dev" placeholder="Devices" value="1" class="custom-input" required>
                </div>
                <button name="gen_vip" class="btn-gradient">GENERATE VIP KEY</button>
            </form>
        </div>

        <div class="admin-card">
            <h3 style="color: #00ff41; font-size: 16px; margin-top: 0;">⭐ ACTIVE VIP KEYS</h3>
            <div style="max-height: 300px; overflow-y: auto;">
                <table>
                    <thead>
                        <tr><th>KEY</th><th>EXPIRY</th><th>DEV</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $vips = $conn->query("SELECT * FROM premium_keys ORDER BY id DESC LIMIT 20");
                        while($v = $vips->fetch_assoc()) {
                            echo "<tr>
                                <td style='color:#00f2ff;'>{$v['key_code']}</td>
                                <td>" . date('d M', strtotime($v['expiry_date'])) . "</td>
                                <td>{$v['devices_used']}/{$v['max_devices']}</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card" style="grid-column: span 1;">
            <h3 style="color: #00f2ff; font-size: 16px; margin-top: 0;">📡 RECENT FREE KEYS</h3>
            <div style="max-height: 300px; overflow-y: auto;">
                <table>
                    <thead>
                        <tr><th>IP</th><th>KEY</th><th>DATE</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $logs = $conn->query("SELECT * FROM ip_logs ORDER BY id DESC LIMIT 20");
                        while($l = $logs->fetch_assoc()) {
                            echo "<tr>
                                <td>{$l['user_ip']}</td>
                                <td style='color:#00ff41;'>{$l['generated_key']}</td>
                                <td>" . date('H:i', strtotime($l['created_at'])) . "</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div style="text-align: center; margin-top: 30px; color: #555; font-size: 12px; font-family: 'Orbitron';">
        XIRUS MODZ CORE v2.0 - SECURED
    </div>

</body>
</html>