<?php
session_start();
require_once 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_submissions WHERE id = ?");
        $result = $stmt->execute([$id]);
        
        if ($result) {
            $message = "Contact record deleted successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle mark as read/unread
if (isset($_GET['toggle_read'])) {
    $id = $_GET['toggle_read'];
    
    try {
        $stmt = $pdo->prepare("UPDATE contact_submissions SET is_read = NOT is_read WHERE id = ?");
        $result = $stmt->execute([$id]);
        
        if ($result) {
            $message = "Status updated successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch contact submissions
try {
    $stmt = $pdo->query("SELECT cs.*, u.username 
                         FROM contact_submissions cs 
                         LEFT JOIN users u ON cs.user_id = u.id 
                         ORDER BY cs.submission_date DESC");
    $contacts = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching contact submissions: " . $e->getMessage();
    $contacts = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Records - Research Portal Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table th {
            background-color: #2c3e50;
            color: white;
        }
        
        .badge-unread {
            background-color: #e74c3c;
        }
        
        .badge-read {
            background-color: #2ecc71;
        }
        
        .message-preview {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="header">
            <h2>Contact Records</h2>
            <div class="user-info">
                <span>Welcome, <?php echo $_SESSION['admin_name']; ?></span>
            </div>
        </div>
        
        <div class="content">
            <?php if (isset($message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message Preview</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($contacts) > 0): ?>
                            <?php foreach ($contacts as $contact): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                    <td><?php echo htmlspecialchars($contact['subject']); ?></td>
                                    <td class="message-preview" title="<?php echo htmlspecialchars($contact['message']); ?>">
                                        <?php echo htmlspecialchars($contact['message']); ?>
                                    </td>
                                    <td><?php echo date('M j, Y g:i A', strtotime($contact['submission_date'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $contact['is_read'] ? 'badge-read' : 'badge-unread'; ?>">
                                            <?php echo $contact['is_read'] ? 'Read' : 'Unread'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="?toggle_read=<?php echo $contact['id']; ?>" class="btn btn-sm btn-info btn-action" title="Mark as <?php echo $contact['is_read'] ? 'Unread' : 'Read'; ?>">
                                                <i class="fas fa-<?php echo $contact['is_read'] ? 'envelope' : 'envelope-open'; ?>"></i>
                                            </a>
                                            <a href="admin_contact_view.php?id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-primary btn-action" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="?delete=<?php echo $contact['id']; ?>" class="btn btn-sm btn-danger btn-action" title="Delete" onclick="return confirm('Are you sure you want to delete this contact record?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No contact submissions found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>