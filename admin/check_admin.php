<?php
require_once('../Database/connection.php');

try {
    // Check if admin_users table exists
    $tableExists = $conn->query("SHOW TABLES LIKE 'admin_users'")->rowCount() > 0;
    
    if ($tableExists) {
        echo "Admin table exists.<br>";
        
        // Check admin user
        $stmt = $conn->query("SELECT * FROM admin_users WHERE username = 'admin'");
        $admin = $stmt->fetch();
        
        if ($admin) {
            echo "Admin user exists.<br>";
            echo "Username: " . $admin['username'] . "<br>";
            echo "Password hash: " . $admin['password'] . "<br>";
        } else {
            echo "Admin user does not exist!<br>";
        }
    } else {
        echo "Admin table does not exist!<br>";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
} 