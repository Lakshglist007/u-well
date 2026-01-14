<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>U-Well Health Care Solutions</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/img/favicon.png') }}">
</head>
<body>
    <!-- Header Section -->
    <header class="header fixed-top">
        <!-- Top Purple Section -->
        <div class="header-top">
            <div class="container-fluid">
                <div class="d-flex justify-content-end align-items-center">
                    <div class="header-contact d-flex align-items-center">
                        <span class="contact-info me-2"><a href="mailto:uwellhealthcare@gmail.com" class="text-white text-decoration-none">uwellhealthcare@gmail.com</a></span>
                        <span class="separator me-2">|</span>
                        <div class="social-icons-header d-flex">
                            <a href="https://www.facebook.com/profile.php?id=61585543396207" class="social-icon-header facebook me-1" target="_blank">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://www.instagram.com/uwell.health/" class="social-icon-header instagram me-1" target="_blank">
                                <i class="bi bi-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bootstrap Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
            <div class="container-fluid">
                <!-- Logo Section -->
                <a class="navbar-brand d-flex align-items-center" href="index.html">
                    <div class="logo-circle me-3">
                        <span class="logo-text">U</span>
                    </div>
                    <div class="company-name">
                        <div class="company-main">U-Well</div>
                        <div class="company-sub">Health Care Solutions</div>
                    </div>
                </a>
                
                <!-- Mobile Toggle Button -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ url('/') }}#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}#about">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}#qualifications">Our Qualifications</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}#courses">Courses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}#events">Events</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}#contact">Contact</a>
                        </li>
                    </ul>

                    <!-- Enquiry Button -->
                    <a href="{{ url('/') }}#contact" class="btn enquiry-btn ms-lg-3">
                        ENQUIRY NOW
                    </a>
                </div>

            </div>
        </nav>
    </header>

  @yield('content')

  



    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="container text-center">
                <!-- Social Media Icons -->
                <div class="social-media mb-4">
                    <div class="social-icons d-flex justify-content-center gap-3">
                        <a href="https://www.facebook.com/profile.php?id=61585543396207" class="social-icon" target="_blank">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/uwell.health/" class="social-icon" target="_blank">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Navigation Links -->
                <div class="footer-nav mb-4">
                    <nav class="footer-navigation d-flex justify-content-center flex-wrap gap-4">
                        <a href="{{ url('/') }}#home">Home</a>
                        <a href="{{ url('/') }}#about">About</a>
                        <a href="{{ url('/') }}#courses">Courses</a>
                        <a href="{{ url('/') }}#qualifications">Qualifications</a>
                        <a href="{{ url('/') }}#events">Events</a>
                        <a href="{{ url('/') }}#contact">Contact Us</a>
                    </nav>

                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container text-center">
                <p class="copyright">© Copyright 2025 . All Rights Reserved | Designed by <a href="https://www.glistenit.com/" target="_blank" style="color: white;">Glisten IT</a></p>
            </div>
        </div>
    </footer>

    <!-- Dr. Rose Jibu Popup Modal -->
    <div id="drRoseModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">About Dr. Rose Jibu</h2>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="doctor-info">
                    <h3>Educational Background</h3>
                    <ul class="specialization-list">
                        <li><i class="bi bi-check-circle"></i>Doctorate in Nursing Practice (DNP) – Molloy University, USA</li>
                        <li><i class="bi bi-check-circle"></i>Master’s in Child Health Nursing – Stony Brook University, USA</li>
                        <li><i class="bi bi-check-circle"></i>20+ years of clinical & educational practice</li>
                        <li><i class="bi bi-check-circle"></i>ANCC Certified Healthcare Educator</li>
                        <li><i class="bi bi-check-circle"></i>IACET Certified Educational Program Designer</li>                        
                    </ul>
                   
                    <h3>U-well health Coaches are specialized in : </h3>
                    <ul class="specialization-list">
                        <li><i class="bi bi-check-circle"></i> Health coaching and education</li>
                        <li><i class="bi bi-check-circle"></i> Professional development</li>
                        <li><i class="bi bi-check-circle"></i> Nutrition and weight management</li>
                        <li><i class="bi bi-check-circle"></i> Pre and post natal care</li>
                        <li><i class="bi bi-check-circle"></i> Child health,Newborn care</li>
                        <li><i class="bi bi-check-circle"></i> Geriatric  wellness</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="{{ asset('frontend/js/script.js') }}"></script>

</body>
</html>

