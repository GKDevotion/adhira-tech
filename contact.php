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
                    <iframe class="g-map" src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d2371.0813443498755!2d-113.4208817841543!3d53.53846178001977!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s25%2F50%20Street%20Here%20United%20For%20Australia!5e0!3m2!1sen!2sbd!4v1626086534014!5m2!1sen!2sbd"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- contact area end -->

<!-- contact card area start -->
<div class="contact-card-area pb-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="contact-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5>Our Address:</h5>
                    <p><a href="https://goo.gl/maps/9sYMkTHSbEd1xmZr8">25 Ridge Franklin, US 1593</a></p>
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