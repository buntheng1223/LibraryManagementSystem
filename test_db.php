<?php
// test_db.php
require_once 'includes/config.php';

echo "<h1>Database Connection Test</h1>";

try {
    // If $pdo exists and is a PDO instance, the connection from config.php was successful
    if (isset($pdo) && $pdo instanceof PDO) {
        echo "<div style='color: green; font-weight: bold; padding: 10px; border: 1px solid green; display: inline-block;'>";
        echo "✅ Connection to database '{$db_name}' established successfully!";
        echo "</div>";
        
        // Let's test if our tables exist
        echo "<h3>Checking Tables:</h3>";
        
        $tables = ['admins', 'books'];
        echo "<ul>";
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
            if ($stmt->rowCount() > 0) {
                echo "<li><span style='color: green;'>✅ Table '{$table}' exists.</span></li>";
                
                // If it's admins, check if the default admin exists
                if ($table === 'admins') {
                    $adminStmt = $pdo->query("SELECT COUNT(*) as count FROM admins WHERE username = 'admin'");
                    $count = $adminStmt->fetch()->count;
                    if ($count > 0) {
                        echo "<ul><li><span style='color: green;'>✅ Default 'admin' user found.</span></li></ul>";
                    } else {
                        echo "<ul><li><span style='color: orange;'>⚠️ Default 'admin' user NOT found. Run database.sql again or manually insert an admin.</span></li></ul>";
                    }
                }
            } else {
                echo "<li><span style='color: red;'>❌ Table '{$table}' does NOT exist. Please import database.sql.</span></li>";
            }
        }
        echo "</ul>";
        
    } else {
         echo "<div style='color: red; font-weight: bold; padding: 10px; border: 1px solid red; display: inline-block;'>";
         echo "❌ Connection failed or \$pdo is not set in config.php!";
         echo "</div>";
    }
} catch (Exception $e) {
    echo "<div style='color: red; font-weight: bold; padding: 10px; border: 1px solid red; display: inline-block;'>";
    echo "❌ ERROR: " . $e->getMessage();
    echo "</div>";
}
?>

<div style="margin-top: 20px;">
    <a href="index.php" style="padding: 10px 15px; background: #4f46e5; color: white; text-decoration: none; border-radius: 5px;">Go to Home Page</a>
</div>
