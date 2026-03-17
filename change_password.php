<?php
require_once 'db.php';
requireLogin();
$page_title = 'Change Password';
$msg = $msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM admins WHERE id=?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if (!password_verify($current, $admin['password'])) {
        $msg = 'Current password is incorrect.'; $msg_type = 'error';
    } elseif (strlen($new) < 6) {
        $msg = 'New password must be at least 6 characters.'; $msg_type = 'error';
    } elseif ($new !== $confirm) {
        $msg = 'New passwords do not match.'; $msg_type = 'error';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $upd = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
        $upd->bind_param("si", $hash, $_SESSION['admin_id']);
        if ($upd->execute()) { $msg = 'Password changed successfully!'; $msg_type = 'success'; }
        else { $msg = 'Error updating password.'; $msg_type = 'error'; }
    }
}

include 'includes/header.php';
?>
<?php if($msg): ?>
<div class="alert alert-<?=$msg_type?>"><i class="fas fa-<?=$msg_type==='success'?'check-circle':'exclamation-circle'?>"></i><?=htmlspecialchars($msg)?></div>
<?php endif; ?>
<div style="max-width:500px;">
<div class="table-card">
  <div class="table-header"><span class="table-title"><i class="fas fa-key" style="color:var(--gold);margin-right:8px"></i>Change Password</span></div>
  <div style="padding:28px;">
    <form method="POST">
      <div class="form-group" style="margin-bottom:20px">
        <label class="form-label">Current Password</label>
        <input type="password" name="current_password" class="form-control" required>
      </div>
      <div class="form-group" style="margin-bottom:20px">
        <label class="form-label">New Password</label>
        <input type="password" name="new_password" class="form-control" required minlength="6">
      </div>
      <div class="form-group" style="margin-bottom:24px">
        <label class="form-label">Confirm New Password</label>
        <input type="password" name="confirm_password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Update Password</button>
    </form>
  </div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
