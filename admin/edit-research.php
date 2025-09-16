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

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $professor = $_POST['professor'];
    $publication_date = $_POST['publication_date'];
    $publisher = $_POST['publisher'];
    $category = $_POST['category'];
    
    // File upload handling
    $uploadOk = 1;
    $imagePath = $item['image_path'];
    $filePath = $item['file_path'];
    
    // Image upload
    if (!empty($_FILES["research_image"]["name"])) {
        $imageTargetDir = "uploads/images/";
        if (!file_exists($imageTargetDir)) {
            mkdir($imageTargetDir, 0777, true);
        }
        
        $imageFileName = time() . '_' . basename($_FILES["research_image"]["name"]);
        $imageTargetFilePath = $imageTargetDir . $imageFileName;
        $imageFileType = pathinfo($imageTargetFilePath, PATHINFO_EXTENSION);
        
        // Allow certain file formats
        $allowImageTypes = array('jpg', 'png', 'jpeg', 'gif');
        if (in_array($imageFileType, $allowImageTypes)) {
            if (move_uploaded_file($_FILES["research_image"]["tmp_name"], $imageTargetFilePath)) {
                // Delete old image if exists
                if ($imagePath && file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $imagePath = $imageTargetFilePath;
            } else {
                $message = "Sorry, there was an error uploading your image.";
                $uploadOk = 0;
            }
        } else {
            $message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed for images.";
            $uploadOk = 0;
        }
    }
    
    // File upload
    if ($uploadOk && !empty($_FILES["research_file"]["name"])) {
        $fileTargetDir = "uploads/files/";
        if (!file_exists($fileTargetDir)) {
            mkdir($fileTargetDir, 0777, true);
        }
        
        $fileFileName = time() . '_' . basename($_FILES["research_file"]["name"]);
        $fileTargetFilePath = $fileTargetDir . $fileFileName;
        $fileFileType = pathinfo($fileTargetFilePath, PATHINFO_EXTENSION);
        
        // Allow certain file formats
        $allowFileTypes = array('pdf', 'doc', 'docx');
        if (in_array($fileFileType, $allowFileTypes)) {
            if (move_uploaded_file($_FILES["research_file"]["tmp_name"], $fileTargetFilePath)) {
                // Delete old file if exists
                if ($filePath && file_exists($filePath)) {
                    unlink($filePath);
                }
                $filePath = $fileTargetFilePath;
            } else {
                $message = "Sorry, there was an error uploading your file.";
                $uploadOk = 0;
            }
        } else {
            $message = "Sorry, only PDF, DOC & DOCX files are allowed.";
            $uploadOk = 0;
        }
    }
    
    // Update database if everything is ok
    if ($uploadOk) {
        $sql = "UPDATE research_papers SET title = ?, author = ?, description = ?, category = ?, professor = ?, publication_date = ?, publisher = ?, file_path = ?, image_path = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$title, $author, $description, $category, $professor, $publication_date, $publisher, $filePath, $imagePath, $id])) {
            $message = "Research paper updated successfully.";
            // Refresh the item data
            $stmt = $pdo->prepare("SELECT * FROM research_papers WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();
        } else {
            $message = "Database error: Could not update research paper.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Research Paper - <?php echo htmlspecialchars($item['title']); ?></title>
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
                <h2>Edit Research Paper</h2>
                <a href="view-research.php?id=<?php echo $item['id']; ?>" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Back to View
                </a>
            </div>
            
            <?php if (!empty($message)): ?>
                <div class="alert <?php echo strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-error'; ?>">
                    <i class="fas <?php echo strpos($message, 'successfully') !== false ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-edit"></i> Edit Research Paper
                </div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="title">Research Paper Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="author">Author(s)</label>
                            <input type="text" class="form-control" id="author" name="author" value="<?php echo htmlspecialchars($item['author']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="professor">Supervisor/Professor</label>
                            <input type="text" class="form-control" id="professor" name="professor" value="<?php echo htmlspecialchars($item['professor']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="publication_date">Publication Date</label>
                            <input type="date" class="form-control" id="publication_date" name="publication_date" value="<?php echo $item['publication_date']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="publisher">Publisher/Journal</label>
                            <input type="text" class="form-control" id="publisher" name="publisher" value="<?php echo htmlspecialchars($item['publisher']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select class="form-control" id="category" name="category" required>
                                <option value="Research Paper" <?php echo $item['category'] === 'Research Paper' ? 'selected' : ''; ?>>Research Paper</option>
                                <option value="Journal Article" <?php echo $item['category'] === 'Journal Article' ? 'selected' : ''; ?>>Journal Article</option>
                                <option value="Conference Paper" <?php echo $item['category'] === 'Conference Paper' ? 'selected' : ''; ?>>Conference Paper</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Abstract</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($item['description']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="research_image">Research Paper Cover Image (Optional)</label>
                            <input type="file" class="form-control" id="research_image" name="research_image" accept="image/*">
                            <small class="form-text">Current: 
                                <?php if ($item['image_path']): ?>
                                    <a href="<?php echo $item['image_path']; ?>" target="_blank">View Image</a>
                                <?php else: ?>
                                    No image uploaded
                                <?php endif; ?>
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label for="research_file">Research Paper File (PDF/DOC/DOCX)</label>
                            <input type="file" class="form-control" id="research_file" name="research_file" accept=".pdf,.doc,.docx">
                            <small class="form-text">Current: 
                                <a href="<?php echo $item['file_path']; ?>" target="_blank">Download File</a>
                            </small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Research Paper
                        </button>
                        <a href="view-research.php?id=<?php echo $item['id']; ?>" class="btn btn-view">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </form>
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