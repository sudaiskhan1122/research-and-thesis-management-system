<?php
// about.php - About Us Page with Database Integration
require_once 'includes/db.php';

// Fetch about sections from database
$about_sections = [];
$section_types = ['hero', 'mission', 'stat', 'team'];

foreach ($section_types as $type) {
    $query = "SELECT * FROM about WHERE section_type = '$type' AND is_active = 1 ORDER BY display_order";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $about_sections[$type] = $result->fetch_all(MYSQLI_ASSOC);
        
        // Process image paths for mission and team sections
        if ($type === 'mission' || $type === 'team') {
            foreach ($about_sections[$type] as &$section) {
                if (!empty($section['image_url'])) {
                    // Extract just the filename from the stored path
                    $filename = basename($section['image_url']);
                    // Create the correct path
                    $section['image_url'] = 'admin/uploads/about/' . $filename;
                }
            }
            unset($section); // Break the reference
        }
    }
}

// Don't close the connection here as navbar.php and footer.php need it
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Researches Website</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="shortcut icon" href="images/about.jpg" type="image/x-icon">
    <style>
        body { font-family: 'Inter', Arial, sans-serif; }
        .about-hero {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 4rem 0;
        }
        .team-member {
            text-align: center;
            margin-bottom: 2rem;
        }
        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 4px solid #e9ecef;
        }
        .stats-card {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            margin-bottom: 2rem;
        }
        .stats-number {
            font-size: 3rem;
            font-weight: 700;
            color: #007bff;
            margin-bottom: 0.5rem;
        }
        .fallback-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem auto;
            border: 4px solid #e9ecef;
        }
        .fallback-img i {
            font-size: 3rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container text-center">
            <?php if (!empty($about_sections['hero'])): ?>
                <?php foreach ($about_sections['hero'] as $hero): ?>
                    <h1 class="display-4 mb-3"><?php echo htmlspecialchars($hero['title']); ?></h1>
                    <p class="lead mb-4"><?php echo htmlspecialchars($hero['content']); ?></p>
                <?php endforeach; ?>
            <?php else: ?>
                <h1 class="display-4 mb-3">About Researches Website</h1>
                <p class="lead mb-4">Connecting researchers worldwide and advancing knowledge through collaboration</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="container my-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <?php if (!empty($about_sections['mission'])): ?>
                    <?php foreach ($about_sections['mission'] as $mission): ?>
                        <h2 class="mb-4"><?php echo htmlspecialchars($mission['title']); ?></h2>
                        <p class="lead mb-4"><?php echo htmlspecialchars($mission['content']); ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <h2 class="mb-4">Our Mission</h2>
                    <p class="lead mb-4">We believe that knowledge should be accessible to everyone. Our platform connects researchers, students, and professionals from around the world, fostering collaboration and innovation.</p>
                    <p class="text-muted">Through our comprehensive research database, we provide access to cutting-edge studies, academic papers, and groundbreaking discoveries across all fields of study.</p>
                <?php endif; ?>
            </div>
            <div class="col-lg-6">
                <?php if (!empty($about_sections['mission'][0]['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($about_sections['mission'][0]['image_url']); ?>" alt="Our Mission" class="img-fluid rounded shadow" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=80';">
                <?php else: ?>
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=80" alt="Research Collaboration" class="img-fluid rounded shadow">
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Impact</h2>
            <div class="row">
                <?php if (!empty($about_sections['stat'])): ?>
                    <?php foreach ($about_sections['stat'] as $stat): ?>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo htmlspecialchars($stat['stat_number']); ?></div>
                                <h5><?php echo htmlspecialchars($stat['stat_label']); ?></h5>
                                <p class="text-muted"><?php echo htmlspecialchars($stat['content']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number">10K+</div>
                            <h5>Research Papers</h5>
                            <p class="text-muted">Published and shared</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number">5K+</div>
                            <h5>Researchers</h5>
                            <p class="text-muted">Active contributors</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number">50+</div>
                            <h5>Countries</h5>
                            <p class="text-muted">Global reach</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number">100K+</div>
                            <h5>Downloads</h5>
                            <p class="text-muted">Papers downloaded</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="container my-5">
        <h2 class="text-center mb-5">Our Team</h2>
        <div class="row">
            <?php if (!empty($about_sections['team'])): ?>
                <?php foreach ($about_sections['team'] as $team_member): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-member">
                            <?php if (!empty($team_member['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($team_member['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($team_member['name']); ?>" 
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80';">
                            <?php else: ?>
                                <div class="fallback-img">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                            <h5><?php echo htmlspecialchars($team_member['name']); ?></h5>
                            <p class="text-muted"><?php echo htmlspecialchars($team_member['position']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
           
            <?php endif; ?>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    
    <?php
    // Close the database connection after all content has been rendered
    if (isset($conn)) {
        $conn->close();
    }
    ?>
</body>
</html>