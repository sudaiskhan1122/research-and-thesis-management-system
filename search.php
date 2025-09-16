<?php
// Start session and include database connection
session_start();
require_once 'includes/db.php';

// Get search query
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

// Initialize results array
$results = [];

// Search if query is not empty
if (!empty($query)) {
    // Search in research_papers table
    $researchSql = "SELECT id, title, author, description, category, 'research' as type 
                    FROM research_papers 
                    WHERE (title LIKE ? OR author LIKE ? OR description LIKE ?) 
                    AND category IS NOT NULL
                    ORDER BY upload_date DESC";
    $researchStmt = $conn->prepare($researchSql);
    $searchTerm = "%$query%";
    $researchStmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $researchStmt->execute();
    $researchResult = $researchStmt->get_result();
    $researchResults = $researchResult->fetch_all(MYSQLI_ASSOC);
    
    // Search in blog_posts table
    $blogSql = "SELECT id, title, author_name as author, excerpt as description, '' as category, 'blog' as type 
                FROM blog_posts 
                WHERE (title LIKE ? OR content LIKE ? OR excerpt LIKE ?) 
                AND is_published = 1
                ORDER BY publish_date DESC";
    $blogStmt = $conn->prepare($blogSql);
    $blogStmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $blogStmt->execute();
    $blogResult = $blogStmt->get_result();
    $blogResults = $blogResult->fetch_all(MYSQLI_ASSOC);
    
    // Combine results
    $results = array_merge($researchResults, $blogResults);
}

// Include navbar
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Researches Website</title>
    <!-- Bootstrap CSS -->
     <link rel="shortcut icon" href="images/search.jpg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .search-hero {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        .result-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }
        .result-card:hover {
            transform: translateY(-5px);
        }
        .badge-research {
            background-color: #3498db;
        }
        .badge-blog {
            background-color: #2ecc71;
        }
        .no-results {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="search-hero">
        <div class="container text-center">
            <h1 class="display-5 mb-3 fw-bold">Search Results</h1>
            <p class="lead mb-4">Showing results for "<?php echo htmlspecialchars($query); ?>"</p>
            
            <!-- Search Form -->
            <form class="row g-3 justify-content-center" action="search.php" method="GET">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" name="q" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search researches and blog posts...">
                        <button class="btn btn-light btn-lg" type="submit">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Results Section -->
    <main class="container my-5">
        <?php if (empty($query)): ?>
            <div class="no-results">
                <i class="fas fa-search fa-3x mb-3"></i>
                <h4>Please enter a search term</h4>
                <p>Use the search box above to find research papers and blog posts.</p>
            </div>
        <?php elseif (empty($results)): ?>
            <div class="no-results">
                <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                <h4>No results found</h4>
                <p>We couldn't find any results for "<?php echo htmlspecialchars($query); ?>". Try different keywords.</p>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-12">
                    <h2 class="mb-4">Found <?php echo count($results); ?> result(s)</h2>
                    
                    <?php foreach ($results as $result): ?>
                        <div class="card result-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title"><?php echo htmlspecialchars($result['title']); ?></h5>
                                    <span class="badge <?php echo $result['type'] == 'research' ? 'badge-research' : 'badge-blog'; ?>">
                                        <?php echo ucfirst($result['type']); ?>
                                        <?php if (!empty($result['category'])): ?>
                                            : <?php echo htmlspecialchars($result['category']); ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <h6 class="card-subtitle mb-2 text-muted">By <?php echo htmlspecialchars($result['author']); ?></h6>
                                <p class="card-text"><?php echo htmlspecialchars(substr($result['description'], 0, 200)); ?><?php echo strlen($result['description']) > 200 ? '...' : ''; ?></p>
                                <a href="<?php echo $result['type'] == 'research' ? 'research-details.php?id=' . $result['id'] : 'blog-post.php?id=' . $result['id']; ?>" class="btn btn-primary">
                                    View <?php echo $result['type'] == 'research' ? 'Research' : 'Post'; ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>