<?php 
include('admin_header.php'); 
generateCSRFToken();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage NGO Members</h2>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
                $csrf_token = generateCSRFToken();
                while($m = $stmt->fetch()) {
                    $status_class = ($m['status'] == 'approved') ? 'success' : (($m['status'] == 'pending') ? 'warning' : 'danger');
                    echo "<tr>
                        <td><img src='../uploads/members/" . sanitizeOutput($m['photo']) . "' width='40' height='40' class='rounded-circle' style='object-fit:cover;'></td>
                        <td><b>" . sanitizeOutput($m['full_name']) . "</b></td>
                        <td>" . sanitizeOutput($m['mobile']) . "<br><small class='text-muted'>" . sanitizeOutput($m['email']) . "</small></td>
                        <td><span class='badge bg-{$status_class}'>".ucfirst($m['status'])."</span></td>
                        <td>";
                        if($m['status'] == 'pending') {
                            echo "<a href='manage-members.php?approve={$m['id']}&csrf=" . htmlspecialchars($csrf_token) . "' class='btn btn-sm btn-success me-1'>Approve</a>";
                        }
                        echo "<a href='manage-members.php?delete={$m['id']}&csrf=" . htmlspecialchars($csrf_token) . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Delete member?\")'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Handle Approval Logic
if(isset($_GET['approve'])) {
    if (!isset($_GET['csrf']) || !verifyCSRFToken($_GET['csrf'])) {
        die('CSRF token validation failed');
    }
    
    $id = filter_var($_GET['approve'], FILTER_VALIDATE_INT);
    if (!$id) {
        die('Invalid member ID');
    }
    
    $m_id = "KGVS-" . date('Y') . "-" . rand(1000, 9999);
    $pdo->prepare("UPDATE members SET status = 'approved', membership_id = ? WHERE id = ?")->execute([$m_id, $id]);
    echo "<script>window.location='manage-members.php';</script>";
}

// Handle Delete Logic
if(isset($_GET['delete'])) {
    if (!isset($_GET['csrf']) || !verifyCSRFToken($_GET['csrf'])) {
        die('CSRF token validation failed');
    }
    
    $id = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    if (!$id) {
        die('Invalid member ID');
    }
    
    $pdo->prepare("DELETE FROM members WHERE id = ?")->execute([$id]);
    echo "<script>window.location='manage-members.php';</script>";
}
?>

<?php include('admin_footer.php'); ?>