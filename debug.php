<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>System Check</title>
    <style>
        body { font-family: sans-serif; background: #1e293b; color: white; padding: 20px; }
        .card { background: rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .pass { color: #4ade80; font-weight: bold; }
        .fail { color: #f87171; font-weight: bold; }
        h3 { margin-top: 0; }
    </style>
</head>
<body>
    <h1>🔧 ตรวจสอบระบบ (System Check)</h1>

    <div class="card">
        <h3>1. ตรวจสอบไฟล์และโฟลเดอร์</h3>
        <ul>
            <?php
            $files = [
                'api' => 'dir',
                'config.php' => 'file',
                'api/auth.php' => 'file',
                'api/world_chat.php' => 'file'
            ];
            foreach ($files as $path => $type) {
                $exists = file_exists($path);
                $status = $exists ? "<span class='pass'>✓ พบ</span>" : "<span class='fail'>✗ ไม่พบ</span>";
                echo "<li>$path ($type): $status</li>";
            }
            ?>
        </ul>
        <?php if (!file_exists('api/auth.php')): ?>
            <p class="fail">⚠️ คำเตือน: ไม่พบไฟล์ในโฟลเดอร์ api! โปรดตรวจสอบว่าคุณได้สร้างโฟลเดอร์ชื่อ "api" (ตัวพิมพ์เล็ก) และย้ายไฟล์ PHP ไปไว้ข้างในแล้ว</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>2. ตรวจสอบการเชื่อมต่อฐานข้อมูล</h3>
        <?php
        if (file_exists('config.php')) {
            require_once 'config.php';
            try {
                // Bypass getDB error handling specifically for this debug script
                $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                if ($conn->connect_error) {
                    throw new Exception($conn->connect_error);
                }
                echo "<p class='pass'>✓ เชื่อมต่อฐานข้อมูลสำเร็จ!</p>";
                echo "<p>Database Host: " . DB_HOST . "</p>";
                echo "<p>Database Name: " . DB_NAME . "</p>";
                
                // Check Tables
                $res = $conn->query("SHOW TABLES");
                $tables = [];
                while($row = $res->fetch_array()) $tables[] = $row[0];
                
                echo "<p>ตารางที่มีอยู่: " . implode(", ", $tables) . "</p>";
                
                if (empty($tables)) {
                    echo "<p class='fail'>⚠️ ยังไม่มีตารางในฐานข้อมูล! กรุณารันไฟล์ <a href='setup.php' style='color:#60a5fa'>setup.php</a></p>";
                }

            } catch (Exception $e) {
                echo "<p class='fail'>✗ การเชื่อมต่อล้มเหลว:</p>";
                echo "<pre style='background:black; padding:10px; border-radius:5px;'>" . $e->getMessage() . "</pre>";
                echo "<p>คำแนะนำ: ตรวจสอบ Host, Username, Password ในไฟล์ config.php ให้ตรงกับใน InfinityFree Control Panel</p>";
            }
        } else {
            echo "<p class='fail'>ไม่พบไฟล์ config.php</p>";
        }
        ?>
    </div>
</body>
</html>