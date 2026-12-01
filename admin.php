<?php
// admin dashboard - whole system at a glance: totals, mothers' progress, users
require 'includes/db.php';
require 'includes/auth.php';
$user = require_role('admin');
$page_title = 'Admin dashboard';
$active = '';

// mark old scheduled visits as missed, everywhere
$stmt = $conn->prepare("UPDATE appointments SET status = 'missed' WHERE status = 'scheduled' AND visit_date < CURDATE()");
$stmt->execute();
$stmt->close();

// one small count each - plain queries with no user input are fine as prepares
function count_rows($conn, $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $n = $stmt->get_result()->fetch_row()[0];
    $stmt->close();
    return (int)$n;
}
$mothers = count_rows($conn, "SELECT COUNT(*) FROM users WHERE role = 'mother'");
$doctors = count_rows($conn, "SELECT COUNT(*) FROM users WHERE role = 'doctor'");
$total = count_rows($conn, 'SELECT COUNT(*) FROM appointments');
$scheduled = count_rows($conn, "SELECT COUNT(*) FROM appointments WHERE status = 'scheduled'");
$missed_n = count_rows($conn, "SELECT COUNT(*) FROM appointments WHERE status = 'missed'");
$emerg_n = count_rows($conn, 'SELECT COUNT(*) FROM mother_notes WHERE is_emergency = 1 AND is_read = 0');

// facilities, with doctor and visit counts
$stmt = $conn->prepare('SELECT f.id, f.name, f.location, (SELECT COUNT(*) FROM users u WHERE u.role = "doctor" AND u.facility_id = f.id) AS doctors_n, (SELECT COUNT(*) FROM appointments a WHERE a.facility_id = f.id) AS appts_n FROM facilities f ORDER BY f.name');
$stmt->execute();
$facilities = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// recent open emergency alerts
$stmt = $conn->prepare('SELECT n.message, n.created_at, u.full_name, u.phone FROM mother_notes n JOIN users u ON u.id = n.mother_id WHERE n.is_emergency = 1 AND n.is_read = 0 ORDER BY n.created_at DESC');
$stmt->execute();
$emerg = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// every mother, with her visit counts and open alerts
$stmt = $conn->prepare('SELECT u.id, u.full_name, u.phone, mp.expected_delivery, (SELECT COUNT(*) FROM appointments a WHERE a.mother_id = u.id AND a.status = "attended") AS attended_n, (SELECT COUNT(*) FROM appointments a WHERE a.mother_id = u.id AND a.status = "scheduled") AS scheduled_n, (SELECT COUNT(*) FROM appointments a WHERE a.mother_id = u.id AND a.status = "missed") AS missed_n, (SELECT COUNT(*) FROM mother_notes n WHERE n.mother_id = u.id AND n.is_emergency = 1 AND n.is_read = 0) AS open_alerts FROM users u LEFT JOIN mother_profiles mp ON mp.user_id = u.id WHERE u.role = "mother" ORDER BY u.full_name');
$stmt->execute();
$progress = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// all users
$stmt = $conn->prepare('SELECT full_name, phone, email, role FROM users ORDER BY role, full_name');
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require 'includes/header.php';
?>

<div class="page-title">
  <div class="container"><h1>Admin dashboard</h1><p class="lead" style="margin:.4em 0 0">System overview &amp; progress</p></div>
</div>

<div class="portal">
  <div class="container">
    <div class="grid3" style="margin-bottom:28px">
      <div class="card"><div class="mute">Registered mothers</div><div class="bigstat"><?php echo $mothers; ?></div></div>
      <div class="card"><div class="mute">Doctors</div><div class="bigstat"><?php echo $doctors; ?></div></div>
      <div class="card"><div class="mute">Total appointments</div><div class="bigstat"><?php echo $total; ?></div></div>
      <div class="card"><div class="mute">Scheduled</div><div class="bigstat"><?php echo $scheduled; ?></div></div>
      <div class="card"><div class="mute">Missed visits</div><div class="bigstat" style="color:var(--danger)"><?php echo $missed_n; ?></div></div>
      <div class="card"><div class="mute">Open emergencies</div><div class="bigstat" style="color:var(--danger)"><?php echo $emerg_n; ?></div></div>
    </div>

    <div class="grid2">
      <div class="card">
        <h2>Facilities</h2>
        <?php foreach ($facilities as $f): ?>
          <div class="appt-item">
            <div><b><?php echo e($f['name']); ?></b><div class="mute"><?php echo e($f['location']); ?></div></div>
            <div class="mute"><?php echo (int)$f['doctors_n']; ?> doctor(s) &middot; <?php echo (int)$f['appts_n']; ?> appts</div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="card">
        <h2>Recent emergency alerts</h2>
        <?php if (!$emerg): ?>
          <p class="mute">No open emergency alerts.</p>
        <?php else: ?>
          <?php foreach ($emerg as $n): ?>
            <div class="note-item" style="background:#fdecea;padding:10px;border-radius:10px;margin-bottom:8px">
              <div>
                <b><?php echo e($n['full_name']); ?></b>
                <span class="badge-emergency">Emergency</span>
                <div class="mute"><?php echo e($n['created_at']); ?> &middot; &#128222; <?php echo e($n['phone']); ?></div>
                <p style="margin-top:4px"><?php echo e($n['message']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="card" style="margin-top:24px">
      <h2>Mothers' progress</h2>
      <?php if (!$progress): ?>
        <p class="mute">No mothers registered yet.</p>
      <?php else: ?>
        <?php foreach ($progress as $m): ?>
          <div class="appt-item">
            <div>
              <b><?php echo e($m['full_name']); ?></b>
              <div class="mute"><?php echo e($m['phone']); ?> &middot; Due: <?php echo $m['expected_delivery'] ? e(show_date($m['expected_delivery'])) : 'not given'; ?></div>
            </div>
            <div style="text-align:right">
              <span class="tag Attended"><?php echo (int)$m['attended_n']; ?> attended</span>
              <span class="tag Scheduled"><?php echo (int)$m['scheduled_n']; ?> scheduled</span><?php if ($m['missed_n']): ?> <span class="tag Missed"><?php echo (int)$m['missed_n']; ?> missed</span><?php endif; ?><?php if ($m['open_alerts']): ?> <span class="tag Emergency"><?php echo (int)$m['open_alerts']; ?> emergency</span><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="card" style="margin-top:24px">
      <h2>All users</h2>
      <?php foreach ($users as $u): ?>
        <div class="appt-item">
          <div>
            <b><?php echo e($u['full_name']); ?></b>
            <div class="mute"><?php echo e($u['phone']); ?><?php echo $u['email'] ? ' &middot; ' . e($u['email']) : ''; ?></div>
          </div>
          <span style="font-weight:600;text-transform:capitalize"><?php echo e($u['role']); ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
