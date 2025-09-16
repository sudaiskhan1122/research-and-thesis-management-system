<?php
require_once 'auth.php';
require_once 'config/database.php';

// Get counts for dashboard
$researchCount = $pdo->query("SELECT COUNT(*) FROM research_papers WHERE category = 'Research Paper'")->fetchColumn();
$thesisCount = $pdo->query("SELECT COUNT(*) FROM research_papers WHERE category = 'Thesis'")->fetchColumn();
$recentUploads = $pdo->query("SELECT * FROM research_papers ORDER BY upload_date DESC LIMIT 5")->fetchAll();

// Pagination for research items
$items_per_page = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Get research papers and theses for current page
$research_items = $pdo->query("SELECT * FROM research_papers ORDER BY upload_date DESC LIMIT $items_per_page OFFSET $offset")->fetchAll();
$total_items = $pdo->query("SELECT COUNT(*) FROM research_papers")->fetchColumn();
$total_pages = ceil($total_items / $items_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            background-color: #f5f7f9;
            color: #333;
            overflow-x: hidden;
        }

        /* Menu Toggle Button */
        .menu-toggle {
            position: fixed;
            top: 15px;
            left: 15px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 10px;
            z-index: 1001;
            cursor: pointer;
            display: none;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #2c3e50;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease-in-out;
        }

        .sidebar-header {
            padding: 20px;
            background: #1a2530;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-header h3 {
            font-weight: 600;
            font-size: 1.2rem;
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 10px 0;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }

        .sidebar-menu ul {
            list-style: none;
        }

        .sidebar-menu li {
            margin: 5px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #b8c7ce;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .sidebar-menu a:hover {
            background: #1a2530;
            color: white;
        }

        .sidebar-menu a.active {
            background: #3c8dbc;
            color: white;
        }

        .sidebar-menu i {
            width: 25px;
            font-size: 16px;
        }

        /* Main Content Area */
        .main-content {
            flex: 1;
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Styles */
        .header {
            background: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
            z-index: 900;
        }

        .header h2 {
            color: #2c3e50;
            font-size: 1.5rem;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #2c3e50;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .admin-info h4 {
            font-size: 0.95rem;
            margin-bottom: 2px;
        }

        .admin-info p {
            font-size: 0.8rem;
            color: #7a7a7a;
        }

        .logout-btn {
            color: #2c3e50;
            font-size: 1.1rem;
            text-decoration: none;
        }

        /* Content Area */
        .content {
            flex: 1;
            padding: 25px;
            overflow-y: auto;
        }

        .content h2 {
            margin-bottom: 20px;
            color: #2c3e50;
            font-size: 1.8rem;
        }

        /* Dashboard Stats */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-research {
            background: #3c8dbc;
        }

        .stat-thesis {
            background: #00a65a;
        }

        .stat-info h3 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .stat-info p {
            color: #7a7a7a;
            font-size: 0.9rem;
        }

        /* Recent Uploads */
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .card-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .recent-list {
            list-style: none;
            padding: 0;
        }

        .recent-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #f5f5f5;
        }

        .recent-item:last-child {
            border-bottom: none;
        }

        .recent-item-info h4 {
            font-size: 1rem;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .recent-item-info p {
            font-size: 0.85rem;
            color: #7a7a7a;
        }

        .recent-item-date {
            color: #7a7a7a;
            font-size: 0.85rem;
        }

        .no-data {
            text-align: center;
            padding: 30px;
            color: #7a7a7a;
        }

        .no-data i {
            font-size: 40px;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        /* Research Items Table */
        .research-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .research-table th,
        .research-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .research-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        .research-table tr:hover {
            background-color: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .btn-edit {
            background-color: #3498db;
            color: white;
        }

        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }

        .btn-add {
            background-color: #2c3e50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 8px;
        }

        .pagination a {
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            border: 1px solid #ddd;
            color: #2c3e50;
        }

        .pagination a.active {
            background-color: #2c3e50;
            color: white;
            border-color: #2c3e50;
        }

        .pagination a:hover:not(.active) {
            background-color: #f5f5f5;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .btn-submit {
            background-color: #2c3e50;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 220px;
            }
            .main-content {
                margin-left: 220px;
            }
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
                padding: 15px;
            }
            
            .research-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 100%;
            }
            
            .content {
                padding: 15px;
            }
            
            .admin-profile {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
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
                <li class="active">
                    <a href="dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a>
                </li>
                <li>
                    <a href="profile.php"><i class="fas fa-user"></i> <span>Profile</span></a>
                </li>
                <li>
                    <a href="admin_home_content.php"><i class="fas fa-home"></i> <span>Home Content</span></a>
                </li>
                <li>
                    <a href="admin_about.php"><i class="fas fa-info-circle"></i> <span>About Page</span></a>
                </li>
                <li>
                    <a href="upload-research.php"><i class="fas fa-book"></i> <span>Research Papers</span></a>
                </li>
                <li>
                    <a href="upload-thesis.php"><i class="fas fa-graduation-cap"></i> <span>Thesis</span></a>
                </li>
                <li>
                    <a href="manage-people.php"><i class="fas fa-users"></i> <span>Author / Supervisor</span></a>
                </li>
                <li>
                    <a href="admin_blog.php"><i class="fas fa-blog"></i> <span>Blog Management</span></a>
                </li>
                <li>
                    <a href="admin_footer.php"><i class="fas fa-shoe-prints"></i> <span>Footer & Logo</span></a>
                </li>
                <li>
                    <a href="admin_contacts.php"><i class="fas fa-envelope"></i> <span>Contact Records</span></a>
                </li>
                <li>
                    <a href="admin_users.php"><i class="fas fa-user-friends"></i> <span>User Management</span></a>
                </li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div>
                <h2>Research Paper Management</h2>
            </div>
            <div class="admin-profile">
                <img src="#" alt="Admin" onerror="this.innerHTML='A'; this.style.color='white'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center';">
                <div class="admin-info">
                    <h4>Admin User</h4>
                    <p>Administrator</p>
                </div>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
        
        <div class="content">
            <h2>Dashboard</h2>
            
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon stat-research">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $researchCount; ?></h3>
                        <p>Research Papers</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon stat-thesis">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $thesisCount; ?></h3>
                        <p>Thesis Documents</p>
                    </div>
                </div>
            </div>
            
            
            
            <table class="research-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Upload Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($research_items) > 0): ?>
                        <?php foreach ($research_items as $item): ?>
                            <tr>
                                <td><?php echo $item['title']; ?></td>
                                <td><?php echo $item['author']; ?></td>
                                <td><?php echo $item['category']; ?></td>
                                <td><?php echo date('M j, Y', strtotime($item['upload_date'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit" onclick="editItem(<?php echo $item['id']; ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn-delete" onclick="deleteItem(<?php echo $item['id']; ?>)">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px;">
                                <div class="no-data">
                                    <i class="fas fa-inbox"></i>
                                    <p>No research papers or theses yet.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>">&laquo; Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="recent-uploads card">
                <div class="card-header">
                    <i class="fas fa-history"></i> Recent Uploads
                </div>
                
                <?php if (count($recentUploads) > 0): ?>
                    <ul class="recent-list">
                        <?php foreach ($recentUploads as $item): ?>
                            <li class="recent-item">
                                <div class="recent-item-info">
                                    <h4><?php echo $item['title']; ?></h4>
                                    <p><?php echo $item['author']; ?> • <?php echo $item['category']; ?></p>
                                </div>
                                <div class="recent-item-date">
                                    <?php echo date('M j, Y', strtotime($item['upload_date'])); ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-inbox"></i>
                        <p>No uploads yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        
        // Show menu toggle button on mobile
        if (window.innerWidth <= 768) {
            menuToggle.style.display = 'block';
        }
        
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
            if (window.innerWidth <= 768) {
                menuToggle.style.display = 'block';
            } else {
                menuToggle.style.display = 'none';
                sidebar.classList.remove('active');
            }
        });
        
        // Form submission
        document.getElementById('itemForm').addEventListener('submit', function(e) {
            e.preventDefault();
            saveItem();
        });
    });
    
    // Modal functions

    
    function closeModal() {
        document.getElementById('itemModal').style.display = 'none';
    }
    
    function editItem(id) {
        // In a real application, you would fetch the item data from the server
        // For this example, we'll simulate it with dummy data
        document.getElementById('modalTitle').textContent = 'Edit Research/Thesis';
        document.getElementById('itemId').value = id;
        document.getElementById('title').value = 'Sample Research Title ' + id;
        document.getElementById('author').value = 'Author ' + id;
        document.getElementById('category').value = id % 2 === 0 ? 'Research Paper' : 'Thesis';
        document.getElementById('description').value = 'This is a sample description for item ' + id;
        document.getElementById('professor').value = 'Professor ' + (id % 3 + 1);
        document.getElementById('publication_date').value = '2023-06-' + (id < 10 ? '0' + id : id);
        document.getElementById('publisher').value = 'Publisher ' + (id % 4 + 1);
        
        document.getElementById('itemModal').style.display = 'block';
    }
    
    function deleteItem(id) {
        if (confirm('Are you sure you want to delete this item?')) {
            // In a real application, you would send a request to the server to delete the item
            alert('Item ' + id + ' would be deleted in a real application.');
            // Then reload the page or remove the item from the DOM
        }
    }
    
    function saveItem() {
        const id = document.getElementById('itemId').value;
        const title = document.getElementById('title').value;
        const author = document.getElementById('author').value;
        const category = document.getElementById('category').value;
        
        // In a real application, you would send this data to the server
        if (id) {
            alert('Item ' + id + ' would be updated with title: ' + title + ', author: ' + author + ', category: ' + category);
        } else {
            alert('New item would be created with title: ' + title + ', author: ' + author + ', category: ' + category);
        }
        
        closeModal();
    }
    
    // Close modal when clicking outside of it
    window.onclick = function(event) {
        const modal = document.getElementById('itemModal');
        if (event.target == modal) {
            closeModal();
        }
    }
    </script>
</body>
</html>