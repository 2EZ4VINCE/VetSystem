<?php 
require_once 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch appointments with multiple services
$query = "
    SELECT a.id AS appointment_id, 
           a.appointment_date, 
           a.appointment_time, 
           a.status, 
           a.description,
           GROUP_CONCAT(s.service_name SEPARATOR ', ') AS services
    FROM appointments a
    LEFT JOIN appointment_services aps ON a.id = aps.appointment_id
    LEFT JOIN services s ON aps.service_id = s.id
    WHERE a.user_id = :user_id
    GROUP BY a.id, a.appointment_date, a.appointment_time, a.status, a.description
    ORDER BY a.appointment_date, a.appointment_time
";

$stmt = $conn->prepare($query);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


  <!doctype html>
  <html class="no-js" lang="zxx">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Appointments - Sniff and Licks</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- CSS: keep your local styles (including bootstrap) -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
      /* Original Design Styles */
      :root {
        --primary-color: #dc3545;
        --secondary-color: #6c757d;
        --accent-color: #ffc107;
        --dark-color: #343a40;
        --light-color: #f8f9fa;
      }

      body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        overflow-x: hidden;
      }

      /* Header Improvements */
      .header-area {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 1000;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
      }

      .header-btn {
        background: var(--primary-color) !important;
        border: 2px solid var(--primary-color) !important;
        padding: 12px 24px !important;
        border-radius: 25px !important;
        transition: all 0.3s ease !important;
        font-weight: 600 !important;
      }

      .header-btn:hover {
        background: transparent !important;
        color: var(--primary-color) !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
      }

      /* Navigation Links */
      #navigation li a {
        transition: all 0.3s ease;
        position: relative;
      }

      #navigation li a:hover {
        color: var(--accent-color) !important;
      }

      #navigation li a::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--accent-color);
        transition: width 0.3s ease;
      }

      #navigation li a:hover::after {
        width: 100%;
      }

      /* Profile Dropdown */
      .dropdown {
        position: relative;
        z-index: 1001;
      }

      .dropdown-menu {
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        border-radius: 15px;
        z-index: 1002;
        min-width: 200px;
      }

      .dropdown-item:hover {
        background: rgba(220, 53, 69, 0.1);
        color: var(--primary-color);
      }

      /* Content Sections */
      .container {
        position: relative;
        z-index: 2;
      }

      /* Form Controls */
      .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        transform: translateY(-2px);
      }

      /* Buttons */
      .btn-sm {
    border-radius: 50%;       /* round buttons */
    width: 35px;
    height: 35px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .btn-sm i {
    font-size: 14px;          /* adjust icon size */
  }

      .btn {
        transition: all 0.3s ease;
      }

      .btn:hover {
        transform: translateY(-2px);
      }

      /* Footer Links */
      .footer-tittle ul li a:hover {
        color: var(--primary-color) !important;
        padding-left: 5px;
      }

      .footer-social a:hover {
        color: var(--accent-color) !important;
        transform: translateY(-3px);
      }

      /* Responsive Design */
      @media (max-width: 768px) {
        .section-header h1 {
          font-size: 2rem;
        }
      }
    </style>
  </head>
  <body>
    <!-- Preloader -->
    <div id="preloader-active">
      <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-inner position-relative">
          <div class="preloader-circle"></div>
          <div class="preloader-img pere-text">
            <img src="assets/img/logo/logo.png" alt="">
          </div>
        </div>
      </div>
    </div>

    <!-- Header -->
    <header>
      <div class="header-area header-transparent">
        <div class="main-header header-sticky">
          <div class="container-fluid">
            <div class="row align-items-center">
              <div class="col-xl-2 col-lg-2 col-md-1">
                <div class="logo"><a href="index.php"><img src="assets/img/logo/logo.png" alt=""></a></div>
              </div>
              <div class="col-xl-10 col-lg-10 col-md-10">
                <div class="menu-main d-flex align-items-center justify-content-end">
                  <div class="main-menu f-right d-none d-lg-block me-4">
                    <nav>
                      <ul id="navigation">
                      <li><a href="user_dash.php" class="text-dark fw-semibold">Home</a></li>               
                      <li><a href="myappointments.php" class="text-dark fw-semibold">My Appointments</a></li>
                      <li><a href="appointments.php" class="text-dark fw-semibold">Appointments</a></li>
                      <li><a href="pricelist.php" class="text-dark fw-semibold">Pricelist</a></li>
                      </ul>
                    </nav>
                  </div>
                  <div class="header-right-btn d-none d-lg-block me-4">
                    <a href="#" class="header-btn fw-bold fs-5 btn btn-danger rounded-pill px-4 py-2">BOOK NOW</a>
                  </div>

                  <!-- Profile Dropdown -->
                <div class="dropdown">
                  <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" href="#" role="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="assets/img/gallery/testi-logo.png" alt="Profile" width="45" height="45" class="rounded-circle border border-2 border-danger">
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item fw-semibold" href="#"><i class="fas fa-user me-2 text-danger"></i>View Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item fw-semibold" href="landingpage.php"><i class="fas fa-sign-out-alt me-2 text-danger"></i>Log Out</a></li>
                  </ul>
                </div>

              </div>
            </div>


                </div>
              </div>

              <div class="col-12">
                <div class="mobile_menu d-block d-lg-none"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main>
     <div class="container">
    <h1 class="mt-5">My Appointments</h1>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th  class="bg-success text-white">Appointment ID</th>
                <th  class="bg-success text-white">Date</th>
                <th  class="bg-success text-white">Time</th>
                <th  class="bg-success text-white">Services</th>
                <th  class="bg-success text-white">Description</th>
                <th  class="bg-success text-white">Status</th>
                <th  class="bg-success text-white">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['appointment_id']) ?></td>
                    <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                    <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                    <td>
                        <?php if (!empty($row['services'])): ?>
                            <?= htmlspecialchars($row['services']) ?>
                        <?php else: ?>
                            <em>No service</em>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <?php 
                            $status = strtolower($row['status']); 
                            $badgeClass = match($status) {
                                'approved'   => 'success',
                                'pending'    => 'warning',
                                'cancelled'  => 'danger',
                                'rescheduled'=> 'info',
                                default      => 'secondary'
                            };
                        ?>
                        <span class="badge bg-<?= $badgeClass ?> text-capitalize">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if (strtolower($row['status']) !== 'cancelled'): ?>
                            <!-- Reschedule -->
                            <a href="reschedule_appointment.php?id=<?= htmlspecialchars($row['appointment_id']) ?>" 
                               class="btn btn-warning btn-sm" title="Reschedule">
                                <i class="fas fa-calendar-alt"></i>
                            </a>

                            <!-- Cancel -->
                            <a href="cancel_appointment.php?id=<?= htmlspecialchars($row['appointment_id']) ?>" 
                               class="btn btn-danger btn-sm" title="Cancel">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>

                        <!-- View Invoice -->
                        <button class="btn btn-sm btn-info" 
                                onclick="showInvoice(<?= htmlspecialchars($row['appointment_id']) ?>)">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

      <!-- Additional Information Section -->
      <div class="container mt-5 mb-5">
        <div class="row">
          <div class="col-lg-4 mb-4">
            <div class="text-center p-4">
              <i class="fas fa-clock fa-3x text-danger mb-3"></i>
              <h4 class="fw-bold">Operating Hours</h4>
              <p class="text-muted">Monday - Friday: 8:00 AM - 6:00 PM<br>
              Saturday: 9:00 AM - 4:00 PM<br>
              Sunday: Emergency Only</p>
            </div>
          </div>
          <div class="col-lg-4 mb-4">
            <div class="text-center p-4">
              <i class="fas fa-phone fa-3x text-danger mb-3"></i>
              <h4 class="fw-bold">Contact Us</h4>
              <p class="text-muted">Phone: 09655536159<br>
              Email: s&f@gmail.com<br>
              Emergency: Available 24/7</p>
            </div>
          </div>
          <div class="col-lg-4 mb-4">
            <div class="text-center p-4">
              <i class="fas fa-map-marker-alt fa-3x text-danger mb-3"></i>
              <h4 class="fw-bold">Location</h4>
              <p class="text-muted">JPGP+P22, Tuguegarao City, Cagayan<br>
              Free parking available<br>
              Wheelchair accessible</p>
            </div>
          </div>
        </div>
      </div>

      

    <!-- Footer -->
    <footer class="footer-area" style="background: #343a40;">
      <div class="footer-top-area" style="background: #2c3136; padding: 4rem 0;">
        <div class="container">
          <div class="row">
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-7">
              <div class="single-footer-caption mb-50">
                <div class="footer-tittle">
                  <h4 style="color: #ffc107; font-weight: 700; margin-bottom: 1.5rem;">Company</h4>
                  <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 0.5rem;"><a href="index.php" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;">Home</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="appointments.php" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;">Appointments</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;">Services</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;">Cases</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;">Contact Us</a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-7">
              <div class="single-footer-caption mb-50">
                <div class="footer-tittle">
                  <h4 style="color: #ffc107; font-weight: 700; margin-bottom: 1.5rem;">Services</h4>
                  <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;">Grooming</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;">Wellness Care & Laboratory</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;">Vaccination & Pharmacy</a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-5">
              <div class="single-footer-caption mb-50">
                <div class="footer-tittle">
                  <h4 style="color: #ffc107; font-weight: 700; margin-bottom: 1.5rem;">Get in Touch</h4>
                  <ul style="list-style: none; padding: 0;">
                  <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;"><i class="fas fa-phone me-2 text-danger"></i>09655536159</a></li>
                  <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;"><i class="fas fa-envelope me-2 text-danger"></i>s&f@gmail.com</a></li>
                  <li style="margin-bottom: 0.5rem;"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease;"><i class="fas fa-map-marker-alt me-2 text-danger"></i>JPGP+P22, Tuguegarao City, Cagayan</a></li>
              </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- footer-bottom area -->
      <div class="footer-bottom-area" style="background: #2c3136;">
        <div class="container">
          <div class="footer-border">
              <div class="row d-flex align-items-center">
                  <div class="col-xl-12">
                      <div class="footer-copy-right text-center">
                          <p style="color: rgba(255,255,255,0.8); margin: 1rem 0;">
                      All rights reserved | Sniff and Licks Veterinary Clinic
                          </p>
                      </div>
                  </div>
              </div>
          </div>
        </div>
      </div>
      <!-- Footer End-->
    </footer>
<!-- Invoice Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="invoiceModalLabel">
          <i class="fas fa-file-invoice me-2"></i> Invoice
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <div id="invoiceContent" class="p-3 border rounded bg-light text-center text-muted">
          Loading invoice...
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i> Close
        </button>
        <button type="button" class="btn btn-primary" onclick="printInvoice()">
          <i class="fas fa-print me-1"></i> Print
        </button>
      </div>

    </div>
  </div>
</div>


        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i> Close
          </button>
          <button type="button" class="btn btn-primary" onclick="printInvoice()">
            <i class="fas fa-print me-1"></i> Print
          </button>
        </div>

      </div>
    </div>
  </div>

    <!-- SCRIPTS: include jQuery then Bootstrap then plugins -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- optional local plugins (if you need them) -->
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/jquery.slicknav.min.js"></script>
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
  <!-- Scripts -->
<!-- Bootstrap 5 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Invoice AJAX + Print Script -->
<script>
function showInvoice(invoiceId) {
  // Show modal
  const modalEl = document.getElementById("invoiceModal");
  const modal = new bootstrap.Modal(modalEl);
  modal.show();

  // Show loading
  document.getElementById("invoiceContent").innerHTML = "<p class='text-center text-muted'>Loading invoice...</p>";

  // Fetch invoice via AJAX
  fetch("get_invoice.php?id=" + invoiceId)
    .then(response => response.text())
    .then(data => {
      document.getElementById("invoiceContent").innerHTML = data;
    })
    .catch(err => {
      document.getElementById("invoiceContent").innerHTML = "<p class='text-danger'>Failed to load invoice.</p>";
      console.error(err);
    });
}

function printInvoice() {
  const invoiceContent = document.getElementById("invoiceContent").innerHTML;
  const printWindow = window.open("", "", "width=800,height=600");
  printWindow.document.write("<html><head><title>Invoice</title>");
  printWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
  printWindow.document.write("</head><body>");
  printWindow.document.write(invoiceContent);
  printWindow.document.write("</body></html>");
  printWindow.document.close();
  printWindow.print();
}
</script>
    <!-- Custom appointment form script -->
    <script>
      document.getElementById('appointmentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        
        // Show success message (you can replace this with actual form submission logic)
        alert('Appointment request submitted successfully! We will contact you soon to confirm your appointment.');
        
        // Reset form
        this.reset();
      });
    </script>
  </body>
  </html>

