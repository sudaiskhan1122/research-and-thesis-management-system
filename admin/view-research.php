<?php
require_once 'auth.php';
require_once 'config/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: upload-research.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM research_papers WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: upload-research.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Research Paper - <?php echo htmlspecialchars($item['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <button class="menu-toggle" id="menuToggle" style="display: none;">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="sidebar">
        <?php include 'sidebar.php'; ?>
    </div>

    <div class="main-content">
        <?php include 'header.php'; ?>
        
        <div class="content">
            <div class="page-header">
                <h2>View Research Paper</h2>
                <a href="upload-research.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Back to Upload
                </a>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-eye"></i> Research Paper Details
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-group">
                                <label>Title</label>
                                <p><?php echo htmlspecialchars($item['title']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-group">
                                <label>Author(s)</label>
                                <p><?php echo htmlspecialchars($item['author']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-group">
                                <label>Supervisor/Professor</label>
                                <p><?php echo htmlspecialchars($item['professor']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-group">
                                <label>Publication Date</label>
                                <p><?php echo date('F j, Y', strtotime($item['publication_date'])); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-group">
                                <label>Publisher/Journal</label>
                                <p><?php echo htmlspecialchars($item['publisher']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-group">
                                <label>Category</label>
                                <p><span class="badge badge-primary"><?php echo htmlspecialchars($item['category']); ?></span></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <label>Abstract</label>
                        <div class="description-box">
                            <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <?php if ($item['image_path']): ?>
                        <div class="col-md-6">
                            <div class="detail-group">
                                <label>Cover Image</label>
                                <div class="image-preview">
                                    <img src="<?php echo $item['image_path']; ?>" alt="Cover Image" class="img-thumbnail">
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="<?php echo $item['image_path'] ? 'col-md-6' : 'col-md-12'; ?>">
                            <div class="detail-group">
                                <label>Research Paper File</label>
                                <div class="file-download">
                                    <a href="<?php echo $item['file_path']; ?>" class="btn btn-primary" target="_blank" download>
                                        <i class="fas fa-download"></i> Download File
                                    </a>
                                    <small class="form-text">File: <?php echo basename($item['file_path']); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <label>Upload Date</label>
                        <p><?php echo date('F j, Y, g:i a', strtotime($item['upload_date'])); ?></p>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="edit-research.php?id=<?php echo $item['id']; ?>" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="delete-research.php" method="POST" class="d-inline">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this research paper?');">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        
        // Show menu toggle button on mobile
        if (window.innerWidth <= 576) {
            menuToggle.style.display = 'block';
        }
        
        // Toggle sidebar
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        // Hide sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 576 && 
                !sidebar.contains(e.target) && 
                e.target !== menuToggle &&
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth <= 576) {
                menuToggle.style.display = 'block';
            } else {
                menuToggle.style.display = 'none';
                sidebar.classList.remove('active');
            }
        });
    });
    </script>
</body>
</html>