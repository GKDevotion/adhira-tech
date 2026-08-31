<?php

include_once('elements/header.php');
include_once('include/data/blog-data.php');


// Get blog slug from URL
$blogSlug = $_GET['blog'] ?? '';


// Find selected blog
$selectedBlog = null;

foreach ($blogArr as $blog) {

    if ($blog['slug'] === $blogSlug) {

        $selectedBlog = $blog;

        break;
    }
}


// Blog not found
if (!$selectedBlog) {

    http_response_code(404);

    echo '<div class="container ptb-100">';
    echo '<h2>Blog Not Found</h2>';
    echo '<p>The blog you are looking for does not exist.</p>';
    echo '<a href="index.php">Back to Home</a>';
    echo '</div>';

    include_once('elements/footer.php');

    exit;
}

?>
<!-- Uni Banner -->
<div class="uni-banner">

    <div class="container">

        <div class="uni-banner-text-area">

            <h1>
                <?= htmlspecialchars($selectedBlog['title']); ?>
            </h1>

            <ul>

                <li>
                    <a href="index.php">Home</a>
                </li>

                <li>
                    Blog Details
                </li>

            </ul>

        </div>

    </div>

</div>
<!-- Uni Banner End -->


<!-- Blog Details Area -->
<div class="blog-details ptb-100">

    <div class="container">

        <div class="row">


            <!-- Main Content -->
            <div class="col-lg-8 col-md-12 col-sm-12 col-12">

                <div class="blog-details-text-area">


                    <!-- Blog Image -->
                    <div class="blog-details-img">

                        <img
                            src="<?= htmlspecialchars($selectedBlog['image']); ?>"
                            alt="<?= htmlspecialchars($selectedBlog['title']); ?>"
                        >

                    </div>


                    <!-- Blog Meta -->
                    <div class="blog-date mt-20">

                        <ul>

                            <li>
                                <i class="fas fa-user"></i>

                                By <?= htmlspecialchars($selectedBlog['author']); ?>
                            </li>

                            <li>
                                <i class="far fa-calendar-alt"></i>

                                <?= htmlspecialchars($selectedBlog['date']); ?>
                            </li>

                            <li>
                                <i class="fas fa-folder"></i>

                                <?= htmlspecialchars($selectedBlog['category']); ?>
                            </li>

                        </ul>

                    </div>


                    <!-- Blog Title -->
                    <h2>

                        <?= htmlspecialchars($selectedBlog['title']); ?>

                    </h2>


                    <!-- Blog Description -->
                    <p class="lead">

                        <?= htmlspecialchars($selectedBlog['description']); ?>

                    </p>


                    <!-- Main Content -->
                    <?php foreach ($selectedBlog['content'] as $paragraph): ?>

                        <p>

                            <?= htmlspecialchars($paragraph); ?>

                        </p>

                    <?php endforeach; ?>


                    <!-- Benefits -->
                    <h3>
                        Benefits
                    </h3>

                    <ul class="details-list">

                        <?php foreach ($selectedBlog['benefits'] as $benefit): ?>

                            <li>

                                <i class="far fa-arrow-alt-circle-right"></i>

                                <?= htmlspecialchars($benefit); ?>

                            </li>

                        <?php endforeach; ?>

                    </ul>


                    <!-- Process -->
                    <h3>
                        Recommended Approach
                    </h3>

                    <p>
                        A structured approach helps businesses implement the right
                        strategy while maintaining scalability, security, and
                        long-term performance.
                    </p>

                    <ul class="details-list">

                        <?php foreach ($selectedBlog['process'] as $step): ?>

                            <li>

                                <i class="far fa-arrow-alt-circle-right"></i>

                                <?= htmlspecialchars($step); ?>

                            </li>

                        <?php endforeach; ?>

                    </ul>


                    <!-- Back to Blog -->
                    <div class="mt-30">

                        <a
                            href="index.php#blog"
                            class="default-button-3"
                        >

                            <i class="fas fa-long-arrow-alt-left"></i>

                            Back to Blogs

                        </a>

                    </div>


                </div>

            </div>


            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">

                <div class="sidebar-content pt-30">


                    <!-- Search -->
                    <div class="sidebar-card search-box">

                        <form action="blogs.php" method="GET">

                            <div class="input-group">

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Search Here.."
                                >

                                <button
                                    class="btn"
                                    type="submit"
                                >

                                    <i class="fas fa-search"></i>

                                </button>

                            </div>

                        </form>

                    </div>


                    <!-- Categories -->
                    <div class="sidebar-card categories mt-30">

                        <h3>
                            Categories
                        </h3>

                        <ul>

                            <?php

                            $categories = [];

                            foreach ($blogArr as $blog) {

                                if (!in_array($blog['category'], $categories)) {

                                    $categories[] = $blog['category'];

                                }

                            }

                            ?>


                            <?php foreach ($categories as $category): ?>

                                <li>

                                    <a href="blogs.php?category=<?= urlencode($category); ?>">

                                        <i class="fas fa-angle-right"></i>

                                        <?= htmlspecialchars($category); ?>

                                    </a>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>


                    <!-- Recent Blogs -->
                    <div class="sidebar-card categories mt-30">

                        <h3>
                            Recent Blogs
                        </h3>

                        <ul>

                            <?php foreach (array_slice($blogArr, 0, 5) as $recentBlog): ?>

                                <li>

                                    <a href="blog-details.php?blog=<?= urlencode($recentBlog['slug']); ?>">

                                        <i class="fas fa-angle-right"></i>

                                        <?= htmlspecialchars($recentBlog['title']); ?>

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
<!-- Blog Details Area End -->


<?php
include_once('elements/footer.php');
?>