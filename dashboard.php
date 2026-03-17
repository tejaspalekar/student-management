<?php
require_once 'db.php';
requireLogin();
$page_title = 'Dashboard';

// Stats
$total = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$active = $conn->query("SELECT COUNT(*) as c FROM students WHERE status='Active'")->fetch_assoc()['c'];
$graduated = $conn->query("SELECT COUNT(*) as c FROM students WHERE status='Graduated'")->fetch_assoc()['c'];
$suspended = $conn->query("SELECT COUNT(*) as c FROM students WHERE status='Suspended'")->fetch_assoc()['c'];

// Dept distribution
$dept_res = $conn->query("SELECT department, COUNT(*) as cnt FROM students GROUP BY department ORDER BY cnt DESC LIMIT 6");

// Recent students
$recent = $conn->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5");

include 'includes/header.php';
?>

<div class="stat-grid">
  <div class="stat-card gold">
    <div class="stat-icon"><i class="fas fa-users"></i></div>
    <div class="stat-value"><?= $total ?></div>
    <div class="stat-label">Total Students</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon"><i class="fas fa-user-check"></i></div>
    <div class="stat-value"><?= $active ?></div>
    <div class="stat-label">Active Students</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
    <div class="stat-value"><?= $graduated ?></div>
    <div class="stat-label">Graduated</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon"><i class="fas fa-user-times"></i></div>
    <div class="stat-value"><?= $suspended ?></div>
    <div class="stat-label">Suspended</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:28px;">

<!-- Department Summary -->
<div class="table-card">
  <div class="table-header">
    <span class="table-title"><i class="fas fa-building" style="color:var(--gold);margin-right:8px"></i>By Department</span>
  </div>
  <div style="padding:20px;">
    <?php while($d = $dept_res->fetch_assoc()):
      $pct = $total > 0 ? round($d['cnt']/$total*100) : 0;
    ?>
    <div style="margin-bottom:16px;">
      <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
        <span style="font-size:13px;color:var(--ink)"><?= htmlspecialchars($d['department']??'N/A') ?></span>
        <span style="font-size:13px;color:var(--muted)"><?= $d['cnt'] ?> (<?= $pct ?>%)</span>
      </div>
      <div style="height:6px;background:#f0ede4;border-radius:3px;">
        <div style="height:100%;width:<?=$pct?>%;background:var(--gold2);border-radius:3px;transition:width .6s"></div>
      </div>
    </div>
    <?php endwhile; ?>
    <?php if(!$dept_res->num_rows): ?>
    <p style="color:var(--muted);font-size:14px;text-align:center;padding:20px 0">No data yet</p>
    <?php endif; ?>
  </div>
</div>

<!-- Status Breakdown -->
<div class="table-card">
  <div class="table-header">
    <span class="table-title"><i class="fas fa-chart-pie" style="color:var(--gold);margin-right:8px"></i>Status Overview</span>
  </div>
  <div style="padding:24px;">
    <?php
    $statuses = [
      ['Active',   $active,    '#27ae60', 'fa-check-circle'],
      ['Inactive', $conn->query("SELECT COUNT(*) as c FROM students WHERE status='Inactive'")->fetch_assoc()['c'], '#95a5a6', 'fa-minus-circle'],
      ['Graduated',$graduated, '#2980b9',  'fa-graduation-cap'],
      ['Suspended',$suspended, '#e74c3c',  'fa-ban'],
    ];
    foreach($statuses as $s):
      $pct = $total > 0 ? round($s[1]/$total*100) : 0;
    ?>
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;">
      <i class="fas <?=$s[3]?>" style="color:<?=$s[2]?>;width:20px;font-size:16px;"></i>
      <div style="flex:1">
        <div style="display:flex;justify-content:space-between;margin-bottom:5px;">
          <span style="font-size:13px;font-weight:500;color:var(--ink)"><?=$s[0]?></span>
          <span style="font-size:13px;color:var(--muted)"><?=$s[1]?></span>
        </div>
        <div style="height:6px;background:#f0ede4;border-radius:3px;">
          <div style="height:100%;width:<?=$pct?>%;background:<?=$s[2]?>;border-radius:3px;opacity:.75;"></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</div>

<!-- Recent Students -->
<div class="table-card">
  <div class="table-header">
    <span class="table-title"><i class="fas fa-clock" style="color:var(--gold);margin-right:8px"></i>Recently Added</span>
    <div class="table-actions">
      <a href="students.php" class="btn btn-primary btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
    </div>
  </div>
  <?php if($recent->num_rows > 0): ?>
  <table>
    <thead><tr>
      <th>Student ID</th><th>Name</th><th>Department</th><th>Course</th><th>Status</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php while($s = $recent->fetch_assoc()): ?>
    <tr>
      <td><code style="background:#f0ede4;padding:3px 8px;border-radius:6px;font-size:12px"><?=htmlspecialchars($s['student_id'])?></code></td>
      <td><strong><?=htmlspecialchars($s['first_name'].' '.$s['last_name'])?></strong></td>
      <td><?=htmlspecialchars($s['department']??'—')?></td>
      <td><?=htmlspecialchars($s['course']??'—')?></td>
      <td><span class="badge badge-<?=strtolower($s['status'])?>"><?=$s['status']?></span></td>
      <td><a href="students.php?edit=<?=$s['id']?>" class="btn btn-edit btn-sm"><i class="fas fa-edit"></i></a></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <?php else: ?>
  <div class="empty-state"><i class="fas fa-user-graduate"></i><h3>No students yet</h3><p><a href="students.php?action=add">Add your first student</a></p></div>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
