<?php 
include('admin_header.php');

// Delete message
if(isset($_GET['delete'])) {
    $del_id = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    if ($del_id) {
        $pdo->prepare("DELETE FROM contact_messages WHERE id = ?")->execute([$del_id]);
        header("Location: messages.php");
        exit;
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-inbox me-2"></i>Public Inquiries</h2>
        </div>
    </div>

    <?php
    $msgs = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC")->fetchAll();
    $total_msgs = count($msgs);
    ?>

    <div class="row mb-3">
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong><?php echo $total_msgs; ?></strong> inquiry(ies) received
            </div>
        </div>
    </div>

    <?php if ($total_msgs > 0): ?>
        <div class="row">
            <?php foreach($msgs as $msg): ?>
            <div class="col-lg-6 col-md-12 mb-3">
                <div class="card shadow-sm border-start border-success border-4 h-100">
                    <div class="card-header bg-light border-0 p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1 text-success"><i class="fas fa-user-circle me-2"></i><?php echo sanitizeOutput($msg['name']); ?></h6>
                                <small class="text-muted"><?php echo sanitizeOutput($msg['email']); ?></small>
                            </div>
                            <small class="text-muted text-end" title="<?php echo htmlspecialchars($msg['created_at']); ?>">
                                <?php echo sanitizeOutput($msg['created_at']); ?>
                            </small>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-title mb-2">
                            <strong>Subject:</strong> <?php echo sanitizeOutput($msg['subject']); ?>
                        </p>
                        <p class="card-text mb-0">
                            <?php echo nl2br(sanitizeOutput($msg['message'])); ?>
                        </p>
                    </div>
                    <div class="card-footer bg-light border-0 p-3">
                        <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="btn btn-sm btn-primary me-2">
                            <i class="fas fa-reply me-1"></i>Reply
                        </a>
                        <a href="?delete=<?php echo intval($msg['id']); ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Delete this inquiry? This cannot be undone.')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-inbox text-muted" style="font-size: 4rem;"></i>
                        <p class="text-muted mt-3 mb-0">No inquiries yet. When someone submits a contact form, it will appear here.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include('admin_footer.php'); ?>
