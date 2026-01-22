<?php
require_once('../includes/functions.php');
require_once('admin_header.php');

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . 'admin/login.php');
    exit;
}

$message = '';
$error = '';

// Handle Add/Edit Trustee
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $trustee_id = $_POST['trustee_id'] ?? null;
        $name = sanitizeInput($_POST['name'] ?? '');
        $designation = sanitizeInput($_POST['designation'] ?? '');
        $order_position = (int)($_POST['order_position'] ?? 0);

        if (!$name || !$designation) {
            $error = 'Name and designation are required.';
        } else {
            // Handle image upload
            $image_name = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_result = validateFileUpload($_FILES['image'], 'trustees');
                if ($upload_result['success']) {
                    $image_name = $upload_result['filename'];
                } else {
                    $error = $upload_result['message'];
                }
            }

            if (!$error) {
                if ($trustee_id) {
                    // Update existing
                    $sql = "UPDATE trustees SET name = :name, designation = :designation, order_position = :position";
                    $params = [':name' => $name, ':designation' => $designation, ':position' => $order_position];
                    
                    if ($image_name) {
                        $sql .= ", image = :image";
                        $params[':image'] = $image_name;
                    }
                    
                    $sql .= " WHERE id = :id";
                    $params[':id'] = $trustee_id;
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $message = 'Trustee updated successfully!';
                } else {
                    // Add new
                    $stmt = $pdo->prepare("INSERT INTO trustees (name, designation, image, order_position) VALUES (:name, :designation, :image, :position)");
                    $stmt->execute([
                        ':name' => $name,
                        ':designation' => $designation,
                        ':image' => $image_name,
                        ':position' => $order_position
                    ]);
                    $message = 'Trustee added successfully!';
                }
            }
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM trustees WHERE id = :id");
    $stmt->execute([':id' => $delete_id]);
    $trustee = $stmt->fetch();
    
    if ($trustee && $trustee['image']) {
        @unlink('../uploads/trustees/' . $trustee['image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM trustees WHERE id = :id");
    $stmt->execute([':id' => $delete_id]);
    $message = 'Trustee deleted successfully!';
}

// Get all trustees
$trustees = $pdo->query("SELECT * FROM trustees ORDER BY order_position ASC")->fetchAll();

// Get edit data if needed
$edit_trustee = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM trustees WHERE id = :id");
    $stmt->execute([':id' => $edit_id]);
    $edit_trustee = $stmt->fetch();
}
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-users text-success"></i> Manage Trustees</h2>

    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo sanitizeOutput($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo sanitizeOutput($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><?php echo $edit_trustee ? 'Edit Trustee' : 'Add New Trustee'; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <?php if ($edit_trustee): ?>
                            <input type="hidden" name="trustee_id" value="<?php echo $edit_trustee['id']; ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" 
                                   value="<?php echo $edit_trustee ? sanitizeOutput($edit_trustee['name']) : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Designation</label>
                            <input type="text" name="designation" class="form-control" placeholder="e.g., Chief Trustee" 
                                   value="<?php echo $edit_trustee ? sanitizeOutput($edit_trustee['designation']) : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Position Order</label>
                            <input type="number" name="order_position" class="form-control" min="1" 
                                   value="<?php echo $edit_trustee ? (int)$edit_trustee['order_position'] : '1'; ?>">
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Photo</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">JPG, PNG (Max 2MB)</small>
                            <?php if ($edit_trustee && $edit_trustee['image']): ?>
                                <div class="mt-2">
                                    <img src="<?php echo BASE_URL; ?>uploads/trustees/<?php echo sanitizeOutput($edit_trustee['image']); ?>" 
                                         alt="Current" class="img-thumbnail" style="max-height: 100px;">
                                </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold">
                            <?php echo $edit_trustee ? '<i class="fas fa-edit me-2"></i>Update' : '<i class="fas fa-plus me-2"></i>Add'; ?> Trustee
                        </button>
                        <?php if ($edit_trustee): ?>
                            <a href="manage-trustees.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Trustees List (<?php echo count($trustees); ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (count($trustees) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Order</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($trustees as $trustee): ?>
                                        <tr>
                                            <td>
                                                <?php if ($trustee['image']): ?>
                                                    <img src="<?php echo BASE_URL; ?>uploads/trustees/<?php echo sanitizeOutput($trustee['image']); ?>" 
                                                         alt="<?php echo sanitizeOutput($trustee['name']); ?>" class="rounded-circle" 
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px; color: white;">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="fw-bold"><?php echo sanitizeOutput($trustee['name']); ?></td>
                                            <td><?php echo sanitizeOutput($trustee['designation']); ?></td>
                                            <td><span class="badge bg-info"><?php echo (int)$trustee['order_position']; ?></span></td>
                                            <td>
                                                <a href="?edit=<?php echo (int)$trustee['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete=<?php echo (int)$trustee['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Delete this trustee?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">No trustees added yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('admin_footer.php'); ?>
