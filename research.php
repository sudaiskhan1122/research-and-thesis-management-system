<?php
// Start session at the very beginning
session_start();

// research.php - Research Papers and Thesis Page
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Set pagination variables
$items_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Fetch research papers and theses from database
$research_items = [];
$total_items = 0;

try {
    // Get total count of research items
    $count_query = "SELECT COUNT(*) as total FROM research_papers";
    $count_result = $conn->query($count_query);
    
    if ($count_result) {
        $total_data = $count_result->fetch_assoc();
        $total_items = $total_data['total'];
    }
    
    // Get research papers and theses for current page
    $query = "SELECT * FROM research_papers ORDER BY upload_date DESC LIMIT $items_per_page OFFSET $offset";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $research_items = $result->fetch_all(MYSQLI_ASSOC);
        
        // Process image and file paths
        foreach ($research_items as &$item) {
            if (!empty($item['image_path'])) {
                // Extract just the filename from the stored path
                $filename = basename($item['image_path']);
                // Create the correct path
                $item['image_path'] = 'admin/uploads/images/' . $filename;
            }
            
            if (!empty($item['file_path'])) {
                // Extract just the filename from the stored path
                $filename = basename($item['file_path']);
                // Create the correct path
                $item['file_path'] = 'admin/uploads/files/' . $filename;
            }
        }
        unset($item); // Break the reference
    }
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
}

// Check if it's an AJAX request for loading more items
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    // Return JSON response for AJAX requests
    header('Content-Type: application/json');
    
    $response = [
        'success' => true,
        'items' => $research_items,
        'has_more' => ($total_items > ($offset + count($research_items)))
    ];
    
    echo json_encode($response);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research Papers & Thesis - Researches Website</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="shortcut icon" href="images/research.jpg" type="image/x-icon">
    <style>
        body { 
            font-family: 'Inter', Arial, sans-serif; 
            background-color: #f8f9fa;
        }
        .research-hero {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 2rem;
        }
        .research-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            border: none;
            margin-bottom: 25px;
            display: flex;
            flex-direction: column;
        }
        .research-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .research-thumb {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .card-body {
            padding: 1.8rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #2c3e50;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 67.2px; /* 2 lines of text */
        }
        .card-text {
            color: #5a6268;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }
        .research-meta {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1.2rem;
            flex-grow: 1;
        }
        .research-meta span {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .badge {
            font-size: 0.8rem;
            padding: 0.5rem 0.8rem;
            border-radius: 20px;
        }
        .card-actions {
            display: flex;
            gap: 10px;
            margin-top: auto; /* Push buttons to bottom */
            flex-wrap: wrap;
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
        .see-more-btn {
            background-color: #3498db;
            border-color: #3498db;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .see-more-btn:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        .no-research {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .no-research i {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            color: #dee2e6;
        }
        .filter-buttons {
            margin-bottom: 2rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            font-weight: 500;
        }
        .filter-btn.active {
            background-color: #3498db;
            border-color: #3498db;
        }
        
        /* Loading spinner */
        .loading-spinner {
            display: none;
            width: 2rem;
            height: 2rem;
            border: 3px solid #f3f3f3;
            border-radius: 50%;
            border-top: 3px solid #3498db;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .research-hero {
                padding: 2.5rem 0;
            }
            .research-hero h1 {
                font-size: 2.2rem;
            }
            .card-title {
                font-size: 1.2rem;
                min-height: 57.6px; /* Adjusted for smaller font */
            }
            .card-body {
                padding: 1.2rem;
            }
            .card-actions {
                flex-direction: column;
            }
            .card-actions .btn {
                width: 100%;
                text-align: center;
            }
        }
        
        @media (max-width: 576px) {
            .research-hero {
                padding: 2rem 0;
            }
            .research-hero h1 {
                font-size: 1.8rem;
            }
            .card-title {
                font-size: 1.1rem;
                min-height: 52.8px; /* Adjusted for smaller font */
            }
            .filter-buttons {
                flex-direction: column;
                align-items: center;
            }
            .filter-btn {
                width: 100%;
                max-width: 250px;
            }
        }
    </style>
</head>
<body>
    <?php 
    // Include navbar
    include 'navbar.php'; 
    ?>
    
    <!-- Hero Section -->
    <section class="research-hero">
        <div class="container text-center">
            <h1 class="display-4 mb-3 fw-bold">Research Papers & Thesis</h1>
            <p class="lead mb-4">Explore our collection of academic research papers and theses</p>
            <a href="#research-section" class="btn btn-light btn-lg">Browse Collection</a>
        </div>
    </section>

    <!-- Research Section -->
    <main class="container my-5" id="research-section">
        <h1 class="mb-4 text-center">All Research Papers & Thesis</h1>
        
        <!-- Filter Buttons -->
        <div class="filter-buttons">
            <button class="btn btn-outline-primary filter-btn active" data-filter="all">All</button>
            <button class="btn btn-outline-primary filter-btn" data-filter="Research Paper">Research Papers</button>
            <button class="btn btn-outline-primary filter-btn" data-filter="Thesis">Thesis</button>
        </div>
        
        <div class="row g-4" id="research-cards">
            <?php if (count($research_items) > 0): ?>
                <?php foreach ($research_items as $research): 
                    // Determine badge color based on category
                    $badge_class = ($research['category'] == 'Thesis') ? 'bg-success' : 'bg-primary';
                    $badge_icon = ($research['category'] == 'Thesis') ? 'fa-book' : 'fa-file-alt';
                    
                    // Format date
                    $upload_date = date('F j, Y', strtotime($research['upload_date']));
                ?>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 research-item" data-category="<?php echo htmlspecialchars($research['category']); ?>">
                    <div class="card research-card">
                        <img src="<?php echo htmlspecialchars($research['image_path']); ?>" class="card-img-top research-thumb" alt="<?php echo htmlspecialchars($research['title']); ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80';">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0"><?php echo htmlspecialchars($research['title']); ?></h5>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <i class="fas <?php echo $badge_icon; ?>"></i> <?php echo htmlspecialchars($research['category']); ?>
                                </span>
                            </div>
                            <p class="card-text">By <?php echo htmlspecialchars($research['author']); ?></p>
                            
                            <div class="research-meta">
                                <?php if (!empty($research['professor'])): ?>
                                <span><i class="fas fa-user-tie me-2"></i> Professor: <?php echo htmlspecialchars($research['professor']); ?></span>
                                <?php endif; ?>
                                
                                <?php if (!empty($research['publication_date'])): ?>
                                <span><i class="fas fa-calendar me-2"></i> Published: <?php echo date('F j, Y', strtotime($research['publication_date'])); ?></span>
                                <?php endif; ?>
                                
                                <?php if (!empty($research['publisher'])): ?>
                                <span><i class="fas fa-building me-2"></i> Publisher: <?php echo htmlspecialchars($research['publisher']); ?></span>
                                <?php endif; ?>
                                
                                <span><i class="fas fa-clock me-2"></i> Uploaded: <?php echo $upload_date; ?></span>
                            </div>
                            
                           
                            
                            <div class="card-actions">
                                <a href="<?php echo htmlspecialchars($research['file_path']); ?>" class="btn btn-primary download-btn" download>
                                    <i class="fas fa-download me-2"></i> Download
                                </a>
                                <button class="btn btn-outline-primary preview-btn" data-bs-toggle="modal" data-bs-target="#previewModal" data-title="<?php echo htmlspecialchars($research['title']); ?>" data-author="<?php echo htmlspecialchars($research['author']); ?>" data-description="<?php echo htmlspecialchars($research['description']); ?>">
                                    <i class="fas fa-eye me-2"></i> Preview
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="no-research">
                        <i class="fas fa-file-alt"></i>
                        <h4>No research papers or theses yet</h4>
                        <p>Check back later for new research content.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Loading spinner -->
        <div class="loading-spinner my-4" id="loading-spinner"></div>
        
        <!-- Load More Button -->
        <div class="text-center mt-5" id="load-more-container">
            <?php if ($total_items > count($research_items)): ?>
                <button class="btn btn-lg btn-primary see-more-btn" id="load-more-btn" data-page="2">Load More Research Papers</button>
            <?php endif; ?>
        </div>
    </main>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Research Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 id="preview-title"></h4>
                    <p class="text-muted" id="preview-author"></p>
                    <div id="preview-description"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Download</button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    
    <!-- Custom JS for animations and functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation for research cards
            const cards = document.querySelectorAll('.research-card');
            if (cards.length > 0 && window.gsap) {
                gsap.from(cards, {
                    opacity: 0,
                    y: 40,
                    duration: 0.7,
                    stagger: 0.12,
                    ease: 'power2.out',
                });
            }
            
            // Filter functionality
            const filterButtons = document.querySelectorAll('.filter-btn');
            const researchItems = document.querySelectorAll('.research-item');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const filter = this.getAttribute('data-filter');
                    
                    // Show/hide items based on filter
                    researchItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
            
            // Preview modal functionality
            const previewModal = document.getElementById('previewModal');
            if (previewModal) {
                previewModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const title = button.getAttribute('data-title');
                    const author = button.getAttribute('data-author');
                    const description = button.getAttribute('data-description');
                    
                    const modalTitle = previewModal.querySelector('.modal-title');
                    const modalAuthor = previewModal.querySelector('#preview-author');
                    const modalDescription = previewModal.querySelector('#preview-description');
                    
                    modalTitle.textContent = title;
                    modalAuthor.textContent = 'By ' + author;
                    modalDescription.textContent = description;
                });
            }
            
            // Load more functionality
            const loadMoreBtn = document.getElementById('load-more-btn');
            const loadingSpinner = document.getElementById('loading-spinner');
            const researchCardsContainer = document.getElementById('research-cards');
            const loadMoreContainer = document.getElementById('load-more-container');
            
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const nextPage = this.getAttribute('data-page');
                    loadingSpinner.style.display = 'block';
                    this.disabled = true;
                    
                    // Make AJAX request to load more items
                    fetch(`research.php?page=${nextPage}&ajax=1`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.items.length > 0) {
                                // Append new items to the container
                                data.items.forEach(item => {
                                    const badgeClass = item.category === 'Thesis' ? 'bg-success' : 'bg-primary';
                                    const badgeIcon = item.category === 'Thesis' ? 'fa-book' : 'fa-file-alt';
                                    const uploadDate = new Date(item.upload_date).toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'long',
                                        day: 'numeric'
                                    });
                                    
                                    const publicationDate = item.publication_date ? 
                                        new Date(item.publication_date).toLocaleDateString('en-US', {
                                            year: 'numeric',
                                            month: 'long',
                                            day: 'numeric'
                                        }) : '';
                                    
                                    const description = item.description ? 
                                        item.description.substring(0, 120) + (item.description.length > 120 ? '...' : '') : '';
                                    
                                    const professorHtml = item.professor ? 
                                        `<span><i class="fas fa-user-tie me-2"></i> Professor: ${item.professor}</span>` : '';
                                    
                                    const publicationHtml = publicationDate ? 
                                        `<span><i class="fas fa-calendar me-2"></i> Published: ${publicationDate}</span>` : '';
                                    
                                    const publisherHtml = item.publisher ? 
                                        `<span><i class="fas fa-building me-2"></i> Publisher: ${item.publisher}</span>` : '';
                                    
                                    const itemHtml = `
                                        <div class="col-12 col-sm-6 col-md-6 col-lg-3 research-item" data-category="${item.category}">
                                            <div class="card research-card">
                                                <img src="${item.image_path}" class="card-img-top research-thumb" alt="${item.title}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80';">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <h5 class="card-title mb-0">${item.title}</h5>
                                                        <span class="badge ${badgeClass}">
                                                            <i class="fas ${badgeIcon}"></i> ${item.category}
                                                        </span>
                                                    </div>
                                                    <p class="card-text">By ${item.author}</p>
                                                    
                                                    <div class="research-meta">
                                                        ${professorHtml}
                                                        ${publicationHtml}
                                                        ${publisherHtml}
                                                        <span><i class="fas fa-clock me-2"></i> Uploaded: ${uploadDate}</span>
                                                    </div>
                                                    
                                                    ${description ? `<p class="card-text">${description}</p>` : ''}
                                                    
                                                    <div class="card-actions">
                                                        <a href="${item.file_path}" class="btn btn-primary download-btn" download>
                                                            <i class="fas fa-download me-2"></i> Download
                                                        </a>
                                                        <button class="btn btn-outline-primary preview-btn" data-bs-toggle="modal" data-bs-target="#previewModal" data-title="${item.title}" data-author="${item.author}" data-description="${item.description}">
                                                            <i class="fas fa-eye me-2"></i> Preview
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                    
                                    researchCardsContainer.insertAdjacentHTML('beforeend', itemHtml);
                                });
                                
                                // Update page number for next load
                                this.setAttribute('data-page', parseInt(nextPage) + 1);
                                
                                // Reinitialize animations for new cards
                                const newCards = researchCardsContainer.querySelectorAll('.research-card:not(.animated)');
                                if (newCards.length > 0 && window.gsap) {
                                    gsap.from(newCards, {
                                        opacity: 0,
                                        y: 40,
                                        duration: 0.7,
                                        stagger: 0.12,
                                        ease: 'power2.out',
                                        onComplete: function() {
                                            newCards.forEach(card => card.classList.add('animated'));
                                        }
                                    });
                                }
                                
                                // Reattach event listeners to new preview buttons
                                document.querySelectorAll('.preview-btn').forEach(btn => {
                                    btn.addEventListener('click', function() {
                                        const title = this.getAttribute('data-title');
                                        const author = this.getAttribute('data-author');
                                        const description = this.getAttribute('data-description');
                                        
                                        document.getElementById('preview-title').textContent = title;
                                        document.getElementById('preview-author').textContent = 'By ' + author;
                                        document.getElementById('preview-description').textContent = description;
                                    });
                                });
                                
                                // Hide load more button if no more items
                                if (!data.has_more) {
                                    loadMoreContainer.style.display = 'none';
                                }
                            } else {
                                // No more items or error
                                loadMoreContainer.style.display = 'none';
                            }
                        })
                        .catch(error => {
                            console.error('Error loading more items:', error);
                            loadMoreContainer.innerHTML = '<p class="text-muted">Error loading more items. Please try again.</p>';
                        })
                        .finally(() => {
                            loadingSpinner.style.display = 'none';
                            this.disabled = false;
                        });
                });
            }
        });
    </script>
</body>
</html>