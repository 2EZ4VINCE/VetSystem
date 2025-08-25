<!doctype html>
<html class="no-js" lang="zxx">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Sniff and Licks</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/logo2.png">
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
    .modal-content {
      border-radius: 20px;
      padding: 25px;
      background: #fff;
    }
.pet-photo-preview {
  width: 200px;         /* Square width */
  height: 200px;        /* Square height */
  object-fit: cover;    /* Crop and center */
  border-radius: 10px;  /* Rounded corners (optional) */
  display: block;
  margin: 10px auto;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2); /* Optional shadow */
}
.vaccine-proof {
  width: 100%;
  max-width: 200px;   /* you can adjust (150px, 250px, etc.) */
  height: auto;       /* keeps the image ratio */
  border-radius: 10px;
  object-fit: cover;  /* crops nicely instead of stretching */
  display: block;
  margin: 10px auto;  /* center it */
}


  </style>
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

    /* Breed Dropdown Background */
    #breedSelect {
      background-color: #f8f9fa; /* Light gray background */
    }
   
.pet-type-toggle {
  z-index: 10;
}



    /* Pet Cards */
    .pet-card {
      transition: all 0.3s ease;
    }

    .pet-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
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

    /* Improved File Upload Styling */
    label.square-upload {
      display: inline-block; /* Or block, depending on desired layout */
      background-color: var(--primary-color); /* Using primary color */
      color: white;
      padding: 10px 20px;
      border-radius: 25px; /* Rounded corners */
      cursor: pointer;
      transition: all 0.3s ease;
      border: 2px solid var(--primary-color); /* Restore correct border */
      font-weight: 600;
      margin-top: 10px; /* Add some space above */
    }
    label.square-upload:hover {
      background-color: var(--primary-color);
      color: white;
      border-color: var(--primary-color);
    }
    label.square-upload input[type="file"] {
      display: none; /* Hide the actual file input */
    }
    label.square-upload span {
      display: inline-block; /* Ensure span content is displayed */
    }

    /* Adjust icon styling within square-upload */
    label.square-upload i {
        color: white; /* Ensure icon color matches button text */
        margin-bottom: 5px; /* Add some space below the icon */
    }

    /* Styling for custom gender buttons */
    .btn-group .w-50 input[type="button"] {
        background-color: var(--primary-color);
        border-radius: 10px;
        color: white;
        border: none;
        padding: 10px 20px;
        /* Adjust margin as needed for spacing between buttons */
    }

    .btn-group .w-50 input[type="button"]:hover {
        background-color: rgb(119, 16, 26); /* Darker on hover */
        color: white;
    }

    .btn-group .w-50.selected input[type="button"] {
        background-color: #a71d2a !important; /* Darker red for active state */
        color: white !important;
    }

    /* Pet Cards */
    .pet-card {
      transition: all 0.3s ease;
    }

    /* Styling for Bootstrap 5 btn-check radio buttons */
    .btn-pet.selected {
      background-color: #a71d2a !important; /* Darker red for active state */
      color: white !important;
      border-color: #a71d2a !important;
    }
    
    /* Custom styles for gender buttons */
    .gender-btn {
        background-color: var(--primary-color);
        border: 2px solid var(--primary-color);
        border-radius: 10px; /* Consistent rounded corners */
        color: white;
        padding: 10px 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex; /* Use flexbox for centering content */
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .gender-btn:hover {
        background-color: #a71d2a; /* Darker on hover */
        border-color: #a71d2a;
        color: white;
    }

    /* Active state for selected gender button */
    .btn-check:checked + .gender-btn {
        background-color: #a71d2a !important; /* Darker red for active state */
        border-color: #a71d2a !important;
        color: white !important;
    }

    /* Custom Select */
    .custom-select-options div:hover {
      background: rgba(220, 53, 69, 0.1);
      color: var(--primary-color);
    }

    /* Custom Select */
    .custom-select-options div:hover {
      background: rgba(220, 53, 69, 0.1);
      color: var(--primary-color);
    }

    /* Logo Size Adjustment */
    div.logo img {
      height: 50px; /* Adjust as needed */
      width: auto;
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
          <img src="assets/img/logo/logo2.png" alt="">
        </div>
      </div>
    </div>
  </div>

  <!-- Header -->
  <header>
    <div class="header-area header-transparent">
      <div class="main-header header-stick">
        <div class="container-fluid">
          <div class="row align-items-center">
            <div class="col-xl-2 col-lg-2 col-md-1">
              <div class="logo"><a href="#.html"><img src="assets/img/logo/logo.png" alt=""></a></div>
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
                  <a href="#" class="header-btn fw-bold fs-5  rounded-pill px-4 py-2">BOOK NOW</a>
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
    <!-- Original Hero Section -->
    <div class="slider-area mb-5">
      <div class="slider-active dot-style">
        <div class="single-slider d-flex align-items-center slider-height">
          <div class="container">
            <div class="row align-items-center">
              <div class="col-xl-7 col-lg-8 col-md-10">
                <div class="hero__caption">
                  <h1 data-animation="fadeInUp" data-delay=".3s">Welcome to <br> Sniffs and Licks</h1>
                  <h3 data-animation="fadeInUp" data-delay=".3s" class="fs-2 text-dark">We Care Your Pets.</h3>
                  <p data-animation="fadeInUp" data-delay=".6s" class="fw-medium fs-5 text-dark">Only a person who loves a challenge would take on patients who can't tell them where it hurts..</p>
                </div>    
              </div>
            </div>
          </div>
        </div>
      </div>  
    </div>

    <!-- Enhanced Pet Management Section -->
    <div class="container mt-5 mb-5" style="background: #f8f9fa; padding: 3rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: relative; z-index: 2;">
      <div class="text-center mb-5">
        <h1 class="fw-bold">My Pets</h1>  <br>
      <button class="btn btn-danger mb-4" data-bs-toggle="modal" data-bs-target="#addPetModal">+ Add Pet</button>
      </div>
      <div class="container mt-4">
        <div class="row" id="petContainer">
          <!-- pets loaded here -->
        </div>
      </div>
    </div>

    <!-- Add Pet Modal -->
<div class="modal fade" id="addPetModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form id="addPetForm" action="add_pet_process.php" method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Add New Pet</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <!-- Pet Photo -->
          <div class="form-group text-center mb-3">
            <label class="fw-bold"> Add Pet Photo</label><br>
            <label class="square-upload" for="petPhoto">
              <i class="fas fa-camera fa-2x"></i> <!-- Camera icon -->
              <input type="file" id="petPhoto" name="pet_photo" accept="image/*" onchange="previewImage(this, 'petPhotoPreview')">
              <img id="petPhotoPreview" class="pet-photo-preview mt-2" src="#" alt="Pet Preview" style="display:none; width:120px; height:120px; object-fit:cover; border-radius:10px;">
            </label><br>
            <label class="fw-small">Click icon to add photo</label>
          </div>

          <!-- Pet Type + Breed -->
          <div class="form-group">
            <div class="row">
              <!-- Pet Type Left -->
              <div class="col-md-6">
                <label>Pet Type</label>
                <div class="btn-group w-100 pet-type-toggle" role="group" aria-label="Pet Type">
                  <input type="hidden" name="pet_type" id="pet_type" />
                  <button type="button" id="dogBtn" class="btn-pet w-50" onclick="filterBreeds('Dog', this)">Dog</button>
                  <button type="button" id="catBtn" class="btn-pet w-50" onclick="filterBreeds('Cat', this)">Cat</button>
                </div>
              </div>

              <!-- Breed Dropdown Right -->
              <div class="col-md-6">
                <label>Breed</label>
                <div class="dropdown">
                  <input type="text" class="form-control dropdown-toggle" id="breedDropdown" data-bs-toggle="dropdown" aria-expanded="false" placeholder="-- Select Breed --" readonly required>
                  <input type="hidden" name="breed_id" id="breed_id_hidden">
                  <ul class="dropdown-menu" aria-labelledby="breedDropdown" id="breedDropdownMenu">
                    <!-- Breeds will be loaded here by JavaScript -->
                  </ul>
                </div>
              </div>
            
         

          <!-- Pet Name -->
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="pet_name" class="form-control" required>
          </div>

          <!-- DOB + Age -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Date of Birth</label>
              <input type="date" name="dob" id="dob" class="form-control" max="<?= date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-md-6">
              <label>Age</label>
              <input type="text" name="age" id="age" class="form-control" readonly>
            </div>
          </div>

          <!-- Gender + Color -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label class="text-center">Gender</label><br>
              <div class="btn-group w-100" role="group" aria-label="Gender selection">
                <input type="radio" class="btn-check" name="gender" id="male" value="Male" autocomplete="off" checked>
                <label class="w-50 gender-btn me-3" for="male">Male</label>

                <input type="radio" class="btn-check" name="gender" id="female" value="Female" autocomplete="off">
                <label class="w-50 gender-btn" for="female">Female</label>
              </div>
            </div>
            <div class="form-group col-md-6">
              <label>Color Markings</label>
              <input type="text" name="color" id="color" class="form-control">
            </div>
          </div>

 <style>
 
    

#dogBtn,
#catBtn {
  background-color: #dc3545;
  border-radius: 10px;
  color: white;
  border: none;
  padding: 10px 20px;
  margin-right: 10px;
}

#catBtn:hover{
  background-color:rgb(119, 16, 26);
  border-radius: 10px;
  color: white;
  border: none;
}



</style>
          <!-- Weight + Size -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="weight">Weight (kg)</label>
              <div class="dropdown">
                <input type="text" class="form-control dropdown-toggle" id="weightDropdown" data-bs-toggle="dropdown" aria-expanded="false" placeholder="Select weight" readonly required>
                <input type="hidden" name="weight" id="weight_hidden">
                <ul class="dropdown-menu" aria-labelledby="weightDropdown" id="weightDropdownMenu">
                  <?php for ($i = 1; $i <= 50; $i++) echo "<li><a class=\"dropdown-item\" href=\"#\" data-weight=\"$i\">{$i} kg</a></li>"; ?>
                </ul>
              </div>
            </div>
            <div class="form-group col-md-6">
              <label for="size">Breed Size</label>
              <input type="text" name="size" id="size" class="form-control" readonly>
            </div>
          </div>

          
          <!-- Vaccination Proofs -->
          <div class="row mb-3">
            <div class="col-md-6 text-center">
              <label class="fw-bold">Vaccination Proof #1</label><br>
              <label class="square-upload">
                <span>Click to upload</span>
                <input type="file" name="vac_proof1" accept="image/*" onchange="previewImage(this, 'vacProof1Preview')">
                <img id="vacProof1Preview" class="vaccine-proof mt-2" src="#" alt="Vaccination Proof 1" style="display:none; width:120px; height:120px; object-fit:cover; border-radius:10px;">
              </label>
            </div>
            <div class="col-md-6 text-center">
              <label class="fw-bold">Vaccination Proof #2</label><br>
              <label class="square-upload">
                <span>Click to upload</span>
                <input type="file" name="vac_proof2" accept="image/*" onchange="previewImage(this, 'vacProof2Preview')">
                <img id="vacProof2Preview" class="vaccine-proof mt-2" src="#" alt="Vaccination Proof 2" style="display:none; width:120px; height:120px; object-fit:cover; border-radius:10px;">
              </label>
            </div>
          </div>
        </div>

        <div class="modal-footer mt-5">
          <button type="submit" class="btn btn-danger">Save</button>
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

   
  </main>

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


<script>
function previewImage(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = "block";
        };
        reader.readAsDataURL(file);
    } else {
        preview.src = "#";
        preview.style.display = "none";
    }
}

function calculateAge() {
    const dob = document.getElementById('dob').value;
    if (!dob) return;
    const birthDate = new Date(dob);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    document.getElementById('age').value = age;
}
</script>

  <!-- Custom app script (clean, single copy) -->
  <script>
   function filterBreeds(type, btn) {
  // Highlight selected button
   document.getElementById('pet_type').value = type;
  document.querySelectorAll('.btn-pet').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');

  // Filter breeds
   const breedSelect = document.getElementById('breedSelect');
  Array.from(breedSelect.options).forEach(opt => {
    if (opt.value === "") return; // keep placeholder
    opt.style.display = (opt.getAttribute('data-type') === type) ? 'block' : 'none';
  });

  // Update the nice-select dropdown to reflect changes
  $(breedSelect).niceSelect('update');

  // Reset selection
  breedSelect.value = "";
}
// Preview images
function previewImage(input, previewId) {
  const preview = document.getElementById(previewId);
  const file = input.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = e => {
      preview.src = e.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  }
}

// Auto-calculate age from DOB
document.getElementById('dob').addEventListener('change', function() {
  const dobInput = this;
  const selectedDate = new Date(dobInput.value);
  const today = new Date();
  today.setHours(0, 0, 0, 0); // Normalize today's date to remove time component

  if (selectedDate > today) {
    alert('Date of Birth cannot be in the future.');
    dobInput.value = ''; // Clear the invalid date
    document.getElementById('age').value = ''; // Clear age if DOB is invalid
    return;
  }

  if (!isNaN(selectedDate)) {
    const diff = Date.now() - selectedDate.getTime();
    const ageDate = new Date(diff);
    document.getElementById('age').value = Math.abs(ageDate.getUTCFullYear() - 1970) + ' years';
  } else {
    document.getElementById('age').value = ''; // Clear age if DOB is invalid
  }
});


  </script>
  <!-- Custom app script (clean, single copy) -->
  <script>
    (function () {
      // Exposed helpers (used by inline onclick)
      window.selectPetType = function(type, btn) {
        document.getElementById('pet_type').value = type;
        document.querySelectorAll('.btn-pet').forEach(x => x.classList.remove('selected'));
        btn.classList.add('selected');
      };

      // Initialize nice-select for breedSelect
      $('#breedSelect').niceSelect();

      // Exposed helper for image preview
      window.previewImage = function(input, previewId) {
        const file = input.files && input.files[0];
        const preview = document.getElementById(previewId);
        if (!file || !preview) return;
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
          const span = input.previousElementSibling;
          if (span && span.tagName === 'SPAN') span.style.display = 'none';
        };
        reader.readAsDataURL(file);
      };

      // Age calculation (uses jQuery)
      $('#dob').on('change', function () {
        if (!this.value) { $('#age').val(''); return; }
        const dob = new Date(this.value), today = new Date();
        let ageY = today.getFullYear() - dob.getFullYear();
        let ageM = today.getMonth() - dob.getMonth();
        if (today.getDate() < dob.getDate()) ageM--;
        if (ageM < 0) { ageY--; ageM += 12; }
        $('#age').val(`${ageY} years ${ageM} months`);
      });

      // Safe JSON parser helper
      async function safeJsonResponse(res) {
        const text = await res.text();
        if (!text) throw new Error('Empty response from server');
        try { return JSON.parse(text); }
        catch (err) {
          const e = new Error('Invalid JSON from server: ' + text);
          e.serverText = text;
          throw e;
        }
      }

      // Function to fetch and populate breeds for the custom dropdown
      async function fetchAndPopulateBreeds(petType) {
          const breedDropdownMenu = document.getElementById('breedDropdownMenu');
          breedDropdownMenu.innerHTML = ''; // Clear existing options

          try {
              const response = await fetch(`get_breeds.php?pet_type=${petType}`);
              if (!response.ok) {
                  throw new Error(`HTTP error! status: ${response.status}`);
              }
              const breeds = await response.json();

              if (breeds.length === 0) {
                  const noBreedsItem = document.createElement('li');
                  noBreedsItem.innerHTML = '<a class="dropdown-item disabled" href="#">No breeds available</a>';
                  breedDropdownMenu.appendChild(noBreedsItem);
                  return;
              }

              breeds.forEach(breed => {
                  const listItem = document.createElement('li');
                  listItem.innerHTML = `<a class="dropdown-item" href="#" data-breed-id="${breed.breed_id}">${breed.breed}</a>`;
                  breedDropdownMenu.appendChild(listItem);
              });

              // Add event listeners to the new dropdown items
              $(breedDropdownMenu).find('.dropdown-item').on('click', function(e) {
                  e.preventDefault();
                  const selectedBreedId = $(this).data('breed-id');
                  const selectedBreedName = $(this).text();
                  $('#breedDropdown').val(selectedBreedName);
                  $('#breed_id_hidden').val(selectedBreedId);
              });

          } catch (error) {
              console.error('Error fetching breeds:', error);
              const errorItem = document.createElement('li');
              errorItem.innerHTML = '<a class="dropdown-item disabled" href="#">Error loading breeds</a>';
              breedDropdownMenu.appendChild(errorItem);
          }
      }

      // Override original filterBreeds to use the custom dropdown
      window.filterBreeds = function(type, btn) {
          // Highlight selected button
          document.getElementById('pet_type').value = type;
          document.querySelectorAll('.btn-pet').forEach(b => b.classList.remove('selected'));
          btn.classList.add('selected');

          // Fetch and populate breeds for the custom dropdown
          fetchAndPopulateBreeds(type);

          // Update displayed breed name and hidden ID with a specific placeholder
          $('#breedDropdown').val(`-- Select ${type} breeds --`);
          $('#breed_id_hidden').val('');
      };

      // Event listener for when the addPetModal is shown
      $('#addPetModal').on('shown.bs.modal', function () {
          const dogBtn = document.querySelector('.btn-pet[onclick*="Dog"]');
          if (dogBtn) {
              filterBreeds('Dog', dogBtn);
          }
          // Initialize gender selection to Male if none selected
          const maleBtn = document.getElementById('male');
          if (maleBtn) {
              maleBtn.checked = true; // Set checked to true for the male radio button
          }
      });

      // Handle gender button clicks
      $('.btn-group input[name="gender"]').on('click', function() {
          // No need to manually toggle 'selected' class as btn-check handles it
      });

      // Handle weight selection for the new dropdown
      $('#weightDropdownMenu').on('click', '.dropdown-item', function(e) {
          e.preventDefault();
          const selectedWeight = $(this).data('weight');
          $('#weightDropdown').val(selectedWeight + ' kg');
          $('#weight_hidden').val(selectedWeight);

          let breedSize = '';
          if (selectedWeight <= 10) {
              breedSize = 'Small';
          } else if (selectedWeight <= 20) {
              breedSize = 'Medium';
          } else if (selectedWeight <= 35) {
              breedSize = 'Large';
          } else {
              breedSize = 'X Large';
          }
          $('#size').val(breedSize);
      });

      // Submit addpet form
      const addPetForm = document.getElementById('addPetForm');
      if (addPetForm) {
        addPetForm.addEventListener('submit', function (ev) {
          ev.preventDefault();
          const formData = new FormData(this);
          fetch('add_pet_process.php', { method: 'POST', body: formData })
            .then(async res => {
              if (!res.ok) {
                const txt = await res.text();
                throw new Error('Server returned ' + res.status + ': ' + txt);
              }
              return safeJsonResponse(res);
            })
            .then(data => {
              if (data.success) {
                const container = document.getElementById('petContainer');
                const card = document.createElement('div');
                card.className = 'col-md-3 mb-4';
                card.innerHTML = `
                  <div class="card">
                    <img src="${data.photo}" class="card-img-top" alt="Pet Photo">
                    <div class="card-body text-center"><h5 class="card-title">${data.name}</h5></div>
                  </div>`;
                container.appendChild(card);
                $('#addPetModal').modal('hide');
                addPetForm.reset();
                const preview = document.getElementById('petPhotoPreview');
                if (preview) preview.style.display = 'none';
              } else {
                alert("Failed to save pet: " + (data.error || 'unknown error'));
                console.error('Server JSON response:', data);
              }
            })
            .catch(err => {
              alert("Something went wrong: " + err.message);
              console.error(err);
            });
        });
      }

      // Load pets
      async function loadPets() {
        try {
          const res = await fetch('get_pets.php');
          if (!res.ok) {
            const txt = await res.text();
            throw new Error('Failed to load pets: ' + res.status + ' ' + txt);
          }
          const pets = await safeJsonResponse(res);
          const container = document.getElementById('petContainer');
          container.innerHTML = '';
          (pets || []).forEach(pet => {
            const card = document.createElement('div');
            card.className = 'col-md-3 mb-4';
            card.innerHTML = `
              <div class="card">
                <img src="${pet.photo}" class="card-img-top" alt="Pet Photo">
                <div class="card-body text-center"><h5 class="card-title">${pet.name}</h5></div>
              </div>`;
            container.appendChild(card);
          });
        } catch (err) {
          console.error('Error loading pets:', err);
        }
      }

      // Close the weight dropdown when clicking outside
      window.addEventListener('click', function(e) {
        const wrapper = document.querySelector('.custom-select-wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
          const options = document.getElementById('weightOptions');
          if (options) options.style.display = 'none';
        }
      });

      // Kick off
      loadPets();
    })();
  </script>

</body>
</html>
