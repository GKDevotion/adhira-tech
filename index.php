
<?php
  include_once('elements/header.php'); 
  include_once('include/data/services-data.php');
  include_once('include/data/blog-data.php');

?>
  
        <!-- banner area start -->
        <div class="main-banner banner-bg1">
            <div class="shape">
                <div class="shape-1">
                    <img src="assets/images/shape/circle-shape.png" alt="image">
                </div>
                <div class="shape-2">
                    <img src="assets/images/shape/dot-dot.png" alt="image">
                </div>
            </div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="banner-text-area">
                            <h4 class="">DIGITAL INNOVATION PARTNER</h4>
                            <h1 style="padding-bottom: 0px; padding-top: 0px;">Powering Your Business With Smarter Technology</h1> 
                            <p style="font-size: 1.2rem;">Build, scale, and transform your business with powerful digital solutions tailored to your unique needs. From SaaS and web applications to custom software and mobile solutions, Adhira Tech turns ideas into reliable technology.</p>
                            <div class="hero-buttons d-flex flex-column justify-content-center flex-sm-row align-items-stretch align-items-sm-center gap-3">
                                <a href="service.php" class="btn btn-primary">
                                    Explore Our Services
                                </a>
    
                                <a href="contact.php" class="btn btn-outline-secondary">
                                    Get Started
                                </a>
                            </div>
                        </div>
                        <style>
                            .hero-buttons .btn {
                                min-width: 180px;
                                padding: 13px 25px;
                                border-radius: 6px;
                                font-weight: 600;
                            }
                            .btn-outline-secondary{
                                color: #fff;
                                border-color: #fff;
                            }

                            .btn-outline-secondary:hover{
                                background-color: #b38f51;
                            }
                        </style>
                         
                    </div>
                </div>
                
            </div>
        </div> 
        <!-- banner area end -->

        <!-- partner area start -->
        <div class="partner pt-70 d-none">
            <div class="container">
                <div class="partner-slider-area owl-carousel">
                    <div class="brand-logo">
                        <img class="black-logo" src="assets/images/brand/br1.png" alt="image">
                        <img class="white-logo" src="assets/images/brand/w-br1.png" alt="image">
                    </div>
                    <div class="brand-logo">
                        <img class="black-logo" src="assets/images/brand/br2.png" alt="image">
                        <img class="white-logo" src="assets/images/brand/w-br2.png" alt="image">
                    </div>
                    <div class="brand-logo">
                        <img class="black-logo" src="assets/images/brand/br3.png" alt="image">
                        <img class="white-logo" src="assets/images/brand/w-br3.png" alt="image">
                    </div>
                    <div class="brand-logo">
                        <img class="black-logo" src="assets/images/brand/br4.png" alt="image">
                        <img class="white-logo" src="assets/images/brand/w-br4.png" alt="image">
                    </div>
                    <div class="brand-logo">
                        <img class="black-logo" src="assets/images/brand/br5.png" alt="image">
                        <img class="white-logo" src="assets/images/brand/w-br5.png" alt="image">
                    </div>
                    <div class="brand-logo">
                        <img class="black-logo" src="assets/images/brand/br6.png" alt="image">
                        <img class="white-logo" src="assets/images/brand/w-br6.png" alt="image">
                    </div>
                </div>
            </div>
        </div>
        <!-- partner area end -->

        <!-- service area start -->
        <div class="service pb-100 pt-100">
            <div class="container">

                <div class="default-section-title default-section-title-middle">
                    <h6>OUR SERVICES</h6>
                    <h4>Smart Technology Solutions for Growing Businesses</h4>
                    <p>We deliver reliable, scalable, and innovative digital solutions designed to simplify operations, improve customer experiences, and help businesses grow with confidence.</p>
                </div>

                <div class="section-content">
                    <div class="swiper service-slider">

                            <div class="swiper-wrapper">

                                <?php foreach ($serviceArr as $service): ?>

                                    <div class="swiper-slide">

                                        <div class="row">

                                            <div class="col-12">

                                                <div class="service-card">

                                                    <div class="service-card-icon">

                                                        <img 
                                                            src="assets/images/service/s-shape.png" 
                                                            alt="shape"
                                                        >

                                                        <i class="bi <?= htmlspecialchars($service['icon']); ?>"></i>

                                                    </div>


                                                    <div class="service-text-area">

                                                        <h4>

                                                            <a href="service-details.php?service=<?= urlencode($service['slug']); ?>">

                                                                <?= htmlspecialchars($service['service']); ?>

                                                            </a>

                                                        </h4>


                                                        <p>

                                                            <?= htmlspecialchars($service['description']); ?>

                                                        </p>


                                                        <a 
                                                            class="readmore-button"
                                                            href="service-details.php?service=<?= urlencode($service['slug']); ?>"
                                                        >

                                                            Read More

                                                        </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <!-- Navigation -->
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                            <!-- Pagination -->
                            <div class="swiper-pagination"></div>

                    </div>
                </div>
        </div>
        <!-- service area end --> 

        <style>
            /* ================================
                Service Slider Navigation
                ================================ */

                .service-slider {
                    position: relative;
                    padding: 0 55px 45px;
                }

                .service-text-area p {
                    display: -webkit-box;
                    -webkit-line-clamp: 3;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    line-height: 1.7;
                    max-height: calc(1.7em * 3);
                }

                .service-slider .swiper-button-prev,
                .service-slider .swiper-button-next {
                    width: 42px;
                    height: 42px;
                    border-radius: 50%;
                    background: #ffffff;
                    border: 1px solid #e5e5e5;
                    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);

                    display: flex;
                    align-items: center;
                    justify-content: center;

                    transition: all 0.3s ease;
                }

                /* Arrow */
                .service-slider .swiper-button-prev::after,
                .service-slider .swiper-button-next::after {
                    font-size: 17px;
                    font-weight: 600;
                    color: #333333;
                }

                /* Hover */
                .service-slider .swiper-button-prev:hover,
                .service-slider .swiper-button-next:hover {
                    background: #b38f51;
                    border-color: #b38f51;
                    box-shadow: 0 8px 22px rgba(179, 143, 81, 0.25);
                }

                .service-slider .swiper-button-prev:hover::after,
                .service-slider .swiper-button-next:hover::after {
                    color: #ffffff;
                }

                /* Position */
                .service-slider .swiper-button-prev {
                    left: 0;
                }

                .service-slider .swiper-button-next {
                    right: 0;
                }


                /* ================================
                Pagination
                ================================ */

                .service-slider .swiper-pagination {
                    bottom: 0;
                }

                .service-slider .swiper-pagination-bullet {
                    width: 8px;
                    height: 8px;
                    background: #cfcfcf;
                    opacity: 1;
                    transition: all 0.3s ease;
                }

                .service-slider .swiper-pagination-bullet-active {
                    width: 22px;
                    border-radius: 10px;
                    background: #b38f51;
                }


                /* ================================
                Mobile
                ================================ */

                @media (max-width: 767px) {

                    .service-slider {
                        padding: 0 45px 40px;
                    }

                    .service-slider .swiper-button-prev,
                    .service-slider .swiper-button-next {
                        width: 36px;
                        height: 36px;
                    }

                    .service-slider .swiper-button-prev::after,
                    .service-slider .swiper-button-next::after {
                        font-size: 14px;
                    }

                }
        </style>

        <!-- about area start -->
        <div class="about pt-100 pb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-img">
                            <img src="assets/images/about/a1.png" alt="image">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-text-area pl-20">   
                            <div class="default-section-title">
                                <h6>ABOUT US</h6>
                                <h3>Empowering Businesses With Smart Digital Solutions</h3>
                            </div>
                            <p>At Adhira Tech, we turn ideas into innovative digital solutions that help businesses operate smarter, connect with customers, and achieve sustainable growth. Our team combines modern technology, creative thinking, and technical expertise to deliver reliable solutions tailored to your unique business needs.</p>
                            <div class="about-list">
                                <ul>
                                    <li>Innovative solutions aligned with your business objectives.</li>
                                    <li>Scalable, secure, and high-performance technology.</li>
                                    <li>User-friendly designs that create engaging digital experiences.</li>
                                    <li>Expert development using modern tools and technologies.</li>
                                    <li>Flexible solutions that adapt to your changing business needs.</li>
                                    <li>Reliable support from planning and development to implementation.</li>
                                    <li>Long-term technology partnerships focused on sustainable growth.</li>
                                </ul>
                            </div>
                            <a class="default-button" href="about.php"><span>Read More</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- about area end -->

        <!-- why choose us area start -->
        <div class="why-we ptb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="why-we-text-area pr-20">
                            <div class="default-section-title">
                                <h6>WHY CHOOSE US</h6>
                                <h3>Building Scalable Digital Solutions for Modern Businesses</h3>
                            </div>
                            <p>At Adhira Tech, we transform ideas into powerful digital products designed to solve real business challenges. Our team combines modern technology, thoughtful design, and reliable development practices to create secure, scalable, and high-performing applications that grow with your business.</p>
                            <div class="why-we-card">
                                <div class="why-we-card-icon">
                                    <img src="assets/images/service/s-shape.png" alt="image">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>
                                <div class="why-we-card-text">
                                    <h4><a href="service-details.php">Scalable & Future-Ready</a></h4>
                                    <p>We build flexible applications with scalable architectures that can adapt to changing business requirements and increasing users.</p>
                                </div>
                            </div>
                            <div class="why-we-card">
                                <div class="why-we-card-icon">
                                    <img src="assets/images/service/s-shape.png" alt="image">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div class="why-we-card-text">
                                    <h4><a href="service-details.php">Secure & High-Performance</a></h4>
                                    <p>Our solutions are developed with a strong focus on security, performance, reliability, and seamless user experiences across devices.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="why-we-img-area">
                            <div class="why-we-bg-img">
                                <img src="assets/images/shape/shape-bg-2.png" alt="image">
                            </div>
                            <div class="why-we-main-img">
                                <img src="assets/images/why-we/why-we-1.png" alt="image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- why choose us area end -->

        <!-- testimonial area start -->
        <div class="testimonial testimonial-1 bg-f9faff ptb-100">
            <div class="shape">
                <div class="shape1" data-speed="0.08" data-revert="true">
                    <img src="assets/images/shape/left-arrow-2.png" alt="image">
                </div>
                <div class="shape2" data-speed="0.1" data-revert="true">
                    <img src="assets/images/shape/right-arrow-2.png" alt="image">
                </div>
            </div>
            <div class="container">
                <div class="default-section-title default-section-title-middle">
                    <h6>OUR TESTIMONIALS</h6>
                    <h3>What’s Our Client Saying About Us</h3>
                </div>
                <div class="section-content">
                    <div class="testimonial-slider-area slider-dot owl-carousel">

                        <div class="testimonial-card">
                            <i class="fas fa-quote-right"></i>
                            <div class="testimonial-header">
                                <h4>Outstanding Technology Partner</h4>
                                <div class="stars">
                                    <ul>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li>0.5</li>
                                    </ul>
                                </div>
                            </div>
                            <p class="t-comments">“Adhira Tech understood our requirements from the beginning and delivered a reliable, user-friendly solution that perfectly aligned with our business needs. Their communication and technical expertise made the entire process smooth.”</p>
                            <div class="testimonial-footer">
                                <img src="assets/images/testimonial/tc1.jpg" alt="image">
                                <div class="testimonial-footer-text">
                                    <h4>Mark Parker</h4>
                                    <p>Business Owner</p>
                                </div>
                            </div>
                        </div>  

                        <div class="testimonial-card">
                            <i class="fas fa-quote-right"></i>
                            <div class="testimonial-header">
                                <h4>Excellent Development Experience</h4>
                                <div class="stars">
                                    <ul>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="far fa-star"></i></li>
                                        <li>0.4</li>
                                    </ul>
                                </div>
                            </div>
                            <p class="t-comments">“Working with Adhira Tech was a great experience. Their team was professional, responsive, and focused on delivering quality results. They turned our ideas into a modern and scalable digital solution.”</p>
                            <div class="testimonial-footer">
                                <img src="assets/images/testimonial/tc2.jpg" alt="image">
                                <div class="testimonial-footer-text">
                                    <h4>David Miller</h4>
                                    <p>Startup Founder</p>
                                </div>
                            </div>
                        </div> 

                        <div class="testimonial-card">
                            <i class="fas fa-quote-right"></i>
                            <div class="testimonial-header">
                                <h4>Reliable & Professional Team</h4>
                                <div class="stars">
                                    <ul>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li>0.5</li>
                                    </ul>
                                </div>
                            </div>
                            <p class="t-comments">“Adhira Tech provided excellent technical guidance throughout our project. They paid close attention to our requirements and delivered a solution that improved our workflow and overall business efficiency.”</p>
                            <div class="testimonial-footer">
                                <img src="assets/images/testimonial/tc3.jpg" alt="image">
                                <div class="testimonial-footer-text">
                                    <h4>Peter Parker</h4>
                                    <p>Operations Manager</p>
                                </div>
                            </div>
                        </div>  

                        <div class="testimonial-card">
                            <i class="fas fa-quote-right"></i>
                            <div class="testimonial-header">
                                <h4>Quality-Focused Development</h4>
                                <div class="stars">
                                    <ul>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li>0.5</li>
                                    </ul>
                                </div>
                            </div>
                            <p class="t-comments">“The team at Adhira Tech combines strong technical knowledge with a clear understanding of business objectives. We were impressed with the quality of the application, attention to detail, and overall project management.”</p>
                            <div class="testimonial-footer">
                                <img src="assets/images/testimonial/tc3.jpg" alt="image">
                                <div class="testimonial-footer-text">
                                    <h4>Peter Parker</h4>
                                    <p>Product Manager</p>
                                </div>
                            </div>
                        </div>  

                        <div class="testimonial-card">
                            <i class="fas fa-quote-right"></i>
                            <div class="testimonial-header">
                                <h4>A Trusted Technology Partner</h4>
                                <div class="stars">
                                    <ul>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li>0.5</li>
                                    </ul>
                                </div>
                            </div>
                            <p class="t-comments">“From planning and design to development and deployment, Adhira Tech maintained a professional approach at every stage. Their team was always available to address our questions and provided a solution built for our future growth.”</p>
                            <div class="testimonial-footer">
                                <img src="assets/images/testimonial/tc3.jpg" alt="image">
                                <div class="testimonial-footer-text">
                                    <h4>Peter Parker</h4>
                                    <p>Business Consultant</p>
                                </div>
                            </div>
                        </div>  

                    </div>
                </div>
            </div>
        </div>
        <!-- testimonial area end -->

        <!-- App area start -->
        <div class="app-integration ptb-100">
            <div class="container">
                <div class="default-section-title default-section-title-middle">
                    <h6>APP INTEGRATION</h6>
                    <h3>150+ App Intregration To Makes More Productive</h3>
                </div>
                <div class="section-content">
                    <div class="first-row">
                        <div class="app-icon" data-speed="0.1" data-revert="true">
                            <img src="assets/images/icons/014-search.png" alt="logo">
                        </div>
                        <div class="app-icon" data-speed="0.2" data-revert="true">
                            <img src="assets/images/icons/015-playstore.png" alt="logo">
                        </div>
                        <div class="app-icon" data-speed="0.1" data-revert="true">
                            <img src="assets/images/icons/017-microsoft.png" alt="logo">
                        </div>
                        <div class="app-icon" data-speed="0.2" data-revert="true">
                            <img src="assets/images/icons/016-chrome.png" alt="logo">
                        </div>
                    </div>
                    <div class="second-row">
                        <div class="app-icon" data-speed="0.1" data-revert="true">
                            <img src="assets/images/icons/019-pinterest.png" alt="logo">
                        </div>
                        <div class="app-icon" data-speed="0.1" data-revert="true">
                            <img src="assets/images/icons/021-instagram.png" alt="logo">
                        </div>
                        <div class="app-icon" data-speed="0.2" data-revert="true">
                            <img src="assets/images/icons/039-whatsapp-1.png" alt="logo">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- App area end -->

        <!-- download area start -->
        <div class="download download-1 ptb-100 bg-f9faff">
            <div class="shape">
                <div class="shape1" data-speed="0.08" data-revert="true">
                    <img src="assets/images/shape/left-arrow-2.png" alt="image">
                </div>
                <div class="shape2" data-speed="0.1" data-revert="true">
                    <img src="assets/images/shape/right-arrow-2.png" alt="image">
                </div>
            </div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="download-img-area">
                            <div class="dot-shape" data-speed="0.2" data-revert="true">
                                <img src="assets/images/shape/shape2.png" alt="image">
                            </div>
                            <div class="main-img" data-speed="0.1" data-revert="true">
                                <img src="assets/images/download/download.png" alt="image">
                            </div>
                            <div class="bg-shape" data-speed="0.08" data-revert="true">
                                <img src="assets/images/shape/shape1.png" alt="image">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="download-text pt-30 pl-20">
                            <div class="default-section-title">
                                <h6>GET STARTED TODAY</h6>
                                <h3>Take Your Business to the Next Level</h3>
                            </div>
                            <p>Transform the way you manage and grow your business with powerful digital solutions from Adhira Tech. From custom applications to scalable business platforms, we create technology that helps you work smarter, serve your customers better, and stay ahead of the competition.</p>
                            <p>Discover smarter digital solutions designed around your business needs and take the next step toward a more connected and efficient future.</p>
                            <div class="button-card-area">
                                <div class="row">
                                    <div class="col-md-6 col-sm-6 col-6">
                                        <div class="download-card">
                                            <a href="https://play.google.com/store/apps"><img src="assets/images/download/googole-btn.jpg" alt="image"></a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-6">
                                        <div class="download-card">
                                            <a href="https://www.apple.com/app-store/"><img src="assets/images/download/apple-btn.jpg" alt="image"></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- download area end -->

        <style>
                /* =========================================
                BLOG SWIPER
                ========================================= */

                .blog-slider-area {
                    position: relative;
                    padding: 0 0 45px;
                }

                .blog-slider {
                    width: 100%;
                    overflow: hidden;
                }

                .blog-slider .swiper-wrapper {
                    align-items: stretch;
                }

                .blog-slider .swiper-slide {
                    height: auto;
                    display: flex;
                }

                .blog-slider .swiper-slide .blog-card {
                    width: 100%;
                    height: 100%;
                }


                /* =========================================
                NAVIGATION BUTTONS
                ========================================= */

                .blog-slider-prev,
                .blog-slider-next {
                    position: absolute;
                    top: 40%;
                    transform: translateY(-50%);

                    width: 44px;
                    height: 44px;

                    border-radius: 50%;

                    background: #b38f51;
                    color: #ffffff;

                    display: flex;
                    align-items: center;
                    justify-content: center;

                    cursor: pointer;

                    z-index: 20;

                    transition: all 0.3s ease;
                }

                .blog-slider-prev {
                    left: -55px;
                }

                .blog-slider-next {
                    right: -55px;
                }

                .blog-slider-prev:hover,
                .blog-slider-next:hover {
                    background: #222222;
                }

                .blog-slider-prev i,
                .blog-slider-next i {
                    font-size: 13px;
                }


                /* =========================================
                PAGINATION
                ========================================= */

                .blog-slider-pagination {
                    position: absolute;
                    left: 0;
                    right: 0;
                    bottom: 0;

                    text-align: center;

                    z-index: 10;
                }

                .blog-slider-pagination .swiper-pagination-bullet {
                    width: 9px;
                    height: 9px;

                    margin: 0 4px !important;

                    opacity: 1;
                    background: #dddddd;
                }

                .blog-slider-pagination .swiper-pagination-bullet-active {
                    background: #b38f51;
                }


                /* =========================================
                TABLET
                ========================================= */

                @media (max-width: 1200px) {

                    .blog-slider-prev {
                        left: 10px;
                    }

                    .blog-slider-next {
                        right: 10px;
                    }

                }


                /* =========================================
                MOBILE
                ========================================= */

                @media (max-width: 767px) {

                    .blog-slider-prev,
                    .blog-slider-next {
                        display: none;
                    }

                    .blog-slider-area {
                        padding-bottom: 40px;
                    }

                }
        </style>
        
        <!-- blog area start -->
       <div class="blog ptb-100" id="blog">

    <div class="container">

        <div class="default-section-title default-section-title-middle">
            <h6>OUR BLOG</h6>
            <h3>Our Popular Blog Post</h3>
        </div>

        <div class="section-content blog-slider-area">

            <div class="swiper blog-slider">

                <div class="swiper-wrapper mb-5">

                    <?php foreach ($blogArr as $blog): ?>

                        <div class="swiper-slide">

                            <div class="blog-card">

                                <!-- Blog Image -->
                                <div class="blog-img">

                                    <a href="blog-details.php?blog=<?= urlencode($blog['slug']); ?>">

                                        <img
                                            src="<?= htmlspecialchars($blog['image']); ?>"
                                            alt="<?= htmlspecialchars($blog['title']); ?>"
                                        >

                                    </a>

                                </div>


                                <!-- Blog Content -->
                                <div class="blog-text-area">

                                    <!-- Category -->
                                    <span>
                                        <?= htmlspecialchars(strtoupper($blog['category'])); ?>
                                    </span>


                                    <!-- Date / Author -->
                                    <div class="blog-date">

                                        <ul>

                                            <li>
                                                <i class="fas fa-user"></i>

                                                By <?= htmlspecialchars($blog['author']); ?>
                                            </li>

                                            <li>
                                                <i class="far fa-calendar-alt"></i>

                                                <?= htmlspecialchars($blog['date']); ?>
                                            </li>

                                        </ul>

                                    </div>


                                    <!-- Title -->
                                    <h4>

                                        <a href="blog-details.php?blog=<?= urlencode($blog['slug']); ?>">

                                            <?= htmlspecialchars($blog['title']); ?>

                                        </a>

                                    </h4>


                                    <!-- Description -->
                                    <p>

                                        <?= htmlspecialchars($blog['description']); ?>

                                    </p>


                                    <!-- Read More -->
                                    <a
                                        href="blog-details.php?blog=<?= urlencode($blog['slug']); ?>"
                                        class="readmore-button"
                                    >

                                        Read More

                                        <i class="fas fa-long-arrow-alt-right"></i>

                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- Navigation -->
            <div class="blog-slider-prev">
                <i class="fas fa-chevron-left"></i>
            </div>

            <div class="blog-slider-next">
                <i class="fas fa-chevron-right"></i>
            </div>


            <!-- Swiper Pagination -->
            <div class="blog-slider-pagination"></div>

        </div>

    </div>

</div>
        <!-- blog area end -->

<?php 
  include_once('elements/footer.php');
?>