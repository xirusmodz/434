<?php
error_reporting(0);
include 'db.php'; // AlwaysData Connection
header('Content-Type: application/json');

// 1. INPUT HANDLING
// Mod Menu se 'key' aur 'hwid' parameters aayenge
$key = isset($_REQUEST['key']) ? trim($_REQUEST['key']) : "";
$hwid = isset($_REQUEST['hwid']) ? trim($_REQUEST['hwid']) : "NO_HWID";

if (empty($key)) {
    echo json_encode(["status" => false, "msg" => "Enter Key"]);
    exit;
}

// 2. MAINTENANCE CHECK
$m_check = $conn->query("SELECT config_value FROM settings WHERE config_name = 'maintenance_mode'");
$m_res = $m_check->fetch_assoc();
if ($m_res['config_value'] === 'ON') {
    echo json_encode(["status" => false, "msg" => "SERVER UNDER MAINTENANCE"]);
    exit;
}

// 3. STEP 1: CHECK VIP/PREMIUM KEYS
$stmt = $conn->prepare("SELECT * FROM premium_keys WHERE key_code = ?");
$stmt->bind_param("s", $key);
$stmt->execute();
$vip = $stmt->get_result()->fetch_assoc();

if ($vip) {
    // Expiry Check
    if (strtotime($vip['expiry_date']) > time()) {
        // VIP Response
        echo json_encode([
            "status" => true, 
            "msg" => "VIP SUCCESS", 
            "type" => "PREMIUM",
            "expiry" => $vip['expiry_date']
        ]);
    } else {
        echo json_encode(["status" => false, "msg" => "VIP KEY EXPIRED"]);
    }
    exit; // Agar VIP mil gayi toh aage check nahi karega
}

// 4. STEP 2: CHECK FREE KEYS (24 Hours Logic)
$stmt2 = $conn->prepare("SELECT * FROM ip_logs WHERE generated_key = ?");
$stmt2->bind_param("s", $key);
$stmt2->execute();
$free = $stmt2->get_result()->fetch_assoc();

if ($free) {
    $currentTime = time();
    $keyTime = strtotime($free['created_at']);
    
    // 24 Hour Expiry (86400 seconds)
    if (($currentTime - $keyTime) < 86400) {
        
        // HWID Lock for Free Key
        if (empty($free['device_id'])) {
            // Pehli baar use ho rahi hai, HWID lock kardo
            $conn->query("UPDATE ip_logs SET device_id = '$hwid' WHERE id = " . $free['id']);
            echo json_encode(["status" => true, "msg" => "FREE KEY ACTIVATED", "type" => "FREE"]);
        } elseif ($free['device_id'] === $hwid) {
            // Same device hai
            echo json_encode(["status" => true, "msg" => "FREE SUCCESS", "type" => "FREE"]);
        } else {
            // Dusra device
            echo json_encode(["status" => false, "msg" => "KEY LOCKED TO ANOTHER DEVICE"]);
        }
    } else {
        echo json_encode(["status" => false, "msg" => "FREE KEY EXPIRED"]);
    }
    exit;
}

// 5. IF NO KEY FOUND
echo json_encode(["status" => false, "msg" => "INVALID LICENSE KEY"]);
?>