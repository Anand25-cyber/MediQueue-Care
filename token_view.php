<?php
/**
 * MediQueue & Care - Mobile Scannable Digital Token Pass View
 */
require_once __DIR__ . '/config/db.php';

$token_code = trim($_GET['token'] ?? '');
$pdo = Database::getConnection();

$appointment = null;
if ($pdo && !empty($token_code)) {
    $stmt = $pdo->prepare("
        SELECT a.*, d.doctor_name, d.department, d.room_number, d.avg_consult_time, u.name as patient_name, u.phone as patient_phone
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.id
        JOIN users u ON a.patient_id = u.id
        WHERE a.token_code = :tcode
        LIMIT 1
    ");
    $stmt->execute(['tcode' => $token_code]);
    $appointment = $stmt->fetch();
}

if (!$appointment && isset($_SESSION['demo_db']['appointments'])) {
    foreach ($_SESSION['demo_db']['appointments'] as $app) {
        if ($app['token_code'] === $token_code) {
            $appointment = $app;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Digital Token Pass - <?php echo htmlspecialchars($token_code ?: 'MediQueue & Care'); ?></title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=5.1">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-4">

  <div class="container" style="max-width: 520px;">
    <div class="text-center mb-3">
      <span class="red-cross-badge fs-4 me-1"><i class="bi bi-heart-pulse-fill"></i></span>
      <h3 class="brand-gradient fw-extrabold d-inline ms-1">MediQueue & Care</h3>
      <p class="text-muted small">Official Hospital Digital Queue Verification Pass</p>
    </div>

    <?php if ($appointment): ?>
      <div class="token-card shadow-lg p-4 mb-3 border border-white border-2">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="badge bg-white text-dark px-3 py-2 fw-bold rounded-pill">
            <i class="bi bi-shield-check me-1 text-success"></i> VERIFIED TOKEN
          </span>
          <span class="badge bg-warning text-dark px-3 py-2 fw-bold rounded-pill text-uppercase">
            <?php echo str_replace('_', ' ', $appointment['status']); ?>
          </span>
        </div>

        <small class="text-white-50 text-uppercase tracking-wider fw-bold">PATIENT DIGITAL TOKEN NUMBER</small>
        <div class="token-number my-2"><?php echo htmlspecialchars($appointment['token_code']); ?></div>

        <div class="bg-white bg-opacity-10 rounded-3 p-3 my-3">
          <p class="mb-2 fs-5"><i class="bi bi-person-circle me-2"></i> Patient: <strong><?php echo htmlspecialchars($appointment['patient_name'] ?? 'Patient User'); ?></strong></p>
          <p class="mb-2 fs-5"><i class="bi bi-person-badge me-2"></i> Doctor: <strong><?php echo htmlspecialchars($appointment['doctor_name']); ?></strong></p>
          <p class="mb-1 text-white-50"><i class="bi bi-hospital me-2"></i> Department: <strong class="text-white"><?php echo htmlspecialchars($appointment['department']); ?></strong></p>
          <p class="mb-0 text-white-50"><i class="bi bi-geo-alt-fill me-2"></i> Room Location: <strong class="text-white"><?php echo htmlspecialchars($appointment['room_number']); ?></strong></p>
        </div>

        <div class="row text-center pt-2">
          <div class="col-6 border-end border-white border-opacity-25">
            <small class="text-white-50 d-block text-uppercase fw-bold">APPOINTMENT TIME</small>
            <span class="fs-5 fw-bold"><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></span>
          </div>
          <div class="col-6">
            <small class="text-white-50 d-block text-uppercase fw-bold">QUEUE SLOT</small>
            <span class="fs-5 fw-bold">Queue #<?php echo htmlspecialchars($appointment['queue_number']); ?></span>
          </div>
        </div>
      </div>

      <div class="text-center">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
          <i class="bi bi-printer me-1"></i> Print Digital Pass
        </button>
      </div>

    <?php else: ?>
      <div class="glass-card p-4 text-center">
        <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-2"></i>
        <h4 class="fw-bold">Token Pass Not Found</h4>
        <p class="text-muted">Invalid token code or token has expired.</p>
        <a href="patient_dashboard.php" class="btn btn-primary-custom">Go to Patient Dashboard</a>
      </div>
    <?php endif; ?>

  </div>

</body>
</html>
