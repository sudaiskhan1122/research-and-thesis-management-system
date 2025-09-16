<?php
// Reset the database and create admin user with correct password
require_once 'config/database.php';

try {
    // Drop tables if they exist
    $pdo->exec("DROP TABLE IF EXISTS research_papers");
    $pdo->exec("DROP TABLE IF EXISTS admin_users");
    
    // Recreate tables
    $pdo->exec("CREATE TABLE admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        name VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE research_papers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        author VARCHAR(255) NOT NULL,
        description TEXT,
        category VARCHAR(100),
        professor VARCHAR(255),
        file_path VARCHAR(255) NOT NULL,
        image_path VARCHAR(255),
        upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert admin user with correct password
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admin_users (email, password, name) VALUES (?, ?, ?)");
    $stmt->execute(['admin@example.com', $hashedPassword, 'Administrator']);
    
    echo "Database reset successfully! Admin user created with email: admin@example.com and password: admin123";
    
} catch (PDOException $e) {
    die("Database reset failed: " . $e->getMessage());
}
?>