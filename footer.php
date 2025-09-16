<?php
// Include database connection
require_once 'includes/db.php';

// Fetch active logo from database
$logoQuery = "SELECT logo_path, alt_text FROM site_logo WHERE is_active = 1 ORDER BY uploaded_at DESC LIMIT 1";
$logoResult = $conn->query($logoQuery);
$logo = $logoResult->fetch_assoc();

// Set default logo if none found
$logoPath = $logo ? $logo['logo_path'] : 'images/logo.png';
$logoAlt = $logo ? $logo['alt_text'] : 'Research Website Logo';

// Adjust path if it doesn't include 'admin/' prefix
if (strpos($logoPath, 'admin/') === false && strpos($logoPath, 'uploads/logo/') !== false) {
    $logoPath = 'admin/' . $logoPath;
}

// Fetch footer content from database
$footerSections = [];
$footerQuery = "SELECT section_type, title, content, link_url, display_order 
                FROM footer_content 
                WHERE is_active = 1 
                ORDER BY section_type, display_order";
$footerResult = $conn->query($footerQuery);

// Organize by section type
if ($footerResult->num_rows > 0) {
    while($item = $footerResult->fetch_assoc()) {
        $footerSections[$item['section_type']][] = $item;
    }
}

// Extract contact information
$email = '';
$phone = '';
$address = '';

if (!empty($footerSections['contact_info'])) {
    foreach ($footerSections['contact_info'] as $contact) {
        if (filter_var($contact['content'], FILTER_VALIDATE_EMAIL)) {
            $email = $contact['content'];
        } elseif (preg_match('/[\d\s\-\+\(\)]/', $contact['content']) && strlen($contact['content']) > 5) {
            $phone = $contact['content'];
        } else {
            $address = $contact['content'];
        }
    }
}
?>
<footer class="footer bg-light shadow-sm py-5 mt-5">
  <div class="container">
    <div class="row g-4">
      <!-- Company Info -->
      <div class="col-lg-4 col-md-6">
        <div class="footer-brand mb-3">
          <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="<?php echo htmlspecialchars($logoAlt); ?>" width="40" height="40" class="me-2" onerror="this.onerror=null; this.src='images/logo.png';">
          <span class="fw-bold text-primary">Researches Website</span>
        </div>
        <?php if (!empty($footerSections['company_info'])): ?>
          <p class="text-muted mb-3">
            <?php echo htmlspecialchars($footerSections['company_info'][0]['content']); ?>
          </p>
        <?php else: ?>
          <p class="text-muted mb-3">
            Connect with top researchers and access a vast library of academic resources. 
            Share your knowledge and discover groundbreaking research.
          </p>
        <?php endif; ?>
        <div class="social-links">
          <a href="#" class="text-muted me-3"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-muted me-3"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-muted me-3"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="text-muted"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
      
      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6">
        <h6 class="fw-bold text-dark mb-3">Quick Links</h6>
        <ul class="list-unstyled">
          <?php if (!empty($footerSections['quick_links'])): ?>
            <?php foreach ($footerSections['quick_links'] as $link): ?>
              <li class="mb-2">
                <a href="<?php echo htmlspecialchars($link['link_url']); ?>" class="text-muted text-decoration-none">
                  <?php echo htmlspecialchars($link['content']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="mb-2"><a href="index.php" class="text-muted text-decoration-none">Home</a></li>
            <li class="mb-2"><a href="about.php" class="text-muted text-decoration-none">About Us</a></li>
            <li class="mb-2"><a href="research.php" class="text-muted text-decoration-none">Researches</a></li>
            <li class="mb-2"><a href="blog.php" class="text-muted text-decoration-none">Blog</a></li>
            <li class="mb-2"><a href="contact.php" class="text-muted text-decoration-none">Contact</a></li>
          <?php endif; ?>
        </ul>
      </div>
      
      <!-- Research Categories -->
      <div class="col-lg-2 col-md-6">
        <h6 class="fw-bold text-dark mb-3">Categories</h6>
        <ul class="list-unstyled">
          <?php if (!empty($footerSections['categories'])): ?>
            <?php foreach ($footerSections['categories'] as $category): ?>
              <li class="mb-2">
                <a href="<?php echo htmlspecialchars($category['link_url']); ?>" class="text-muted text-decoration-none">
                  <?php echo htmlspecialchars($category['content']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Technology</a></li>
            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Healthcare</a></li>
            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Science</a></li>
            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Education</a></li>
            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Business</a></li>
          <?php endif; ?>
        </ul>
      </div>
      
      <!-- Contact Info -->
      <div class="col-lg-4 col-md-6">
        <h6 class="fw-bold text-dark mb-3">Contact Us</h6>
        <div class="contact-info">
          <?php if (!empty($email)): ?>
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-envelope text-primary me-2"></i>
              <a href="mailto:<?php echo htmlspecialchars($email); ?>" class="text-muted text-decoration-none">
                <?php echo htmlspecialchars($email); ?>
              </a>
            </div>
          <?php endif; ?>
          
          <?php if (!empty($phone)): ?>
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-phone text-primary me-2"></i>
              <a href="tel:<?php echo htmlspecialchars($phone); ?>" class="text-muted text-decoration-none">
                <?php echo htmlspecialchars($phone); ?>
              </a>
            </div>
          <?php endif; ?>
          
          <?php if (!empty($address)): ?>
            <div class="d-flex align-items-center mb-3">
              <i class="fas fa-map-marker-alt text-primary me-2"></i>
              <span class="text-muted"><?php echo htmlspecialchars($address); ?></span>
            </div>
          <?php endif; ?>
          
          <?php if (empty($email) && empty($phone) && empty($address)): ?>
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-envelope text-primary me-2"></i>
              <span class="text-muted">info@researches.com</span>
            </div>
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-phone text-primary me-2"></i>
              <span class="text-muted">+1 (555) 123-4567</span>
            </div>
            <div class="d-flex align-items-center mb-3">
              <i class="fas fa-map-marker-alt text-primary me-2"></i>
              <span class="text-muted">123 Research Street, Academic City, AC 12345</span>
            </div>
          <?php endif; ?>
        </div>
        <div class="newsletter">
          <h6 class="fw-bold text-dark mb-2">Newsletter</h6>
          <form class="d-flex">
            <input type="email" class="form-control me-2" placeholder="Enter your email">
            <button type="submit" class="btn btn-primary">Subscribe</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</footer>

<style>
.footer {
  background: #f8f9fa !important;
  border-top: 1px solid #e9ecef;
}

.footer-brand {
  display: flex;
  align-items: center;
}

.social-links a {
  display: inline-block;
  width: 35px;
  height: 35px;
  line-height: 35px;
  text-align: center;
  border-radius: 50%;
  background: #fff;
  border: 1px solid #e9ecef;
  transition: all 0.3s ease;
}

.social-links a:hover {
  background: #007bff;
  color: #fff !important;
  border-color: #007bff;
  transform: translateY(-2px);
}

.footer h6 {
  color: #2c3e50;
  font-weight: 600;
}

.footer ul li a {
  transition: color 0.3s ease;
}

.footer ul li a:hover {
  color: #007bff !important;
}

.contact-info i {
  width: 16px;
}

.newsletter .form-control {
  border-radius: 8px;
  border: 1px solid #e9ecef;
}

.newsletter .btn {
  border-radius: 8px;
  padding: 0.5rem 1rem;
}

@media (max-width: 768px) {
  .footer {
    text-align: center;
  }
  
  .social-links {
    justify-content: center;
  }
  
  .contact-info {
    text-align: left;
  }
}
</style>