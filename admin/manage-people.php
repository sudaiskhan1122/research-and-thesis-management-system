<?php
require_once 'auth.php';
require_once 'config/database.php';

$message = '';

// Handle author form submission
if (isset($_POST['add_author'])) {
    $name = $_POST['author_name'];
    $email = $_POST['author_email'];
    $institution = $_POST['author_institution'];
    
    $sql = "INSERT INTO authors (name, email, institution) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $email, $institution])) {
        $message = "Author added successfully.";
    } else {
        $message = "Error adding author.";
    }
}

// Handle supervisor form submission
if (isset($_POST['add_supervisor'])) {
    $name = $_POST['supervisor_name'];
    $email = $_POST['supervisor_email'];
    $department = $_POST['supervisor_department'];
    
    $sql = "INSERT INTO supervisors (name, email, department) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $email, $department])) {
        $message = "Supervisor added successfully.";
    } else {
        $message = "Error adding supervisor.";
    }
}

// Handle delete actions
if (isset($_GET['delete_author'])) {
    $id = $_GET['delete_author'];
    $sql = "DELETE FROM authors WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$id])) {
        $message = "Author deleted successfully.";
    } else {
        $message = "Error deleting author.";
    }
}

if (isset($_GET['delete_supervisor'])) {
    $id = $_GET['delete_supervisor'];
    $sql = "DELETE FROM supervisors WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$id])) {
        $message = "Supervisor deleted successfully.";
    } else {
        $message = "Error deleting supervisor.";
    }
}

// Fetch all authors and supervisors
$authors = $pdo->query("SELECT * FROM authors ORDER BY name")->fetchAll();
$supervisors = $pdo->query("SELECT * FROM supervisors ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage People</title>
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
            <h2>Manage People</h2>
            
            <?php if (!empty($message)): ?>
                <div class="alert <?php echo strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-error'; ?>">
                    <i class="fas <?php echo strpos($message, 'successfully') !== false ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="card-container">
                <!-- Add Author Form -->
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user-plus"></i> Add New Author
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="form-group">
                                <label for="author_name">Author Name</label>
                                <input type="text" class="form-control" id="author_name" name="author_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="author_email">Email</label>
                                <input type="email" class="form-control" id="author_email" name="author_email">
                            </div>
                            
                            <div class="form-group">
                                <label for="author_institution">Institution</label>
                                <input type="text" class="form-control" id="author_institution" name="author_institution">
                            </div>
                            
                            <button type="submit" name="add_author" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Author
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Add Supervisor Form -->
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-chalkboard-teacher"></i> Add New Supervisor
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="form-group">
                                <label for="supervisor_name">Supervisor Name</label>
                                <input type="text" class="form-control" id="supervisor_name" name="supervisor_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="supervisor_email">Email</label>
                                <input type="email" class="form-control" id="supervisor_email" name="supervisor_email">
                            </div>
                            
                            <div class="form-group">
                                <label for="supervisor_department">Department</label>
                                <input type="text" class="form-control" id="supervisor_department" name="supervisor_department">
                            </div>
                            
                            <button type="submit" name="add_supervisor" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Supervisor
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Authors List -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-users"></i> Authors List
                </div>
                <div class="card-body">
                    <?php if (count($authors) > 0): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Institution</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($authors as $author): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($author['name']); ?></td>
                                    <td><?php echo htmlspecialchars($author['email']); ?></td>
                                    <td><?php echo htmlspecialchars($author['institution']); ?></td>
                                    <td class="action-buttons">
                                        <a href="edit-author.php?id=<?php echo $author['id']; ?>" class="btn btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="manage-people.php?delete_author=<?php echo $author['id']; ?>" class="btn btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this author?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-inbox"></i>
                        <p>No authors added yet.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Supervisors List -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-tie"></i> Supervisors List
                </div>
                <div class="card-body">
                    <?php if (count($supervisors) > 0): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Department</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($supervisors as $supervisor): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($supervisor['name']); ?></td>
                                    <td><?php echo htmlspecialchars($supervisor['email']); ?></td>
                                    <td><?php echo htmlspecialchars($supervisor['department']); ?></td>
                                    <td class="action-buttons">
                                        <a href="edit-supervisor.php?id=<?php echo $supervisor['id']; ?>" class="btn btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="manage-people.php?delete_supervisor=<?php echo $supervisor['id']; ?>" class="btn btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this supervisor?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-inbox"></i>
                        <p>No supervisors added yet.</p>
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