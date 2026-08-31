<?php
  include_once('elements/header.php');
  include_once('include/data/services-data.php');

?>
  
        <!-- uni banner area start -->
        <div class="uni-banner">
            <div class="container">
                <div class="uni-banner-text-area">
                    <h1>Our Services</h1>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li>Services</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- uni Banner area end -->

        <!-- service area start -->
        <div class="service ptb-100">
            <div class="container">
                <div class="default-section-title default-section-title-2 default-section-title-middle">
                    <h6>Services</h6>
                    <h3>Technology Solutions Built Around Your Business</h3>
                    <p>We provide innovative, scalable, and business-focused technology solutions that simplify processes, improve efficiency, and create better digital experiences for your customers.</p>
                </div>

                <div class="section-content">
                    
                    <div class="row">

                        <?php foreach ($serviceArr as $service): ?>

                                <div class="col-lg-4 col-md-6 col-sm-12 col-12 service-item">

                                    <div class="service-card-2">

                                        <span></span>
                                        <div class="service-card-content">

                                            <div class="service-card-2-img">
                                                <i class="bi <?= htmlspecialchars($service['icon']); ?> fs-1"></i>
                                            </div>

                                            <h4>
                                                <a href="service-details.php?service=<?= urlencode($service['slug']); ?>">
                                                    <?= htmlspecialchars($service['service']); ?>
                                                </a>
                                            </h4>

                                            <p>
                                                <?= htmlspecialchars($service['description']); ?>
                                            </p>

                                            <a class="default-button-3 default-button-3-h" href="service-details.php?service=<?= urlencode($service['slug']); ?>">
                                                Read More
                                                <i class="fas fa-long-arrow-alt-right"></i>
                                            </a>

                                        </div>

                                    </div>

                                </div>

                        <?php endforeach; ?>

                    </div>

                    <div class="pagination mt-30">
                        <ul id="service-pagination">
                            <li class="active">
                                <a href="#" data-page="1">1</a>
                            </li>
                            <li>
                                <a href="#" data-page="2">2</a>
                            </li>
                            <li>
                                <a href="#" data-page="3">3</a>
                            </li>
                            <li>
                                <a href="#" data-page="next">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
        <!-- service area end -->

<?php 
  include_once('elements/footer.php');
?>