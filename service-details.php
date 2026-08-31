<?php

include_once('elements/header.php');
include_once('include/data/services-data.php');


// Get service slug from URL
$serviceSlug = isset($_GET['service'])
    ? trim($_GET['service'])
    : '';


// Find matching service
$selectedService = null;

foreach ($serviceArr as $service) {

    if ($service['slug'] === $serviceSlug) {
        $selectedService = $service;
        break;
    }
}


// If service doesn't exist
if (!$selectedService) {

    http_response_code(404);

    echo '<div class="container ptb-100">';
    echo '<h2>Service Not Found</h2>';
    echo '<p>The requested service could not be found.</p>';
    echo '<a href="services.php">Back to Services</a>';
    echo '</div>';

    include_once('elements/footer.php');
    exit;
}

?>

<!-- uni banner area start -->
<div class="uni-banner">

    <div class="container">

        <div class="uni-banner-text-area">

            <h1>
                <?= htmlspecialchars($selectedService['service']); ?>
            </h1>

            <ul>

                <li>
                    <a href="index.php">Home</a>
                </li>

                <li>
                    <a href="services.php">Services</a>
                </li>

                <li>
                    <?= htmlspecialchars($selectedService['service']); ?>
                </li>

            </ul>

        </div>

    </div>

</div>
<!-- uni Banner area end -->


<!-- service details area start -->

<div class="service-details ptb-100">

    <div class="container">

        <div class="row">

            <!-- Main Content -->
            <div class="col-lg-8 col-md-12 col-sm-12 col-12">

                <div class="service-details-text-area pr-20">

                    <!-- Service Image -->
                    <img
                        src="<?= htmlspecialchars($selectedService['image']); ?>"
                        alt="<?= htmlspecialchars($selectedService['service']); ?>"
                        class="img-fluid">


                    <!-- Intro -->
                    <h3>
                        <?= htmlspecialchars($selectedService['content']['intro_title']); ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($selectedService['content']['intro']); ?>
                    </p>


                    <!-- Description -->
                    <p>
                        <?= htmlspecialchars($selectedService['content']['description_1']); ?>
                    </p>


                    <!-- Benefits -->
                    <h3>
                        <?= htmlspecialchars($selectedService['content']['benefits_title']); ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($selectedService['content']['benefits_text']); ?>
                    </p>


                    <ul class="details-list">

                        <?php foreach ($selectedService['content']['benefits'] as $benefit): ?>

                            <li>
                                <i class="far fa-arrow-alt-circle-right"></i>
                                <?= htmlspecialchars($benefit); ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>


                    <!-- Service Images -->
                    <div class="sd-imgs mt-30">

                        <div class="row">

                            <div class="col-md-6">

                                <img
                                    src="assets/images/blog/b1.jpg"
                                    alt="<?= htmlspecialchars($selectedService['service']); ?>">

                            </div>

                            <div class="col-md-6">

                                <img
                                    src="assets/images/blog/b2.jpg"
                                    alt="<?= htmlspecialchars($selectedService['service']); ?>">

                            </div>

                        </div>

                    </div>


                    <!-- Process -->
                    <h3>
                        <?= htmlspecialchars($selectedService['content']['process_title']); ?>
                    </h3>

                    <ul class="details-list">

                        <?php foreach ($selectedService['content']['process'] as $process): ?>

                            <li>
                                <i class="far fa-arrow-alt-circle-right"></i>
                                <?= htmlspecialchars($process); ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>


                    <p>
                        Our team follows a structured and transparent development process
                        to ensure that every solution is reliable, scalable, secure, and
                        aligned with your business objectives.
                    </p>

                </div>

            </div>


            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">

                <div class="sidebar-content pt-30">

                    <!-- Search -->
                    <div class="sidebar-card search-box">

                        <form action="services.php" method="GET">

                            <div class="input-group">

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Search Here..">

                                <button class="btn" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>

                            </div>

                        </form>

                    </div>


                    <!-- Categories -->
                    <div class="sidebar-card categories mt-30">

                        <h3>Our Services</h3>

                        <ul>

                            <?php foreach ($serviceArr as $service): ?>

                                <li>

                                    <a
                                        class="<?= ($service['slug'] === $selectedService['slug']) ? 'active' : ''; ?>"
                                        href="service-details.php?service=<?= urlencode($service['slug']); ?>">

                                        <i class="fas fa-angle-right"></i>

                                        <?= htmlspecialchars($service['service']); ?>

                                    </a>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- service details area end -->


<?php

include_once('elements/footer.php');

?>