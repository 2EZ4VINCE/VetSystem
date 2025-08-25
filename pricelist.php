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

            <div class="col-12">
              <div class="mobile_menu d-block d-lg-none"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main>
    <!-- Pricelist Section -->
    <div class="container mt-5 mb-5">
      <h2 class="text-center fw-bold mb-4">Our Services and Pricelist</h2>
      <div class="row">
        <!-- Wellness & Pharmacy -->
        <div class="col-lg-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
              <h5 class="card-title fw-bold mb-0">🏥 Wellness & Pharmacy</h5>
            </div>
            <div class="card-body">
              <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">
                  <span>Consultation (Regular Hours)</span>
                  <span><strong>₱250 – ₱600</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Consultation (Emergency Hours)</span>
                  <span><strong>₱1,300 – ₱2,500</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Confinement (per day, excl. meds)</span>
                  <span><strong>₱600 – ₱1,100</strong></span>
                </li>

              </ul>
            </div>
          </div>
        </div>

        <!-- Preventive Care -->
        <div class="col-lg-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
              <h5 class="card-title fw-bold mb-0">🛡️ Preventive Care</h5>
            </div>
            <div class="card-body">
              <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">
                  <span>Core Vaccines (per dose, e.g., 5-in-1, Rabies)</span>
                  <span><strong>₱600 – ₱1,200</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Deworming</span>
                  <span><strong>₱150 – ₱300</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Heartworm Test</span>
                  <span><strong>₱1,000</strong></span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Surgery -->
        <div class="col-lg-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
              <h5 class="card-title fw-bold mb-0">🐶🐱 Surgery</h5>
            </div>
            <div class="card-body">
              <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">
                  <span>Cat Spay/Neuter</span>
                  <span><strong>₱1,500 – ₱3,000</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Dog Spay/Neuter</span>
                  <span><strong>₱2,500 – ₱7,000+</strong></span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Emergency Care -->
        <div class="col-lg-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
              <h5 class="card-title fw-bold mb-0">🚑 Emergency Care</h5>
            </div>
            <div class="card-body">
              <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">
                  <span>Emergency Fee (on top of consult)</span>
                  <span><strong>₱500 – ₱2,500</strong></span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Grooming -->
        <div class="col-lg-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
              <h5 class="card-title fw-bold mb-0">✂️ Grooming</h5>
            </div>
            <div class="card-body">
              <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">
                  <span>Bath & Basic Groom (small breeds)</span>
                  <span><strong>₱350 – ₱700</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Full Groom (large breeds)</span>
                  <span><strong>₱700 – ₱1,200+</strong></span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Diagnostics -->
        <div class="col-lg-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
              <h5 class="card-title fw-bold mb-0">🔬 Diagnostics</h5>
            </div>
            <div class="card-body">
              <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">
                  <span>CBC (Complete Blood Count)</span>
                  <span><strong>₱650 – ₱1,200</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Blood Chemistry Panel</span>
                  <span><strong>₱1,200+</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Parvo Test</span>
                  <span><strong>₱800</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Distemper Test</span>
                  <span><strong>₱900</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Ehrlichia / Lepto / Heartworm Tests</span>
                  <span><strong>₱1,000 each</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>Ultrasound</span>
                  <span><strong>₱850 – ₱1,500+</strong></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                  <span>X-Ray</span>
                  <span><strong>₱1,000 – ₱2,500+</strong></span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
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

  <!-- Custom appointment form script -->
  

</body>
</html>
