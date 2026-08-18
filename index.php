<?php
/**
 * Smart Patient Queue & Medicine Reminder System
 * Main Landing Page
 */
require_once __DIR__ . '/config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediQueue & Care - Smart OPD Queue & Medicine Reminders</title>

  <!-- Google Fonts & Bootstrap 5 -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Custom Stylesheet with Cache-Busting -->
  <link rel="stylesheet" href="assets/css/style.css?v=2.0">
</head>
<body>

  <!-- Animated Background Medical Symbols (Red Cross, Tablets, Injections) -->
  <div class="bg-medical-symbols">
    <i class="bi bi-plus-lg medical-symbol red-cross" style="top: 15%; left: 5%; animation-delay: 0s;"></i>
    <i class="bi bi-capsule medical-symbol tablet" style="top: 25%; left: 85%; animation-delay: 4s;"></i>
    <i class="bi bi-node-plus-fill medical-symbol injection" style="top: 70%; left: 10%; animation-delay: 8s;"></i>
    <i class="bi bi-plus-lg medical-symbol red-cross" style="top: 80%; left: 90%; animation-delay: 12s;"></i>
    <i class="bi bi-capsule-pill medical-symbol tablet" style="top: 10%; left: 55%; animation-delay: 16s;"></i>
  </div>

  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-glass sticky-top py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
        <div class="red-cross-badge fs-4 shadow-sm">
          <i class="bi bi-plus-lg"></i>
        </div>
        <span class="brand-gradient fs-4">MediQueue & Care</span>
      </a>

      <div class="d-flex align-items-center gap-3">
        <button class="theme-toggle-btn" id="theme-toggle" title="Toggle Dark/Light Mode">
          <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
        </button>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="<?php echo $_SESSION['role'] === 'doctor' ? 'doctor_dashboard.php' : 'patient_dashboard.php'; ?>" class="btn btn-primary-custom">
            <i class="bi bi-speedometer2 me-1"></i> Go to Dashboard
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline-danger btn-sm">Logout</a>
        <?php else: ?>
          <a href="login.php?role=patient" class="btn btn-outline-primary fw-semibold px-3">Patient Portal</a>
          <a href="login.php?role=doctor" class="btn btn-primary-custom">Doctor Portal</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="py-5 text-center position-relative overflow-hidden">
    <div class="container py-4">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <span class="badge bg-soft-primary text-primary px-3 py-2 fs-6 rounded-pill border mb-3">
            <i class="bi bi-plus-circle-fill text-danger me-1"></i> Smart Hospital Queue Management & Medication Companion
          </span>
          <h1 class="display-4 fw-extrabold mb-3">
            Skip the Waiting Room.<br><span class="brand-gradient">Never Miss a Dose.</span>
          </h1>
          <p class="lead text-muted mb-4 fs-5 mx-auto" style="max-width: 720px;">
            Get real-time digital queue tokens, track live doctor consultation status, receive automated medicine reminders, and enjoy a seamless clinical experience.
          </p>

          <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="login.php?role=patient" class="btn btn-primary-custom btn-lg px-4 py-3">
              <i class="bi bi-ticket-perforated me-2"></i> Book Appointment & Get Token
            </a>
            <a href="login.php?role=doctor" class="btn btn-outline-secondary btn-lg px-4 py-3 glass-card">
              <i class="bi bi-person-badge me-2"></i> Doctor Queue Login
            </a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Live Queue Preview Section -->
  <section class="py-5 bg-transparent">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h3 class="fw-bold mb-1" style="color: #0f172a !important;">Live Department Status</h3>
          <p class="text-muted mb-0">Real-time consultation queues across OPD departments</p>
        </div>
        <div class="pulse-badge active">
          <span class="pulse-dot"></span> Live Updates Active
        </div>
      </div>

      <div class="row g-4" id="doctors-queue-summary">
        <!-- Loaded via JS polling -->
        <div class="col-12 text-center py-4">
          <div class="spinner-border text-primary" role="status"></div>
          <p class="text-muted mt-2">Connecting to live queue system...</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Key Features Grid -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: #0f172a !important;">Designed for Patients & Healthcare Providers</h2>
        <p class="text-muted">A complete end-to-end workflow built for modern digital health</p>
      </div>

      <div class="row g-4">
        <!-- Feature 1 -->
        <div class="col-md-4">
          <div class="glass-card p-4 h-100">
            <div class="stat-icon primary mb-3">
              <i class="bi bi-qr-code-scan"></i>
            </div>
            <h5 class="fw-bold mb-2">Digital Queue Token & QR</h5>
            <p class="text-muted mb-0">Book appointments online, receive instant queue tokens with embedded QR codes, and check-in seamlessly at the clinic.</p>
          </div>
        </div>

        <!-- Feature 2 -->
        <div class="col-md-4">
          <div class="glass-card p-4 h-100">
            <div class="stat-icon info mb-3">
              <i class="bi bi-clock-history"></i>
            </div>
            <h5 class="fw-bold mb-2">Live Queue Tracker & Wait Time</h5>
            <p class="text-muted mb-0">Track patients ahead of you in real-time, get estimated wait times, and receive browser notifications when it's your turn.</p>
          </div>
        </div>

        <!-- Feature 3 -->
        <div class="col-md-4">
          <div class="glass-card p-4 h-100">
            <div class="stat-icon success mb-3">
              <i class="bi bi-capsule"></i>
            </div>
            <h5 class="fw-bold mb-2">Smart Medicine Reminders</h5>
            <p class="text-muted mb-0">Set automated pill reminders with meal timings, receive sound alerts, and log adherence to keep your treatment on schedule.</p>
          </div>
        </div>

        <!-- Feature 4 -->
        <div class="col-md-4">
          <div class="glass-card p-4 h-100">
            <div class="stat-icon warning mb-3">
              <i class="bi bi-megaphone-fill"></i>
            </div>
            <h5 class="fw-bold mb-2">Voice Speech Announcements</h5>
            <p class="text-muted mb-0">Doctors can call the next patient with single-click voice announcements ("Token Q-102 please proceed to Room 101").</p>
          </div>
        </div>

        <!-- Feature 5 -->
        <div class="col-md-4">
          <div class="glass-card p-4 h-100">
            <div class="stat-icon primary mb-3">
              <i class="bi bi-file-earmark-text-fill"></i>
            </div>
            <h5 class="fw-bold mb-2">Prescription & Clinical Notes</h5>
            <p class="text-muted mb-0">Doctors can instantly record prescription details and consultation notes, accessible to patients in their history portal.</p>
          </div>
        </div>

        <!-- Feature 6 -->
        <div class="col-md-4">
          <div class="glass-card p-4 h-100">
            <div class="stat-icon info mb-3">
              <i class="bi bi-bar-chart-line-fill"></i>
            </div>
            <h5 class="fw-bold mb-2">Queue Analytics Dashboard</h5>
            <p class="text-muted mb-0">Interactive statistics for hospital admins and doctors showing hourly patient throughput and consultation metrics.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Demo Accounts Banner -->
  <footer class="mt-5 py-4 border-top">
    <div class="container text-center">
      <div class="glass-card p-3 d-inline-block mx-auto mb-3">
        <span class="badge bg-primary me-2">Quick Demo Accounts</span>
        <span class="me-3"><strong>Patient:</strong> john.doe@gmail.com / password123</span>
        <span><strong>Doctor:</strong> dr.smith@hospital.org / password123</span>
      </div>
      <p class="text-muted small mb-0">&copy; 2026 Smart Patient Queue & Medicine Reminder System. Built with PHP, MySQL, Bootstrap 5 & Vanilla JS.</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js?v=2.0"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      fetch('api/queue_status.php')
        .then(res => res.json())
        .then(data => {
          if (data.doctors) renderDoctorsSummary(data.doctors);
        });
    });
  </script>
</body>
</html>
