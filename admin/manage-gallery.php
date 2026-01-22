<?php 
include('admin_header.php'); 

// Delete image
if(isset($_GET['del'])) {
    $del_id = filter_var($_GET['del'], FILTER_VALIDATE_INT);
    if ($del_id) {
        $pdo->prepare("DELETE FROM galleries WHERE id = ?")->execute([$del_id]);
        header("Location: manage-gallery.php");
        exit;
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-images me-2"></i>Gallery Management</h2>
        </div>
    </div>

    <div class="row">
        <!-- Upload Form -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-cloud-upload-alt me-2"></i>Upload Photo</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Image Caption</label>
                            <input type="text" name="caption" class="form-control" placeholder="e.g., Community Event 2024" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Image</label>
                            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif" required>
                            <small class="text-muted">Max 5MB, JPG/PNG/GIF</small>
                        </div>
                        <?php csrfTokenField(); ?>
                        <button type="submit" name="upload_img" class="btn btn-success w-100">
                            <i class="fas fa-plus me-2"></i>Add to Gallery
                        </button>
                    </form>
                    
                    <?php if(isset($_POST['upload_img'])): ?>
                        <?php
                        $success = false;
                        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                            echo "<div class='alert alert-danger mt-3 mb-0 small'><i class='fas fa-exclamation-circle me-2'></i>Security validation failed!</div>";
                        } else {
                            $validation = validateFileUpload($_FILES['image']);
                            
                            if (!$validation['success']) {
                                echo "<div class='alert alert-danger mt-3 mb-0 small'><i class='fas fa-exclamation-circle me-2'></i>" . sanitizeOutput($validation['error']) . "</div>";
                            } else {
                                $caption = filter_var($_POST['caption'], FILTER_SANITIZE_STRING);
                                $img_name = time()."_".bin2hex(random_bytes(8)).".".pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                                $upload_path = "../uploads/gallery/".$img_name;
                                
                                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                                    $pdo->prepare("INSERT INTO galleries (image_path, caption) VALUES (?, ?)")->execute([$img_name, $caption]);
                                    echo "<div class='alert alert-success mt-3 mb-0 small'><i class='fas fa-check-circle me-2'></i>Image uploaded successfully!</div>";
                                    $success = true;
                                } else {
                                    echo "<div class='alert alert-danger mt-3 mb-0 small'><i class='fas fa-exclamation-circle me-2'></i>Failed to upload image!</div>";
                                }
                            }
                        }
                        ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-photo-video me-2"></i>Gallery Images</h5>
                </div>
                <div class="card-body">
                    <?php
                    $list = $pdo->query("SELECT * FROM galleries ORDER BY id DESC")->fetchAll();
                    
                    if (count($list) > 0) {
                        echo "<div class='row g-3'>";
                        foreach($list as $item) {
                            echo "<div class='col-sm-6 col-lg-4'>
                                <div class='card border-0 shadow-sm overflow-hidden'>
                                    <div style='overflow: hidden; height: 200px;'>
                                        <img src='../uploads/gallery/" . sanitizeOutput($item['image_path']) . "' 
                                             class='img-fluid w-100 h-100' style='object-fit: cover;' 
                                             alt='" . sanitizeOutput($item['caption']) . "'>
                                    </div>
                                    <div class='card-body p-2'>
                                        <p class='card-text small mb-2'><strong>" . sanitizeOutput($item['caption']) . "</strong></p>
                                        <a href='?del=" . intval($item['id']) . "' class='btn btn-sm btn-danger w-100' 
                                           onclick='return confirm(\"Delete this image? This cannot be undone.\")'>
                                            <i class='fas fa-trash me-1'></i>Delete
                                        </a>
                                    </div>
                                </div>
                            </div>";
                        }
                        echo "</div>";
                    } else {
                        echo "<div class='text-center p-5'>
                            <i class='fas fa-image text-muted' style='font-size: 3rem;'></i>
                            <p class='text-muted mt-3'>No images in gallery yet. Upload your first image using the form!</p>
                        </div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('admin_footer.php'); ?>
