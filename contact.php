<?php
include_once('elements/header.php');
?>

<!-- uni banner area start -->
<div class="uni-banner">
    <div class="container">
        <div class="uni-banner-text-area">
            <h1>Get In Touch</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li>Contact</li>
            </ul>
        </div>
    </div>
</div>
<!-- uni Banner area end -->

<!-- contact area start -->
<div class="contact-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="contact-form-area bg-f9faff pr-20">
                    <div class="default-section-title">
                        <h6>Contact Us</h6>
                        <h3>How Can We Help You?</h3>
                    </div>

                    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>

                        <div class="alert alert-success">
                            Thank you! Your message has been sent successfully.
                            We will get back to you shortly.
                        </div>

                    <?php elseif (isset($_GET['success']) && $_GET['success'] == '0'): ?>

                        <div class="alert alert-danger">
                            Sorry, we could not send your message.
                            Please try again later.
                        </div>

                    <?php endif; ?>
                    
                    <form action="contact-submit.php" id="contact-form" method="POST">

                        <div class="row">

                            <div class="col-md-6 col-sm-6 col-12">

                                <div class="form-group">

                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        placeholder="Name"
                                        id="name"
                                        required
                                    >

                                    <div class="help-block with-errors"></div>

                                </div>

                            </div>


                            <div class="col-md-6 col-sm-6 col-12">

                                <div class="form-group">

                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="Email"
                                        id="email"
                                        required
                                    >

                                    <div class="help-block with-errors"></div>

                                </div>

                            </div>


                            <div class="col-md-6 col-sm-6 col-12">

                                <div class="form-group">

                                    <input
                                        type="text"
                                        name="phone_number"
                                        class="form-control"
                                        placeholder="Phone Number"
                                        id="phone_number"
                                        required
                                    >

                                    <div class="help-block with-errors"></div>

                                </div>

                            </div>


                            <div class="col-md-6 col-sm-6 col-12">

                                <div class="form-group">

                                    <input
                                        type="text"
                                        name="msg_subject"
                                        class="form-control"
                                        placeholder="Subject"
                                        id="msg_subject"
                                        required
                                    >

                                    <div class="help-block with-errors"></div>

                                </div>

                            </div>


                            <div class="col-md-12 col-sm-12 col-12">

                                <div class="form-group">

                                    <textarea
                                        name="message"
                                        id="message"
                                        class="form-control"
                                        placeholder="Your Messages.."
                                        rows="5"
                                        required
                                    ></textarea>

                                    <div class="help-block with-errors"></div>

                                </div>

                            </div>


                            <div class="col-md-12 col-sm-12 col-12">

                                <button
                                    class="default-button"
                                    type="submit"
                                    id="submitButton"
                                >
                                    <span>Send Message</span>
                                </button>

                                <div
                                    id="msgSubmit"
                                    class="h6 text-center"
                                ></div>

                            </div>

                        </div>

                    </form>
                    
                </div>
            </div>
            <div class="col-lg-4">
                <div class="google-map pt-30">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3612.6561674377676!2d55.19140807608054!3d25.113497835084427!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f6bbd5cfd2f93%3A0xfe6f449be91c5910!2s373%20Al%20Barsha%201%20-%20Al%20Barsha%20First%20-%20Al%20Barsha%20-%20Dubai%20-%20United%20Arab%20Emirates!5e0!3m2!1sen!2sin!4v1797567588398!5m2!1sen!2sin" width="420" height="525" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- contact area end -->

<style>
    /* =========================================================
   Contact page – responsive styles
   Include AFTER your main stylesheet:
   <link rel="stylesheet" href="assets/css/contact-responsive.css">
   ========================================================= */

/* ---------- Base (all screens) ---------- */
html { -webkit-text-size-adjust: 100%; }

.contact-area .container,
.contact-card-area .container {
    padding-left: 15px;
    padding-right: 15px;
}

/* Inputs: 16px prevents iOS Safari zoom-on-focus */
.contact-form-area .form-control {
    width: 100%;
    font-size: 16px;
    max-width: 100%;
}
.contact-form-area textarea.form-control {
    resize: vertical;
    min-height: 140px;
}
.contact-form-area .form-group { margin-bottom: 20px; }

.contact-form-area .default-button {
    cursor: pointer;
}
.contact-form-area .default-button[disabled] {
    opacity: .7;
    cursor: not-allowed;
}

.contact-form-area .alert {
    word-wrap: break-word;
    margin-bottom: 20px;
}

/* Map: fluid, keeps a sensible ratio on every screen */
.google-map {
    width: 100%;
}
.google-map iframe {
    display: block;
    width: 100% !important;
    height: 525px !important;
    border: 0;
}

 
/* ---------- Large tablets / small laptops (≤ 1199px) ---------- */
@media (max-width: 1199.98px) {
    .contact-area { padding-top: 80px; padding-bottom: 50px; }
    .contact-card-area { padding-bottom: 80px; }
    .google-map iframe { height: 480px !important; }
}

/* ---------- Tablets (≤ 991px): map drops under form ---------- */
@media (max-width: 991.98px) {
    .uni-banner-text-area h1 { font-size: 38px; line-height: 1.2; }

    .contact-area { padding-top: 70px; padding-bottom: 40px; }

    .contact-form-area { padding-right: 0 !important; }

    .google-map {
        padding-top: 40px !important;
    }
    .google-map iframe {
        height: 380px !important;
    }

    .contact-card-area { padding-bottom: 60px; }
}

/* ---------- Large phones (≤ 767px) ---------- */
@media (max-width: 767.98px) {
    .uni-banner { padding: 60px 0; }
    .uni-banner-text-area h1 { font-size: 32px; }
    .uni-banner-text-area ul { flex-wrap: wrap; justify-content: center; }

    .contact-area { padding-top: 55px; padding-bottom: 30px; }

    .contact-form-area .default-section-title h3 {
        font-size: 26px;
        line-height: 1.3;
    }

    .contact-form-area .form-control { padding: 12px 15px; }

    .contact-form-area .default-button {
        width: 100%;
        text-align: center;
    }

    .google-map { padding-top: 30px !important; }
    .google-map iframe { height: 320px !important; }

    .contact-card-area { padding-bottom: 40px; }
    .contact-card { padding: 30px 20px; text-align: center; }
    .contact-card h5 { font-size: 18px; }
}

/* ---------- Small phones (≤ 575px) ---------- */
@media (max-width: 575.98px) {
    .uni-banner { padding: 45px 0; }
    .uni-banner-text-area h1 { font-size: 28px; }

    .contact-area { padding-top: 45px; padding-bottom: 20px; }

    .contact-form-area .default-section-title h3 { font-size: 23px; }
    .contact-form-area .default-section-title h6 { font-size: 14px; }

    .contact-form-area textarea.form-control { min-height: 120px; }

    .google-map iframe { height: 280px !important; }

    .contact-card-area .row > [class*="col-"] { margin-bottom: 20px; }
    .contact-card { padding: 25px 15px; }
    .contact-card p { font-size: 15px; }
}

/* ---------- Extra small phones (≤ 374px, e.g. iPhone SE / Galaxy Fold) ---------- */
@media (max-width: 374.98px) {
    .contact-area .container,
    .contact-card-area .container {
        padding-left: 12px;
        padding-right: 12px;
    }
    .uni-banner-text-area h1 { font-size: 24px; }
    .contact-form-area .default-section-title h3 { font-size: 20px; }
    .google-map iframe { height: 240px !important; }
    .contact-card p { font-size: 14px; }
}

/* ---------- Landscape phones (short height) ---------- */
@media (max-height: 500px) and (orientation: landscape) {
    .google-map iframe { height: 260px !important; }
}
</style>

<!-- contact card area start -->
<div class="contact-card-area pb-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="contact-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5>Our Address:</h5>
                    <p><a href="https://maps.app.goo.gl/fbGfBoQx9s12sU6X8">Office - 675, Al barsha First building (373-408), Al barsha First, Dubai , UAE</a></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="contact-card">
                    <i class="fas fa-envelope-open-text"></i>
                    <h5>Our Email:</h5>
                    <p><a href="mailto:hello@adhiratech.io"><span class="__cf_email__">hello@adhiratech.io</span></a></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="contact-card">
                    <i class="fas fa-mobile-alt"></i>
                    <h5>Our Phone:</h5>
                    <p><a href="tel:+971 581497003">+971 581497003</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- contact card area end -->

<script>
    $(document).ready(function () {

    $('#contactForm').on('submit', function (e) {

        e.preventDefault();

        var form = this;

        var submitButton = $('#submitButton');

        var messageBox = $('#msgSubmit');


        // Disable button
        submitButton.prop('disabled', true);

        submitButton.find('span').text('Sending...');


        $.ajax({

            type: 'POST',

            url: 'assets/php/form-process.php',

            data: $(form).serialize(),

            dataType: 'json',

            success: function (response) {

                if (response.success) {

                    messageBox
                        .removeClass('text-danger')
                        .addClass('text-success')
                        .html(response.message)
                        .show();


                    // Reset form
                    form.reset();

                } else {

                    messageBox
                        .removeClass('text-success')
                        .addClass('text-danger')
                        .html(response.message)
                        .show();

                }

            },


            error: function (xhr) {

                console.log('Form Error:', xhr.responseText);

                messageBox
                    .removeClass('text-success')
                    .addClass('text-danger')
                    .html('Something went wrong. Please try again.')
                    .show();

            },


            complete: function () {

                submitButton.prop('disabled', false);

                submitButton.find('span').text('Send Message');

            }

        });

    });

});
</script>
<?php
include_once('elements/footer.php');
?>