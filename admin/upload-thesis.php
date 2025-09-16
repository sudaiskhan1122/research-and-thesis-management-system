<?php
require_once 'auth.php';
require_once 'config/database.php';

// Fetch authors and supervisors for dropdowns
$authors = $pdo->query("SELECT * FROM authors ORDER BY name")->fetchAll();
$supervisors = $pdo->query("SELECT * FROM supervisors ORDER BY name")->fetchAll();

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get selected author IDs and convert to names
    $author_ids = $_POST['author'];
    $author_names = [];
    foreach ($author_ids as $id) {
        $stmt = $pdo->prepare("SELECT name FROM authors WHERE id = ?");
        $stmt->execute([$id]);
        $author = $stmt->fetch();
        $author_names[] = $author['name'];
    }
    $author = implode(', ', $author_names);
    
    $professor_id = $_POST['professor'];
    $stmt = $pdo->prepare("SELECT name FROM supervisors WHERE id = ?");
    $stmt->execute([$professor_id]);
    $supervisor = $stmt->fetch();
    $professor = $supervisor['name'];
    
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = 'Thesis';
    
    // File upload handling
    $uploadOk = 1;
    $imagePath = '';
    $filePath = '';
    
    // Image upload
    if (!empty($_FILES["thesis_image"]["name"])) {
        $targetDir = "uploads/images/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        $imageFileType = strtolower(pathinfo($_FILES["thesis_image"]["name"], PATHINFO_EXTENSION));
        $imageName = uniqid() . '.' . $imageFileType;
        $targetFile = $targetDir . $imageName;
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES["thesis_image"]["tmp_name"]);
        if ($check === false) {
            $message = "File is not an image.";
            $uploadOk = 0;
        }
        
        // Check file size (5MB max)
        if ($_FILES["thesis_image"]["size"] > 5000000) {
            $message = "Sorry, your image is too large. Maximum size is 5MB.";
            $uploadOk = 0;
        }
        
        // Allow certain file formats
        $allowedImageTypes = ["jpg", "jpeg", "png", "gif"];
        if (!in_array($imageFileType, $allowedImageTypes)) {
            $message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = 0;
        }
        
        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            $message .= " Your image was not uploaded.";
        } else {
            // Try to upload file
            if (move_uploaded_file($_FILES["thesis_image"]["tmp_name"], $targetFile)) {
                $imagePath = $targetFile;
            } else {
                $message = "Sorry, there was an error uploading your image.";
                $uploadOk = 0;
            }
        }
    }
    
    // File upload
    if ($uploadOk && !empty($_FILES["thesis_file"]["name"])) {
        $targetDir = "uploads/files/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        $fileFileType = strtolower(pathinfo($_FILES["thesis_file"]["name"], PATHINFO_EXTENSION));
        $fileName = uniqid() . '.' . $fileFileType;
        $targetFile = $targetDir . $fileName;
        
        // Check file size (20MB max)
        if ($_FILES["thesis_file"]["size"] > 20000000) {
            $message = "Sorry, your file is too large. Maximum size is 20MB.";
            $uploadOk = 0;
        }
        
        // Allow certain file formats
        $allowedFileTypes = ["pdf", "doc", "docx"];
        if (!in_array($fileFileType, $allowedFileTypes)) {
            $message = "Sorry, only PDF, DOC & DOCX files are allowed.";
            $uploadOk = 0;
        }
        
        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            $message .= " Your file was not uploaded.";
        } else {
            // Try to upload file
            if (move_uploaded_file($_FILES["thesis_file"]["tmp_name"], $targetFile)) {
                $filePath = $targetFile;
            } else {
                $message = "Sorry, there was an error uploading your file.";
                $uploadOk = 0;
            }
        }
    }
    
    // Insert into database if everything is ok
    if ($uploadOk && !empty($filePath)) {
        $sql = "INSERT INTO research_papers (title, author, description, category, professor, file_path, image_path) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$title, $author, $description, $category, $professor, $filePath, $imagePath])) {
            $message = "Thesis uploaded successfully.";
        } else {
            $message = "Database error: Could not save thesis information.";
        }
    } elseif (empty($filePath)) {
        $message = "Please select a thesis file to upload.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Thesis</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- External CSS Files -->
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
            <h2>Upload Thesis</h2>
            
            <?php if (!empty($message)): ?>
                <div class="alert <?php echo strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-error'; ?>">
                    <i class="fas <?php echo strpos($message, 'successfully') !== false ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-upload"></i> Thesis Upload Form
                </div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="title">Thesis Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="author">Author(s) <small>(Hold Ctrl to select multiple)</small></label>
                            <select multiple class="form-control" id="author" name="author[]" required>
                                <?php foreach ($authors as $author): ?>
                                    <option value="<?php echo $author['id']; ?>"><?php echo htmlspecialchars($author['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text">Can't find an author? <a href="manage-people.php">Add a new one</a></small>
                        </div>
                        
                        <div class="form-group">
                            <label for="professor">Professor/Supervisor</label>
                            <select class="form-control" id="professor" name="professor" required>
                                <option value="">Select a supervisor</option>
                                <?php foreach ($supervisors as $supervisor): ?>
                                    <option value="<?php echo $supervisor['id']; ?>"><?php echo htmlspecialchars($supervisor['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text">Can't find a supervisor? <a href="manage-people.php">Add a new one</a></small>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description/Abstract</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="thesis_image">Thesis Cover Image (Optional)</label>
                            <input type="file" class="form-control" id="thesis_image" name="thesis_image" accept="image/*">
                            <small class="form-text">Allowed formats: JPG, JPEG, PNG, GIF (Max 5MB)</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="thesis_file">Thesis File (PDF/DOC/DOCX)</label>
                            <input type="file" class="form-control" id="thesis_file" name="thesis_file" accept=".pdf,.doc,.docx" required>
                            <small class="form-text">Allowed formats: PDF, DOC, DOCX (Max 20MB)</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Thesis
                        </button>
                    </form>
                </div>
            </div>
            
            <?php include 'view-content.php'; ?>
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