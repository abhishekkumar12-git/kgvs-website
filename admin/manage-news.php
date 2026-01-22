<?php 
include('admin_header.php'); 

// Handle delete
if(isset($_GET['del'])) {
    $del_id = filter_var($_GET['del'], FILTER_VALIDATE_INT);
    if ($del_id) {
        $pdo->prepare("DELETE FROM news WHERE id = ?")->execute([$del_id]);
        header("Location: manage-news.php");
        exit;
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-newspaper me-2"></i>Manage News & Updates</h2>
        </div>
    </div>

    <div class="row">
        <!-- News Form -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Post News/Update</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="News headline" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea name="content" class="form-control" rows="5" placeholder="Write your news content..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Featured Image (Optional)</label>
                            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif">
                            <small class="text-muted">Max 5MB</small>
                        </div>
                        <?php csrfTokenField(); ?>
                        <button type="submit" name="add_news" class="btn btn-success w-100">
                            <i class="fas fa-paper-plane me-2"></i>Publish News
                        </button>
                    </form>
                    
                    <?php if(isset($_POST['add_news'])): ?>
                        <?php
                        $alert_msg = '';
                        $alert_type = 'danger';
                        
                        if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                            $alert_msg = 'Security validation failed!';
                        } else {
                            $title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
                            $content = filter_var($_POST['content'], FILTER_SANITIZE_STRING);
                            $img = '';
                            
                            if (!empty($_FILES['image']['name'])) {
                                $validation = validateFileUpload($_FILES['image']);
                                
                                if (!$validation['success']) {
                                    $alert_msg = $validation['error'];
                                } else {
                                    $img = time()."_".bin2hex(random_bytes(8)).".".pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                                    if (!move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/news/".$img)) {
                                        $alert_msg = 'Failed to upload image!';
                                        $img = '';
                                    }
                                }
                            }
                            
                            if (!empty($title) && empty($alert_msg)) {
                                $pdo->prepare("INSERT INTO news (title, content, published_date, image) VALUES (?, ?, NOW(), ?)")
                                    ->execute([$title, $content, $img]);
                                $alert_msg = 'News published successfully!';
                                $alert_type = 'success';
                            }
                        }
                        
                        if (!empty($alert_msg)) {
                            echo "<div class='alert alert-{$alert_type} mt-3 mb-0 small'>";
                            echo "<i class='fas fa-" . ($alert_type == 'success' ? 'check-circle' : 'exclamation-circle') . " me-2'></i>";
                            echo sanitizeOutput($alert_msg);
                            echo "</div>";
                        }
                        ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- News List -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Published News</h5>
                </div>
                <div class="card-body p-0">
                    <?php
                    $news = $pdo->query("SELECT * FROM news ORDER BY id DESC")->fetchAll();
                    
                    if (count($news) > 0) {
                        echo "<div class='table-responsive'>
                            <table class='table table-hover align-middle mb-0'>
                                <thead class='table-light'>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>";
                        
                        foreach($news as $n) {
                            $image_html = !empty($n['image']) 
                                ? "<img src='../uploads/news/" . sanitizeOutput($n['image']) . "' width='50' height='50' class='rounded' style='object-fit: cover;'>" 
                                : "<div class='bg-light rounded d-flex align-items-center justify-content-center' style='width: 50px; height: 50px;'><i class='fas fa-image text-muted'></i></div>";
                            
                            echo "<tr>
                                <td>{$image_html}</td>
                                <td>
                                    <strong>" . sanitizeOutput($n['title']) . "</strong><br>
                                    <small class='text-muted'>" . sanitizeOutput(substr($n['content'], 0, 50)) . "...</small>
                                </td>
                                <td><small>" . sanitizeOutput($n['published_date']) . "</small></td>
                                <td>
                                    <a href='?del=" . intval($n['id']) . "' class='btn btn-sm btn-danger' 
                                       onclick='return confirm(\"Delete this news? This cannot be undone.\")'>
                                        <i class='fas fa-trash'></i>
                                    </a>
                                </td>
                            </tr>";
                        }
                        echo "</tbody></table></div>";
                    } else {
                        echo "<div class='text-center p-5'>
                            <i class='fas fa-newspaper text-muted' style='font-size: 3rem;'></i>
                            <p class='text-muted mt-3'>No news published yet. Create your first news article using the form!</p>
                        </div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('admin_footer.php'); ?>
