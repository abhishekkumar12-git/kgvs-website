<?php 
include('config/db.php');
include('includes/header.php');
?>

<!-- Hero Section -->
<section class="hero-section text-center bg-success text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Photo Gallery</h1>
        <p class="lead">Visual documentation of our initiatives and community impact across Jharkhand</p>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold mb-3">Our Work in Action</h2>
                <p class="text-muted">Explore our gallery to see the real-world impact of KGVS initiatives across rural communities.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php
            try {
                $galleries = $pdo->query("SELECT * FROM galleries ORDER BY id DESC LIMIT 12")->fetchAll();
                
                if (!empty($galleries)) {
                    foreach($galleries as $item):
                        $image_path = sanitizeOutput($item['image_path']);
                        $caption = sanitizeOutput($item['caption']);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="gallery-item position-relative overflow-hidden rounded shadow-sm" style="cursor: pointer; height: 250px;" data-bs-toggle="modal" data-bs-target="#imageModal<?php echo $item['id']; ?>">
                            <img src="uploads/gallery/<?php echo $image_path; ?>" class="w-100 h-100" style="object-fit: cover;" alt="<?php echo $caption; ?>">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-end p-3 opacity-0 transition-all" style="transition: opacity 0.3s ease;">
                                <div class="text-white w-100">
                                    <p class="mb-0 small"><?php echo $caption; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal for Image -->
                    <div class="modal fade" id="imageModal<?php echo $item['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title"><?php echo $caption; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <img src="uploads/gallery/<?php echo $image_path; ?>" class="w-100" alt="<?php echo $caption; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    endforeach;
                } else {
                    echo '<div class="col-12 text-center py-5"><p class="text-muted">No gallery images available yet.</p></div>';
                }
            } catch (Exception $e) {
                echo '<div class="col-12"><div class="alert alert-info">Gallery loading...</div></div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Gallery Categories</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                        <h5 class="card-title fw-bold">Agriculture</h5>
                        <p class="text-muted small">Sustainable farming techniques and organic practices</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-women fa-3x text-success mb-3"></i>
                        <h5 class="card-title fw-bold">Women Empowerment</h5>
                        <p class="text-muted small">Self-help groups and livelihood programs</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-tools fa-3x text-success mb-3"></i>
                        <h5 class="card-title fw-bold">Skill Development</h5>
                        <p class="text-muted small">Training programs and capacity building</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h5 class="card-title fw-bold">Community</h5>
                        <p class="text-muted small">Village engagement and social initiatives</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.gallery-item {
    background-color: #f0f0f0;
    transition: transform 0.3s ease;
}

.gallery-item:hover {
    transform: scale(1.05);
}

.gallery-item img {
    transition: filter 0.3s ease;
}

.gallery-item:hover img {
    filter: brightness(0.8);
}

.modal-content {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

@media (max-width: 768px) {
    .gallery-item {
        height: 200px !important;
    }
}
</style>

<?php include('includes/footer.php'); ?>
