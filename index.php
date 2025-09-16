<?php
// Connect to database for dynamic content
require_once 'includes/db.php';

// Fetch slider items from database
$slider_query = "SELECT * FROM hero_slider WHERE is_active = 1 ORDER BY display_order";
$slider_result = $conn->query($slider_query);
$slider_items = $slider_result->fetch_all(MYSQLI_ASSOC);

// Process image paths for slider
foreach ($slider_items as &$item) {
    if (!empty($item['image_url'])) {
        // Extract just the filename from the stored path
        $filename = basename($item['image_url']);
        // Create the correct path
        $item['image_url'] = 'admin/uploads/hero/' . $filename;
    }
}
unset($item); // Break the reference

// Fetch testimonials from database
$testimonials_query = "SELECT * FROM testimonials WHERE is_active = 1 ORDER BY display_order";
$testimonials_result = $conn->query($testimonials_query);
$testimonials = $testimonials_result->fetch_all(MYSQLI_ASSOC);

// Process image paths for testimonials
foreach ($testimonials as &$t) {
    if (!empty($t['image_url'])) {
        // Extract just the filename from the stored path
        $filename = basename($t['image_url']);
        // Create the correct path
        $t['image_url'] = 'admin/uploads/testimonials/' . $filename;
    }
}
unset($t); // Break the reference

// Don't close the connection yet as testimonials.php will use it
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Researches Website</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="css/navbar.css"/>
  <link rel="stylesheet" href="css/index.css"/>
  <link rel="shortcut icon" href="images/home.jpg" type="image/x-icon">
  <!-- We'll remove the external slider.css and include the styles directly -->

  <style>
    .slider-img-wrapper {
        height: 400px;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .slider-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .testimonials-container {
        overflow-x: auto;
        padding-bottom: 20px;
        scroll-snap-type: x mandatory;
    }
    .testimonial-card {
        min-width: 300px;
        scroll-snap-align: start;
    }
    .carousel-control-prev, .carousel-control-next {
        width: 50px;
        height: 50px;
        background-color: rgba(0,0,0,0.5);
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.7;
        transition: opacity 0.3s;
    }
    .carousel-control-prev:hover, .carousel-control-next:hover {
        opacity: 0.9;
    }
    .carousel-control-prev {
        left: 15px;
    }
    .carousel-control-next {
        right: 15px;
    }
    
    /* Compact Slider Styles - Added directly */
    .compact-slider-container {
        position: relative;
        max-width: 1000px;
        margin: 0 auto 40px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .slider {
        display: flex;
        transition: transform 0.5s ease;
        width: 100%;
    }

    .slide {
        min-width: 100%;
        display: flex;
        padding: 25px;
        box-sizing: border-box;
    }

    .slide-content {
        flex: 1;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .slide-actions {
        margin-top: auto;
        padding-top: 15px;
    }

    .slide-image {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }

    .slide-image img {
        max-width: 100%;
        max-height: 280px;
        border-radius: 10px;
        object-fit: cover;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .slider-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #2c3e50;
    }

    .slider-description {
        font-size: 1.1rem;
        margin-bottom: 20px;
        color: #555;
    }

    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 500;
        color: white;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.2);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        color: white;
    }

    /* Slider Dots - UPDATED */
    .slider-dots {
        display: flex;
        justify-content: center;
        margin-top: 15px;
        padding-bottom: 15px;
        z-index: 10;
        position: relative;
    }

    .dot {
        width: 14px;
        height: 14px;
        background: #ccc;
        border-radius: 50%;
        margin: 0 8px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .dot.active {
        background: #2575fc;
        transform: scale(1.3);
    }

    .dot:hover {
        background: #999;
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .slide {
            flex-direction: column;
            text-align: center;
        }
        
        .slide-image {
            order: -1;
            margin-bottom: 20px;
        }
        
        .slide-image img {
            max-height: 220px;
        }
        
        .slider-title {
            font-size: 1.7rem;
        }
        
        .slide-actions {
            margin-top: 20px;
        }
    }

    @media (max-width: 768px) {
        .slider-title {
            font-size: 1.5rem;
        }
        
        .slider-description {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .compact-slider-container {
            border-radius: 8px;
        }
        
        .slide {
            padding: 15px;
        }
        
        .slider-title {
            font-size: 1.4rem;
        }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <!-- Compact Slider Section -->
<section class="slider-section mt-4">
    <div class="compact-slider-container">
        <div class="slider" id="slider">
            <?php if (!empty($slider_items)): ?>
                <?php foreach ($slider_items as $index => $item): ?>
                    <div class="slide">
                        <div class="slide-content">
                            <h2 class="slider-title"><?php echo htmlspecialchars($item['title']); ?></h2>
                            <p class="slider-description"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="slide-actions">
                                <a href="research.php" class="btn btn-primary">
                                    Get Started
                                </a>
                            </div>
                        </div>
                        <?php if (!empty($item['image_url'])): ?>
                            <div class="slide-image">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['title']); ?>"
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=600&q=80';">
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback static slider -->
                <div class="slide">
                    <div class="slide-content">
                        <h2 class="slider-title">Research Collaboration</h2>
                        <p class="slider-description">Connect with top researchers and access a vast library of academic resources.</p>
                        <div class="slide-actions">
                            <a href="research.php" class="btn btn-primary">Get Started</a>
                        </div>
                    </div>
                    <div class="slide-image">
                        <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=600&q=80" 
                             alt="Research Collaboration">
                    </div>
                </div>
                
                <!-- Additional fallback slide to ensure slider works -->
                <div class="slide">
                    <div class="slide-content">
                        <h2 class="slider-title">Academic Excellence</h2>
                        <p class="slider-description">Discover groundbreaking research from leading institutions worldwide.</p>
                        <div class="slide-actions">
                            <a href="research.php" class="btn btn-primary">Explore Now</a>
                        </div>
                    </div>
                    <div class="slide-image">
                        <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=600&q=80" 
                             alt="Academic Excellence">
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Slider Dots -->
        <div class="slider-dots" id="sliderDots">
            <!-- Dots will be generated by JavaScript -->
        </div>
    </div>
</section>

  <!-- Welcome Section -->
  <section class="welcome-section container my-5">
    <div class="text-center">
      <h1 class="display-4 mb-3">Welcome to the Researches Website</h1>
      <p class="lead">Upload, share, and discover academic researches and books.</p>
      <a href="research.php" class="btn btn-primary btn-lg mt-3">Explore Research</a>
    </div>
  </section>

  <!-- Research Papers Section (Static) -->
    <?php if (!empty($item['file_path'])) {
    // Extract just the filename from the stored path
    $filename = basename($item['file_path']);
    // Create the correct path with admin/ prefix
    $item['file_path'] = 'admin/uploads/files/' . $filename;
} ?>
  <!-- Research Papers Section (Dynamic) -->
<section class="research-section container my-5">
    <h2 class="mb-4 text-center">Featured Research Papers & Thesis</h2>
    <div class="row g-4" id="research-cards">
      <?php
      // Fetch latest research papers and theses from database
      $research_query = "SELECT * FROM research_papers ORDER BY upload_date DESC LIMIT 4";
      $research_result = $conn->query($research_query);
      
      if ($research_result && $research_result->num_rows > 0) {
          $research_items = $research_result->fetch_all(MYSQLI_ASSOC);
          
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
                  // Create the correct path with admin/ prefix
                  $item['file_path'] = 'admin/uploads/files/' . $filename;
              }
          }
          unset($item); // Break the reference
          
          foreach ($research_items as $research) {
              // Determine badge color and icon based on category
              $badge_class = ($research['category'] == 'Thesis') ? 'bg-success' : 'bg-primary';
              $badge_icon = ($research['category'] == 'Thesis') ? 'fa-book' : 'fa-file-alt';
              
              // Set default image if none available
              $research_image = !empty($research['image_path']) ? 
                  $research['image_path'] : 
                  'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80';
      ?>
      <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <div class="card research-card shadow-sm">
          <img src="<?php echo htmlspecialchars($research_image); ?>" class="card-img-top research-thumb" alt="<?php echo htmlspecialchars($research['title']); ?> thumbnail" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80';">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="card-title mb-0"><?php echo htmlspecialchars($research['title']); ?></h5>
              <span class="badge <?php echo $badge_class; ?>">
                <i class="fas <?php echo $badge_icon; ?>"></i> <?php echo htmlspecialchars($research['category']); ?>
              </span>
            </div>
            <p class="card-text">By <?php echo htmlspecialchars($research['author']); ?></p>
            <?php if (!empty($research['professor'])): ?>
              <p class="card-text"><small class="text-muted">Supervisor: <?php echo htmlspecialchars($research['professor']); ?></small></p>
            <?php endif; ?>
            <div class="card-actions mt-2">
              <button class="btn btn-outline-primary preview-btn" data-bs-toggle="modal" data-bs-target="#previewModal" data-title="<?php echo htmlspecialchars($research['title']); ?>" data-description="<?php echo htmlspecialchars($research['description']); ?>">Preview</button>
              <a href="<?php echo htmlspecialchars($research['file_path']); ?>" class="btn btn-primary download-btn" download>Download</a>
            </div>
          </div>
        </div>
      </div>
      <?php 
          }
      } else {

          foreach ($example_papers as $research) {
      ?>
      <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <div class="card research-card shadow-sm">
          <img src="<?php echo $research['img']; ?>" class="card-img-top research-thumb" alt="<?php echo htmlspecialchars($research['title']); ?> thumbnail">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="card-title mb-0"><?php echo htmlspecialchars($research['title']); ?></h5>
              <?php if ($research['type'] == 'thesis'): ?>
                <span class="badge bg-success"><i class="fas fa-book"></i> Thesis</span>
              <?php else: ?>
                <span class="badge bg-primary"><i class="fas fa-file-alt"></i> Paper</span>
              <?php endif; ?>
            </div>
            <p class="card-text">By <?php echo htmlspecialchars($research['tutor']); ?></p>
            <?php if (!empty($research['file_type'])): ?>
              <small class="text-muted">Format: <?php echo strtoupper($research['file_type']); ?></small>
            <?php endif; ?>
            <div class="card-actions mt-2">
              <button class="btn btn-outline-primary preview-btn">Preview</button>
              <a href="#" class="btn btn-primary download-btn" download>Download</a>
            </div>
          </div>
        </div>
      </div>
      <?php 
          }
      }
      ?>
    </div>
    <div class="text-center mt-5">
      <a href="research.php" class="btn btn-lg btn-primary see-more-btn">See More Research Papers</a>
    </div>
</section>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">Research Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 id="preview-title"></h4>
                <p id="preview-description"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


  <!-- Testimonials Section -->
  <?php 
  // Include testimonials.php but pass the testimonials data to it
  // We'll modify testimonials.php to accept this data
  include 'testimonials.php'; 
  ?>

  <?php include 'footer.php'; ?>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="js/navbar.js"></script>
  <script src="js/index.js"></script>
  <!-- We'll remove the external slider.js and include the script directly -->
  <script>
    // Compact Slider Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById('slider');
        const sliderDots = document.getElementById('sliderDots');
        const slides = document.querySelectorAll('.slide');
        
        // Check if elements exist
        if (!slider || !sliderDots || slides.length === 0) {
            console.error('Slider elements not found');
            return;
        }
        
        let currentSlide = 0;
        const slideCount = slides.length;
        let slideInterval;
        
        // Clear existing dots to prevent duplication
        sliderDots.innerHTML = '';
        
        // Create dots for navigation
        for (let i = 0; i < slideCount; i++) {
            const dot = document.createElement('div');
            dot.classList.add('dot');
            if (i === 0) dot.classList.add('active');
            dot.setAttribute('data-index', i);
            dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
            sliderDots.appendChild(dot);
        }
        
        const dots = document.querySelectorAll('.dot');
        
        // Function to update slider position
        function updateSlider() {
            slider.style.transform = `translateX(-${currentSlide * 100}%)`;
            
            // Update active dot
            dots.forEach((dot, index) => {
                if (index === currentSlide) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }
        
        // Next slide function
        function nextSlide() {
            currentSlide = (currentSlide + 1) % slideCount;
            updateSlider();
            resetInterval();
        }
        
        // Previous slide function
        function prevSlide() {
            currentSlide = (currentSlide - 1 + slideCount) % slideCount;
            updateSlider();
            resetInterval();
        }
        
        // Go to specific slide
        function goToSlide(index) {
            if (index >= 0 && index < slideCount) {
                currentSlide = index;
                updateSlider();
                resetInterval();
            }
        }
        
        // Reset the auto-advance interval
        function resetInterval() {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 6000); // 6 seconds
        }
        
        // Event listeners for dots
        dots.forEach(dot => {
            dot.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'));
                goToSlide(index);
            });
        });
        
        // Auto-advance slides every 6 seconds
        resetInterval();
        
        // Pause auto-advancement when hovering over slider
        const sliderContainer = document.querySelector('.compact-slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', () => {
                clearInterval(slideInterval);
            });
            
            sliderContainer.addEventListener('mouseleave', () => {
                resetInterval();
            });
        }
        
        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                prevSlide();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
            }
        });
        
        // Touch swipe support for mobile devices
        if (sliderContainer) {
            let touchStartX = 0;
            let touchEndX = 0;
            
            sliderContainer.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                clearInterval(slideInterval); // Pause auto-slide during interaction
            }, false);
            
            sliderContainer.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
            }, false);
            
            function handleSwipe() {
                const swipeThreshold = 50;
                
                if (touchEndX < touchStartX - swipeThreshold) {
                    nextSlide(); // Swipe left
                }
                
                if (touchEndX > touchStartX + swipeThreshold) {
                    prevSlide(); // Swipe right
                }
                
                // Restart interval after swipe
                resetInterval();
            }
        }
        
        // Initialize slider
        updateSlider();
    });
  </script>
</body>
</html>
<?php
// Close the connection after all database operations are done
$conn->close();
?>