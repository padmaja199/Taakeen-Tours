<?php include('common/header.php'); ?>



<!-- Title -->
<section class="hero" data-aos="fade">
    <div class="hero-bg">
        <img src="assets/img/about/a14.jpg" alt="">
    </div>
    <div class="bg-content container">
        <div class="hero-page-title">
            <!-- <span class="hero-sub-title">Hidden Charm</span> -->
            <h1 class="display-3 hero-title2">
                Blog
            </h1>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>

                    <li class="breadcrumb-item active" aria-current="page">Blog</li>
                </ol>
            </div>
        </div>


    </div>
</section>

<!-- /Title -->
<!-- Posts -->
<section class="p-top-90 p-bottom-90 bg-gray-gradient">
    <div class="container">
        <!-- Post list -->
        <div class="row">
            <?php
            $banner_sql = $mysqli->query("SELECT * FROM `blogs_tab`");
            $i = 0;
            while ($banner_row = mysqli_fetch_array($banner_sql)) {
                $i = $i + 1;

            ?>
            <div class="col-12 col-xl-4 col-md-6" data-aos="fade">
                <!-- Post -->
                <div class="post shadow-sm rounded hover-effect mb-4">
                    <div class="post-img">
                        <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>"
                            class="float-text float-absolute"><span><?php echo $banner_row['blog_date']; ?></span></a>
                        <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>">
                            <div class="tour-imgg">
                                <figure class="image-hover image-hover-overlay rounded">
                                    <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">

                                </figure>
                            </div>
                        </a>
                    </div>
                    <div class="post-content">
                        <h3 class="post-title">
                            <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>"><?php echo $banner_row['blog_title']; ?>
                            </a>
                        </h3>
                        <div class="post-link">

                            <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>"
                                class="circle-icon1 circle-icon-link">Read more
                                <i class="hicon hicon-flights-one-ways fs-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- /Post -->
            </div>
            <?php } ?>

        </div>
</section>
<!-- /Posts -->

</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>