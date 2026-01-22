<?php include('config/db.php'); ?>
<?php include('includes/header.php'); ?>

<section class="bg-success text-white py-5 text-center">
    <h1>Our Projects & Initiatives</h1>
    <p>Transparency in rural development across Latehar district.</p>
</section>

<div class="container py-5">
    <div class="row g-4">
        <?php
        $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
        while($p = $stmt->fetch()):
        ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="uploads/projects/<?php echo $p['image']; ?>" class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body">
                    <span class="badge bg-<?php echo ($p['status']=='ongoing'?'warning':'success'); ?> mb-2">
                        <?php echo ucfirst($p['status']); ?>
                    </span>
                    <h5 class="card-title"><?php echo $p['title']; ?></h5>
                    <p class="small text-muted mb-1"><i class="fas fa-hand-holding-usd"></i> Supported by: <?php echo $p['funding_agency']; ?></p>
                    <p class="small text-muted"><i class="fas fa-map-marker-alt"></i> <?php echo $p['location']; ?></p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include('includes/footer.php'); ?>