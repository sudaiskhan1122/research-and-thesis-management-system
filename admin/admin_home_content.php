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

// Handle file upload with specific directory - MODIFIED PATHS
function uploadFile($file, $subdirectory = "home") {
    $base_dir = "uploads/"; // Changed from "../uploads/"
    $target_dir = $base_dir . $subdirectory . "/";
    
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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content_type = $_POST['content_type'];
    
    try {
        if ($content_type === 'hero_slider') {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $button_text = trim($_POST['button_text']);
            $button_link = trim($_POST['button_link']);
            
            // Handle file upload
            $image_url = '';
            if (!empty($_FILES['slider_image']['name'])) {
                $upload_result = uploadFile($_FILES['slider_image'], "hero");
                if (isset($upload_result['error'])) {
                    $error = $upload_result['error'];
                } else {
                    $image_url = $upload_result['success'];
                }
            }
            
            if (empty($error)) {
                // Insert new slider item
                $stmt = $pdo->prepare("INSERT INTO hero_slider (title, description, image_url, button_text, button_link) VALUES (?, ?, ?, ?, ?)");
                $result = $stmt->execute([$title, $description, $image_url, $button_text, $button_link]);
                
                if ($result) {
                    $message = "Slider item added successfully!";
                }
            }
        } 
        elseif ($content_type === 'testimonial') {
            $author_name = trim($_POST['author_name']);
            $author_position = trim($_POST['author_position']);
            $content = trim($_POST['content']);
            $rating = (int)$_POST['rating'];
            
            // Handle file upload
            $image_url = '';
            if (!empty($_FILES['testimonial_image']['name'])) {
                $upload_result = uploadFile($_FILES['testimonial_image'], "testimonials");
                if (isset($upload_result['error'])) {
                    $error = $upload_result['error'];
                } else {
                    $image_url = $upload_result['success'];
                }
            }
            
            if (empty($error)) {
                // Insert new testimonial
                $stmt = $pdo->prepare("INSERT INTO testimonials (author_name, author_position, content, image_url, rating) VALUES (?, ?, ?, ?, ?)");
                $result = $stmt->execute([$author_name, $author_position, $content, $image_url, $rating]);
                
                if ($result) {
                    $message = "Testimonial added successfully!";
                }
            }
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle delete requests
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $type = $_GET['type'];
    
    try {
        if ($type === 'slider') {
            // Get the slider item first to check if it has an image
            $stmt = $pdo->prepare("SELECT * FROM hero_slider WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();
            
            // Delete the image file if it exists
            if ($item && !empty($item['image_url']) && file_exists($item['image_url'])) {
                unlink($item['image_url']);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM hero_slider WHERE id = ?");
            $result = $stmt->execute([$id]);
        } 
        elseif ($type === 'testimonial') {
            // Get the testimonial first to check if it has an image
            $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();
            
            // Delete the image file if it exists
            if ($item && !empty($item['image_url']) && file_exists($item['image_url'])) {
                unlink($item['image_url']);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
            $result = $stmt->execute([$id]);
        }
        
        if ($result) {
            $message = "Item deleted successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch existing content
$slider_items = $pdo->query("SELECT * FROM hero_slider ORDER BY display_order")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY display_order")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Home Content - Research Portal</title>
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
        
        .item-list {
            margin-top: 20px;
        }
        
        .item-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .item-actions {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }
        
        .preview-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-top: 10px;
            max-height: 150px;
        }
        
        .image-preview-container {
            margin-top: 15px;
        }
        
        .star-rating {
            color: #ffc107;
            margin-bottom: 10px;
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
            <h2>Manage Home Content</h2>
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
            
            <!-- Hero Slider Form -->
            <div class="section-card">
                <div class="section-header">
                    Hero Slider
                </div>
                <div class="section-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="content_type" value="hero_slider">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" class="form-control" name="button_text" value="Get Started">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Button Link</label>
                            <input type="text" class="form-control" name="button_link" value="#">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Slider Image</label>
                            <input type="file" class="form-control" name="slider_image" accept="image/jpeg, image/png, image/gif, image/webp" required>
                            <small class="form-text text-muted">Upload JPG, PNG, GIF or WEBP file (Max 5MB). Images will be stored in admin/uploads/hero/</small>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Slider Item</button>
                    </form>
                    
                    <?php if (count($slider_items) > 0): ?>
                    <div class="item-list">
                        <h5>Current Slider Items</h5>
                        <?php foreach ($slider_items as $item): ?>
                        <div class="item-card">
                            <div class="row">
                                <div class="col-md-3">
                                    <?php if (!empty($item['image_url'])): ?>
                                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="preview-image" alt="Slider Image">
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-9">
                                    <h6><?php echo htmlspecialchars($item['title']); ?></h6>
                                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                                    <div class="item-actions">
                                        <a href="?delete=<?php echo $item['id']; ?>&type=slider" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Testimonials Form -->
            <div class="section-card">
                <div class="section-header">
                    Testimonials
                </div>
                <div class="section-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="content_type" value="testimonial">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Author Name</label>
                                    <input type="text" class="form-control" name="author_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Author Position</label>
                                    <input type="text" class="form-control" name="author_position">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Testimonial Content</label>
                            <textarea class="form-control" name="content" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Rating</label>
                            <select class="form-control" name="rating">
                                <option value="5">5 Stars</option>
                                <option value="4">4 Stars</option>
                                <option value="3">3 Stars</option>
                                <option value="2">2 Stars</option>
                                <option value="1">1 Star</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Author Image (Optional)</label>
                            <input type="file" class="form-control" name="testimonial_image" accept="image/jpeg, image/png, image/gif, image/webp">
                            <small class="form-text text-muted">Upload JPG, PNG, GIF or WEBP file (Max 5MB). Images will be stored in admin/uploads/testimonials/</small>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Testimonial</button>
                    </form>
                    
                    <?php if (count($testimonials) > 0): ?>
                    <div class="item-list">
                        <h5>Current Testimonials</h5>
                        <?php foreach ($testimonials as $testimonial): ?>
                        <div class="item-card">
                            <div class="row">
                                <div class="col-md-2">
                                    <?php if (!empty($testimonial['image_url'])): ?>
                                        <img src="<?php echo htmlspecialchars($testimonial['image_url']); ?>" class="preview-image" alt="Testimonial Image">
                                    <?php else: ?>
                                        <div class="text-center">
                                            <i class="fas fa-user-circle fa-3x text-secondary"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-10">
                                    <h6><?php echo htmlspecialchars($testimonial['author_name']); ?></h6>
                                    <?php if (!empty($testimonial['author_position'])): ?>
                                        <p class="text-muted"><?php echo htmlspecialchars($testimonial['author_position']); ?></p>
                                    <?php endif; ?>
                                    <div class="star-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?php echo $i <= $testimonial['rating'] ? '' : '-empty'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p><?php echo htmlspecialchars($testimonial['content']); ?></p>
                                    <div class="item-actions">
                                        <a href="?delete=<?php echo $testimonial['id']; ?>&type=testimonial" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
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