<?php
// blog.php - Blog Page with Database Integration and Search Functionality
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Initialize search variables
$search_query = "";
$is_search = false;

// Process search if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q'])) {
    $search_query = trim($_GET['q']);
    $is_search = true;
}

// Fetch blog posts from database
$blog_posts = [];
$categories = [];
$popular_posts = [];

try {
    // Build base query
    $query = "SELECT bp.*, bc.name as category_name 
              FROM blog_posts bp 
              JOIN blog_categories bc ON bp.category_id = bc.id 
              WHERE bp.is_published = 1";
    
    // Add search condition if applicable
    if ($is_search && !empty($search_query)) {
        $search_term = $conn->real_escape_string($search_query);
        $query .= " AND (bp.title LIKE '%$search_term%' 
                    OR bp.excerpt LIKE '%$search_term%' 
                    OR bp.content LIKE '%$search_term%' 
                    OR bp.author_name LIKE '%$search_term%'
                    OR bc.name LIKE '%$search_term%')";
    }
    
    $query .= " ORDER BY bp.publish_date DESC";
    
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $blog_posts = $result->fetch_all(MYSQLI_ASSOC);
        
        // Process image paths
        foreach ($blog_posts as &$post) {
            if (!empty($post['image_url'])) {
                // Extract just the filename from the stored path
                $filename = basename($post['image_url']);
                // Create the correct path
                $post['image_url'] = 'admin/uploads/blog/' . $filename;
            }
        }
        unset($post); // Break the reference
    }
    
    // Get categories with post counts
    $category_query = "SELECT bc.*, COUNT(bp.id) as post_count 
                       FROM blog_categories bc 
                       LEFT JOIN blog_posts bp ON bc.id = bp.category_id 
                       WHERE bc.is_active = 1 
                       GROUP BY bc.id 
                       ORDER BY bc.name";
    $category_result = $conn->query($category_query);
    
    if ($category_result && $category_result->num_rows > 0) {
        $categories = $category_result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Get popular posts (most recent 3 posts)
    $popular_query = "SELECT bp.*, bc.name as category_name 
                      FROM blog_posts bp 
                      JOIN blog_categories bc ON bp.category_id = bc.id 
                      WHERE bp.is_published = 1 
                      ORDER BY bp.publish_date DESC 
                      LIMIT 3";
    $popular_result = $conn->query($popular_query);
    
    if ($popular_result && $popular_result->num_rows > 0) {
        $popular_posts = $popular_result->fetch_all(MYSQLI_ASSOC);
        
        // Process image paths for popular posts
        foreach ($popular_posts as &$post) {
            if (!empty($post['image_url'])) {
                $filename = basename($post['image_url']);
                $post['image_url'] = 'admin/uploads/blog/' . $filename;
            }
        }
        unset($post); // Break the reference
    }
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
}

// Split blog posts into pages (3 posts per page)
$posts_per_page = 3;
$total_posts = count($blog_posts);
$total_pages = ceil($total_posts / $posts_per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_search ? "Search Results - " : "" ?>Blog - Researches Website</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/index.css">
    <style>
        body { font-family: 'Inter', Arial, sans-serif; background-color: #f8f9fa; }
        .blog-hero {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 2rem;
        }
        .blog-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            border: none;
            margin-bottom: 25px;
        }
        .blog-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .blog-image {
            height: 220px;
            object-fit: cover;
            width: 100%;
        }
        .blog-content {
            padding: 1.8rem;
        }
        .blog-meta {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1.2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .blog-meta span {
            display: flex;
            align-items: center;
        }
        .blog-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            color: #2c3e50;
            line-height: 1.4;
        }
        .blog-excerpt {
            color: #5a6268;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }
        .blog-category {
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1.2rem;
        }
        .sidebar-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.8rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            border: none;
        }
        .sidebar-card h5 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid #f1f1f1;
        }
        .popular-post {
            display: flex;
            align-items: center;
            margin-bottom: 1.2rem;
            padding-bottom: 1.2rem;
            border-bottom: 1px solid #f1f1f1;
        }
        .popular-post:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .popular-post img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 1.2rem;
        }
        .popular-post-content h6 {
            font-size: 0.95rem;
            margin-bottom: 0.3rem;
            font-weight: 600;
            color: #2c3e50;
        }
        .popular-post-content p {
            font-size: 0.8rem;
            color: #6c757d;
            margin: 0;
        }
        .no-posts {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .no-posts i {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            color: #dee2e6;
        }
        .search-highlight {
            background-color: #fff8e1;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: 600;
        }
        .search-results-info {
            background-color: #e3f2fd;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 5px solid #2196f3;
        }
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        .btn-outline-primary {
            color: #3498db;
            border-color: #3498db;
            border-radius: 6px;
            font-weight: 500;
        }
        .btn-outline-primary:hover {
            background-color: #3498db;
            color: white;
        }
        .pagination .page-link {
            color: #3498db;
            border-radius: 8px;
            margin: 0 5px;
            border: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .pagination .page-item.active .page-link {
            background-color: #3498db;
            border-color: #3498db;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        .list-unstyled li {
            margin-bottom: 0.8rem;
        }
        .list-unstyled a {
            color: #5a6268;
            text-decoration: none;
            transition: color 0.2s;
            display: flex;
            justify-content: space-between;
        }
        .list-unstyled a:hover {
            color: #3498db;
        }
        .list-unstyled a::after {
            content: "(" attr(data-count) ")";
            color: #adb5bd;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="blog-hero">
        <div class="container text-center">
            <h1 class="display-4 mb-3 fw-bold">Research Blog</h1>
            <p class="lead mb-4">Stay updated with the latest research trends, insights, and discoveries</p>
            <a href="#blog-section" class="btn btn-light btn-lg">Explore Articles</a>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="container my-5" id="blog-section">
        <div class="row g-4">
            <!-- Main Blog Content -->
            <div class="col-lg-8">
                <?php if ($is_search): ?>
                <div class="search-results-info">
                    <h4><i class="fas fa-search me-2"></i>Search Results</h4>
                    <p class="mb-0">
                        <?php if (!empty($search_query)): ?>
                            Found <?php echo $total_posts; ?> result(s) for "<strong><?php echo htmlspecialchars($search_query); ?></strong>"
                        <?php else: ?>
                            Please enter a search term
                        <?php endif; ?>
                    </p>
                    <?php if (!empty($search_query) && $total_posts > 0): ?>
                        <a href="blog.php" class="btn btn-sm btn-outline-primary mt-2">View All Posts</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <div class="row g-4" id="blog-cards">
                    <?php if (count($blog_posts) > 0): ?>
                        <?php foreach ($blog_posts as $index => $post): 
                            $page_number = floor($index / $posts_per_page) + 1;
                            
                            // Truncate title to half length
                            $title_length = strlen($post['title']);
                            $half_length = ceil($title_length / 2);
                            $truncated_title = substr($post['title'], 0, $half_length);
                            if ($title_length > $half_length) {
                                $truncated_title .= '...';
                            }
                            
                            // Format date
                            $publish_date = date('F j, Y', strtotime($post['publish_date']));
                            
                            // Highlight search terms in title and excerpt if searching
                            $highlighted_title = $post['title'];
                            $highlighted_excerpt = $post['excerpt'];
                            
                            if ($is_search && !empty($search_query)) {
                                $highlighted_title = preg_replace("/(" . preg_quote($search_query, '/') . ")/i", "<span class='search-highlight'>$1</span>", $post['title']);
                                $highlighted_excerpt = preg_replace("/(" . preg_quote($search_query, '/') . ")/i", "<span class='search-highlight'>$1</span>", $post['excerpt']);
                            }
                        ?>
                        <div class="col-lg-6 col-md-6 blog-page" data-page="<?php echo $page_number; ?>" style="<?php echo $page_number > 1 ? 'display: none;' : ''; ?>">
                            <article class="blog-card">
                                <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="blog-image" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80';">
                                <div class="blog-content">
                                    <span class="blog-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                    <h3 class="blog-title" title="<?php echo htmlspecialchars($post['title']); ?>">
                                        <?php echo $is_search ? $highlighted_title : htmlspecialchars($truncated_title); ?>
                                    </h3>
                                    <p class="blog-excerpt"><?php echo $is_search ? $highlighted_excerpt : htmlspecialchars($post['excerpt']); ?></p>
                                    <div class="blog-meta">
                                        <span><i class="fas fa-user me-2"></i><?php echo htmlspecialchars($post['author_name']); ?></span>
                                        <span><i class="fas fa-calendar me-2"></i><?php echo $publish_date; ?></span>
                                        <span><i class="fas fa-clock me-2"></i><?php echo htmlspecialchars($post['read_time']); ?></span>
                                    </div>
                                    <a href="blog-details.php?id=<?php echo $post['id']; ?>" class="btn btn-outline-primary">Read More</a>
                                </div>
                            </article>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="no-posts">
                                <i class="fas fa-search"></i>
                                <h4><?php echo $is_search ? 'No results found' : 'No blog posts yet'; ?></h4>
                                <p>
                                    <?php if ($is_search): ?>
                                        Try different keywords or <a href="blog.php">browse all posts</a>
                                    <?php else: ?>
                                        Check back later for new research articles and insights.
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center" id="blog-pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i === 1 ? 'active' : ''; ?>">
                            <a class="page-link" href="#" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Search -->
                <div class="sidebar-card">
                    <h5><i class="fas fa-search me-2"></i>Search Blog</h5>
                    <form method="GET" action="blog.php" class="d-flex mt-3">
                        <input type="search" class="form-control me-2" name="q" placeholder="Search articles..." 
                               value="<?php echo htmlspecialchars($search_query); ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Categories -->
                <div class="sidebar-card">
                    <h5><i class="fas fa-folder me-2"></i>Categories</h5>
                    <?php if (count($categories) > 0): ?>
                    <ul class="list-unstyled mt-3">
                        <?php foreach ($categories as $category): ?>
                        <li>
                            <a href="blog.php?q=<?php echo urlencode($category['name']); ?>" data-count="<?php echo $category['post_count']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                        <p class="text-muted mt-3">No categories yet.</p>
                    <?php endif; ?>
                </div>
                
                <!-- Popular Posts -->
                <div class="sidebar-card">
                    <h5><i class="fas fa-fire me-2"></i>Popular Posts</h5>
                    <?php if (count($popular_posts) > 0): ?>
                        <div class="mt-3">
                            <?php foreach ($popular_posts as $post): 
                                $publish_date = date('M j, Y', strtotime($post['publish_date']));
                            ?>
                            <div class="popular-post">
                                <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=120&q=80';">
                                <div class="popular-post-content">
                                    <h6><?php echo htmlspecialchars(substr($post['title'], 0, 50)); ?><?php echo strlen($post['title']) > 50 ? '...' : ''; ?></h6>
                                    <p><?php echo $publish_date; ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mt-3">No popular posts yet.</p>
                    <?php endif; ?>
                </div>
                
                <!-- Newsletter -->
                <div class="sidebar-card">
                    <h5><i class="fas fa-newspaper me-2"></i>Subscribe to Newsletter</h5>
                    <p class="text-muted mb-3 mt-3">Get the latest research insights delivered to your inbox.</p>
                    <form>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Enter your email">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <!-- Custom JS -->
    <script src="js/navbar.js"></script>
    
    <!-- Blog Pagination Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pagination = document.getElementById('blog-pagination');
            
            if (pagination) {
                const blogCards = document.querySelectorAll('.blog-page');
                
                pagination.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    if (e.target.classList.contains('page-link')) {
                        const targetPage = e.target.getAttribute('data-page');
                        
                        // Update active pagination button
                        document.querySelectorAll('.page-item').forEach(item => {
                            item.classList.remove('active');
                        });
                        e.target.parentElement.classList.add('active');
                        
                        // Show/hide cards based on page
                        blogCards.forEach(card => {
                            if (card.getAttribute('data-page') === targetPage) {
                                card.style.display = 'block';
                            } else {
                                card.style.display = 'none';
                            }
                        });
                    }
                });
            }
        });
    </script>
</body>
</html>