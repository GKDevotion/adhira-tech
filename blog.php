
    <?php

        include_once('elements/header.php');
        include_once('include/data/blog-data.php');

        // Number of blogs per page
        $perPage = 6;


        // Current page
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

        if ($page < 1) {
            $page = 1;
        }


        // Total blogs
        $totalBlogs = count($blogArr);


        // Total pages
        $totalPages = ceil($totalBlogs / $perPage);


        // If page is greater than total pages
        if ($page > $totalPages && $totalPages > 0) {
            $page = $totalPages;
        }


        // Starting position
        $start = ($page - 1) * $perPage;


        // Blogs for current page
        $currentBlogs = array_slice($blogArr, $start, $perPage);

    ?>
  
    <!-- uni banner area start -->
    <div class="uni-banner">
        <div class="container">
            <div class="uni-banner-text-area">
                <h1>Our Latest News</h1>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li>Blogs</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- uni Banner area end -->

    <!-- blog area start -->
    <div class="blog ptb-100">
        <div class="container">
            <div class="default-section-title default-section-title-middle">
                <h6>OUR BLOG</h6>
                <h3>Our Popular Blog Post</h3>
            </div>

            <div class="section-content">

                <div class="row justify-content-center">

                    <style>
                        .blog-text-area p {
                            display: -webkit-box;
                            -webkit-box-orient: vertical;
                            -webkit-line-clamp: 3;
                            overflow: hidden;
                        }

                        .blog-img img {
                            width: 100%;
                            height: 250px;
                            object-fit: cover;
                        }
                    </style>


                    <?php if (!empty($currentBlogs)): ?>

                        <?php foreach ($currentBlogs as $blog): ?>

                            <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-4">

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

                                        <span>
                                            <?= htmlspecialchars(strtoupper($blog['category'])); ?>
                                        </span>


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


                                        <h4>

                                            <a href="blog-details.php?blog=<?= urlencode($blog['slug']); ?>">

                                                <?= htmlspecialchars($blog['title']); ?>

                                            </a>

                                        </h4>


                                        <p>

                                            <?= htmlspecialchars($blog['description']); ?>

                                        </p>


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

                    <?php else: ?>

                        <div class="col-12 text-center">

                            <h4>No blogs found.</h4>

                        </div>

                    <?php endif; ?>

                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>

                    <div class="pagination mt-30">

                        <ul>

                            <!-- Previous -->
                            <?php if ($page > 1): ?>

                                <li>

                                    <a href="blogs.php?page=<?= $page - 1; ?>">

                                        <i class="fas fa-arrow-left"></i>

                                    </a>

                                </li>

                            <?php endif; ?>


                            <!-- Page Numbers -->
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                                <li class="<?= ($i == $page) ? 'active' : ''; ?>">

                                    <a href="blogs.php?page=<?= $i; ?>">

                                        <?= $i; ?>

                                    </a>

                                </li>

                            <?php endfor; ?>


                            <!-- Next -->
                            <?php if ($page < $totalPages): ?>

                                <li>

                                    <a href="blogs.php?page=<?= $page + 1; ?>">

                                        <i class="fas fa-arrow-right"></i>

                                    </a>

                                </li>

                            <?php endif; ?>

                        </ul>

                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>
    <!-- blog area end -->


<?php 
  include_once('elements/footer.php');
?>