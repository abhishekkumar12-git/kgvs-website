<?php 
include('../config/db.php');
include('../includes/functions.php');
if(!isset($_SESSION['member_id'])) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$_SESSION['member_id']]);
$member = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard - <?php echo sanitizeOutput($member['full_name']); ?></title>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-success shadow">
    <div class="container">
        <a class="navbar-brand" href="#">KGVS Member Portal</a>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <img src="../uploads/members/<?php echo sanitizeOutput($member['photo']); ?>" class="rounded-circle mx-auto mb-3" width="120" height="120" style="object-fit:cover">
                <h4><?php echo sanitizeOutput($member['full_name']); ?></h4>
                <p class="text-muted">Member Since: <?php echo date('M Y', strtotime($member['created_at'])); ?></p>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4">
                <h5>Account Status</h5>
                <hr>
                <?php if($member['status'] == 'approved'): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Your membership is <strong>Approved</strong>.
                    </div>
                    <p><strong>Membership ID:</strong> <?php echo sanitizeOutput($member['membership_id']); ?></p>
                    <a href="id-card.php" class="btn btn-primary" target="_blank">Download ID Card (PDF/Print)</a>
                <?php elseif($member['status'] == 'rejected'): ?>
                    <div class="alert alert-danger">Your application was not approved. Please contact the office.</div>
                <?php else: ?>
                    <div class="alert alert-warning">Your application is <strong>Pending</strong>. ID Card will be available once the KGVS Admin verifies your details.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>