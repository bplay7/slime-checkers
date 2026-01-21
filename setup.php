<?php
/**
 * Setup Script - สร้างฐานข้อมูลและตารางอัตโนมัติ
 * เปิดในเบราว์เซอร์: http://localhost/X/setup.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'thai_checkers';

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Setup Database</title>";
echo "<style>body{font-family:Arial;max-width:800px;margin:50px auto;padding:20px;background:#1e293b;color:#fff;}";
echo ".success{color:#10b981;}.error{color:#ef4444;}.info{color:#3b82f6;}</style></head><body>";
echo "<h1>🔧 Setup Database - Thai Checkers</h1>";

try {
    // Step 1: Connect to MySQL (without database)
    echo "<p class='info'>📡 กำลังเชื่อมต่อ MySQL...</p>";
    $conn = new mysqli($db_host, $db_user, $db_pass);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    echo "<p class='success'>✓ เชื่อมต่อ MySQL สำเร็จ</p>";
    
    // Step 2: Create database if not exists
    echo "<p class='info'>📦 กำลังสร้างฐานข้อมูล '$db_name'...</p>";
    $sql = "CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($sql)) {
        echo "<p class='success'>✓ สร้างฐานข้อมูลสำเร็จ</p>";
    } else {
        echo "<p class='info'>ℹ ฐานข้อมูลมีอยู่แล้ว</p>";
    }
    
    // Step 3: Select database
    $conn->select_db($db_name);
    $conn->set_charset("utf8mb4");
    
    // Step 4: Read and execute database.sql
    echo "<p class='info'>📄 กำลังอ่านไฟล์ database.sql...</p>";
    if (!file_exists('database.sql')) {
        throw new Exception("ไม่พบไฟล์ database.sql");
    }
    
    $sql_file = file_get_contents('database.sql');
    // Remove CREATE DATABASE and USE statements (already done)
    $sql_file = preg_replace('/CREATE DATABASE.*?;/is', '', $sql_file);
    $sql_file = preg_replace('/USE.*?;/is', '', $sql_file);
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql_file)));
    
    foreach ($statements as $stmt) {
        if (empty($stmt) || strpos($stmt, '--') === 0) continue;
        if ($conn->query($stmt)) {
            echo "<p class='success'>✓ รัน SQL: " . substr($stmt, 0, 50) . "...</p>";
        } else {
            if (strpos($conn->error, 'already exists') !== false || strpos($conn->error, 'Duplicate') !== false) {
                echo "<p class='info'>ℹ ข้าม (มีอยู่แล้ว): " . substr($stmt, 0, 50) . "...</p>";
            } else {
                echo "<p class='error'>✗ Error: " . $conn->error . "</p>";
            }
        }
    }
    
    // Step 5: Execute database_update.sql if exists
    if (file_exists('database_update.sql')) {
        echo "<p class='info'>📄 กำลังอ่านไฟล์ database_update.sql...</p>";
        $update_sql = file_get_contents('database_update.sql');
        $update_sql = preg_replace('/CREATE DATABASE.*?;/is', '', $update_sql);
        $update_sql = preg_replace('/USE.*?;/is', '', $update_sql);
        
        $update_statements = array_filter(array_map('trim', explode(';', $update_sql)));
        
        foreach ($update_statements as $stmt) {
            if (empty($stmt) || strpos($stmt, '--') === 0) continue;
            if ($conn->query($stmt)) {
                echo "<p class='success'>✓ รัน Update SQL: " . substr($stmt, 0, 50) . "...</p>";
            } else {
                if (strpos($conn->error, 'already exists') !== false || strpos($conn->error, 'Duplicate') !== false) {
                    echo "<p class='info'>ℹ ข้าม (มีอยู่แล้ว): " . substr($stmt, 0, 50) . "...</p>";
                } else {
                    echo "<p class='error'>✗ Error: " . $conn->error . "</p>";
                }
            }
        }
    }
    
    // Step 6: Verify tables
    echo "<p class='info'>🔍 กำลังตรวจสอบตาราง...</p>";
    $tables = ['users', 'rooms', 'room_players', 'messages'];
    $all_ok = true;
    
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "<p class='success'>✓ ตาราง '$table' มีอยู่</p>";
        } else {
            echo "<p class='error'>✗ ตาราง '$table' ไม่พบ!</p>";
            $all_ok = false;
        }
    }
    
    // Check update tables
    $update_tables = ['global_messages', 'friends', 'friend_requests', 'dm_messages'];
    foreach ($update_tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "<p class='success'>✓ ตาราง '$table' มีอยู่</p>";
        } else {
            echo "<p class='info'>ℹ ตาราง '$table' ยังไม่มี (ไม่บังคับ)</p>";
        }
    }
    
    if ($all_ok) {
        echo "<h2 class='success'>✅ Setup สำเร็จ!</h2>";
        echo "<p>ตอนนี้คุณสามารถ:</p>";
        echo "<ul><li><a href='index.php' style='color:#60a5fa;'>ไปที่หน้า Login</a></li>";
        echo "<li><a href='api/health.php' style='color:#60a5fa;'>ตรวจสอบระบบ (Health Check)</a></li></ul>";
    } else {
        echo "<h2 class='error'>❌ Setup ไม่สมบูรณ์</h2>";
        echo "<p>กรุณาตรวจสอบ error ด้านบน</p>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>กรุณาตรวจสอบ:</p>";
    echo "<ul><li>XAMPP MySQL ทำงานอยู่หรือไม่</li>";
    echo "<li>ไฟล์ database.sql และ database_update.sql อยู่ในโฟลเดอร์เดียวกัน</li>";
    echo "<li>การตั้งค่าใน config.php ถูกต้อง</li></ul>";
}

echo "</body></html>";
?>
