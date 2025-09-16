<?php
// navbar.php - Navigation bar component
// Note: This file should NOT start sessions as it's included after init.php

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

// Get user data if logged in
$user_first_name = '';
$user_email = '';
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        $user_email = $user_data['email'];
        
        // Extract first name from username (assume first word is first name)
        $username_parts = explode(' ', $user_data['username']);
        $user_first_name = $username_parts[0];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Researches Website Navbar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/navbar.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm py-3 fixed-top">
  <div class="container-fluid">
    <!-- Dynamic Logo -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="<?php echo htmlspecialchars($logoAlt); ?>" width="40" height="40" id="logo" onerror="this.onerror=null; this.src='images/logo.png';">
    </a>
    <!-- Hamburger for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- Menu and Search -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0" id="nav-menu">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="research.php">Researches</a></li>
        <li class="nav-item">
          <form class="d-flex ms-3" role="search" action="search.php" method="GET">
            <input class="form-control me-2" type="search" name="q" placeholder="Search researches..." aria-label="Search">
            <button class="btn btn-outline-success" type="submit"><i class="fas fa-search"></i></button>
          </form>
        </li>
      </ul>
    </div>
    <!-- User Icon -->
    <div class="user-dropdown ms-auto position-relative" id="user-dropdown">
      <div class="user-icon" id="userIcon">
        <i class="fas fa-user-circle fa-2x"></i>
        <?php if (!empty($user_first_name)): ?>
          <span class="user-name d-none d-md-inline"><?php echo htmlspecialchars($user_first_name); ?></span>
        <?php endif; ?>
      </div>
      <div class="dropdown-menu dropdown-menu-end p-3" id="userMenu">
        <?php if(isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])): ?>
          <?php if(isset($_SESSION['admin_id'])): ?>
            <div class="dropdown-header">
              <i class="fas fa-user-shield text-warning"></i> Administrator
            </div>
            
            <a class="dropdown-item" href="logout.php">
              <i class="fas fa-sign-out-alt"></i> Logout
            </a>
          <?php elseif(isset($_SESSION['user_id'])): ?>
            <div class="dropdown-header">
              <i class="fas fa-user"></i> <?php echo htmlspecialchars($user_first_name); ?>
            </div>
            
            
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="logout.php">
              <i class="fas fa-sign-out-alt"></i> Logout
            </a>
          <?php endif; ?>
        <?php else: ?>
          <a class="dropdown-item" href="login.php">
            <i class="fas fa-sign-in-alt"></i> Login
          </a>
          <a class="dropdown-item" href="register.php">
            <i class="fas fa-user-plus"></i> Register
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<!-- Custom JS -->
<script>
// GSAP animation for navbar items
window.addEventListener('DOMContentLoaded', () => {
  gsap.from('#logo', {duration: 1, x: -50, opacity: 0, ease: 'power2.out'});
  gsap.from('#nav-menu .nav-item', {duration: 1, y: -30, opacity: 0, stagger: 0.1, delay: 0.3, ease: 'power2.out'});
  gsap.from('#userIcon', {duration: 1, x: 50, opacity: 0, delay: 0.7, ease: 'power2.out'});
});

// User icon dropdown
const userIcon = document.getElementById('userIcon');
const userMenu = document.getElementById('userMenu');
const userDropdown = document.getElementById('user-dropdown');

userIcon.addEventListener('click', (e) => {
  e.stopPropagation();
  userMenu.classList.toggle('show');
});

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
  if (!userDropdown.contains(e.target)) {
    userMenu.classList.remove('show');
  }
});

// Close dropdown when pressing Escape key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    userMenu.classList.remove('show');
  }
});

// Adjust body padding based on navbar height
function adjustBodyPadding() {
  const navbar = document.querySelector('.navbar');
  const navbarHeight = navbar.offsetHeight;
  document.body.style.paddingTop = navbarHeight + 'px';
}

// Adjust padding on load and resize
window.addEventListener('load', adjustBodyPadding);
window.addEventListener('resize', adjustBodyPadding);

// Adjust padding when navbar expands/collapses on mobile
const navbarToggler = document.querySelector('.navbar-toggler');
if (navbarToggler) {
  navbarToggler.addEventListener('click', () => {
    // Use a small timeout to allow the collapse animation to complete
    setTimeout(adjustBodyPadding, 350);
  });
}
</script>
</body>
</html>