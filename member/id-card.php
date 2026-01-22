<?php
require_once('../config/db.php');
if(!isset($_SESSION['member_id'])) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ? AND status = 'approved'");
$stmt->execute([$_SESSION['member_id']]);
$member = $stmt->fetch();

if(!$member) {
    die("ID Card not generated yet. Please wait for admin approval.");
}
?>
<!-- ID Card Design -->
<div id="printCard" style="width: 350px; border: 2px solid #2d5a27; border-radius: 10px; overflow: hidden; font-family: sans-serif;">
    <div style="background: #2d5a27; color: white; padding: 10px; text-align: center;">
        <h5 style="margin:0;">KGVS LATEHAR</h5>
        <small>Identity Card</small>
    </div>
    <div style="padding: 15px; display: flex;">
        <div style="width: 100px;">
            <img src="../uploads/members/<?php echo $member['photo']; ?>" width="100" style="border-radius: 5px;">
        </div>
        <div style="width: 200px; padding-left: 15px; font-size: 12px;">
            <p><strong>ID:</strong> <?php echo $member['membership_id']; ?></p>
            <p><strong>Name:</strong> <?php echo $member['full_name']; ?></p>
            <p><strong>Mobile:</strong> <?php echo $member['mobile']; ?></p>
            <p><strong>Address:</strong> <?php echo substr($member['address'], 0, 40); ?>...</p>
        </div>
    </div>
    <div style="background: #eee; padding: 5px; text-align: center; font-size: 10px;">
        Valid only for NGO representation.
    </div>
</div>

<style> @media print {
    body * { visibility: hidden; }
    #printCard, #printCard * { visibility: visible; }
    #printCard { position: absolute; left: 0; top: 0; }
}</style>
<button onclick="window.print()">Print ID Card</button>