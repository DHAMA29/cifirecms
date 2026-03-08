<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(dirname(__DIR__) . '/vendor/autoload.php');

// Load .env
if (file_exists(dirname(__DIR__).'/.env'))
{
	$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
	$dotenv->load();
	
	foreach ($_ENV as $key => $value) {
		if (!isset($_SERVER[$key])) {
			$_SERVER[$key] = $value;
		}
	}
}

// Database connection
$dbhost = $_SERVER['DB_HOST'];
$dbname = $_SERVER['DB_NAME'];
$dbuser = $_SERVER['DB_USER'];
$dbpass = $_SERVER['DB_PASS'];

try {
    $pdo = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Menu Test Debug</h2>";
    
    // Get menu
    $stmt = $pdo->prepare("SELECT * FROM t_menu WHERE group_id = 1 AND active = 'Y' ORDER BY parent_id ASC, position ASC");
    $stmt->execute();
    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Total Menu Items: " . count($menus) . "</h3>";
    
    echo "<h3>Menu Structure:</h3>";
    echo "<pre>";
    foreach ($menus as $menu) {
        echo sprintf("ID:%d | Parent:%d | Title:%-20s | Class:%-15s | Pos:%d\n", 
            $menu['id'], 
            $menu['parent_id'], 
            $menu['title'],
            $menu['class'],
            $menu['position']
        );
    }
    echo "</pre>";
    
    // Check KELOLA KELAS specifically
    echo "<h3>KELOLA KELAS Menu:</h3>";
    $stmt = $pdo->prepare("SELECT * FROM t_menu WHERE id >= 31 ORDER BY id");
    $stmt->execute();
    $kelola = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse:collapse;'>";
    echo "<tr><th>ID</th><th>Parent</th><th>Title</th><th>URL</th><th>Class</th><th>Position</th><th>Active</th></tr>";
    foreach ($kelola as $k) {
        echo "<tr>";
        echo "<td>{$k['id']}</td>";
        echo "<td>{$k['parent_id']}</td>";
        echo "<td>{$k['title']}</td>";
        echo "<td>{$k['url']}</td>";
        echo "<td>{$k['class']}</td>";
        echo "<td>{$k['position']}</td>";
        echo "<td>{$k['active']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
