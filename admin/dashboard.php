<?php 
include('admin_header.php');

// Fetch all statistics
$count_members = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$count_pending_members = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'pending'")->fetchColumn();
$count_approved_members = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'approved'")->fetchColumn();
$count_projects = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$count_active_projects = $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'ongoing'")->fetchColumn();
$count_messages = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$count_news = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
$count_gallery = $pdo->query("SELECT COUNT(*) FROM galleries")->fetchColumn();
$count_trustees = $pdo->query("SELECT COUNT(*) FROM trustees")->fetchColumn();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-chart-line me-2"></i>Dashboard Overview</h2>
        <span class="text-muted">Welcome back, Admin!</span>
    </div>

    <!-- Statistics Row 1 -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-primary">
                <h6><i class="fas fa-users me-2"></i>Total Members</h6>
                <h3><?php echo $count_members; ?></h3>
                <small class="d-block mt-2">
                    <span class="badge bg-light text-primary me-2">Approved: <?php echo $count_approved_members; ?></span>
                    <span class="badge bg-light text-warning">Pending: <?php echo $count_pending_members; ?></span>
                </small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-success">
                <h6><i class="fas fa-project-diagram me-2"></i>Active Projects</h6>
                <h3><?php echo $count_active_projects; ?> / <?php echo $count_projects; ?></h3>
                <small class="d-block mt-2">Total: <?php echo $count_projects; ?> projects</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-warning">
                <h6><i class="fas fa-envelope me-2"></i>New Messages</h6>
                <h3><?php echo $count_messages; ?></h3>
                <small class="d-block mt-2">Inquiries pending review</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-info">
                <h6><i class="fas fa-newspaper me-2"></i>Content</h6>
                <h3><?php echo $count_news + $count_gallery; ?></h3>
                <small class="d-block mt-2">News: <?php echo $count_news; ?> | Gallery: <?php echo $count_gallery; ?></small>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Recent Members -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-light border-0 p-3">
                    <h5 class="mb-0"><i class="fas fa-user-check me-2"></i>Recent Members</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent_members = $pdo->query("SELECT * FROM members ORDER BY id DESC LIMIT 5")->fetchAll();
                                if (count($recent_members) > 0) {
                                    foreach($recent_members as $m) {
                                        $status_class = ($m['status'] == 'approved') ? 'success' : (($m['status'] == 'pending') ? 'warning' : 'danger');
                                        echo "<tr>
                                            <td><img src='../uploads/members/" . sanitizeOutput($m['photo']) . "' width='35' height='35' class='rounded-circle' style='object-fit:cover;' alt='" . sanitizeOutput($m['full_name']) . "'></td>
                                            <td><strong>" . sanitizeOutput($m['full_name']) . "</strong></td>
                                            <td><span class='badge bg-{$status_class}'>".ucfirst($m['status'])."</span></td>
                                            <td><a href='manage-members.php?id=" . intval($m['id']) . "' class='btn btn-sm btn-outline-primary'><i class='fas fa-edit'></i></a></td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center text-muted p-3'>No members yet</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 p-3">
                    <a href="manage-members.php" class="btn btn-sm btn-primary"><i class="fas fa-arrow-right me-2"></i>View All Members</a>
                </div>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-light border-0 p-3">
                    <h5 class="mb-0"><i class="fas fa-inbox me-2"></i>Latest Inquiries</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>From</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent_msgs = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5")->fetchAll();
                                if (count($recent_msgs) > 0) {
                                    foreach($recent_msgs as $msg) {
                                        echo "<tr>
                                            <td><strong>" . sanitizeOutput($msg['name']) . "</strong></td>
                                            <td>" . sanitizeOutput(substr($msg['subject'], 0, 30)) . "...</td>
                                            <td><small class='text-muted'>" . sanitizeOutput($msg['created_at']) . "</small></td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center text-muted p-3'>No inquiries yet</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 p-3">
                    <a href="messages.php" class="btn btn-sm btn-primary"><i class="fas fa-arrow-right me-2"></i>View All Messages</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Row -->
    <div class="row">
        <!-- Recent Projects -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-light border-0 p-3">
                    <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Recent Projects</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Agency</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent_projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC LIMIT 5")->fetchAll();
                                if (count($recent_projects) > 0) {
                                    foreach($recent_projects as $p) {
                                        $status_badge = ($p['status'] == 'ongoing') ? '<span class="badge bg-success">Ongoing</span>' : '<span class="badge bg-secondary">Completed</span>';
                                        echo "<tr>
                                            <td><strong>" . sanitizeOutput($p['title']) . "</strong></td>
                                            <td>{$status_badge}</td>
                                            <td><small>" . sanitizeOutput($p['funding_agency']) . "</small></td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center text-muted p-3'>No projects yet</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 p-3">
                    <a href="manage-projects.php" class="btn btn-sm btn-primary"><i class="fas fa-arrow-right me-2"></i>Manage Projects</a>
                </div>
            </div>
        </div>

        <!-- News & Gallery -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-light border-0 p-3">
                    <h5 class="mb-0"><i class="fas fa-images me-2"></i>Content Status</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <h4 class="text-primary"><?php echo $count_news; ?></h4>
                            <p class="text-muted small mb-0">News & Updates</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-info"><?php echo $count_gallery; ?></h4>
                            <p class="text-muted small mb-0">Gallery Images</p>
                        </div>
                    </div>
                    <hr>
                    <a href="manage-news.php" class="btn btn-sm btn-outline-primary me-2 w-45"><i class="fas fa-newspaper me-1"></i>Manage News</a>
                    <a href="manage-gallery.php" class="btn btn-sm btn-outline-info w-45"><i class="fas fa-images me-1"></i>Gallery</a>
                </div>
            </div>
        </div>

        <!-- Trustees Card -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header bg-light border-0 p-3">
                    <h5 class="mb-0"><i class="fas fa-handshake text-success me-2"></i>Trustees Management</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12">
                            <h3 class="text-success"><?php echo $count_trustees; ?></h3>
                            <p class="text-muted small mb-3">Trustees Added</p>
                        </div>
                    </div>
                    <hr>
                    <a href="manage-trustees.php" class="btn btn-sm btn-outline-success w-100"><i class="fas fa-users me-1"></i>Manage Trustees</a>
                </div>
            </div>
        </div>

<?php include('admin_footer.php'); ?>
