<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        }
    </style>
</head>
<body>
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Sidebar -->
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
                <!-- New Menu Items -->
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

    <!-- Main Content -->
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        
        // Show menu toggle button on mobile
        function checkWidth() {
            if (window.innerWidth <= 768) {
                menuToggle.style.display = 'block';
            } else {
                menuToggle.style.display = 'none';
                sidebar.classList.remove('active');
            }
        }
        
        // Initial check
        checkWidth();
        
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
        window.addEventListener('resize', checkWidth);
    });
    </script>
</body>
</html>