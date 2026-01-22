<?php 
include('admin_header.php');

// Create Project
if(isset($_POST['add_project'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_msg = 'Security validation failed!';
    } else {
        $title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
        $agency = filter_var($_POST['funding_agency'], FILTER_SANITIZE_STRING);
        $location = filter_var($_POST['location'], FILTER_SANITIZE_STRING);
        $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);
        
        if (!empty($_FILES['image']['name'])) {
            $validation = validateFileUpload($_FILES['image']);
            
            if (!$validation['success']) {
                $error_msg = $validation['error'];
            } else {
                $img = time()."_".bin2hex(random_bytes(8)).".".pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/projects/".$img)) {
                    $sql = "INSERT INTO projects (title, funding_agency, location, status, image) VALUES (?, ?, ?, ?, ?)";
                    $pdo->prepare($sql)->execute([$title, $agency, $location, $status, $img]);
                    $success_msg = 'Project added successfully!';
                } else {
                    $error_msg = 'Failed to upload image!';
                }
            }
        } else {
            $error_msg = 'Please select an image!';
        }
    }
}

// Delete Project
if(isset($_GET['delete'])) {
    $id = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    if ($id) {
        $pdo->prepare("DELETE FROM projects WHERE id = ?")->execute([$id]);
        header("Location: manage-projects.php");
        exit;
    }
}

$projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll();
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-project-diagram me-2"></i>Manage Projects</h2>
        </div>
    </div>

    <?php if(isset($success_msg)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success_msg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(isset($error_msg)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error_msg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Add Project Form -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Project</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Project Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter project title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Funding Agency</label>
                            <input type="text" name="funding_agency" class="form-control" placeholder="e.g., NABARD, NRLM">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="Block/Village/District">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Project Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                            <small class="text-muted">Max 5MB, JPG/PNG/GIF</small>
                        </div>
                        <?php csrfTokenField(); ?>
                        <button type="submit" name="add_project" class="btn btn-success w-100">
                            <i class="fas fa-save me-2"></i>Save Project
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Projects List -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Projects (<?php echo count($projects); ?>)</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (count($projects) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Agency</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($projects as $p): ?>
                                    <tr>
                                        <td>
                                            <img src="../uploads/projects/<?php echo sanitizeOutput($p['image']); ?>" 
                                                 width="50" height="50" class="rounded" style="object-fit: cover;" 
                                                 alt="<?php echo sanitizeOutput($p['title']); ?>">
                                        </td>
                                        <td><strong><?php echo sanitizeOutput($p['title']); ?></strong></td>
                                        <td><small><?php echo sanitizeOutput($p['funding_agency']); ?></small></td>
                                        <td><small><?php echo sanitizeOutput($p['location']); ?></small></td>
                                        <td>
                                            <?php 
                                            $badge = ($p['status'] == 'ongoing') ? 'success' : 'secondary';
                                            echo "<span class='badge bg-{$badge}'>".ucfirst($p['status'])."</span>";
                                            ?>
                                        </td>
                                        <td>
                                            <a href="?delete=<?php echo intval($p['id']); ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure? This cannot be undone.')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center p-5">
                            <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">No projects added yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('admin_footer.php'); ?>
