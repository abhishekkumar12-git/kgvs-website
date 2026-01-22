<?php 
include('config/db.php');
include('includes/header.php');

// Get the program slug from URL
$slug = isset($_GET['slug']) ? filter_var($_GET['slug'], FILTER_SANITIZE_STRING) : '';

// Map slugs to program information
$programs = [
    'agriculture-development' => [
        'title' => 'Agriculture Development Program',
        'icon' => 'leaf',
        'description' => 'Promoting sustainable farming practices and modern agricultural techniques across rural Jharkhand.',
        'details' => [
            'Soil testing and crop selection guidance',
            'Organic farming and sustainable agriculture practices',
            'Seed distribution and improved varieties',
            'Irrigation system support and water management',
            'Market linkage and fair pricing support',
            'Regular farmer training and extension services'
        ],
        'targets' => [
            'Small and marginal farmers',
            'Landless laborers interested in agriculture',
            'Village collectives and farming groups'
        ],
        'outcomes' => [
            '30% increase in crop yield',
            'Reduced input costs through organic practices',
            'Better market access and pricing',
            'Sustainable soil health improvement'
        ]
    ],
    'women-shg' => [
        'title' => 'Women Self-Help Groups (SHGs)',
        'icon' => 'women',
        'description' => 'Empowering women through savings groups, skills training, and microenterprise development.',
        'details' => [
            'Formation of savings and credit groups',
            'Microfinance and credit linkage',
            'Income-generating activity training',
            'Business management and accounting skills',
            'Health and nutrition awareness programs',
            'Leadership development and confidence building'
        ],
        'targets' => [
            'Rural women from marginalized communities',
            'Homemakers wanting economic independence',
            'Women entrepreneurs'
        ],
        'outcomes' => [
            'Over 5,000 women trained and organized',
            'Increased household income',
            'Access to credit for business activities',
            'Women leadership in community decisions'
        ]
    ],
    'skill-development' => [
        'title' => 'Youth Skill Development Program',
        'icon' => 'tools',
        'description' => 'Equipping rural youth with job-ready skills for employment and entrepreneurship.',
        'details' => [
            'Vocational training in various trades',
            'Digital literacy and computer skills',
            'Entrepreneurship and business planning',
            'Soft skills and personality development',
            'Job placement support and career guidance',
            'Ongoing mentorship and skill upgradation'
        ],
        'targets' => [
            'Youth aged 18-35 years',
            'School and college dropouts',
            'First-time job seekers'
        ],
        'outcomes' => [
            'Over 2,000 youth trained',
            '75% employment/self-employment rate',
            'Increased income earning capacity',
            'Enhanced employability and confidence'
        ]
    ]
];

// Get program information
$program = isset($programs[$slug]) ? $programs[$slug] : null;

if (!$program) {
    echo '<div class="container mt-5"><div class="alert alert-danger">Program not found</div></div>';
    include('includes/footer.php');
    exit;
}
?>

<!-- Hero Section -->
<section class="hero-section text-center bg-success text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3"><?php echo htmlspecialchars($program['title']); ?></h1>
        <p class="lead"><?php echo htmlspecialchars($program['description']); ?></p>
    </div>
</section>

<!-- Program Details Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Program Overview -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h3 class="card-title fw-bold mb-4">
                            <i class="fas fa-<?php echo htmlspecialchars($program['icon']); ?> text-success me-2"></i>Program Overview
                        </h3>
                        <p class="text-muted mb-4"><?php echo htmlspecialchars($program['description']); ?></p>
                        
                        <h5 class="fw-bold mb-3">Key Components:</h5>
                        <div class="list-group list-group-flush">
                            <?php foreach($program['details'] as $detail): ?>
                            <div class="list-group-item border-0 p-3 bg-light mb-2 rounded">
                                <i class="fas fa-check text-success me-2"></i><?php echo htmlspecialchars($detail); ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Program Outcomes -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title fw-bold mb-4">Expected Outcomes</h4>
                        <div class="row">
                            <?php foreach($program['outcomes'] as $outcome): ?>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-star text-warning me-3 mt-1"></i>
                                    <p class="mb-0 small text-muted"><?php echo htmlspecialchars($outcome); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Target Groups & Info -->
            <div class="col-lg-5">
                <!-- Target Groups -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="card-title fw-bold mb-4">Who Can Participate?</h4>
                        <div class="list-group list-group-flush">
                            <?php foreach($program['targets'] as $target): ?>
                            <div class="list-group-item border-0 p-3 bg-light mb-2 rounded">
                                <i class="fas fa-user text-success me-2"></i><?php echo htmlspecialchars($target); ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3">Quick Facts</h5>
                        <div class="mb-3">
                            <small class="text-muted d-block">Duration</small>
                            <p class="fw-bold mb-0">3-6 months (varies by program)</p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Cost</small>
                            <p class="fw-bold mb-0">Free / Subsidized</p>
                        </div>
                        <div>
                            <small class="text-muted d-block">Certification</small>
                            <p class="fw-bold mb-0">Yes, recognized certificates provided</p>
                        </div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="card border-0 bg-success text-white shadow-sm">
                    <div class="card-body p-4 text-center">
                        <h5 class="card-title fw-bold mb-3">Interested in This Program?</h5>
                        <p class="card-text small mb-4">Connect with our team to learn more and apply today.</p>
                        <a href="contact.php" class="btn btn-light btn-sm w-100 fw-bold">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Similar Programs -->
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="fw-bold mb-5">Explore Other Programs</h3>
        <div class="row g-4">
            <?php 
            $other_programs = [
                ['slug' => 'agriculture-development', 'title' => 'Agriculture Development', 'icon' => 'leaf'],
                ['slug' => 'women-shg', 'title' => 'Women Empowerment', 'icon' => 'women'],
                ['slug' => 'skill-development', 'title' => 'Skill Development', 'icon' => 'tools']
            ];
            
            foreach($other_programs as $prog):
                if ($prog['slug'] !== $slug):
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 program-card">
                    <div class="card-body p-4">
                        <i class="fas fa-<?php echo $prog['icon']; ?> fa-2x text-success mb-3"></i>
                        <h5 class="card-title fw-bold"><?php echo $prog['title']; ?></h5>
                        <a href="program-details.php?slug=<?php echo $prog['slug']; ?>" class="btn btn-outline-success btn-sm mt-3">Learn More →</a>
                    </div>
                </div>
            </div>
            <?php 
                endif;
            endforeach; 
            ?>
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

.program-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.program-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(40, 167, 69, 0.15) !important;
}

.list-group-item {
    border-left: 3px solid #28a745;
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
