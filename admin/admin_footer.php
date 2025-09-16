<?php
session_start();
require_once 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$error = '';

// Handle file upload with specific directory - MODIFIED PATH
function uploadFile($file, $subdirectory = "logo") {
    $base_dir = "uploads/"; // Changed from "../uploads/"
    $target_dir = $base_dir . $subdirectory . "/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    $file_name = basename($file["name"]);
    $target_file = $target_dir . time() . '_' . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if image file is a actual image or fake image
    if ($imageFileType != 'svg') {
        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            return ["error" => "File is not an image."];
        }
    }
    
    // Check file size
    if ($file["size"] > $max_size) {
        return ["error" => "Sorry, your file is too large. Maximum size is 5MB."];
    }
    
    // Allow certain file formats
    if (!in_array($imageFileType, $allowed_types)) {
        return ["error" => "Sorry, only JPG, JPEG, PNG, GIF, WEBP & SVG files are allowed."];
    }
    
    // Try to upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ["success" => $target_file];
    } else {
        return ["error" => "Sorry, there was an error uploading your file."];
    }
}

// Handle logo upload
if (isset($_POST['upload_logo'])) {
    if (!empty($_FILES['logo']['name'])) {
        $upload_result = uploadFile($_FILES['logo'], "logo");
        if (isset($upload_result['error'])) {
            $error = $upload_result['error'];
        } else {
            $logo_path = $upload_result['success'];
            $alt_text = trim($_POST['alt_text']);
            
            try {
                // Deactivate all logos first
                $stmt = $pdo->prepare("UPDATE site_logo SET is_active = FALSE");
                $stmt->execute();
                
                // Insert new logo
                $stmt = $pdo->prepare("INSERT INTO site_logo (logo_path, alt_text) VALUES (?, ?)");
                $result = $stmt->execute([$logo_path, $alt_text]);
                
                if ($result) {
                    $message = "Logo uploaded successfully!";
                }
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    } else {
        $error = "Please select a logo file to upload.";
    }
}

// Handle footer content updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_footer'])) {
    $section_type = $_POST['section_type'];
    
    try {
        if ($section_type === 'company_info') {
            $content = trim($_POST['company_info']);
            
            $stmt = $pdo->prepare("UPDATE footer_content SET content = ? WHERE section_type = 'company_info'");
            $result = $stmt->execute([$content]);
            
            if ($result) {
                $message = "Company information updated successfully!";
            }
        } 
        elseif ($section_type === 'contact_info') {
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $address = trim($_POST['address']);
            
            // Update email
            $stmt = $pdo->prepare("UPDATE footer_content SET content = ?, link_url = ? WHERE section_type = 'contact_info' AND content LIKE '%@%'");
            $stmt->execute([$email, 'mailto:' . $email]);
            
            // Update phone
            $stmt = $pdo->prepare("UPDATE footer_content SET content = ?, link_url = ? WHERE section_type = 'contact_info' AND content LIKE '%+%'");
            $stmt->execute([$phone, 'tel:' . $phone]);
            
            // Update address
            $stmt = $pdo->prepare("UPDATE footer_content SET content = ? WHERE section_type = 'contact_info' AND link_url = '#'");
            $result = $stmt->execute([$address]);
            
            if ($result) {
                $message = "Contact information updated successfully!";
            }
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch current logo
$current_logo = $pdo->query("SELECT * FROM site_logo WHERE is_active = TRUE ORDER BY uploaded_at DESC LIMIT 1")->fetch();

// Fetch footer content
$company_info = $pdo->query("SELECT * FROM footer_content WHERE section_type = 'company_info'")->fetch();
$quick_links = $pdo->query("SELECT * FROM footer_content WHERE section_type = 'quick_links' ORDER BY display_order")->fetchAll();
$categories = $pdo->query("SELECT * FROM footer_content WHERE section_type = 'categories' ORDER BY display_order")->fetchAll();
$contact_info = $pdo->query("SELECT * FROM footer_content WHERE section_type = 'contact_info' ORDER BY display_order")->fetchAll();

// Extract contact details
$email = '';
$phone = '';
$address = '';

foreach ($contact_info as $contact) {
    if (filter_var($contact['content'], FILTER_VALIDATE_EMAIL)) {
        $email = $contact['content'];
    } elseif (preg_match('/\+?[0-9() -]+/', $contact['content'])) {
        $phone = $contact['content'];
    } else {
        $address = $contact['content'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Footer & Logo - Research Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: var(--primary);
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 15px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--secondary);
        }
        
        .sidebar-menu i {
            width: 25px;
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .header {
            background-color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .content {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--dark);
        }
        
        .btn-primary {
            background-color: var(--secondary);
            border-color: var(--secondary);
            padding: 10px 20px;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .alert {
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px 12px;
            font-size: 1.2rem;
        }
        
        .section-card {
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .section-header {
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
        }
        
        .section-body {
            padding: 20px;
        }
        
        .logo-preview {
            max-width: 200px;
            max-height: 100px;
            margin-top: 15px;
            border: 1px solid #e9ecef;
            padding: 10px;
            border-radius: 8px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                left: -250px;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>
    
   
    <?php require_once 'sidebar.php' ?>

    <div class="main-content">
        <div class="header">
            <h2>Manage Footer & Logo</h2>
            <div class="user-info">
                <span>Welcome, <?php echo $_SESSION['admin_name']; ?></span>
            </div>
        </div>
        
        <div class="content">
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <!-- Logo Upload Form -->
            <div class="section-card">
                <div class="section-header">
                    Website Logo
                </div>
                <div class="section-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Logo Image</label>
                                    <input type="file" class="form-control" name="logo" accept="image/jpeg, image/png, image/gif, image/webp, image/svg+xml" required>
                                    <small class="form-text text-muted">Upload JPG, PNG, GIF, WEBP or SVG file (Max 5MB). Images will be stored in admin/uploads/logo/</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Alt Text</label>
                                    <input type="text" class="form-control" name="alt_text" value="<?php echo $current_logo ? htmlspecialchars($current_logo['alt_text']) : 'Site Logo'; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($current_logo): ?>
                        <div class="form-group">
                            <label class="form-label">Current Logo:</label>
                            <div>
                                <img src="<?php echo htmlspecialchars($current_logo['logo_path']); ?>" class="logo-preview" alt="<?php echo htmlspecialchars($current_logo['alt_text']); ?>">
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <button type="submit" name="upload_logo" class="btn btn-primary">Upload Logo</button>
                    </form>
                </div>
            </div>
            
            <!-- Company Info Form -->
            <div class="section-card">
                <div class="section-header">
                    Company Information
                </div>
                <div class="section-body">
                    <form method="POST" action="">
                        <input type="hidden" name="section_type" value="company_info">
                        <div class="form-group">
                            <label class="form-label">Company Description</label>
                            <textarea class="form-control" name="company_info" rows="4" required><?php echo $company_info ? htmlspecialchars($company_info['content']) : ''; ?></textarea>
                        </div>
                        <button type="submit" name="update_footer" class="btn btn-primary">Update Company Info</button>
                    </form>
                </div>
            </div>
            
            <!-- Contact Info Form -->
            <div class="section-card">
                <div class="section-header">
                    Contact Information
                </div>
                <div class="section-body">
                    <form method="POST" action="">
                        <input type="hidden" name="section_type" value="contact_info">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($address); ?>" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="update_footer" class="btn btn-primary">Update Contact Info</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        
        // Toggle sidebar
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        // Hide sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                e.target !== menuToggle &&
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
            }
        });
    });
    </script>
</body>
</html>