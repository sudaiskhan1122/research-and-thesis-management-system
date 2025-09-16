<?php
// blog-details.php - Blog Post Details Page
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Check if blog post ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: blog.php");
    exit();
}

$post_id = intval($_GET['id']);
$blog_post = null;
$related_posts = [];

try {
    // Fetch the specific blog post
    $query = "SELECT bp.*, bc.name as category_name 
              FROM blog_posts bp 
              JOIN blog_categories bc ON bp.category_id = bc.id 
              WHERE bp.id = ? AND bp.is_published = 1";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $blog_post = $result->fetch_assoc();
        
        // Process image path
        if (!empty($blog_post['image_url'])) {
            $filename = basename($blog_post['image_url']);
            $blog_post['image_url'] = 'admin/uploads/blog/' . $filename;
        }
        
        // Fetch related posts (same category)
        $related_query = "SELECT bp.*, bc.name as category_name 
                          FROM blog_posts bp 
                          JOIN blog_categories bc ON bp.category_id = bc.id 
                          WHERE bp.category_id = ? AND bp.id != ? AND bp.is_published = 1 
                          ORDER BY bp.publish_date DESC 
                          LIMIT 3";
        
        $stmt_related = $conn->prepare($related_query);
        $stmt_related->bind_param("ii", $blog_post['category_id'], $post_id);
        $stmt_related->execute();
        $related_result = $stmt_related->get_result();
        
        if ($related_result && $related_result->num_rows > 0) {
            $related_posts = $related_result->fetch_all(MYSQLI_ASSOC);
            
            // Process image paths for related posts
            foreach ($related_posts as &$post) {
                if (!empty($post['image_url'])) {
                    $filename = basename($post['image_url']);
                    $post['image_url'] = 'admin/uploads/blog/' . $filename;
                }
            }
            unset($post);
        }
    } else {
        // Post not found or not published
        header("Location: blog.php");
        exit();
    }
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    header("Location: blog.php");
    exit();
}

// Increment view count (optional - you might want to add a views column to your table)
// $conn->query("UPDATE blog_posts SET views = views + 1 WHERE id = $post_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog_post['title']); ?> - Researches Website</title>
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
        .blog-detail-hero {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        .blog-detail-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            border: none;
        }
        .blog-detail-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        .blog-detail-content {
            padding: 2.5rem;
        }
        .blog-detail-meta {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .blog-detail-meta span {
            display: flex;
            align-items: center;
        }
        .blog-detail-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #2c3e50;
            line-height: 1.3;
        }
        .blog-detail-category {
            background: #e3f2fd;
            color: #1976d2;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        .blog-detail-body {
            color: #333;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        .blog-detail-body p {
            margin-bottom: 1.5rem;
        }
        .blog-detail-body h2, .blog-detail-body h3, .blog-detail-body h4 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #2c3e50;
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
        .related-post {
            display: flex;
            align-items: center;
            margin-bottom: 1.2rem;
            padding-bottom: 1.2rem;
            border-bottom: 1px solid #f1f1f1;
        }
        .related-post:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .related-post img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 1.2rem;
        }
        .related-post-content h6 {
            font-size: 1rem;
            margin-bottom: 0.3rem;
            font-weight: 600;
            color: #2c3e50;
        }
        .related-post-content p {
            font-size: 0.85rem;
            color: #6c757d;
            margin: 0;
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
        .social-share {
            display: flex;
            gap: 10px;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
        }
        .social-share a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f8f9fa;
            color: #6c757d;
            transition: all 0.3s ease;
        }
        .social-share a:hover {
            background: #3498db;
            color: white;
            transform: translateY(-3px);
        }
        .author-bio {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 2rem;
        }
        .author-bio h5 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        .author-bio p {
            color: #6c757d;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="blog-detail-hero">
        <div class="container text-center">
            <h1 class="display-5 mb-3 fw-bold">Research Blog</h1>
            <p class="lead mb-4">Dive deeper into research insights and discoveries</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                    <li class="breadcrumb-item"><a href="blog.php" class="text-white">Blog</a></li>
                    <li class="breadcrumb-item active text-light" aria-current="page"><?php echo htmlspecialchars($blog_post['title']); ?></li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Blog Detail Section -->
    <section class="container my-5">
        <div class="row g-4">
            <!-- Main Blog Content -->
            <div class="col-lg-8">
                <article class="blog-detail-card">
                    <img src="<?php echo htmlspecialchars($blog_post['image_url']); ?>" alt="<?php echo htmlspecialchars($blog_post['title']); ?>" class="blog-detail-image" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80';">
                    
                    <div class="blog-detail-content">
                        <span class="blog-detail-category"><?php echo htmlspecialchars($blog_post['category_name']); ?></span>
                        
                        <h1 class="blog-detail-title"><?php echo htmlspecialchars($blog_post['title']); ?></h1>
                        
                        <div class="blog-detail-meta">
                            <span><i class="fas fa-user me-2"></i><?php echo htmlspecialchars($blog_post['author_name']); ?></span>
                            <span><i class="fas fa-calendar me-2"></i><?php echo date('F j, Y', strtotime($blog_post['publish_date'])); ?></span>
                            <span><i class="fas fa-clock me-2"></i><?php echo htmlspecialchars($blog_post['read_time']); ?> read</span>
                        </div>
                        
                        <div class="blog-detail-body">
                            <?php echo nl2br(htmlspecialchars($blog_post['content'])); ?>
                        </div>
                        
                        <div class="social-share">
                            <span class="me-2">Share:</span>
                            <a href="#" title="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" title="Share on Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" title="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" title="Share via Email"><i class="fas fa-envelope"></i></a>
                        </div>
                        
                        <div class="author-bio">
                            <h5>About the Author</h5>
                            <p><?php echo htmlspecialchars($blog_post['author_name']); ?> is a contributor to our research blog, sharing insights and discoveries in the field of <?php echo htmlspecialchars($blog_post['category_name']); ?>.</p>
                        </div>
                    </div>
                </article>
                
                <!-- Comments Section (Optional - can be implemented later) -->
                <!--
                <div class="blog-detail-card">
                    <div class="blog-detail-content">
                        <h3>Comments (3)</h3>
                        <div class="comment-list">
                            <div class="comment">
                                <div class="comment-author">John Doe</div>
                                <div class="comment-date">October 15, 2023</div>
                                <div class="comment-text">Great article! Very insightful.</div>
                            </div>
                        </div>
                    </div>
                </div>
                -->
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- About the Blog -->
                <div class="sidebar-card">
                    <h5><i class="fas fa-info-circle me-2"></i>About Our Blog</h5>
                    <p class="text-muted mt-3">Our research blog features insights, discoveries, and trends across various academic disciplines. Stay updated with the latest developments in your field.</p>
                    <a href="blog.php" class="btn btn-outline-primary w-100 mt-3">View All Posts</a>
                </div>
                
                <!-- Related Posts -->
                <?php if (count($related_posts) > 0): ?>
                <div class="sidebar-card">
                    <h5><i class="fas fa-bookmark me-2"></i>Related Posts</h5>
                    <div class="mt-3">
                        <?php foreach ($related_posts as $post): 
                            $publish_date = date('M j, Y', strtotime($post['publish_date']));
                        ?>
                        <div class="related-post">
                            <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=120&q=80';">
                            <div class="related-post-content">
                                <h6><?php echo htmlspecialchars(substr($post['title'], 0, 50)); ?><?php echo strlen($post['title']) > 50 ? '...' : ''; ?></h6>
                                <p><?php echo $publish_date; ?></p>
                                <a href="blog-details.php?id=<?php echo $post['id']; ?>" class="stretched-link"></a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Categories -->
                <div class="sidebar-card">
                    <h5><i class="fas fa-folder me-2"></i>Categories</h5>
                    <?php
                    // Fetch categories for sidebar
                    $category_query = "SELECT bc.*, COUNT(bp.id) as post_count 
                                       FROM blog_categories bc 
                                       LEFT JOIN blog_posts bp ON bc.id = bp.category_id 
                                       WHERE bc.is_active = 1 
                                       GROUP BY bc.id 
                                       ORDER BY bc.name";
                    $category_result = $conn->query($category_query);
                    ?>
                    
                    <?php if ($category_result && $category_result->num_rows > 0): ?>
                    <ul class="list-unstyled mt-3">
                        <?php while ($category = $category_result->fetch_assoc()): ?>
                        <li>
                            <a href="blog.php?q=<?php echo urlencode($category['name']); ?>" class="text-decoration-none text-dark d-flex justify-content-between align-items-center py-2">
                                <span><?php echo htmlspecialchars($category['name']); ?></span>
                                <span class="badge bg-primary rounded-pill"><?php echo $category['post_count']; ?></span>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                    <?php else: ?>
                        <p class="text-muted mt-3">No categories yet.</p>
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
</body>
</html>