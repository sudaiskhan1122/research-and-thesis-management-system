<?php
// Start session at the very beginning
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';

// Initialize variables
$message = '';
$error = '';
$hero = null;
$mission = null;
$stats = [];
$team = [];

// Handle file upload - MODIFIED PATH
function uploadFile($file, $target_dir = "uploads/about/") {
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    $file_name = basename($file["name"]);
    $target_file = $target_dir . time() . '_' . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return ["error" => "File is not an image."];
    }
    
    // Check file size
    if ($file["size"] > $max_size) {
        return ["error" => "Sorry, your file is too large. Maximum size is 5MB."];
    }
    
    // Allow certain file formats
    if (!in_array($imageFileType, $allowed_types)) {
        return ["error" => "Sorry, only JPG, JPEG, PNG, GIF & WEBP files are allowed."];
    }
    
    // Try to upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ["success" => $target_file];
    } else {
        return ["error" => "Sorry, there was an error uploading your file."];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_type = $_POST['section_type'];
    
    try {
        // Handle different section types
        switch($section_type) {
            case 'hero':
                $title = trim($_POST['title']);
                $content = trim($_POST['content']);
                
                // Check if hero section already exists
                $stmt = $pdo->prepare("SELECT id FROM about WHERE section_type = 'hero'");
                $stmt->execute();
                $existing = $stmt->fetch();
                
                if ($existing) {
                    // Update existing hero
                    $stmt = $pdo->prepare("UPDATE about SET title = ?, content = ? WHERE section_type = 'hero'");
                    $result = $stmt->execute([$title, $content]);
                } else {
                    // Insert new hero
                    $stmt = $pdo->prepare("INSERT INTO about (section_type, title, content) VALUES (?, ?, ?)");
                    $result = $stmt->execute(['hero', $title, $content]);
                }
                
                if ($result) {
                    $message = "Hero section updated successfully!";
                }
                break;
                
            case 'mission':
                $title = trim($_POST['title']);
                $content = trim($_POST['content']);
                
                // Handle file upload
                $image_url = '';
                if (!empty($_FILES['mission_image']['name'])) {
                    $upload_result = uploadFile($_FILES['mission_image']);
                    if (isset($upload_result['error'])) {
                        $error = $upload_result['error'];
                        break;
                    } else {
                        $image_url = $upload_result['success'];
                    }
                } else {
                    // Use existing image if no new file uploaded
                    $image_url = trim($_POST['existing_mission_image']);
                }
                
                // Check if mission section already exists
                $stmt = $pdo->prepare("SELECT id FROM about WHERE section_type = 'mission'");
                $stmt->execute();
                $existing = $stmt->fetch();
                
                if ($existing) {
                    // Update existing mission
                    $stmt = $pdo->prepare("UPDATE about SET title = ?, content = ?, image_url = ? WHERE section_type = 'mission'");
                    $result = $stmt->execute([$title, $content, $image_url]);
                } else {
                    // Insert new mission
                    $stmt = $pdo->prepare("INSERT INTO about (section_type, title, content, image_url) VALUES (?, ?, ?, ?)");
                    $result = $stmt->execute(['mission', $title, $content, $image_url]);
                }
                
                if ($result) {
                    $message = "Mission section updated successfully!";
                }
                break;
                
            case 'stat':
                $stat_number = trim($_POST['stat_number']);
                $stat_label = trim($_POST['stat_label']);
                $description = trim($_POST['description']);
                
                // Insert new stat
                $stmt = $pdo->prepare("INSERT INTO about (section_type, stat_number, stat_label, content) VALUES (?, ?, ?, ?)");
                $result = $stmt->execute(['stat', $stat_number, $stat_label, $description]);
                
                if ($result) {
                    $message = "Statistic added successfully!";
                }
                break;
                
            case 'team':
                $name = trim($_POST['name']);
                $position = trim($_POST['position']);
                
                // Handle file upload
                $image_url = '';
                if (!empty($_FILES['team_image']['name'])) {
                    $upload_result = uploadFile($_FILES['team_image']);
                    if (isset($upload_result['error'])) {
                        $error = $upload_result['error'];
                        break;
                    } else {
                        $image_url = $upload_result['success'];
                    }
                }
                
                // Insert new team member
                $stmt = $pdo->prepare("INSERT INTO about (section_type, name, position, image_url) VALUES (?, ?, ?, ?)");
                $result = $stmt->execute(['team', $name, $position, $image_url]);
                
                if ($result) {
                    $message = "Team member added successfully!";
                }
                break;
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle delete requests
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    try {
        // Get the item first to check if it has an image
        $stmt = $pdo->prepare("SELECT * FROM about WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        
        // Delete the image file if it exists
        if ($item && !empty($item['image_url']) && file_exists($item['image_url'])) {
            unlink($item['image_url']);
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM about WHERE id = ?");
        $result = $stmt->execute([$id]);
        
        if ($result) {
            $message = "Item deleted successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch existing content
try {
    $hero = $pdo->query("SELECT * FROM about WHERE section_type = 'hero'")->fetch();
    $mission = $pdo->query("SELECT * FROM about WHERE section_type = 'mission'")->fetch();
    $stats = $pdo->query("SELECT * FROM about WHERE section_type = 'stat' ORDER BY display_order")->fetchAll();
    $team = $pdo->query("SELECT * FROM about WHERE section_type = 'team' ORDER BY display_order")->fetchAll();
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage About Page - Research Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <!-- TinyMCE CSS -->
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
        
        .item-list {
            margin-top: 20px;
        }
        
        .item-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .item-actions a {
            margin-left: 10px;
        }
        
        .preview-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-top: 10px;
        }
        
        .image-preview-container {
            margin-top: 15px;
        }
        
        .data-preview {
            background-color: #f8f9fa;
            border-left: 4px solid var(--secondary);
            padding: 15px;
            margin-top: 30px;
            border-radius: 8px;
        }
        
        .data-preview h4 {
            color: var(--secondary);
            margin-bottom: 15px;
        }
        
        /* TinyMCE specific styling */
        .tox-tinymce {
            border-radius: 8px !important;
            margin-top: 8px;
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
    
   <?php  require_once 'sidebar.php' ?>

    <div class="main-content">
        <div class="header">
            <h2>Manage About Page</h2>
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
            
            <!-- Hero Section Form -->
            <div class="section-card">
                <div class="section-header">
                    Hero Section
                </div>
                <div class="section-body">
                    <form method="POST" action="">
                        <input type="hidden" name="section_type" value="hero">
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="<?php echo $hero ? htmlspecialchars($hero['title']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Content</label>
                            <!-- This textarea will be replaced with TinyMCE -->
                            <textarea class="form-control tinymce-editor" name="content" rows="3" required><?php echo $hero ? htmlspecialchars($hero['content']) : ''; ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Hero Section</button>
                    </form>
                </div>
            </div>
            
            <!-- Mission Section Form -->
            <div class="section-card">
                <div class="section-header">
                    Mission Section
                </div>
                <div class="section-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="section_type" value="mission">
                        <?php if ($mission && !empty($mission['image_url'])): ?>
                            <input type="hidden" name="existing_mission_image" value="<?php echo htmlspecialchars($mission['image_url']); ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="<?php echo $mission ? htmlspecialchars($mission['title']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Content</label>
                            <!-- This textarea will be replaced with TinyMCE -->
                            <textarea class="form-control tinymce-editor" name="content" rows="3" required><?php echo $mission ? htmlspecialchars($mission['content']) : ''; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mission Image</label>
                            <input type="file" class="form-control" name="mission_image" accept="image/jpeg, image/png, image/gif, image/webp">
                            <small class="form-text text-muted">Upload JPG, PNG, GIF or WEBP file (Max 5MB)</small>
                            
                            <?php if ($mission && !empty($mission['image_url'])): ?>
                                <div class="image-preview-container">
                                    <p class="mb-1">Current Image:</p>
                                    <img src="<?php echo htmlspecialchars($mission['image_url']); ?>" class="preview-image" alt="Mission Image">
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Mission Section</button>
                    </form>
                </div>
            </div>
            
            <!-- Stats Section -->
            <div class="section-card">
                <div class="section-header">
                    Statistics
                </div>
                <div class="section-body">
                    <form method="POST" action="">
                        <input type="hidden" name="section_type" value="stat">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Stat Number</label>
                                    <input type="text" class="form-control" name="stat_number" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Stat Label</label>
                                    <input type="text" class="form-control" name="stat_label" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <input type="text" class="form-control" name="description" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Statistic</button>
                    </form>
                    
                    <?php if (count($stats) > 0): ?>
                    <div class="item-list">
                        <h5>Current Statistics</h5>
                        <?php foreach ($stats as $stat): ?>
                        <div class="item-card">
                            <div>
                                <strong><?php echo htmlspecialchars($stat['stat_number']); ?></strong> - 
                                <?php echo htmlspecialchars($stat['stat_label']); ?>
                                <div class="text-muted"><?php echo htmlspecialchars($stat['content']); ?></div>
                            </div>
                            <div class="item-actions">
                                <a href="?delete=<?php echo $stat['id']; ?>" class="text-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Team Section -->
            <div class="section-card">
                <div class="section-header">
                    Team Members
                </div>
                <div class="section-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="section_type" value="team">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Position</label>
                                    <input type="text" class="form-control" name="position" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Profile Image</label>
                                    <input type="file" class="form-control" name="team_image" accept="image/jpeg, image/png, image/gif, image/webp" required>
                                    <small class="form-text text-muted">Upload JPG, PNG, GIF or WEBP file (Max 5MB)</small>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Team Member</button>
                    </form>
                    
                    <?php if (count($team) > 0): ?>
                    <div class="item-list">
                        <h5>Current Team Members</h5>
                        <?php foreach ($team as $member): ?>
                        <div class="item-card">
                            <div class="d-flex align-items-center">
                                <?php if (!empty($member['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($member['image_url']); ?>" class="rounded me-3" width="50" height="50" alt="<?php echo htmlspecialchars($member['name']); ?>">
                                <?php endif; ?>
                                <div>
                                    <strong><?php echo htmlspecialchars($member['name']); ?></strong> - 
                                    <?php echo htmlspecialchars($member['position']); ?>
                                </div>
                            </div>
                            <div class="item-actions">
                                <a href="?delete=<?php echo $member['id']; ?>" class="text-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Database Structure Information -->
            <div class="data-preview">
                <h4>About Page Database Structure</h4>
                <p>The about page content is stored in the database with the following structure:</p>
                <ul>
                    <li><strong>Hero Section</strong>: Stores the main title and content for the hero section</li>
                    <li><strong>Mission Section</strong>: Stores the mission title, content, and an image URL</li>
                    <li><strong>Statistics</strong>: Stores statistic numbers, labels, and descriptions</li>
                    <li><strong>Team Members</strong>: Stores team member names, positions, and profile image URLs</li>
                </ul>
                <p>All uploaded images are now stored in the <code>admin/uploads/about/</code> directory with a timestamp prefix to ensure unique filenames.</p>
                <p>Supported image formats: JPG, JPEG, PNG, GIF, and WEBP (Maximum file size: 5MB)</p>
            </div>
        </div>
    </div>
    
    <!-- TinyMCE Script -->
    <script src="https://cdn.tiny.cloud/1/kg07t8383xjjnvoofvujp5v88gw3zvnzxrritmqptm3kwj7m/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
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
        
        // Image preview for mission section
        const missionImageInput = document.querySelector('input[name="mission_image"]');
        if (missionImageInput) {
            missionImageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Remove existing preview if any
                        const existingPreview = document.querySelector('.mission-image-preview');
                        if (existingPreview) {
                            existingPreview.remove();
                        }
                        
                        // Create new preview
                        const previewContainer = document.createElement('div');
                        previewContainer.className = 'image-preview-container mission-image-preview';
                        previewContainer.innerHTML = `
                            <p class="mb-1">New Image Preview:</p>
                            <img src="${e.target.result}" class="preview-image" alt="Mission Image Preview">
                        `;
                        
                        missionImageInput.parentNode.appendChild(previewContainer);
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Initialize TinyMCE
        tinymce.init({
            selector: '.tinymce-editor',
            plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help | image | link',
            height: 300,
            branding: false,
            images_upload_url: 'upload.php', // You might need to create this file for image uploads
            automatic_uploads: true,
            relative_urls: false,
            remove_script_host: false,
            content_style: 'body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; }'
        });
    });
    </script>
</body>
</html>