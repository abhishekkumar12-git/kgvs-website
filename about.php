<?php include('config/db.php'); ?>
<?php include('includes/header.php'); ?>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h6 class="text-success fw-bold uppercase">Who We Are</h6>
                <h1 class="display-5 fw-bold mb-4">Krishi Gram Vikash Samiti (KGVS)</h1>
                <p class="text-muted">Founded in Latehar, Jharkhand, KGVS is a non-profit organization dedicated to uplifting the marginalized communities through agriculture-led development and skill-building.</p>
                <div class="row mt-4">
                    <div class="col-6">
                        <h4 class="text-success">Vision</h4>
                        <p class="small">Self-reliant rural communities with zero poverty and sustainable livelihoods.</p>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">Mission</h4>
                        <p class="small">Empowering farmers and women through training, technology, and policy support.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 bg-light border-start border-success border-4 rounded shadow-sm">
                    <h5 class="mb-3">Statutory Details</h5>
                    <table class="table table-sm small">
                        <tr><td>Registration No:</td><td><b>L-XXXX/20XX</b></td></tr>
                        <tr><td>Entity Type:</td><td><b>Society (Reg. Act 21, 1860)</b></td></tr>
                        <tr><td>District:</td><td><b>Latehar, Jharkhand</b></td></tr>
                        <tr><td>PAN:</td><td><b>AAAAKXXXXA</b></td></tr>
                        <tr><td>80G/12A:</td><td><b>Available</b></td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trustees Section with Carousel -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3"><i class="fas fa-handshake text-success me-2"></i>Our Trustees & Leadership</h2>
            <p class="text-muted lead">Guiding KGVS towards a sustainable and empowered rural future</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div id="trusteesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                    <div class="carousel-inner">
                        <?php
                        $trustees = $pdo->query("SELECT * FROM trustees ORDER BY order_position ASC")->fetchAll();
                        $first = true;
                        foreach($trustees as $index => $trustee):
                        ?>
                        <div class="carousel-item <?php echo $first ? 'active' : ''; ?>">
                            <div class="text-center p-5">
                                <div class="mb-4">
                                    <?php if(!empty($trustee['image'])): ?>
                                        <img src="<?php echo BASE_URL; ?>uploads/trustees/<?php echo sanitizeOutput($trustee['image']); ?>" 
                                             alt="<?php echo sanitizeOutput($trustee['name']); ?>" 
                                             class="rounded-circle shadow" 
                                             style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #2d5a27;">
                                    <?php else: ?>
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center shadow" 
                                             style="width: 200px; height: 200px; background: #e9ecef; border: 5px solid #2d5a27;">
                                            <i class="fas fa-user" style="font-size: 80px; color: #2d5a27;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <h3 class="fw-bold text-success mb-2"><?php echo sanitizeOutput($trustee['name']); ?></h3>
                                <p class="text-muted lead mb-0"><?php echo sanitizeOutput($trustee['designation']); ?></p>
                            </div>
                        </div>
                        <?php 
                        $first = false;
                        endforeach; 
                        ?>
                    </div>

                    <?php if(count($trustees) > 1): ?>
                    <!-- Carousel Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#trusteesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-success rounded-pill p-3"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#trusteesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-success rounded-pill p-3"></span>
                    </button>

                    <!-- Carousel Indicators -->
                    <div class="carousel-indicators mt-4">
                        <?php foreach($trustees as $index => $trustee): ?>
                            <button type="button" data-bs-target="#trusteesCarousel" data-bs-slide-to="<?php echo $index; ?>" 
                                    class="<?php echo $index === 0 ? 'active' : ''; ?>" style="background-color: #2d5a27;"></button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>