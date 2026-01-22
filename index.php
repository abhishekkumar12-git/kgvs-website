<?php include('config/db.php'); ?>
<?php include('includes/header.php'); ?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-3 fw-bold">Empowering Rural <span class="text-warning">Jharkhand</span></h1>
        <p class="lead mb-4">Sustainable Agriculture, Skill Development, and Livelihood Promotion for a better tomorrow.</p>
        <a href="projects.php" class="btn btn-warning btn-lg px-5 py-3 fw-bold">Our Impact</a>
        <a href="contact.php" class="btn btn-outline-light btn-lg px-5 py-3 ms-md-3">Get Involved</a>
    </div>
</section>

<!-- Impact Stats -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <h2 class="fw-bold text-success">50+</h2>
                <p class="text-muted text-uppercase">Villages Covered</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-success">10,000+</h2>
                <p class="text-muted text-uppercase">Farmers Assisted</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-success">25+</h2>
                <p class="text-muted text-uppercase">SHG Groups</p>
            </div>
            <div class="col-md-3">
                <h2 class="fw-bold text-success">15+</h2>
                <p class="text-muted text-uppercase">CSR Partners</p>
            </div>
        </div>
    </div>
</section>

<!-- Focus Areas -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="mb-5 border-bottom d-inline-block pb-2">Our Key Focus Areas</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <i class="fas fa-seedling fa-3x text-success mb-3"></i>
                    <h4>Agriculture</h4>
                    <p class="text-muted">Promotion of organic farming, irrigation support, and modern techniques.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <i class="fas fa-female fa-3x text-danger mb-3"></i>
                    <h4>Women Empowerment</h4>
                    <p class="text-muted">Formation of SHGs and providing micro-finance for rural women.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <i class="fas fa-tools fa-3x text-primary mb-3"></i>
                    <h4>Skill Training</h4>
                    <p class="text-muted">Vocational training for youth to ensure sustainable employment.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-5 text-center border-bottom d-inline-block pb-2" style="width: 100%;">Latest News & Updates</h2>
        <div class="row g-4">
            <?php
            $news_items = $pdo->query("SELECT * FROM news ORDER BY published_date DESC LIMIT 3")->fetchAll();
            if (count($news_items) > 0) {
                foreach($news_items as $news):
            ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <?php if(!empty($news['image'])): ?>
                    <div style="height: 250px; overflow: hidden;">
                        <img src="<?php echo BASE_URL; ?>uploads/news/<?php echo sanitizeOutput($news['image']); ?>" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="<?php echo sanitizeOutput($news['title']); ?>">
                    </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo sanitizeOutput($news['title']); ?></h5>
                        <p class="card-text text-muted small"><?php echo sanitizeOutput(substr($news['content'], 0, 100)); ?>...</p>
                        <small class="text-secondary"><i class="fas fa-calendar me-2"></i><?php echo sanitizeOutput($news['published_date']); ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; } else { echo '<div class="col-12 text-center text-muted py-5"><p>No news available yet.</p></div>'; } ?>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>