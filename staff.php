<?php
// staff dashboard - for doctors and admins at a facility: missed visits first
require 'includes/db.php';
require 'includes/auth.php';
$user = require_role('doctor', 'admin');
$page_title = 'Staff dashboard';
$active = '';

// mark old scheduled visits as missed (past date + still scheduled = missed)
$stmt = $conn->prepare("UPDATE appointments SET status = 'missed' WHERE status = 'scheduled' AND visit_date < CURDATE() AND facility_id = ?");
$stmt->bind_param('i', $user['facility_id']);
$stmt->execute();
$stmt->close();

// missed visits at this facility, most overdue first
$stmt = $conn->prepare("SELECT a.id, a.visit_date, a.visit_type, u.full_name, u.phone, DATEDIFF(CURDATE(), a.visit_date) AS days_overdue FROM appointments a JOIN users u ON u.id = a.mother_id WHERE a.facility_id = ? AND a.status = 'missed' ORDER BY a.visit_date ASC");
$stmt->bind_param('i', $user['facility_id']);
$stmt->execute();
$missed = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// facility name for the title
$stmt = $conn->prepare('SELECT name FROM facilities WHERE id = ?');
$stmt->bind_param('i', $user['facility_id']);
$stmt->execute();
$fac = $stmt->get_result()->fetch_assoc();
$stmt->close();

require 'includes/header.php';
?>

<div class="page-title">
  <div class="container"><h1>Staff dashboard</h1><p class="lead" style="margin:.4em 0 0"><?php echo e($fac['name'] ?? 'Your facility'); ?> &middot; <?php echo e($user['full_name']); ?></p></div>
</div>

<div class="portal">
  <div class="container">
    <div class="grid3" style="margin-bottom:20px">
      <div class="card"><div class="mute">Missed visits</div><div class="bigstat"><?php echo count($missed); ?></div></div>
      <div class="card" style="grid-column:span 2"><b>Coming in the next phase</b><p class="mute" style="margin:.3em 0 0">Facility schedule and walk-ins, update status and reschedule, attendance reports and the SMS reminder log.</p></div>
    </div>
    <div class="card">
      <h2>Missed visits</h2>
      <?php if (!$missed): ?>
        <p class="mute">No missed visits right now. Great work!</p>
      <?php else: ?>
        <?php foreach ($missed as $a): ?>
          <div class="appt-item">
            <div>
              <b><?php echo e($a['full_name']); ?></b>
              <div class="mute"><?php echo e($a['visit_type']); ?> &middot; <?php echo e(show_date($a['visit_date'])); ?> &middot; <?php echo (int)$a['days_overdue']; ?> day(s) overdue</div>
              <div class="mute">&#128222; <?php echo e($a['phone']); ?></div>
            </div>
            <span class="tag Missed">Missed</span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
