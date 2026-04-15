<?php
/**
 * view_leaves.php
 * Admin Dashboard — displays all leave requests with statistics,
 * status badges, and Approve / Reject actions.
 */

$xml_file = __DIR__ . '/leaves.xml';

// Load XML safely
if (file_exists($xml_file) && filesize($xml_file) > 0) {
    $xml = @simplexml_load_file($xml_file);
} else {
    $xml = null;
}

// Build stats
$total = $approved = $pending = $rejected = 0;

if ($xml && isset($xml->leave)) {
    foreach ($xml->leave as $l) {
        $total++;
        $s = strtolower((string)$l->status);
        if ($s === 'approved') $approved++;
        elseif ($s === 'rejected') $rejected++;
        else $pending++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard · Student Leave Management System</title>
  <meta name="description" content="Admin panel to review and manage all student leave requests." />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <!-- ── NAVBAR ── -->
  <nav class="navbar" role="navigation" aria-label="Main navigation">
    <a class="navbar-brand" href="index.html" id="nav-home-logo">
      <div class="brand-icon" aria-hidden="true">🎓</div>
      Leave<span>System</span>
    </a>

    <button class="hamburger" id="hamburger-btn" aria-label="Toggle navigation" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <ul class="navbar-links" id="nav-links" role="list">
      <li><a href="index.html" id="nav-home"><i class="fa-solid fa-house"></i> Home</a></li>
      <li><a href="apply_leave.html" id="nav-apply"><i class="fa-solid fa-file-pen"></i> Apply Leave</a></li>
      <li><a href="view_leaves.php" class="active nav-cta" id="nav-admin"><i class="fa-solid fa-shield-halved"></i> Admin Panel</a></li>
    </ul>
  </nav>

  <!-- ── DASHBOARD ── -->
  <main class="dashboard" id="main-content">

    <!-- Header -->
    <div class="dashboard-header">
      <h1><i class="fa-solid fa-table-columns" style="color:var(--primary-light);margin-right:10px;font-size:1.4rem;"></i>Admin Dashboard</h1>
      <p>Manage and review all student leave requests in one place.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid" aria-label="Leave request statistics">
      <div class="stat-card stat-total">
        <div class="stat-icon"><i class="fa-solid fa-inbox"></i></div>
        <div class="stat-info">
          <div class="stat-value" id="stat-total"><?= $total ?></div>
          <div class="stat-label">Total Requests</div>
        </div>
      </div>
      <div class="stat-card stat-approved">
        <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div class="stat-info">
          <div class="stat-value" id="stat-approved"><?= $approved ?></div>
          <div class="stat-label">Approved</div>
        </div>
      </div>
      <div class="stat-card stat-pending">
        <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
        <div class="stat-info">
          <div class="stat-value" id="stat-pending"><?= $pending ?></div>
          <div class="stat-label">Pending</div>
        </div>
      </div>
      <div class="stat-card stat-rejected">
        <div class="stat-icon"><i class="fa-solid fa-circle-xmark"></i></div>
        <div class="stat-info">
          <div class="stat-value" id="stat-rejected"><?= $rejected ?></div>
          <div class="stat-label">Rejected</div>
        </div>
      </div>
    </div>

    <!-- Table Section -->
    <div class="table-section" id="leave-requests-table">
      <div class="table-header">
        <div>
          <h2><i class="fa-solid fa-list-check" style="margin-right:8px;color:var(--primary-light)"></i>Leave Requests</h2>
          <p><?= $total ?> total request<?= $total !== 1 ? 's' : '' ?> found</p>
        </div>
        <a href="apply_leave.html" class="btn btn-secondary btn-sm">
          <i class="fa-solid fa-plus"></i> New Request
        </a>
      </div>

      <div class="table-wrapper">
        <?php if ($total === 0): ?>
          <div class="empty-state">
            <i class="fa-solid fa-folder-open"></i>
            <p>No leave requests found. Students can submit requests via the Apply Leave page.</p>
          </div>
        <?php else: ?>
        <table aria-label="Leave requests list">
          <thead>
            <tr>
              <th>#</th>
              <th>Student</th>
              <th>Reason</th>
              <th>From</th>
              <th>To</th>
              <th>Duration</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 0;
            foreach ($xml->leave as $leave):
              $status    = (string)$leave->status;
              $statusLow = strtolower($status);
              $badgeClass = 'status-' . ($statusLow ?: 'pending');

              // Duration calculation
              $days = '—';
              if (!empty($leave->from) && !empty($leave->to)) {
                  $d1 = new DateTime((string)$leave->from);
                  $d2 = new DateTime((string)$leave->to);
                  $diff = $d1->diff($d2)->days + 1;
                  $days = $diff . ' day' . ($diff !== 1 ? 's' : '');
              }

              // Format dates
              $fromFmt = !empty($leave->from) ? date('d M Y', strtotime((string)$leave->from)) : '—';
              $toFmt   = !empty($leave->to)   ? date('d M Y', strtotime((string)$leave->to))   : '—';
            ?>
            <tr id="leave-row-<?= $i ?>">
              <td style="color:var(--text-muted);font-weight:600;"><?= $i + 1 ?></td>
              <td>
                <div class="td-name"><?= htmlspecialchars((string)$leave->name) ?></div>
                <div class="td-roll"><?= htmlspecialchars((string)$leave->roll) ?></div>
              </td>
              <td>
                <div class="td-reason" title="<?= htmlspecialchars((string)$leave->reason) ?>">
                  <?= htmlspecialchars((string)$leave->reason) ?>
                </div>
              </td>
              <td><span class="td-date"><?= $fromFmt ?></span></td>
              <td><span class="td-date"><?= $toFmt ?></span></td>
              <td><span class="td-date" style="color:var(--primary-light)"><?= $days ?></span></td>
              <td>
                <span class="badge <?= htmlspecialchars($badgeClass) ?>">
                  <?= htmlspecialchars($status ?: 'Pending') ?>
                </span>
              </td>
              <td>
                <div class="td-actions">
                  <?php if ($statusLow !== 'approved'): ?>
                  <a
                    href="update_status.php?id=<?= $i ?>&status=Approved"
                    class="btn btn-sm btn-approve"
                    id="approve-btn-<?= $i ?>"
                    title="Approve this request"
                    onclick="return confirm('Approve leave for <?= addslashes(htmlspecialchars((string)$leave->name)) ?>?')"
                  >
                    <i class="fa-solid fa-check"></i> Approve
                  </a>
                  <?php endif; ?>
                  <?php if ($statusLow !== 'rejected'): ?>
                  <a
                    href="update_status.php?id=<?= $i ?>&status=Rejected"
                    class="btn btn-sm btn-reject"
                    id="reject-btn-<?= $i ?>"
                    title="Reject this request"
                    onclick="return confirm('Reject leave for <?= addslashes(htmlspecialchars((string)$leave->name)) ?>?')"
                  >
                    <i class="fa-solid fa-xmark"></i> Reject
                  </a>
                  <?php endif; ?>
                  <?php if ($statusLow === 'approved' || $statusLow === 'rejected'): ?>
                  <span style="font-size:0.78rem;color:var(--text-muted);padding:0 4px;">
                    <i class="fa-solid fa-lock" style="margin-right:4px;"></i>Resolved
                  </span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php $i++; endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>

  </main>

  <!-- ── FOOTER ── -->
  <footer>
    <div class="footer-brand">
      <i class="fa-solid fa-graduation-cap"></i>
      Student Leave Management System
    </div>
    <p>&copy; <span id="yr"></span> · <a href="index.html">Back to Home</a></p>
  </footer>

  <script>
    document.getElementById('yr').textContent = new Date().getFullYear();

    // Hamburger
    const btn = document.getElementById('hamburger-btn');
    const nav = document.getElementById('nav-links');
    btn.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', open);
    });
    nav.querySelectorAll('a').forEach(a =>
      a.addEventListener('click', () => nav.classList.remove('open'))
    );
  </script>
</body>
</html>
