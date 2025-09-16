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

// Handle file upload - MODIFIED PATH
function uploadFile($file, $target_dir = "uploads/blog/") {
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
    if (isset($_POST['add_post'])) {
        $title = trim($_POST['title']);
        $excerpt = trim($_POST['excerpt']);
        $content = trim($_POST['content']);
        $category_id = (int)$_POST['category_id'];
        $author_name = trim($_POST['author_name']);
        $publish_date = $_POST['publish_date'];
        $read_time = trim($_POST['read_time']);
        
        // Generate slug from title
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        
        // Handle file upload
        $image_url = '';
        if (!empty($_FILES['blog_image']['name'])) {
            $upload_result = uploadFile($_FILES['blog_image']);
            if (isset($upload_result['error'])) {
                $error = $upload_result['error'];
            } else {
                $image_url = $upload_result['success'];
            }
        } else {
            $error = "Please select a blog image.";
        }
        
        if (empty($error)) {
            try {
                // Insert new blog post
                $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, excerpt, content, image_url, category_id, author_name, publish_date, read_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $result = $stmt->execute([$title, $slug, $excerpt, $content, $image_url, $category_id, $author_name, $publish_date, $read_time]);
                
                if ($result) {
                    $message = "Blog post added successfully!";
                }
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    } 
    elseif (isset($_POST['add_category'])) {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        
        // Generate slug from name
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        
        try {
            // Insert new category
            $stmt = $pdo->prepare("INSERT INTO blog_categories (name, slug, description) VALUES (?, ?, ?)");
            $result = $stmt->execute([$name, $slug, $description]);
            
            if ($result) {
                $message = "Category added successfully!";
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Handle delete requests
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $type = $_GET['type'];
    
    try {
        if ($type === 'post') {
            // Get the blog post first to check if it has an image
            $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
            $stmt->execute([$id]);
            $post = $stmt->fetch();
            
            // Delete the image file if it exists
            if ($post && !empty($post['image_url']) && file_exists($post['image_url'])) {
                unlink($post['image_url']);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
            $result = $stmt->execute([$id]);
        } 
        elseif ($type === 'category') {
            // Check if category has posts
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts WHERE category_id = ?");
            $stmt->execute([$id]);
            $post_count = $stmt->fetchColumn();
            
            if ($post_count > 0) {
                $error = "Cannot delete category. It has " . $post_count . " blog post(s) associated with it.";
            } else {
                $stmt = $pdo->prepare("DELETE FROM blog_categories WHERE id = ?");
                $result = $stmt->execute([$id]);
                
                if ($result) {
                    $message = "Category deleted successfully!";
                }
            }
        }
        
        if (isset($result) && $result) {
            $message = "Item deleted successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch existing content
$categories = $pdo->query("SELECT * FROM blog_categories ORDER BY name")->fetchAll();
$blog_posts = $pdo->query("SELECT bp.*, bc.name as category_name FROM blog_posts bp JOIN blog_categories bc ON bp.category_id = bc.id ORDER BY bp.created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog - Research Portal</title>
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
    
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Research Admin</h3>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <a href="dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'upload-research.php' ? 'active' : ''; ?>">
                    <a href="upload-research.php"><i class="fas fa-book"></i> <span>Research Papers</span></a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'upload-thesis.php' ? 'active' : ''; ?>">
                    <a href="upload-thesis.php"><i class="fas fa-graduation-cap"></i> <span>Thesis</span></a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-people.php' ? 'active' : ''; ?>">
                    <a href="manage-people.php"><i class="fas fa-users"></i> <span>Author / Supervisor</span></a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_about.php' ? 'active' : ''; ?>">
                    <a href="admin_about.php"><i class="fas fa-info-circle"></i> <span>About Page</span></a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_home_content.php' ? 'active' : ''; ?>">
                    <a href="admin_home_content.php"><i class="fas fa-home"></i> <span>Home Content</span></a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_blog.php' ? 'active' : ''; ?>">
                    <a href="admin_blog.php"><i class="fas fa-blog"></i> <span>Blog Management</span></a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_footer.php' ? 'active' : ''; ?>">
                    <a href="admin_footer.php"><i class="fas fa-shoe-prints"></i> <span>Footer & Logo</span></a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                    <a href="profile.php"><i class="fas fa-user"></i> <span>Profile</span></a>
                </li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Manage Blog</h2>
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
            
            <!-- Add Blog Post Form -->
            <div class="section-card">
                <div class="section-header">
                    Add New Blog Post
                </div>
                <div class="section-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Category</label>
                                    <select class="form-control" name="category_id" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Author Name</label>
                                    <input type="text" class="form-control" name="author_name" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Publish Date</label>
                                    <input type="date" class="form-control" name="publish_date" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Read Time</label>
                                    <input type="text" class="form-control" name="read_time" placeholder="e.g., 5 min read" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Excerpt</label>
                            <textarea class="form-control" name="excerpt" rows="3" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Content</label>
                            <!-- This textarea will be replaced with TinyMCE -->
                            <textarea class="form-control tinymce-editor" name="content" rows="6" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Blog Image</label>
                            <input type="file" class="form-control" name="blog_image" accept="image/jpeg, image/png, image/gif, image/webp" required>
                            <small class="form-text text-muted">Upload JPG, PNG, GIF or WEBP file (Max 5MB). Images will be stored in admin/uploads/blog/</small>
                        </div>
                        
                        <button type="submit" name="add_post" class="btn btn-primary">Add Blog Post</button>
                    </form>
                </div>
            </div>
            
            <!-- Add Category Form -->
            <div class="section-card">
                <div class="section-header">
                    Add New Category
                </div>
                <div class="section-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <input type="text" class="form-control" name="description">
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                    </form>
                </div>
            </div>
            
            <!-- Blog Posts List -->
            <div class="section-card">
                <div class="section-header">
                    Blog Posts
                </div>
                <div class="section-body">
                    <?php if (count($blog_posts) > 0): ?>
                    <div class="item-list">
                        <h5>Current Blog Posts</h5>
                        <?php foreach ($blog_posts as $post): ?>
                        <div class="item-card">
                            <div class="row">
                                <div class="col-md-3">
                                    <?php if (!empty($post['image_url'])): ?>
                                        <img src="<?php echo htmlspecialchars($post['image_url']); ?>" class="preview-image" alt="Blog Image">
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-9">
                                    <h6><?php echo htmlspecialchars($post['title']); ?></h6>
                                    <p class="text-muted"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <span class="badge bg-primary"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                            <span class="text-muted ms-2">by <?php echo htmlspecialchars($post['author_name']); ?></span>
                                        </div>
                                        <div class="text-muted">
                                            <?php echo date('M j, Y', strtotime($post['publish_date'])); ?>
                                        </div>
                                    </div>
                                    <div class="item-actions">
                                        <a href="?delete=<?php echo $post['id']; ?>&type=post" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this blog post?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                        <p class="text-muted">No blog posts yet.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Categories List -->
            <div class="section-card">
                <div class="section-header">
                    Categories
                </div>
                <div class="section-body">
                    <?php if (count($categories) > 0): ?>
                    <div class="item-list">
                        <h5>Current Categories</h5>
                        <?php foreach ($categories as $category): ?>
                        <div class="item-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0"><?php echo htmlspecialchars($category['name']); ?></h6>
                                    <?php if (!empty($category['description'])): ?>
                                        <p class="text-muted mb-0"><?php echo htmlspecialchars($category['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="item-actions">
                                    <a href="?delete=<?php echo $category['id']; ?>&type=category" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                        <p class="text-muted">No categories yet.</p>
                    <?php endif; ?>
                </div>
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