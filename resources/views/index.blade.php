@extends('components')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="hero position-relative">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="hero-background d-flex align-items-center">
                        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-8 col-xl-8">
                                    <div class="hero-content position-relative">
                                        <h1 class="hero-title fw-bold text-white mb-4">
                                            Empowering Health and Wellness at Every Stage of Life.
                                        </h1>
                                        <p class="hero-description lead text-white mb-4">
                                            From newborn care to retirement wellness — expert consultations, education, and support for every age.
                                        </p>
                                        <img src="{{asset('frontend/img/index.html#courses')}}" class="btn learn-more-btn btn-lg">EXPLORE COURSES</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="hero-background d-flex align-items-center">
                        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-8 col-xl-8">
                                    <div class="hero-content position-relative">
                                        <h1 class="hero-title fw-bold text-white mb-4">
                                            Professional Healthcare Education & Training
                                        </h1>
                                        <p class="hero-description lead text-white mb-4">
                                            Comprehensive courses in BLS, First Aid, and specialized healthcare training programs.
                                        </p>
                                        <a href="index.html#courses" class="btn learn-more-btn btn-lg">EXPLORE COURSES</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <!-- <div class="carousel-item">
                    <div class="hero-background d-flex align-items-center">
                        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-10 col-xl-10">
                                    <div class="hero-content position-relative">
                                        <h1 class="hero-title display-4 fw-bold text-white mb-4">
                                            Global Admission Support & Career Guidance
                                        </h1>
                                        <p class="hero-description lead text-white mb-4">
                                            Your pathway to international healthcare career success with expert guidance and support.
                                        </p>
                                        <button class="btn learn-more-btn btn-lg">GET STARTED</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
            
            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            
            <!-- Carousel Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <!-- <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button> -->
            </div>
        </div>
    </section>



    <!-- Services Section -->
    <section class="services py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto mb-3">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <h5 class="service-title fw-semibold mb-2">20+ Years of Expertise</h5>
                        <p class="service-description">Over 20 years of professional experience and trusted service.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto mb-3">
                            <i class="bi bi-chat-heart"></i>
                        </div>
                        <h5 class="service-title fw-semibold mb-2">Holistic, Evidence-Based Care</h5>
                        <p class="service-description">Holistic care delivered through proven, evidence-based practices.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto mb-3">
                            <i class="bi bi-globe"></i>
                        </div>
                        <h5 class="service-title fw-semibold mb-2">International Qualifications</h5>
                        <p class="service-description">International clinical and educational qualifications.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto mb-3">
                            <i class="bi bi-heart"></i>
                        </div>
                        <h5 class="service-title fw-semibold mb-2">Confidential & Secure Consultations</h5>
                        <p class="service-description">Services tailored for individuals, families, and retired citizens.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- About Section -->
    <section id="about" class="about py-5">
        <div class="container">
            <div class="row mb-3">
                <div class="col-12 col-sm-6">
                    <h6 class="about-label text-warning fw-semibold mb-3">About U-Well</h6>
                    <h2 class="about-main-title fw-bold text-primary mb-0">Best Learning Platform that take you next level</h2>
                </div>
            </div>
            
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-image">
                        <img src="{{ asset('frontend/img/abt-img.jpg') }}" alt="Learning Platform" class="img-fluid rounded-3 shadow">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-text mb-4">
                        <p class="about-description fs-6 lh-lg text-dark">
                            U-Well Health Care Solutions is a multidisciplinary center offering personalized health assessments, consults, counseling, and education. Our mission is to provide accessible, high-quality health and wellness services to individuals and families across India through professional, evidence-based, and personalized care.
                            <br>
                            We believe in holistic, patient-centered care that empowers you to make informed decisions about your health and wellness journey.
                        </p>
                    </div>
                    
                    <div class="row g-4">
                        <div class="col-4">
                            <div class="feature-item text-center">
                                <div class="feature-icon trust d-flex align-items-center justify-content-center mx-auto mb-3">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h6 class="feature-title fw-semibold mb-2">Trust</h6>
                                <p class="feature-description small text-muted mb-0">Built on integrity and transparency</p>
                            </div>
                        </div>
                        
                        <div class="col-4">
                            <div class="feature-item text-center">
                                <div class="feature-icon care d-flex align-items-center justify-content-center mx-auto mb-3">
                                    <i class="bi bi-heart"></i>
                                </div>
                                <h6 class="feature-title fw-semibold mb-2">Care</h6>
                                <p class="feature-description small text-muted mb-0">Compassionate, personalized service</p>
                            </div>
                        </div>
                        
                        <div class="col-4">
                            <div class="feature-item text-center">
                                <div class="feature-icon expertise d-flex align-items-center justify-content-center mx-auto mb-3">
                                    <i class="bi bi-award"></i>
                                </div>
                                <h6 class="feature-title fw-semibold mb-2">Expertise</h6>
                                <p class="feature-description small text-muted mb-0">Experienced, certified professionals</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- Qualifications Section -->
    <section id="qualifications" class="qualifications">
        <div class="container">
            <h2 class="qualifications-title">Our Qualifications</h2>
            <p class="qualifications-description">Our team brings together the finest credentials and extensive experience in healthcare education and support.</p>
            
            <div class="qualifications-grid">
                <div class="qualification-card">
                    <div class="qualification-icon yellow">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <h3 class="qualification-title">Certified Healthcare Educators</h3>
                    <p class="qualification-text">Our team holds advanced certifications in healthcare education and training.</p>
                </div>
                
                <div class="qualification-card">
                    <div class="qualification-icon purple">
                        <i class="bi bi-people"></i>
                    </div>
                    <h3 class="qualification-title">Licensed Counselors & Nutrition Experts</h3>
                    <p class="qualification-text">Professional counseling and nutrition guidance from licensed specialists.</p>
                </div>
                
                <div class="qualification-card">
                    <div class="qualification-icon yellow">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <h3 class="qualification-title">Experienced BLS & First Aid Trainers</h3>
                    <p class="qualification-text">Certified instructors with years of emergency response training experience.</p>
                </div>
                
                <div class="qualification-card">
                    <div class="qualification-icon purple">
                        <i class="bi bi-globe"></i>
                    </div>
                    <h3 class="qualification-title">Global Admission Support Experts</h3>
                    <p class="qualification-text">Proven track record helping students achieve their healthcare career goals.</p>
                </div>
            </div>
        </div>
    </section>




    <!-- About Section -->
    <!-- <section id="about" class="about py-5">
        <div class="container">
            <div class="row mb-3">
                <div class="col-12 col-sm-6">
                    <h2 class="about-main-title fw-bold text-primary mb-0">Meet Dr. Rose Jibu</h2>
                </div>
            </div>
            
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-image">
                        <img src="images/learning-platform.png" alt="Learning Platform" class="img-fluid rounded-3 shadow">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-text mb-4">
                        <p class="about-description fs-6 lh-lg text-dark">
                            Doctorate in Nursing Practice (DNP), Molloy University, USA Master’s in child health nursing, Stony Brook University, USA 25+ years of experience in healthcare, wellness, and education ANCC & IACET certified healthcare educator and program designer
                            <br><br>
                            <button id="drRoseReadMore" class="btn learn-more-btn btn-lg" style="font-size: 14px; padding: 8px 20px;">Read More</button>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->


    <section id="about" class="about py-5" style="background-color: #f9f5f5;">
        <div class="container">            
            <div class="row ">                
                <div class="col-lg-12">
                    <div class="about-text mb-4">
                        <h2 class="about-main-title fw-bold text-primary mb-3 text-center">Meet Dr. Rose Jibu</h2>
                        <p class="about-description fs-6 lh-lg text-dark">
                            Doctorate in Nursing Practice (DNP), Molloy University, USA Master’s in child health nursing, Stony Brook University, USA 25+ years of experience in healthcare, wellness, and education ANCC & IACET certified healthcare educator and program designer
                        </p>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="doctor-info">                                         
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
    </section>





    <!-- Video Section -->
    <!-- <section class="video-section">
        <div class="video-background">
            <div class="video-overlay"></div>
            <div class="video-content">
                <div class="play-button-container">
                    <div class="play-button-circle">
                        <div class="play-triangle"></div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <div class="container-fluid section-img py-5 mb-5">
        <div class="container text-center py-5">
            <div class="row">
                <div class="col-sm-12 py-5">

                </div>
            </div>
        </div>
    </div>

    <!-- Courses Section -->
    <section id="courses" class="courses">
        <div class="container">
            <h2 class="courses-title">Our Courses & Health Programs</h2>
            <p class="courses-description">Empowering individuals, parents, and healthcare professionals with practical, life-changing training and guidance.</p>
            
            <div class="courses-grid">
                @forelse($courses as $course)
                    <div class="course-card">
                        <div class="course-image">
                            @if($course->image)
                                <img src="{{ asset($course->image) }}" alt="{{ $course->title }}" class="course-img">
                            @else
                                <img src="{{ asset('frontend/img/courses-background.png') }}" alt="{{ $course->title }}" class="course-img">
                            @endif
                            <div class="course-icon">
                                @if($course->icon)
                                    <i class="bi {{ $course->icon }}"></i>
                                @else
                                    <i class="bi bi-book"></i>
                                @endif
                            </div>
                        </div>
                        <div class="course-content">
                            <h3 class="course-title">{{ $course->title }}</h3>
                            <p class="course-text">{{ $course->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No courses available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <h2 class="testimonials-title">What Our Clients Say</h2>
            <p class="testimonials-description">Real stories from people whose lives we've touched with our care and expertise.</p>
            
            <div class="row testimonials-layout">
                <div class="col-sm-4">
                    <div class="testimonial-main">
                        <img src="{{ asset('frontend/img/testimonial-card.png') }}" alt="Healthcare consultation" class="testimonial-main-img">
                    </div>
                </div>
                
                <div class="col-sm-8">
                    <div class="testimonials-carousel-container">
                        <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                            <div class="carousel-inner">
                                @if($testimonials->count() > 0)
                                    @foreach($testimonials->chunk(2) as $index => $testimonialChunk)
                                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                            <div class="testimonials-cards d-flex">
                                                @foreach($testimonialChunk as $testimonial)
                                                    <div class="testimonial-card {{ !$loop->last ? 'me-3' : '' }}">
                                                        <div class="testimonial-header">
                                                            @if($testimonial->image)
                                                                <img src="{{ asset($testimonial->image) }}" alt="{{ $testimonial->name }}" class="testimonial-avatar">
                                                            @else
                                                                <img src="{{ asset('frontend/img/profile-icon.png') }}" alt="{{ $testimonial->name }}" class="testimonial-avatar">
                                                            @endif
                                                            <div class="testimonial-info">
                                                                <h4 class="testimonial-name">{{ $testimonial->name }}</h4>
                                                                <p class="testimonial-role">{{ $testimonial->role }}</p>
                                                            </div>
                                                            <div class="testimonial-quote-icon">
                                                                <i class="bi bi-quote"></i>
                                                            </div>
                                                        </div>
                                                        <p class="testimonial-text">"{{ $testimonial->testimonial }}"</p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="carousel-item active">
                                        <div class="testimonials-cards d-flex justify-content-center">
                                            <p class="text-muted">No testimonials available at the moment.</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        @if($testimonials->count() > 2)
                            <div class="testimonial-dots">
                                @foreach($testimonials->chunk(2) as $index => $chunk)
                                    <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="{{ $index }}" class="dot {{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blog" id="events">
        <div class="container">
            <h2 class="section-title">Latest From Our Blog</h2>
            <p class="section-description">Stay informed with our latest insights on health, wellness, and healthcare education.</p>
            
            <!-- Desktop Blog Layout -->
            <div id="blogCarousel" class="carousel slide d-none d-md-block" data-bs-ride="carousel" data-bs-interval="5000">
                <div class="carousel-inner">
                    @if($blogs->count() > 0)
                        @foreach($blogs->chunk(3) as $index => $blogChunk)
                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                <div class="row blog-cards">
                                    @foreach($blogChunk as $blog)
                                        <div class="col-md-4">
                                            <div class="blog-card">
                                                <div class="blog-card-image">
                                                    @if($blog->video_url)
                                                        @php
                                                            // Extract YouTube video ID from URL
                                                            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $blog->video_url, $matches);
                                                            $videoId = $matches[1] ?? null;
                                                        @endphp
                                                        @if($videoId)
                                                            <div class="ratio ratio-16x9">
                                                                <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                                                                        title="{{ $blog->heading }}"
                                                                        frameborder="0"
                                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                                        allowfullscreen
                                                                        class="blog-img">
                                                                </iframe>
                                                            </div>
                                                        @elseif($blog->image)
                                                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->heading }}" class="blog-img">
                                                        @else
                                                            <img src="{{ asset('frontend/img/courses-background.png') }}" alt="{{ $blog->heading }}" class="blog-img">
                                                        @endif
                                                    @elseif($blog->image)
                                                        <img src="{{ asset($blog->image) }}" alt="{{ $blog->heading }}" class="blog-img">
                                                    @else
                                                        <img src="{{ asset('frontend/img/courses-background.png') }}" alt="{{ $blog->heading }}" class="blog-img">
                                                    @endif
                                                </div>
                                                <div class="blog-card-content">
                                                    <h3 class="blog-card-title">{{ Str::limit($blog->heading, 50) }}</h3>
                                                    <p class="blog-card-description">{{ Str::limit(strip_tags($blog->description), 100) }}</p>
                                                    <a href="{{ route('blogs.view', $blog->id) }}" class="blog-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="carousel-item active">
                            <div class="row blog-cards">
                                <div class="col-12 text-center py-5">
                                    <p class="text-muted">No blogs available at the moment.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- <div class="carousel-item">
                        <div class="row blog-cards">
                            <div class="col-md-4">
                                <div class="blog-card">
                                    <div class="blog-card-image">
                                        <img src="images/courses-background.png" alt="Mental Health in Healthcare" class="blog-img">
                                    </div>
                                    <div class="blog-card-content">
                                        <h3 class="blog-card-title">Mental Health in Healthcare</h3>
                                        <p class="blog-card-description">Supporting mental wellness for healthcare professionals and patients alike.</p>
                                        <a href="#" class="blog-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="blog-card">
                                    <div class="blog-card-image">
                                        <img src="images/courses-background.png" alt="Emergency Response Best Practices" class="blog-img">
                                    </div>
                                    <div class="blog-card-content">
                                        <h3 class="blog-card-title">Emergency Response Best Practices</h3>
                                        <p class="blog-card-description">Key protocols and techniques for effective emergency medical response.</p>
                                        <a href="#" class="blog-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="blog-card">
                                    <div class="blog-card-image">
                                        <img src="images/courses-background.png" alt="Elderly Care Innovations" class="blog-img">
                                    </div>
                                    <div class="blog-card-content">
                                        <h3 class="blog-card-title">Elderly Care Innovations</h3>
                                        <p class="blog-card-description">Modern approaches to providing compassionate care for elderly patients.</p>
                                        <a href="blog-details.html" class="blog-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
                
                <!-- <div class="blog-dots d-none d-md-flex">
                    <button type="button" data-bs-target="#blogCarousel" data-bs-slide-to="0" class="dot active" aria-current="true"></button>
                    <button type="button" data-bs-target="#blogCarousel" data-bs-slide-to="1" class="dot"></button>
                </div> -->
            </div>
            
            <!-- Mobile Blog Carousel -->
            <div id="blogCarouselMobile" class="carousel slide d-md-none" data-bs-ride="carousel" data-bs-interval="4000" data-bs-touch="true">
                <div class="carousel-inner">
                    @if($blogs->count() > 0)
                        @foreach($blogs as $index => $blog)
                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                <div class="blog-card mx-auto">
                                    <div class="blog-card-image">
                                        @if($blog->image)
                                            <img src="{{ asset('uploads/blogs/' . $blog->image) }}" alt="{{ $blog->heading }}" class="blog-img">
                                        @else
                                            <img src="{{ asset('frontend/img/courses-background.png') }}" alt="{{ $blog->heading }}" class="blog-img">
                                        @endif
                                    </div>
                                    <div class="blog-card-content">
                                        <h3 class="blog-card-title">{{ Str::limit($blog->heading, 50) }}</h3>
                                        <p class="blog-card-description">{{ Str::limit(strip_tags($blog->description), 100) }}</p>
                                        <a href="{{ route('blogs.view', $blog->id) }}" class="blog-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="carousel-item active">
                            <div class="blog-card mx-auto">
                                <div class="blog-card-content text-center py-5">
                                    <p class="text-muted">No blogs available at the moment.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- <div class="carousel-item">
                        <div class="blog-card mx-auto">
                            <div class="blog-card-image">
                                <img src="images/courses-background.png" alt="Mental Health in Healthcare" class="blog-img">
                            </div>
                            <div class="blog-card-content">
                                <h3 class="blog-card-title">Mental Health in Healthcare</h3>
                                <p class="blog-card-description">Supporting mental wellness for healthcare professionals and patients alike.</p>
                                <a href="#" class="blog-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="carousel-item">
                        <div class="blog-card mx-auto">
                            <div class="blog-card-image">
                                <img src="images/courses-background.png" alt="Emergency Response Best Practices" class="blog-img">
                            </div>
                            <div class="blog-card-content">
                                <h3 class="blog-card-title">Emergency Response Best Practices</h3>
                                <p class="blog-card-description">Key protocols and techniques for effective emergency medical response.</p>
                                <a href="#" class="blog-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="carousel-item">
                        <div class="blog-card mx-auto">
                            <div class="blog-card-image">
                                <img src="images/courses-background.png" alt="Elderly Care Innovations" class="blog-img">
                            </div>
                            <div class="blog-card-content">
                                <h3 class="blog-card-title">Elderly Care Innovations</h3>
                                <p class="blog-card-description">Modern approaches to providing compassionate care for elderly patients.</p>
                                <a href="#" class="blog-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div> -->
                </div>
                
                <!-- Mobile Blog Navigation Dots -->
                <div class="blog-dots d-flex d-md-none">
                    @foreach($blogs as $index => $blog)
                        <button type="button" data-bs-target="#blogCarouselMobile" data-bs-slide-to="{{ $index }}" class="dot {{ $index == 0 ? 'active' : '' }}" {{ $index == 0 ? 'aria-current=true' : '' }}></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    
    <!-- Footer Top Start -->
    <div class="container-fluid footer-top py-4 mb-5">
        <div class="container text-center py-4">
            <div class="mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 900px;">
                <h1 class="text-white mb-4">Packages & Consultations</h1>
                <p class="text-white mb-3">We offer one-time consultations and customized service bundles. For pricing details, contact us via phone or email.</p>
                <a href="index.html#contact" class="btn learn-more-btn btn-lg" style="font-size: 15px; padding: 10px 15px;">CONTACT US</a>
            </div>
        </div>
    </div>
    <!-- Footer Top End -->



    <!-- Contact Section -->
    <section id="contact" class="contact py-5">
        <div class="contact-background">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-6">
                        <div class="contact-info">
                            <h2 class="contact-title display-5 fw-bold text-white mb-4">Get In Touch With Us</h2>
                            <p class="contact-description lead text-white mb-5">Have questions or ready to book a consultation? We're here to help. Let's collaborate and create something amazing!</p>
                            
                            <div class="contact-details">
                                <div class="contact-item d-flex align-items-start mb-4">
                                    <div class="contact-icon me-3">
                                        <div class="icon-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-geo-alt text-primary fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="contact-text">
                                        <h5 class="text-white fw-semibold mb-2">Location</h5>
                                        <p class="text-white mb-0">Airport Junction, Cochin International, Airport Rd, Athani, Kerala 683585, India</p>
                                    </div>
                                </div>
                                
                                <div class="contact-item d-flex align-items-start mb-4">
                                    <div class="contact-icon me-3">
                                        <div class="icon-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-envelope text-primary fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="contact-text">
                                        <h5 class="text-white fw-semibold mb-2">Email</h5>
                                        <p class="text-white mb-0"><a href="mailto:uwellhealthcare@gmail.com" class="text-white text-decoration-none" target="_blank">uwellhealthcare@gmail.com</a></p>
                                    </div>
                                </div>
                                
                                <div class="contact-item d-flex align-items-start mb-4">
                                    <div class="contact-icon me-3">
                                        <div class="icon-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-telephone text-primary fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="contact-text">
                                        <h5 class="text-white fw-semibold mb-2">Phone (What's App)</h5>
                                        <p class="text-white mb-0"><a href="tel:8137941967" class="text-white text-decoration-none" target="_blank">8137941967</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="contact-form bg-white rounded-4 p-4 p-md-5 shadow">
                            <h3 class="form-title h4 text-primary fw-semibold mb-4">Send us a Message</h3>
                            <form class="message-form">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-medium">Name</label>
                                    <input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="Name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-medium">Email</label>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="Email" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="message" class="form-label fw-medium">Message</label>
                                    <textarea class="form-control form-control-lg" id="message" name="message" placeholder="Enter Message" rows="3" required></textarea>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn submit-btn btn-lg fw-bold">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection