<?php 
require_once('config/db.php');
include('includes/header.php');

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    // Validate inputs
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } else {
        $sql = "INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        if($stmt->execute([$name, $email, $subject, $message])) {
            $success = "✓ Message sent successfully! Our team in Latehar will contact you shortly.";
        } else {
            $error = "Failed to send message. Please try again.";
        }
    }
}
?>

<!-- Hero Section -->
<section class="hero-section text-center bg-success text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Get in Touch</h1>
        <p class="lead">We'd love to hear from you. Contact us for any inquiries about our programs and initiatives.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4 text-success fw-bold">
                            <i class="fas fa-envelope me-2"></i> Send us a Message
                        </h3>
                        
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="name" name="name" required placeholder="Your full name">
                                <small class="text-muted">Please enter your complete name</small>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" required placeholder="your.email@example.com">
                                <small class="text-muted">We'll respond to this email address</small>
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="subject" name="subject" required placeholder="What is your message about?">
                                <small class="text-muted">Brief subject of your inquiry</small>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-lg" id="message" name="message" rows="6" required placeholder="Please describe your inquiry in detail..."></textarea>
                                <small class="text-muted d-block mt-2">Minimum 10 characters</small>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                                <i class="fas fa-paper-plane me-2"></i> Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3 text-success fw-bold">
                            <i class="fas fa-map-marker-alt me-2"></i> Our Address
                        </h4>
                        <p class="text-muted mb-0">
                            Krishi Gram Vikash Samiti (KGVS)<br>
                            Main Road, Latehar<br>
                            Jharkhand, India
                        </p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3 text-success fw-bold">
                            <i class="fas fa-phone me-2"></i> Phone
                        </h4>
                        <p class="text-muted mb-0">
                            <a href="tel:+91-9431XXXXXX" class="text-decoration-none text-muted">
                                <i class="fas fa-phone-alt me-2"></i> +91 9431 XXXX XX
                            </a>
                        </p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3 text-success fw-bold">
                            <i class="fas fa-envelope me-2"></i> Email
                        </h4>
                        <p class="text-muted mb-0">
                            <a href="mailto:info@kgvs.org" class="text-decoration-none text-muted">
                                <i class="fas fa-envelope me-2"></i> info@kgvs.org
                            </a>
                        </p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3 text-success fw-bold">
                            <i class="fas fa-clock me-2"></i> Office Hours
                        </h4>
                        <p class="text-muted mb-2">
                            <strong>Monday - Friday:</strong> 9:00 AM - 5:00 PM<br>
                            <strong>Saturday:</strong> 10:00 AM - 2:00 PM<br>
                            <strong>Sunday:</strong> Closed
                        </p>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="mt-4 text-center">
                    <h5 class="mb-3 fw-bold">Follow Us</h5>
                    <a href="#" class="btn btn-outline-success btn-sm me-2 rounded-circle" style="width: 40px; height: 40px;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-outline-success btn-sm me-2 rounded-circle" style="width: 40px; height: 40px;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-outline-success btn-sm me-2 rounded-circle" style="width: 40px; height: 40px;">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="btn btn-outline-success btn-sm rounded-circle" style="width: 40px; height: 40px;">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5">
    <div class="container">
        <h3 class="text-center mb-4 fw-bold">Find Us on Map</h3>
        <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d58543.83461247076!2d84.474686!3d23.7475141!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39896359556d11f7%3A0xc47b97e2034e3e3b!2sLatehar%2C%20Jharkhand!5e0!3m2!1sen!2sin!4v1700000000000" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="text-center mb-4 fw-bold">Frequently Asked Questions</h3>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <i class="fas fa-question-circle me-2 text-success"></i> What is KGVS?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                KGVS (Krishi Gram Vikash Samiti) is an NGO dedicated to sustainable agriculture, skill development, and livelihood promotion in rural Jharkhand.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="fas fa-question-circle me-2 text-success"></i> How can I become a member?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can apply for membership through our <a href="member/register.php" class="text-success fw-bold">registration page</a>. Fill out the form with your details, and our team will verify and approve your application.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="fas fa-question-circle me-2 text-success"></i> What programs does KGVS offer?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We offer various programs including agriculture development, women empowerment through self-help groups, and skill development training.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <i class="fas fa-question-circle me-2 text-success"></i> How long does it take to process my inquiry?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We typically respond to inquiries within 2-3 business days. For urgent matters, please call us directly during office hours.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    min-height: 250px;
    display: flex;
    align-items: center;
}

.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.15) !important;
}

.form-control:focus,
.form-select:focus,
textarea:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.form-control-lg {
    padding: 0.75rem 1rem;
    font-size: 1rem;
}

.accordion-button:not(.collapsed) {
    background-color: #e8f5e9;
    color: #28a745;
    font-weight: 600;
}

.accordion-button:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
}

.btn-outline-success {
    transition: all 0.3s ease;
}

.btn-outline-success:hover {
    background-color: #28a745;
    border-color: #28a745;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .hero-section {
        min-height: 150px;
    }
    
    .hero-section h1 {
        font-size: 1.75rem;
    }
    
    .form-control-lg {
        font-size: 0.95rem;
    }
}
</style>

<?php include('includes/footer.php'); ?>
