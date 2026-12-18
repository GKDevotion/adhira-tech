       <!-- footer area start -->
        <div class="footer ptb-100 bg-f9faff">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="footer-logo-area">
                            <img class="black-logo" src="assets/images/adhera-tech-logo.png" alt="logo" />
                            <img class="white-logo" src="assets/images/white-logo.png" alt="logo" />
                            <p>Empowering businesses with innovative technology solutions, Adhira Tech combines expertise, creativity, and modern digital strategies to drive meaningful business growth.</p>
                            <div class="footer-social-icons">
                                <span>Follow Us:</span>
                                <ul>
                                    <li><a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                                    <li><a href="https://twitter.com/" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="footer-links footer-contact-list">
                            <h3>Get In Touch</h3>
                            <div class="footer-content-card">
                                <i class="fas fa-map-marker-alt"></i>
                                <h5>Location:</h5>
                                <p><a href="https://maps.app.goo.gl/fbGfBoQx9s12sU6X8">Office - 675, Al barsha First building (373-408), Al barsha First, Dubai , UAE</a></p>
                            </div>
                            <div class="footer-content-card">
                                <i class="fas fa-envelope"></i>
                                <h5>Email:</h5>
                                <p><a href="mailto:hello@adhiratech.io"><span class="__cf_email__">hello@adhiratech.io</span></a></p>
                            </div>
                            <div class="footer-content-card">
                                <i class="fas fa-mobile-alt"></i>
                                <h5>Phone:</h5>
                                <p><a href="tel:+971 581497003">+971 581497003</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="footer-links footer-quick-links">
                            <h3>Quick Links</h3>
                            <ul>
                                <li><a href="about.php" target="_blank"><i class="fas fa-angle-right"></i> <span>About</span></a></li>
                                <li><a href="services.php" target="_blank"><i class="fas fa-angle-right"></i> <span>Our Services</span></a></li>
                                <li><a href="testimonial.php" target="_blank"><i class="fas fa-angle-right"></i> <span>Testimonials</span></a></li>
                                <li><a href="team.php" target="_blank"><i class="fas fa-angle-right"></i> <span>Our Team</span></a></li>
                                <li><a href="blog.php" target="_blank"><i class="fas fa-angle-right"></i> <span>Our Blog</span></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="footer-links footer-newsletter">
                            <h3>Subscribe</h3>
                            <p>Subscribe to receive the latest technology insights, industry trends, and company updates directly in your inbox.</p>
                            <form>
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Your Email">
                                    <button class="btn" type="submit"><i class="far fa-paper-plane"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer area end -->

        <!--=== Copyright Area Start ===-->
        <div class="copyright bg-f9faff">
            <div class="container">
                <p>&copy; Copyright<script data-cfasync="false" src="assets/js/email-decode.min.js"></script><script>document.write(new Date().getFullYear())</script>. All Rights Reserved By <a href="javascript:void(0);">Adhira Tech</a></p>
            </div>
        </div>
        <!--=== Copyright Area End ===-->

        <!--=== Popup Area Start ===-->
        <div class="popup">
            <div class="popup-content">
                <button class="close-btn" id="popup-close">
                    <i class="fas fa-times"></i>
                </button>
                <form>
                    <div class="input-group search-box">
                        <input type="text" class="form-control" placeholder="Search">
                        <button class="btn" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!--=== Popup Area End ===-->

        <!--=== Start Go Top Btn ===-->
        <div class="go-top">
            <i class="fab fa-airbnb"></i>
        </div>
        <!--=== End Go Top Btn ===-->

        <!-- Link of JS files -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/meanmenu.js"></script>
        <script src="assets/js/owl.carousel.min.js"></script>
        <script src="assets/js/magnific-popup.min.js"></script>
        <script src="assets/js/nice-select.min.js"></script>
        <script src="assets/js/form-validator.min.js"></script>
        <script src="assets/js/contact-form-script.js"></script>
        <script src="assets/js/appear.min.js"></script>
        <script src="assets/js/TweenMax.js"></script>
        <script src="assets/js/odometer.min.js"></script>
        <script src="assets/js/barfiller.min.js"></script>
        <script src="assets/js/custom.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const serviceSlider = new Swiper('.service-slider', {
                    slidesPerView: 3,
                    spaceBetween: 30,
                    loop: true,

                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },

                    pagination: {
                        el: '.service-slider .swiper-pagination',
                        clickable: true,
                    },

                    navigation: {
                        nextEl: '.service-slider .swiper-button-next',
                        prevEl: '.service-slider .swiper-button-prev',
                    },

                    breakpoints: {
                        0: {
                            slidesPerView: 1,
                            spaceBetween: 20
                        },

                        576: {
                            slidesPerView: 2,
                            spaceBetween: 20
                        },

                        992: {
                            slidesPerView: 3,
                            spaceBetween: 30
                        }
                    }
                });

            });
            
            document.addEventListener('DOMContentLoaded', function () {

                /* =========================================
                BLOG SLIDER
                ========================================= */

                const blogSlider = new Swiper('.blog-slider', {

                    slidesPerView: 3,
                    spaceBetween: 24,

                    loop: true,

                    speed: 700,

                    autoplay: {
                        delay: 4000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },

                    navigation: {
                        nextEl: '.blog-slider-next',
                        prevEl: '.blog-slider-prev',
                    },

                    pagination: {
                        el: '.blog-slider-pagination',
                        clickable: true,
                    },

                    breakpoints: {

                        0: {
                            slidesPerView: 1,
                            spaceBetween: 20,
                        },

                        576: {
                            slidesPerView: 1,
                            spaceBetween: 20,
                        },

                        768: {
                            slidesPerView: 2,
                            spaceBetween: 24,
                        },

                        992: {
                            slidesPerView: 3,
                            spaceBetween: 24,
                        }

                    }

                });


                /* =========================================
                SERVICE SLIDER
                ========================================= */

                const serviceSlider = new Swiper('.service-slider', {

                    slidesPerView: 3,
                    spaceBetween: 24,

                    loop: true,

                    speed: 700,

                    autoplay: {
                        delay: 4000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },

                    navigation: {
                        nextEl: '.service-slider-next',
                        prevEl: '.service-slider-prev',
                    },

                    pagination: {
                        el: '.service-slider-pagination',
                        clickable: true,
                    },

                    breakpoints: {

                        /* Mobile */
                        0: {
                            slidesPerView: 1,
                            spaceBetween: 20,
                        },

                        /* Small devices */
                        576: {
                            slidesPerView: 1,
                            spaceBetween: 20,
                        },

                        /* Tablet */
                        768: {
                            slidesPerView: 2,
                            spaceBetween: 24,
                        },

                        /* Desktop */
                        992: {
                            slidesPerView: 3,
                            spaceBetween: 24,
                        }

                    }

                });

            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {

                const items = document.querySelectorAll(".service-item");
                const pagination = document.getElementById("service-pagination");

                const itemsPerPage = 6;
                let currentPage = 1;

                const totalPages = Math.ceil(items.length / itemsPerPage);

                function showPage(page) {

                    currentPage = page;

                    const start = (page - 1) * itemsPerPage;
                    const end = start + itemsPerPage;

                    // Hide all services
                    items.forEach((item, index) => {
                        if (index >= start && index < end) {
                            item.style.display = "";
                        } else {
                            item.style.display = "none";
                        }
                    });

                    updatePagination();
                }

                function updatePagination() {

                    const pageLinks = pagination.querySelectorAll("a[data-page]");

                    pageLinks.forEach(link => {

                        const page = link.getAttribute("data-page");

                        const parent = link.closest("li");

                        if (page !== "next") {

                            parent.classList.remove("active");

                            if (parseInt(page) === currentPage) {
                                parent.classList.add("active");
                            }

                            // Hide page numbers that don't exist
                            if (parseInt(page) > totalPages) {
                                parent.style.display = "none";
                            } else {
                                parent.style.display = "";
                            }
                        }
                    });

                    // Previous/Next arrow
                    const nextButton = pagination.querySelector('[data-page="next"]');

                    if (nextButton) {
                        const nextLi = nextButton.closest("li");

                        if (currentPage >= totalPages) {
                            nextLi.style.display = "none";
                        } else {
                            nextLi.style.display = "";
                        }
                    }
                }

                pagination.addEventListener("click", function (e) {

                    const link = e.target.closest("a");

                    if (!link) return;

                    e.preventDefault();

                    const page = link.getAttribute("data-page");

                    if (page === "next") {

                        if (currentPage < totalPages) {
                            showPage(currentPage + 1);
                        }

                    } else {

                        const selectedPage = parseInt(page);

                        if (
                            !isNaN(selectedPage) &&
                            selectedPage >= 1 &&
                            selectedPage <= totalPages
                        ) {
                            showPage(selectedPage);
                        }
                    }

                    // Optional: scroll back to services section
                    const section = document.querySelector(".section-content");

                    if (section) {
                        section.scrollIntoView({
                            behavior: "smooth",
                            block: "start"
                        });
                    }
                });

                // Initial page
                showPage(1);

            });
        </script>

    </body>
</html>