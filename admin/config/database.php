<?php
$host = 'localhost';
$dbname = 'research_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create tables if they don't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        name VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS research_papers (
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
    
    // Check if admin user exists
    $checkUser = $pdo->query("SELECT COUNT(*) FROM admin_users WHERE email = 'admin@example.com'");
    if ($checkUser->fetchColumn() == 0) {
        // Insert default admin user with password: admin123
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admin_users (email, password, name) VALUES (?, ?, ?)");
        $stmt->execute(['admin@example.com', $hashedPassword, 'Administrator']);
    } else {
        // Update existing admin password to ensure it's correct
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE email = 'admin@example.com'");
        $stmt->execute([$hashedPassword]);
    }
    
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>