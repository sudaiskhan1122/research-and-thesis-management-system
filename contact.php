<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Redirect to register if not logged in
if (!isLoggedIn()) {
    $_SESSION['redirect_url'] = 'contact.php';
    header("Location: register.php");
    exit();
}

// Check for success message in session
$success = isset($_SESSION['contact_success']) ? $_SESSION['contact_success'] : '';
unset($_SESSION['contact_success']);

$error = '';
$errors = [];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if form was already submitted to prevent duplicate submissions
    if (isset($_SESSION['form_token']) && isset($_POST['form_token']) && $_SESSION['form_token'] === $_POST['form_token']) {
        $first_name = sanitize($_POST['first_name']);
        $last_name = sanitize($_POST['last_name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $subject = sanitize($_POST['subject']);
        $message = sanitize($_POST['message']);
        
        // Validate inputs
        // First name validation (no special characters)
        if (empty($first_name)) {
            $errors['first_name'] = "First name is required.";
        } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $first_name)) {
            $errors['first_name'] = "First name can only contain letters, spaces, hyphens, and apostrophes.";
        }
        
        // Last name validation (no special characters)
        if (empty($last_name)) {
            $errors['last_name'] = "Last name is required.";
        } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $last_name)) {
            $errors['last_name'] = "Last name can only contain letters, spaces, hyphens, and apostrophes.";
        }
        
        // Email validation
        if (empty($email)) {
            $errors['email'] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Please enter a valid email address.";
        }
        
        // Phone validation (optional)
        if (!empty($phone) && !preg_match("/^[0-9\s\(\)\-\+]+$/", $phone)) {
            $errors['phone'] = "Please enter a valid phone number.";
        }
        
        // Subject validation
        if (empty($subject)) {
            $errors['subject'] = "Please select a subject.";
        }
        
        // Message validation
        if (empty($message)) {
            $errors['message'] = "Message is required.";
        } elseif (strlen($message) < 10) {
            $errors['message'] = "Message should be at least 10 characters long.";
        }
        
        if (empty($errors)) {
            // Insert into database
            $user_id = $_SESSION['user_id'];
            $stmt = $conn->prepare("INSERT INTO contact_submissions (user_id, first_name, last_name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssss", $user_id, $first_name, $last_name, $email, $phone, $subject, $message);
            
            if ($stmt->execute()) {
                // Set success message in session and redirect to prevent form resubmission
                $_SESSION['contact_success'] = "Your message has been sent successfully! We'll get back to you soon.";
                header("Location: contact.php");
                exit();
            } else {
                $error = "Sorry, there was an error sending your message. Please try again later.";
            }
        }
    } else {
        $error = "Form has already been submitted. Please don't refresh the page after submitting.";
    }
}

// Generate a unique token for this form submission
$form_token = bin2hex(random_bytes(32));
$_SESSION['form_token'] = $form_token;

// Get user data if logged in
$user_email = '';
$user_name = '';
if (isLoggedIn()) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        $user_email = $user_data['email'];
        $user_name = $user_data['username'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Researches Website</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
     <link rel="shortcut icon" href="images/contact.jpg" type="image/x-icon">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/index.css">
    <style>
        body { font-family: 'Inter', Arial, sans-serif; }
        .contact-hero {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 4rem 0;
        }
        .contact-card {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            height: 100%;
        }
        .contact-info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .contact-info-item i {
            width: 40px;
            height: 40px;
            background: #007bff;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #e9ecef;
            padding: 0.75rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .btn-submit {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 123, 255, 0.3);
        }
        .alert {
            border-radius: 10px;
            position: relative;
        }
        .alert-dismissible .btn-close {
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            padding: 0.5rem;
        }
        .error {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .is-invalid {
            border-color: #dc3545;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container text-center">
            <h1 class="display-4 mb-3">Contact Us</h1>
            <p class="lead mb-4">Get in touch with our team. We'd love to hear from you!</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="container my-5">
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="contact-card">
                    <h3 class="mb-4">Send us a Message</h3>
                    <form method="POST" action="" id="contactForm">
                        <input type="hidden" name="form_token" value="<?php echo $form_token; ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">First Name *</label>
                                <input type="text" class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>" 
                                       id="firstName" name="first_name" required 
                                       value="<?php echo isset($first_name) ? htmlspecialchars($first_name) : ''; ?>"
                                       pattern="[a-zA-Z\s'-]+" title="Only letters, spaces, hyphens, and apostrophes are allowed">
                                <?php if (isset($errors['first_name'])): ?>
                                    <div class="error"><?php echo $errors['first_name']; ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name *</label>
                                <input type="text" class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>" 
                                       id="lastName" name="last_name" required
                                       value="<?php echo isset($last_name) ? htmlspecialchars($last_name) : ''; ?>"
                                       pattern="[a-zA-Z\s'-]+" title="Only letters, spaces, hyphens, and apostrophes are allowed">
                                <?php if (isset($errors['last_name'])): ?>
                                    <div class="error"><?php echo $errors['last_name']; ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                       id="email" name="email" required
                                       value="<?php echo isset($email) ? htmlspecialchars($email) : htmlspecialchars($user_email); ?>">
                                <?php if (isset($errors['email'])): ?>
                                    <div class="error"><?php echo $errors['email']; ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" 
                                       id="phone" name="phone"
                                       value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"
                                       pattern="[0-9\s\(\)\-\+]+" title="Only numbers, spaces, parentheses, plus and minus signs are allowed">
                                <?php if (isset($errors['phone'])): ?>
                                    <div class="error"><?php echo $errors['phone']; ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label for="subject" class="form-label">Subject *</label>
                                <select class="form-select <?php echo isset($errors['subject']) ? 'is-invalid' : ''; ?>" id="subject" name="subject" required>
                                    <option value="">Choose a subject</option>
                                    <option value="general" <?php echo (isset($subject) && $subject == 'general') ? 'selected' : ''; ?>>General Inquiry</option>
                                    <option value="support" <?php echo (isset($subject) && $subject == 'support') ? 'selected' : ''; ?>>Technical Support</option>
                                    <option value="partnership" <?php echo (isset($subject) && $subject == 'partnership') ? 'selected' : ''; ?>>Partnership</option>
                                    <option value="research" <?php echo (isset($subject) && $subject == 'research') ? 'selected' : ''; ?>>Research Submission</option>
                                    <option value="other" <?php echo (isset($subject) && $subject == 'other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                                <?php if (isset($errors['subject'])): ?>
                                    <div class="error"><?php echo $errors['subject']; ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" 
                                          id="message" name="message" rows="5" placeholder="Tell us how we can help you..." required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="error"><?php echo $errors['message']; ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-submit">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="contact-card">
                    <h3 class="mb-4">Get in Touch</h3>
                    
                    <div class="contact-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h6 class="mb-1">Address</h6>
                            <p class="text-muted mb-0">123 Research Street<br>Academic City, AC 12345</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h6 class="mb-1">Phone</h6>
                            <p class="text-muted mb-0">+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <p class="text-muted mb-0">info@researches.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h6 class="mb-1">Business Hours</h6>
                            <p class="text-muted mb-0">Mon - Fri: 9:00 AM - 6:00 PM<br>Sat: 10:00 AM - 4:00 PM</p>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h6 class="mb-3">Follow Us</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Frequently Asked Questions</h2>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="contact-card">
                        <h5><i class="fas fa-question-circle text-primary me-2"></i>How do I submit my research?</h5>
                        <p class="text-muted">You can submit your research by creating an account and using our submission form. We review all submissions within 48 hours.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-card">
                        <h5><i class="fas fa-question-circle text-primary me-2"></i>Is the platform free to use?</h5>
                        <p class="text-muted">Yes, our platform is completely free for researchers and students. We believe in making knowledge accessible to everyone.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-card">
                        <h5><i class="fas fa-question-circle text-primary me-2"></i>How can I collaborate with other researchers?</h5>
                        <p class="text-muted">You can connect with other researchers through our community features, join research groups, and participate in discussions.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-card">
                        <h5><i class="fas fa-question-circle text-primary me-2"></i>What research categories do you support?</h5>
                        <p class="text-muted">We support research across all academic disciplines including technology, healthcare, science, education, and business.</p>
                    </div>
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
    
    <script>
        // Client-side validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('contactForm');
            
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Validate first name
                const firstName = document.getElementById('firstName');
                const firstNameRegex = /^[a-zA-Z\s'-]+$/;
                if (!firstNameRegex.test(firstName.value)) {
                    showError(firstName, 'First name can only contain letters, spaces, hyphens, and apostrophes.');
                    isValid = false;
                } else {
                    clearError(firstName);
                }
                
                // Validate last name
                const lastName = document.getElementById('lastName');
                const lastNameRegex = /^[a-zA-Z\s'-]+$/;
                if (!lastNameRegex.test(lastName.value)) {
                    showError(lastName, 'Last name can only contain letters, spaces, hyphens, and apostrophes.');
                    isValid = false;
                } else {
                    clearError(lastName);
                }
                
                // Validate phone (if provided)
                const phone = document.getElementById('phone');
                if (phone.value) {
                    const phoneRegex = /^[0-9\s\(\)\-\+]+$/;
                    if (!phoneRegex.test(phone.value)) {
                        showError(phone, 'Please enter a valid phone number.');
                        isValid = false;
                    } else {
                        clearError(phone);
                    }
                }
                
                if (!isValid) {
                    e.preventDefault();
                }
            });
            
            function showError(input, message) {
                input.classList.add('is-invalid');
                
                // Remove existing error if any
                clearError(input);
                
                // Add error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error';
                errorDiv.textContent = message;
                input.parentNode.appendChild(errorDiv);
            }
            
            function clearError(input) {
                input.classList.remove('is-invalid');
                
                // Remove error message
                const errorDiv = input.parentNode.querySelector('.error');
                if (errorDiv) {
                    errorDiv.remove();
                }
            }
        });
    </script>
</body>
</html>