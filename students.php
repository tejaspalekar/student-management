<?php
require_once 'db.php';
requireLogin();
$page_title = 'Student Management';

$msg = $msg_type = '';

// ── DELETE ──────────────────────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) { $msg = 'Student deleted successfully.'; $msg_type = 'success'; }
    else { $msg = 'Error deleting student.'; $msg_type = 'error'; }
}

// ── ADD / UPDATE ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['student_id','first_name','last_name','email','phone','date_of_birth',
               'gender','address','department','course','year_of_study','enrollment_date','status'];
    $data = [];
    foreach($fields as $f) $data[$f] = trim($_POST[$f] ?? '');

    // Validation
    $errors = [];
    if (!$data['student_id'])  $errors[] = 'Student ID is required.';
    if (!$data['first_name'])  $errors[] = 'First name is required.';
    if (!$data['last_name'])   $errors[] = 'Last name is required.';
    if (!$data['email'] || !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
                               $errors[] = 'Valid email is required.';

    if (!$errors) {
        $edit_id = (int)($_POST['edit_id'] ?? 0);
        if ($edit_id) {
            // UPDATE
            $sql = "UPDATE students SET student_id=?,first_name=?,last_name=?,email=?,phone=?,
                    date_of_birth=?,gender=?,address=?,department=?,course=?,
                    year_of_study=?,enrollment_date=?,status=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssssiisi",
                $data['student_id'],$data['first_name'],$data['last_name'],$data['email'],
                $data['phone'],$data['date_of_birth'],$data['gender'],$data['address'],
                $data['department'],$data['course'],$data['year_of_study'],
                $data['enrollment_date'],$data['status'],$edit_id);
            if ($stmt->execute()) { $msg='Student updated successfully.'; $msg_type='success'; }
            else { $msg='Error: '.$conn->error; $msg_type='error'; }
        } else {
            // INSERT
            $sql = "INSERT INTO students (student_id,first_name,last_name,email,phone,
                    date_of_birth,gender,address,department,course,year_of_study,enrollment_date,status)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssssiis",
                $data['student_id'],$data['first_name'],$data['last_name'],$data['email'],
                $data['phone'],$data['date_of_birth'],$data['gender'],$data['address'],
                $data['department'],$data['course'],$data['year_of_study'],
                $data['enrollment_date'],$data['status']);
            if ($stmt->execute()) { $msg='Student added successfully.'; $msg_type='success'; }
            else { $msg='Error: '.$conn->error; $msg_type='error'; }
        }
    } else { $msg = implode(' ', $errors); $msg_type = 'error'; }
}

// ── LOAD FOR EDIT ─────────────────────────────────────────────────────────────
$edit_student = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $r = $conn->prepare("SELECT * FROM students WHERE id=?");
    $r->bind_param("i", $eid);
    $r->execute();
    $edit_student = $r->get_result()->fetch_assoc();
}

// ── SEARCH / FILTER ───────────────────────────────────────────────────────────
$search = trim($_GET['search'] ?? '');
$filter_status = $_GET['filter_status'] ?? '';
$filter_dept   = $_GET['filter_dept'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$where = ['1=1'];
$params = []; $types = '';
if ($search) {
    $like = "%$search%";
    $where[] = "(first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR student_id LIKE ? OR department LIKE ? OR course LIKE ?)";
    $params = array_merge($params, [$like,$like,$like,$like,$like,$like]);
    $types .= 'ssssss';
}
if ($filter_status) { $where[] = "status=?"; $params[] = $filter_status; $types .= 's'; }
if ($filter_dept)   { $where[] = "department=?"; $params[] = $filter_dept;   $types .= 's'; }

$where_sql = implode(' AND ', $where);

// Count
$count_sql = "SELECT COUNT(*) as c FROM students WHERE $where_sql";
$count_stmt = $conn->prepare($count_sql);
if ($types) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total_rows = $count_stmt->get_result()->fetch_assoc()['c'];
$total_pages = ceil($total_rows / $per_page);

// Fetch
$list_sql = "SELECT * FROM students WHERE $where_sql ORDER BY created_at DESC LIMIT ? OFFSET ?";
$list_stmt = $conn->prepare($list_sql);
$list_params = array_merge($params, [$per_page, $offset]);
$list_types  = $types . 'ii';
$list_stmt->bind_param($list_types, ...$list_params);
$list_stmt->execute();
$students = $list_stmt->get_result();

// Departments for filter dropdown
$depts = $conn->query("SELECT DISTINCT department FROM students WHERE department IS NOT NULL AND department!='' ORDER BY department");

include 'includes/header.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msg_type ?>">
  <i class="fas fa-<?= $msg_type==='success'?'check-circle':'exclamation-circle' ?>"></i>
  <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<!-- TOOLBAR -->
<div class="table-card" style="margin-bottom:24px;">
  <div class="table-header">
    <span class="table-title">
      <i class="fas fa-users" style="color:var(--gold);margin-right:8px"></i>
      All Students
      <span style="font-size:13px;color:var(--muted);font-weight:400;margin-left:8px">(<?= $total_rows ?>)</span>
    </span>
    <div class="table-actions">
      <form method="GET" action="students.php" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
        <div class="search-box">
          <i class="fas fa-search"></i>
          <input type="text" name="search" placeholder="Search students..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <select name="filter_status" class="form-control" style="width:130px;padding:9px 12px;">
          <option value="">All Status</option>
          <?php foreach(['Active','Inactive','Graduated','Suspended'] as $st): ?>
          <option value="<?=$st?>" <?= $filter_status===$st?'selected':'' ?>><?=$st?></option>
          <?php endforeach; ?>
        </select>
        <select name="filter_dept" class="form-control" style="width:150px;padding:9px 12px;">
          <option value="">All Depts</option>
          <?php while($d=$depts->fetch_assoc()): ?>
          <option value="<?=htmlspecialchars($d['department'])?>" <?= $filter_dept===$d['department']?'selected':'' ?>><?=htmlspecialchars($d['department'])?></option>
          <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-outline"><i class="fas fa-filter"></i></button>
        <?php if($search||$filter_status||$filter_dept): ?>
        <a href="students.php" class="btn btn-outline"><i class="fas fa-times"></i></a>
        <?php endif; ?>
      </form>
      <button class="btn btn-gold" onclick="openModal('add')"><i class="fas fa-plus"></i> Add Student</button>
    </div>
  </div>

  <?php if ($students->num_rows > 0): ?>
  <div style="overflow-x:auto;">
  <table>
    <thead><tr>
      <th>#</th><th>Student ID</th><th>Name</th><th>Email</th><th>Department</th><th>Course</th><th>Year</th><th>Status</th><th style="text-align:center">Actions</th>
    </tr></thead>
    <tbody>
    <?php $sno = $offset+1; while($s = $students->fetch_assoc()): ?>
    <tr>
      <td style="color:var(--muted)"><?= $sno++ ?></td>
      <td><code style="background:#f0ede4;padding:3px 8px;border-radius:6px;font-size:12px"><?=htmlspecialchars($s['student_id'])?></code></td>
      <td>
        <div style="font-weight:500"><?=htmlspecialchars($s['first_name'].' '.$s['last_name'])?></div>
        <div style="font-size:12px;color:var(--muted)"><?=htmlspecialchars($s['phone']??'')?></div>
      </td>
      <td style="font-size:13px"><?=htmlspecialchars($s['email'])?></td>
      <td><?=htmlspecialchars($s['department']??'—')?></td>
      <td style="font-size:13px"><?=htmlspecialchars($s['course']??'—')?></td>
      <td style="text-align:center"><?=$s['year_of_study']??'—'?></td>
      <td><span class="badge badge-<?=strtolower($s['status']??'inactive')?>"><?=$s['status']?></span></td>
      <td>
        <div style="display:flex;gap:6px;justify-content:center;">
          <button class="btn btn-edit btn-sm" onclick="editStudent(<?=htmlspecialchars(json_encode($s))?>)" title="Edit"><i class="fas fa-edit"></i></button>
          <button class="btn btn-outline btn-sm" onclick="viewStudent(<?=htmlspecialchars(json_encode($s))?>)" title="View"><i class="fas fa-eye"></i></button>
          <a href="students.php?delete=<?=$s['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this student? This cannot be undone.')" title="Delete"><i class="fas fa-trash"></i></a>
        </div>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  </div>

  <!-- PAGINATION -->
  <?php if ($total_pages > 1): ?>
  <div style="padding:16px 20px;border-top:1px solid var(--border);">
  <div class="pagination">
    <?php if($page>1): ?><a href="?page=<?=$page-1?>&search=<?=urlencode($search)?>&filter_status=<?=urlencode($filter_status)?>&filter_dept=<?=urlencode($filter_dept)?>" class="page-btn"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
    <?php for($i=1;$i<=$total_pages;$i++): ?>
    <a href="?page=<?=$i?>&search=<?=urlencode($search)?>&filter_status=<?=urlencode($filter_status)?>&filter_dept=<?=urlencode($filter_dept)?>" class="page-btn <?=$i===$page?'active':''?>"><?=$i?></a>
    <?php endfor; ?>
    <?php if($page<$total_pages): ?><a href="?page=<?=$page+1?>&search=<?=urlencode($search)?>&filter_status=<?=urlencode($filter_status)?>&filter_dept=<?=urlencode($filter_dept)?>" class="page-btn"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
  </div>
  </div>
  <?php endif; ?>

  <?php else: ?>
  <div class="empty-state">
    <i class="fas fa-search"></i>
    <h3><?= $search ? 'No results found' : 'No students yet' ?></h3>
    <p><?= $search ? 'Try different search terms.' : 'Click "Add Student" to get started.' ?></p>
  </div>
  <?php endif; ?>
</div>

<!-- ADD/EDIT MODAL -->
<div class="modal-overlay" id="student-modal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title" id="modal-title">Add New Student</span>
      <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="students.php">
      <input type="hidden" name="edit_id" id="edit_id" value="">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Student ID *</label>
            <input type="text" name="student_id" id="f_student_id" class="form-control" placeholder="e.g. STU001" required>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" id="f_status" class="form-control">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
              <option value="Graduated">Graduated</option>
              <option value="Suspended">Suspended</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">First Name *</label>
            <input type="text" name="first_name" id="f_first_name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Last Name *</label>
            <input type="text" name="last_name" id="f_last_name" class="form-control" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Email *</label>
            <input type="email" name="email" id="f_email" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" id="f_phone" class="form-control">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="date_of_birth" id="f_date_of_birth" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Gender</label>
            <select name="gender" id="f_gender" class="form-control">
              <option value="">Select</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Department</label>
            <input type="text" name="department" id="f_department" class="form-control" placeholder="e.g. Computer Science">
          </div>
          <div class="form-group">
            <label class="form-label">Course</label>
            <input type="text" name="course" id="f_course" class="form-control" placeholder="e.g. B.Tech CSE">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Year of Study</label>
            <select name="year_of_study" id="f_year_of_study" class="form-control">
              <option value="">Select</option>
              <?php for($y=1;$y<=6;$y++) echo "<option value='$y'>Year $y</option>"; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Enrollment Date</label>
            <input type="date" name="enrollment_date" id="f_enrollment_date" class="form-control">
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Address</label>
          <textarea name="address" id="f_address" class="form-control" rows="2" style="resize:vertical"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn btn-gold" id="submit-btn"><i class="fas fa-save"></i> <span id="submit-text">Add Student</span></button>
      </div>
    </form>
  </div>
</div>

<!-- VIEW MODAL -->
<div class="modal-overlay" id="view-modal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Student Details</span>
      <button class="modal-close" onclick="closeViewModal()"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body" id="view-modal-body"></div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeViewModal()">Close</button>
    </div>
  </div>
</div>

<script>
function openModal(mode) {
  if(mode==='add') {
    document.getElementById('modal-title').textContent = 'Add New Student';
    document.getElementById('submit-text').textContent = 'Add Student';
    document.getElementById('edit_id').value = '';
    document.querySelector('form').reset();
  }
  document.getElementById('student-modal').classList.add('active');
}
function closeModal() { document.getElementById('student-modal').classList.remove('active'); }
function closeViewModal() { document.getElementById('view-modal').classList.remove('active'); }

function editStudent(s) {
  document.getElementById('modal-title').textContent = 'Edit Student';
  document.getElementById('submit-text').textContent = 'Update Student';
  document.getElementById('edit_id').value = s.id;
  ['student_id','first_name','last_name','email','phone','date_of_birth','gender',
   'address','department','course','year_of_study','enrollment_date','status'
  ].forEach(f => {
    const el = document.getElementById('f_'+f);
    if(el) el.value = s[f] || '';
  });
  openModal('edit');
}

function viewStudent(s) {
  const statusColors = {Active:'#27ae60',Inactive:'#95a5a6',Graduated:'#2980b9',Suspended:'#e74c3c'};
  const color = statusColors[s.status] || '#999';
  document.getElementById('view-modal-body').innerHTML = `
    <div style="display:flex;align-items:center;gap:20px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid var(--border);">
      <div style="width:64px;height:64px;border-radius:18px;background:var(--ink2);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:24px;color:var(--gold);flex-shrink:0">
        ${s.first_name.charAt(0)}${s.last_name.charAt(0)}
      </div>
      <div>
        <h3 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:700;color:var(--ink)">${s.first_name} ${s.last_name}</h3>
        <div style="font-size:13px;color:var(--muted);">${s.student_id}</div>
        <span style="display:inline-block;margin-top:6px;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:500;background:${color}22;color:${color}">${s.status}</span>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
      ${detail('Email', s.email, 'fa-envelope')}
      ${detail('Phone', s.phone||'—', 'fa-phone')}
      ${detail('Department', s.department||'—', 'fa-building')}
      ${detail('Course', s.course||'—', 'fa-book')}
      ${detail('Year', s.year_of_study ? 'Year '+s.year_of_study : '—', 'fa-layer-group')}
      ${detail('Gender', s.gender||'—', 'fa-venus-mars')}
      ${detail('Date of Birth', s.date_of_birth||'—', 'fa-birthday-cake')}
      ${detail('Enrolled', s.enrollment_date||'—', 'fa-calendar-check')}
    </div>
    ${s.address ? `<div style="margin-top:18px;padding:14px;background:#faf8f0;border-radius:10px;"><div style="font-size:11px;letter-spacing:1px;text-transform:uppercase;color:var(--muted);margin-bottom:6px"><i class="fas fa-map-marker-alt" style="margin-right:6px;color:var(--gold)"></i>Address</div><div style="font-size:14px;color:var(--ink)">${s.address}</div></div>` : ''}
  `;
  document.getElementById('view-modal').classList.add('active');
}

function detail(label, value, icon) {
  return `<div style="padding:14px;background:#faf8f0;border-radius:10px;">
    <div style="font-size:11px;letter-spacing:1px;text-transform:uppercase;color:var(--muted);margin-bottom:5px"><i class="fas ${icon}" style="margin-right:6px;color:var(--gold)"></i>${label}</div>
    <div style="font-size:14px;font-weight:500;color:var(--ink)">${value}</div>
  </div>`;
}

// Open add modal if ?action=add
<?php if(isset($_GET['action']) && $_GET['action']==='add'): ?>
document.addEventListener('DOMContentLoaded', ()=>openModal('add'));
<?php endif; ?>
<?php if($edit_student): ?>
document.addEventListener('DOMContentLoaded', ()=>editStudent(<?=json_encode($edit_student)?>));
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
