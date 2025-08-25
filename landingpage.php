<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Sniff and Licks </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/logo2.png">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Eye Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- CSS here -->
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
</head>

<body>
    <!-- Preloader Start -->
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
    <!-- Preloader Start -->
    <header>
        <!--? Header Start -->
        <div class="header-area header-transparent">
            <div class="main-header header-sticky">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <!-- Logo -->
                        <div class="col-xl-2 col-lg-2 col-md-1">
                            <div class="logo">
                                <a href="index.html"><img src="assets/img/logo/logo.png" alt=""></a>
                            </div>
                        </div>
                        <div class="col-xl-10 col-lg-10 col-md-10">
                            <div class="menu-main d-flex align-items-center justify-content-end">
                                <!-- Main-menu -->
                                <div class="main-menu f-right d-none d-lg-block">
                                    <nav> 
                                        <ul id="navigation">
                                            <li><a href="#home">Home</a></li>
                                            <li><a href="#team">Our Team</a></li>
                                            <li><a href="#sss">Services</a></li>
                                            <li><a href="#contact">Contact</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>   
                        <!-- Mobile Menu -->
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->
    </header>
    <main> 
        <!--? Slider Area Start-->
        <div class="slider-area mb-5" id="home">
            <div class="slider-active dot-style">
                <!-- Slider Single -->
                <div class="single-slider d-flex align-items-center slider-height">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-xl-7 col-lg-8 col-md-10 ">
                                <div class="hero__caption">
                                    <h1 data-animation="fadeInUp" data-delay=".3s">Welcome to <br> Sniffs and Licks</h1>
                                    <h3 data-animation="fadeInUp" data-delay=".3s">We Care Your Pets.</h3>
                                  
                                    <!-- Login Form Directly in Hero Section -->
                                    <div class="hero-login-form mt-4 justify-content-center">
                                        <div class="bg-white rounded-3 shadow-lg p-4" style="max-width: 400px;">
                                            <div class="text-center mb-3">
                                                <i class="fas fa-user-circle fa-2x mb-2" id="icon1"></i>
                                                <h5 class="fw-bold text-dark mb-1">Welcome Back</h5>
                                                <h5 class="fw-bold small muted">Sign in to your account</h5>
                                                
                                            </div>
                                            <style>
                                                #icon1,#icon2,#icon3{
                                                    color: teal;
                                                }
                                            </style>
                                            <form action="login.php" method="POST">
                                                <!-- Username -->
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold text-dark small">
                                                        <i class="fas fa-user me-2" id="icon2"></i>Username
                                                    </label>
                                                    <input type="text" name="username" class="form-control form-control-sm border-2" 
                                                           placeholder="Enter your username" required>
                                                </div>

                                                <!-- Password -->
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold text-dark small">
                                                        <i class="fas fa-lock me-2 "id="icon3"></i>Password
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="password" name="password" class="form-control form-control-sm border-2" 
                                                               placeholder="Enter your password" required>
                                                        <button class="rounded px-2" type="button" id="togglePassword" style="font-size: 12px; padding: 4px 8px;">
                                                            <i class="fas fa-eye" id="eyeIcon" style="font-size: 12px;"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Remember Me & Forgot Password -->
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="rememberMe">
                                                        <label class="form-check-label text-muted small" for="rememberMe">
                                                            Remember me
                                                        </label>
                                                    </div>
                                                    <h3 href="#" class="text-primary text-decoration-none fw-semibold small">Forgot?</h3>
                                                </div>

                                                <!-- Login Button -->
                                                <div  id="reg" class="d-grid mb-3 ">
                                                    <button type="submit"class="rounded-5 fw-bold py-2" id="reg">
                                                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                                    </button>
                                                </div>
<style>
    #togglePassword{
        background-color: transparent;
        color: teal;
    }
    #reg {
        background-color: teal;
        border-radius: 50px;
        transition: background-color 0.3s ease;
    }

    #reg:hover {
        background-color: #023b3bff;
        border-radius: 50px;
        transition: background-color 0.3s ease;
    }

    #reg:focus {
        background-color: #023b3bff;
        border-radius: 50px;
        transition: background-color 0.3s ease;
    }

</style>
                                                <!-- Sign Up Link -->
                                                <div class="text-center justify-content-center">
                                                <h3 class="text-muted small mb-0"> Don't have an account?</h3>
    <a href="#" id="sign" class=" fw-bold text-decoration-none" data-bs-toggle="modal" data-toggle="modal" data-bs-target="#registerModal" data-target="#registerModal">Sign up here</a>

                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>   
            </div>
        </div>
        <!-- Slider Area End -->
        
        <style>
            
             #sign {
        color: teal;
       
    }
     #sign:hover {
        color: #023b3bff;
     }

            html { scroll-behavior: smooth; }
            
            /* Compact Header Styles */
            .header-area { padding: 0; }
            .main-header { padding: 8px 0; min-height: auto; }
            .logo img { max-height: 40px; width: auto; }
            .main-menu ul li { margin: 0 15px; }
            .main-menu ul li a { padding: 8px 0; font-size: 14px; }
            .header-sticky.sticky { padding: 5px 0; }
            
            /* Reduce container padding */
            .header-area .container-fluid { padding-left: 15px; padding-right: 15px; }
            
            /* Mobile menu adjustments */
            .mobile_menu { padding: 5px 0; }
            
            /* Login form styles */
            .hero-login-form .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
            .hero-login-form .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 8px; }
            
            /* Footer styles */
            .footer-area { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); }
            .footer-register-form .form-control, .footer-register-form .form-select { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); color: white; border-radius: 8px; }
            .footer-register-form .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 8px; }
            
            /* Responsive header adjustments */
            @media (max-width: 991px) {
                .main-header { padding: 5px 0; }
                .logo img { max-height: 35px; }
            }
            
            @media (max-width: 767px) {
                .main-header { padding: 3px 0; }
                .logo img { max-height: 30px; }
            }
        </style>

        <!--? Our Services Start -->
        <div id="sss" class="our-services section-padding-30">
            <div class="container">
                <div class="row justify-content-sm-center">
                    <div class="cl-xl-7 col-lg-8 col-md-10">
                        <!-- Section Tittle -->
                        <div class="section-tittle text-center mb-70">
                            <span>Our Professional Services</span>
                            <h2>Best Pet Care Services</h2>
                        </div> 
                    </div>
                </div>
                <div class="row">
                    <div class=" col-lg-4 col-md-6 col-sm-6">
                        <div class="single-services text-center mb-30">
                            <div class="services-ion">
                                <span class="flaticon-animal-kingdom"></span>
                            </div>
                            <div class="services-cap">
                                <h5><a href="#">Pet Boarding</a></h5>
                                <p>consectetur adipiscing elit, serfd dgo eiusmod tempor incididunt ut ore et dolore magna aliqua.</p>
                            </div>
                        </div>
                    </div>
                    <div class=" col-lg-4 col-md-6 col-sm-6">
                        <div class="single-services text-center mb-30">
                            <div class="services-ion">
                                <span class="flaticon-animals"></span>
                            </div>
                            <div class="services-cap">
                                <h5><a href="#">Pet Treatment</a></h5>
                                <p>consectetur adipiscing elit, serfd dgo eiusmod tempor incididunt ut ore et dolore magna aliqua.</p>
                            </div>
                        </div>
                    </div>
                    <div class=" col-lg-4 col-md-6 col-sm-6">
                        <div class="single-services text-center mb-30">
                            <div class="services-ion">
                                <span class="flaticon-animals-1"></span>
                            </div>
                            <div class="services-cap">
                                <h5><a href="#">Vaccinations</a></h5>
                                <p>consectetur adipiscing elit, serfd dgo eiusmod tempor incididunt ut ore et dolore magna aliqua.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Services End -->

        <!-- 10 THINGS START-->
        <div class="container mt-5">
            <h2 class="text-center mb-4">10 THINGS YOUR DOG WOULD TELL YOU...</h2>
            <table class="table table-striped shadow ">
                <thead class="table-dark">
                
                </thead>
                <tbody>
                    <tr><td>1</td><td>My life is like to last 10-15 years. Any separation from you will be painful: remember that before you get me.</td></tr>
                    <tr><td>2</td><td>Give me time to understand what you want of me.</td></tr>
                    <tr><td>3</td><td>Place your trust in me - it is crucial to my well being.</td></tr>
                    <tr><td>4</td><td>Do not be angry of me for long, and do not lock me up as a punishment.</td></tr>
                    <tr><td>5</td><td>You have your work, your entertainment, and your friends. I only have you.</td></tr>
                    <tr><td>6</td><td>Talk to me sometimes. Even if I don't understand your words. I understand your voice when it is speaking to me.</td></tr>
                    <tr><td>7</td><td>Be aware that however you treat me, I will never forget.</td></tr>
                    <tr><td>8</td><td>Remember before you hit me that I have teeth that could easily hurt you, but I choose not to bite you because I love you.</td></tr>
                    <tr><td>9</td><td>Before you scold me for being uncooperative, obstinate or lazy, ask yourself if something might be bothering me. Perhaps I might not be getting the right food, or I have been out too long, or my heart is getting too old and weak.</td></tr>
                    <tr><td>10</td><td>Go with me on difficult journeys. Never say: “I can’t bear to watch” or “Let it happen in my absence.” Everything is easier for me if you are there. Remember I love you.</td></tr>
                </tbody>
            </table>
        </div>
        <!-- 10 THINGS END-->

        <!--? Gallery Area Start -->
        <div class="gallery-area section-padding30">
            <div class="container fix">
                <div class="row justify-content-sm-center">
                    <div class="cl-xl-7 col-lg-8 col-md-10">
                        <!-- Section Tittle -->
                        <div class="section-tittle text-center mb-70">
                            <span>Our Recent Photos</span>
                            <h2>Pets Photo Gallery</h2>
                        </div> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="single-gallery mb-30">
                            <!-- <a href="assets/img/gallery/gallery1.png" class="img-pop-up">View Project</a> -->
                            <div class="gallery-img size-img" style="background-image: url(assets/img/gallery/gallery1.png);"></div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-6">
                        <div class="single-gallery mb-30">
                            <div class="gallery-img size-img" style="background-image: url(assets/img/gallery/gallery2.png);"></div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-6">
                        <div class="single-gallery mb-30">
                            <div class="gallery-img size-img" style="background-image: url(assets/img/gallery/gallery3.png);"></div>
                        </div>
                    </div>
                    <div class="col-lg-4  col-md-6 col-sm-6">
                        <div class="single-gallery mb-30">
                            <div class="gallery-img size-img" style="background-image: url(assets/img/gallery/gallery4.png);"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Gallery Area End -->
        <!--? Team Start -->
        <div id="team" class="team-area section-padding30">
            <div class="container">
                <div class="row justify-content-sm-center">
                    <div class="cl-xl-7 col-lg-8 col-md-10">
                        <!-- Section Tittle -->
                        <div class="section-tittle text-center mb-70">
                            <span>Our Professional members </span>
                            <h2 >Our Team Members</h2>
                        </div> 
                    </div>
                </div>
                <div class="row" >
                    <!-- single Tem -->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="assets/img/gallery/team1.png" alt="">
                            </div>
                            <div class="team-caption">
                                <span>Mike Janathon</span>
                                <h3><a href="#">Doctor</a></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="assets/img/gallery/team2.png" alt="">
                            </div>
                            <div class="team-caption">
                                <span>Mike J Smith</span>
                                <h3><a href="#">Doctor</a></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="assets/img/gallery/team3.png" alt="">
                            </div>
                            <div class="team-caption">
                                <span>Pule W Smith</span>
                                <h3><a href="#">Doctor</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Team End -->
    
        <!--? contact-animal-owner Start -->
        <div  id="contact" class="contact-animal-owner section-bg" data-background="assets/img/gallery/section_bg04.png">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="contact_text text-center">
                            <div class="section_title text-center">
                                <h3>Any time you can call us!</h3>
                                <p>Because we know that even the best technology is only as good as the people behind it. 24/7 tech support.</p>
                            </div>
                            <div class="contact_btn d-flex align-items-center justify-content-center">
                                
                                <p><a href="#">Contact Us +63 965 553 6159</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- contact-animal-owner End -->
    </main>
    <footer class="bg-dark text-white">
        <!-- Footer Start-->
        <div class="footer-area footer-padding pt-5 pb-3">
            <div class="container">
                <div class="row">
                    <!-- Company Info -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-logo mb-25">
                            <a href="index.html"><img src="assets/img/logo/logo2_footer.png" alt="Sniff and Licks"></a>
                        </div>
                        <div class="footer-tittle">
                            <div class="footer-pera">
                                <p class="text-light">We care for your pets with love and professional expertise. Your trusted partner in pet care services.</p>
                            </div>
                        </div>
                        <div class="footer-social mt-4">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <div class="footer-tittle">
                            <h4 class="text-white mb-4">Quick Links</h4>
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="#" class="text-light text-decoration-none">Home</a></li>
                                <li class="mb-2"><a href="#" class="text-light text-decoration-none">About Us</a></li>
                                <li class="mb-2"><a href="#" class="text-light text-decoration-none">Services</a></li>
                                <li class="mb-2"><a href="#" class="text-light text-decoration-none">Gallery</a></li>
                                <li class="mb-2"><a href="#" class="text-light text-decoration-none">Contact</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="footer-tittle">
                            <h4 class="text-white mb-4">Contact Info</h4>
                            <div class="footer-pera text-light">
                                <p class="mb-2 text-light"><i class="fas fa-map-marker-alt me-2 text-primary"></i>44 Maxlen Bldg. Maharlika Highway</p>
                                <p class="mb-2 text-light"><i class="fas fa-phone me-2 text-primary"></i>+63 965 553 6159</p>
                                <p class="mb-2 text-light"><i class="fas fa-envelope me-2 text-primary"></i>sniffandlicks@gmail.com</p>
                                <p class="mb-2 text-light"><i class="fas fa-clock me-2 text-primary"></i>24/7 Emergency Service</p>
                            </div>
                        </div>
                    </div>

                    <!-- Create Account (opens modal) -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="footer-tittle">
                            <h4 class="text-white mb-4">Create Account</h4>
                            <button class="btn  btn-sm " data-bs-toggle="modal" data-toggle="modal" data-bs-target="#registerModal" data-target="#registerModal">
                                <i class="fas fa-user-plus me-2"></i>Sign Up
                            </button>
                        </div>
                    </div>

<!-- Registration Modal -->
                <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                    <form action="register.php" method="POST" class="modal-register-form">
                        <input type="hidden" name="register" value="1">
                        <div class="modal-header " style="background: linear-gradient(135deg,  #008080 0%, #20c997 100%);
                        color: #fff; font-weight: bold;">
                        <h5 class="modal-title text-light" id="registerModalLabel">Create Account</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                        <div class="mb-2">
                            <small class="text-muted fw-semibold">Personal Information</small>
                            </div>

                            <div class="row mb-3">
                            <div class="col-md-6">
                                <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                            </div>
                            </div>

                            <div class="mb-3">
                            <input type="number" name="phone_number" class="form-control" placeholder="Phone Number" required>
                            </div>

                            <div class="mb-3">
                            <textarea name="address" class="form-control" rows="2" placeholder="Address" required></textarea>
                            </div>


                        <div class="border-top my-3"></div>
                        <div class="mb-2"><small class="text-muted fw-semibold">Account Details</small></div>
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
                        </div>
                        </div>
                        <div class="modal-footer">
                        <button type="button" id="regbutton-cancel" class="modal-footer-btn p-2 px-4 me-3" 
                        data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="regbutton-signup" name="register" class="modal-footer-btn p-2 px-4">
                        Sign Up</button>
                        <input type="hidden" name="role" value="client">
                        </div>
                    </form>
                    </div>
                </div>
                </div>
        <style>
            #regbutton-cancel, #regbutton-signup {
                background: linear-gradient(135deg, #20c997 0%, #008080 100%);
                border: none;
                border-radius: 40px;
                color: #fff;
                font-weight: bold;
                transition: background-color 0.3s ease;
            }

            #regbutton-cancel:hover, #regbutton-signup:hover {
                background: linear-gradient(135deg, #008080 0%, #006666 100%); /* Darker gradient on hover */
                color: rgb(248, 248, 248);
                border: auto;
            }
        
            html { 
                scroll-behavior: smooth; 
            }

            /* Center all hero-login text (except input fields) */
            .hero-login-form, 
            .hero-login-form .text-center, 
            .hero-login-form h5, 
            .hero-login-form p { 
                text-align: center; 
            }

            /* Input focus effect (teal glow) */
            .hero-login-form .form-control:focus { 
            border-color: #008080; box-shadow: 0 0 0 0.2rem rgba(0,128,128,.25);
                box-shadow: 0 0 0 0.2rem rgba(0, 128, 128, 0.25); 
            }

            /* Login button with teal gradient */
            .hero-login-form .btn-primary { 
                background:blue ; 
                border: none; 
                border-radius: 10px; 
                color: #fff;
                font-weight: bold;
            }

            /* Footer background darker teal gradient */
            .footer-area { 
                background: linear-gradient(135deg, #004d4d 0%, #006666 100%); 
                text-align: center; /* center footer text */
            }

            /* Footer form input style */
            .footer-register-form .form-control, 
            .footer-register-form .form-select { 
                background: rgba(255, 255, 255, 0.1); 
                border: 1px solid rgba(255, 255, 255, 0.2); 
                color: white; 
                border-radius: 8px; 
            }

            /* Footer button with teal gradient */
            .footer-register-form .btn-primary { 
                background: linear-gradient(135deg, #20c997 0%, #008080 100%); 
                border: none; 
                border-radius: 8px; 
                color: #fff;
                font-weight: bold;
            }

    
        </style>

        <style>
            /* Custom styles for the message modal */
            #messageModal .modal-dialog {
                max-width: 400px; /* Smaller width for confirmation */
            }

            #messageModal .modal-content {
                border-radius: 15px; /* Rounded corners */
                overflow: hidden;
            }

            #messageModal .modal-header {
                padding: 15px 20px; /* Adjust padding */
                border-bottom: none;
            }

            #messageModal .modal-title {
                font-size: 1.25rem;
                color: white; /* Ensure title is white */
            }

            #messageModal .modal-body {
                color: #000000; 
                padding: 20px;
                text-align: center; 
                font-size: 1rem;
                z-index: 1050; 
                opacity: 1;
            }

            #messageModal .modal-footer {
                border-top: none;
                padding: 5px 10px 10px; 
                justify-content: end; 
            }

            #messageModal .btn-secondary {
                background-color:rgb(100, 89, 89); 
                border-radius: 10px;
                padding: 2px 10px;
            }
        </style>

        <!-- Message Modal -->
        <div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header" style="background: linear-gradient(135deg,  #008080 0%, #20c997 100%); color: #fff; font-weight: bold;">
                        <h5 class="modal-title text-light" id="messageModalLabel">Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="messageModalBody">
                        <!-- Message will be inserted here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class=" btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom-area">
            <div class="container">
                <div class="footer-border">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-xl-10 col-lg-10">
                            <div class="footer-copy-right">
                                <p class="text-center text-light mb-0">Copyright &copy; 2024 Sniff and Licks. All rights reserved.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End-->
    </footer>
    <!-- Scroll Up -->
    <div id="back-top" >
        <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
    </div>

    <!-- JS here -->
    
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <!-- Jquery, Popper, Bootstrap -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <!-- Jquery Mobile Menu -->
    <script src="./assets/js/jquery.slicknav.min.js"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <!-- One Page, Animated-HeadLin -->
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>

    <!-- Nice-select, sticky -->
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    
    <!-- contact js -->
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
    
    <!-- Jquery Plugins, main Jquery -->	
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>



        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Custom Login Form JavaScript -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // If redirected from registration, show success or errors
                const params = new URLSearchParams(window.location.search);
                if (params.get('registered') === '1') {
                    showMessageModal('Registration successful! Please log in.', 'Success');
                }
                const err = params.get('register_error');
                if (err) {
                    const messages = {
                        missing: 'Please fill in all required fields.',
                        invalid_email: 'Please enter a valid email address.',
                        password_mismatch: 'Passwords do not match.',
                        duplicate: 'Email or username already exists.',
                        db: 'Unable to create account. Please try again.'
                    };
                    showMessageModal(messages[err] || 'Unable to create account.', 'Error');
                }
                // Password toggle functionality
                const togglePassword = document.getElementById('togglePassword');
                const passwordInput = document.querySelector('input[name="password"]');
                const eyeIcon = document.getElementById('eyeIcon');
                
                if (togglePassword && passwordInput && eyeIcon) {
                    togglePassword.addEventListener('click', function() {
                        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                        passwordInput.setAttribute('type', type);
                        
                        // Toggle eye icon
                        if (type === 'password') {
                            eyeIcon.classList.remove('fa-eye-slash');
                            eyeIcon.classList.add('fa-eye');
                        } else {
                            eyeIcon.classList.remove('fa-eye');
                            eyeIcon.classList.add('fa-eye-slash');
                        }
                    });
                }

                // Form validation and enhancement for direct login form
                const loginForm = document.querySelector('.hero-login-form form');
                if (loginForm) {
                    loginForm.addEventListener('submit', function(e) {
                        const username = this.querySelector('input[name="username"]').value.trim();
                        const password = this.querySelector('input[name="password"]').value.trim();
                        
                        if (!username || !password) {
                            e.preventDefault();
                            showMessageModal('Please fill in all required fields.', 'Error');
                            return false;
                        }
                        
                        // Add loading state to submit button
                        const submitBtn = this.querySelector('button[type="submit"]');
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing In...';
                        submitBtn.disabled = true;
                    });
                }

               // Form validation for register modal form
const registerForm = document.querySelector('.modal-register-form');
if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
            }
        });

        // Validate phone number (numbers only)
        const phoneInput = this.querySelector('input[name="phone_number"]');
        if (phoneInput && !/^[0-9]+$/.test(phoneInput.value.trim())) {
            isValid = false;
            phoneInput.classList.add('is-invalid');
            showMessageModal('Phone number must contain numbers only.', 'Error');
            e.preventDefault();
            return false;
        } else if (phoneInput) {
            phoneInput.classList.remove('is-invalid');
        }

        // Validate password length
        const pw = this.querySelector('input[name="password"]').value;
        if (pw.length < 8) {
            isValid = false;
            this.querySelector('input[name="password"]').classList.add('is-invalid');
            showMessageModal('Password must be at least 8 characters long.', 'Error');
            e.preventDefault();
            return false;
        } else {
            this.querySelector('input[name="password"]').classList.remove('is-invalid');
        }

        // verify password match
        const cpw = this.querySelector('input[name="confirm_password"]').value;
        if (pw !== cpw) {
            e.preventDefault();
            showMessageModal('Passwords do not match.', 'Error');
            return false;
        }

        if (!isValid) {
            e.preventDefault();
            showMessageModal('Please fill in all required fields.', 'Error');
            return false;
        }

        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
            submitBtn.disabled = true;
        }
    });
}
                // Enhanced input focus effects
                const formInputs = document.querySelectorAll('.form-control');
                formInputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        this.parentElement.classList.add('focused');
                    });
                    
                    input.addEventListener('blur', function() {
                        this.parentElement.classList.remove('focused');
                    });
                });

                // Remember me functionality
                const rememberMe = document.getElementById('rememberMe');
                if (rememberMe) {
                    // Check if there's a saved preference
                    const savedPreference = localStorage.getItem('rememberMe');
                    if (savedPreference === 'true') {
                        rememberMe.checked = true;
                    }
                    
                    rememberMe.addEventListener('change', function() {
                        localStorage.setItem('rememberMe', this.checked);
                    });
                }

                function showMessageModal(message, title = 'Message') {
                    const messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
                    const modalHeader = document.querySelector('#messageModal .modal-header');
                    const modalTitle = document.getElementById('messageModalLabel');
                    const modalBody = document.getElementById('messageModalBody');

                    modalTitle.innerHTML = title;
                    modalBody.innerHTML = message;

                    if (title === 'Error') {
                        modalHeader.style.background = 'linear-gradient(135deg, #dc3545 0%, #a71d2a 100%)';
                    } else if (title === 'Success') {
                        modalHeader.style.background = 'linear-gradient(135deg, #008080 0%, #20c997 100%)';
                    } else {
                        modalHeader.style.background = 'linear-gradient(135deg, #008080 0%, #20c997 100%)'; // Default
                    }
                    
                    messageModal.show();
                }
            });
        </script>

    </body>
</html>
