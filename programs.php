<?php 
include('config/db.php');
include('includes/header.php');
?>

<!-- Hero Section -->
<section class="hero-section text-center bg-success text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Our Programs</h1>
        <p class="lead">Comprehensive initiatives transforming rural Jharkhand</p>
    </div>
</section>

<!-- Programs Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 mb-5">
            <!-- Agriculture Development Program -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 program-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-leaf fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Agriculture Development</h4>
                        <p class="text-muted mb-4">Promoting sustainable farming practices and organic agriculture through modern techniques and farmer training programs.</p>
                        <ul class="list-unstyled small text-muted">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Soil testing & crop selection</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Organic farming training</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Seed distribution</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Irrigation support</li>
                            <li><i class="fas fa-check text-success me-2"></i> Market linkage</li>
                        </ul>
                        <a href="#" class="btn btn-success btn-sm mt-3 w-100">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Women Empowerment Program -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 program-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-women fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Women Empowerment</h4>
                        <p class="text-muted mb-4">Strengthening women through self-help groups, financial inclusion, and entrepreneurship development programs.</p>
                        <ul class="list-unstyled small text-muted">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Self-help group formation</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Microfinance access</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Business training</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Skill development</li>
                            <li><i class="fas fa-check text-success me-2"></i> Health awareness</li>
                        </ul>
                        <a href="#" class="btn btn-success btn-sm mt-3 w-100">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Skill Development Program -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 program-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-tools fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Skill Development</h4>
                        <p class="text-muted mb-4">Providing vocational training and skill enhancement for youth employment and entrepreneurship in rural areas.</p>
                        <ul class="list-unstyled small text-muted">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Vocational training</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Youth employment</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Entrepreneurship support</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Digital literacy</li>
                            <li><i class="fas fa-check text-success me-2"></i> Job placement assistance</li>
                        </ul>
                        <a href="#" class="btn btn-success btn-sm mt-3 w-100">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Impact Stats -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Our Impact</h2>
        <div class="row text-center">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="text-success fw-bold mb-2">50+</h3>
                        <p class="text-muted">Villages Covered</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="text-success fw-bold mb-2">10,000+</h3>
                        <p class="text-muted">Families Benefited</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="text-success fw-bold mb-2">5,000+</h3>
                        <p class="text-muted">Women Trained</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="text-success fw-bold mb-2">2,000+</h3>
                        <p class="text-muted">Youth Skilled</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Program FAQs</h2>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="programFaq">
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#prog1">
                                <i class="fas fa-question-circle me-2 text-success"></i> Who can participate in the programs?
                            </button>
                        </h2>
                        <div id="prog1" class="accordion-collapse collapse show" data-bs-parent="#programFaq">
                            <div class="accordion-body">
                                Our programs are designed for marginalized rural communities including small and marginal farmers, landless laborers, and women. Anyone above 18 years can participate in our skill development and entrepreneurship programs.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#prog2">
                                <i class="fas fa-question-circle me-2 text-success"></i> Is there any participation fee?
                            </button>
                        </h2>
                        <div id="prog2" class="accordion-collapse collapse" data-bs-parent="#programFaq">
                            <div class="accordion-body">
                                Most of our programs are free or highly subsidized for the target population. Some programs may have a nominal fee to ensure commitment and sustainability. Please contact us for specific program details.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 mb-3 shadow-sm rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#prog3">
                                <i class="fas fa-question-circle me-2 text-success"></i> What support is provided after training?
                            </button>
                        </h2>
                        <div id="prog3" class="accordion-collapse collapse" data-bs-parent="#programFaq">
                            <div class="accordion-body">
                                We provide post-training support including job placement assistance, market linkage for agricultural products, help with microfinance access, and ongoing mentorship through our network of partner organizations.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm rounded">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#prog4">
                                <i class="fas fa-question-circle me-2 text-success"></i> How can I register for a program?
                            </button>
                        </h2>
                        <div id="prog4" class="accordion-collapse collapse" data-bs-parent="#programFaq">
                            <div class="accordion-body">
                                You can register through our website, visit our office in Latehar, or contact us directly. We also conduct field visits and community meetings where you can learn about and register for programs.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-success text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Ready to Transform Your Life?</h2>
        <p class="lead mb-4">Join thousands of beneficiaries who have already benefited from KGVS programs.</p>
        <a href="contact.php" class="btn btn-light btn-lg fw-bold">Contact Us Today</a>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    min-height: 250px;
    display: flex;
    align-items: center;
}

.program-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.program-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(40, 167, 69, 0.2) !important;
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

@media (max-width: 768px) {
    .hero-section {
        min-height: 150px;
    }
    
    .hero-section h1 {
        font-size: 1.75rem;
    }
}
</style>

<?php include('includes/footer.php'); ?>
