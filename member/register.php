<?php 
include('../config/db.php');
$msg = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    
    // Handle Photo Upload
    $photo = time() . "_" . $_FILES['photo']['name'];
    $target = "../uploads/members/" . $photo;

    if(move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
        try {
            $sql = "INSERT INTO members (full_name, mobile, email, password, photo, status) VALUES (?, ?, ?, ?, ?, 'pending')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$full_name, $mobile, $email, $password, $photo]);
            $msg = "<div class='alert alert-success'>Registration successful! Wait for Admin approval.</div>";
        } catch(PDOException $e) {
            $msg = "<div class='alert alert-danger'>Error: Mobile or Email already exists.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Member Registration - KGVS</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white"><h4>Join KGVS as a Member</h4></div>
                <div class="card-body p-4">
                    <?php echo $msg; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3"><label>Full Name</label><input type="text" name="full_name" class="form-control" required></div>
                        <div class="mb-3"><label>Mobile No.</label><input type="text" name="mobile" class="form-control" required></div>
                        <div class="mb-3"><label>Email Address</label><input type="email" name="email" class="form-control" required></div>
                        <div class="mb-3"><label>Passport Photo</label><input type="file" name="photo" class="form-control" accept="image/*" required></div>
                        <div class="mb-3"><label>Create Password</label><input type="password" name="password" class="form-control" required></div>
                        <button type="submit" class="btn btn-success w-100">Submit Application</button>
                    </form>
                    <div class="mt-3 text-center"><a href="login.php">Already a member? Login</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>