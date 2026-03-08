<?php
// Test script untuk login dan cek menu
define('BASEPATH', TRUE);

// Load database
$db_host = 'localhost';
$db_name = 'cifirecms_db';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>TEST MENU KELOLA KELAS</h2>";
    
    // Query menu dengan group_id = 1 (sama seperti di dashboard_menu)
    $stmt = $pdo->prepare("
        SELECT id, parent_id, title, url, class, position, active, group_id 
        FROM t_menu 
        WHERE group_id = 1 AND active = 'Y'
        ORDER BY parent_id ASC, position ASC
    ");
    $stmt->execute();
    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p><strong>Total menu dengan group_id=1 dan active='Y': " . count($menus) . "</strong></p>";
    
    echo "<h3>Menu Items:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Parent</th><th>Title</th><th>URL</th><th>Class</th><th>Pos</th><th>Active</th><th>Group</th></tr>";
    
    $found_kelola_kelas = false;
    foreach ($menus as $menu) {
        $highlight = '';
        if ($menu['id'] >= 31 && $menu['id'] <= 34) {
            $highlight = ' style="background-color: #90EE90;"';
            if ($menu['title'] == 'KELOLA KELAS') {
                $found_kelola_kelas = true;
            }
        }
        echo "<tr$highlight>";
        echo "<td>{$menu['id']}</td>";
        echo "<td>{$menu['parent_id']}</td>";
        echo "<td><strong>{$menu['title']}</strong></td>";
        echo "<td>{$menu['url']}</td>";
        echo "<td>{$menu['class']}</td>";
        echo "<td>{$menu['position']}</td>";
        echo "<td>{$menu['active']}</td>";
        echo "<td>{$menu['group_id']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    if ($found_kelola_kelas) {
        echo "<h2 style='color: green;'>✅ MENU 'KELOLA KELAS' DITEMUKAN DI QUERY!</h2>";
        echo "<p>Menu dengan ID 31-34 ada dalam hasil query dengan group_id=1 dan active='Y'</p>";
        echo "<p><strong>Ini adalah query yang SAMA persis dengan yang digunakan dashboard_menu()</strong></p>";
    } else {
        echo "<h2 style='color: red;'>❌ MENU 'KELOLA KELAS' TIDAK DITEMUKAN!</h2>";
    }
    
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
