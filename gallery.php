<?php include('common/header.php'); ?>

<!-- Title -->
<section class="hero" data-aos="fade">
    <div class="hero-bg">
        <img src="assets/img/about/img2.jpg" alt="">
    </div>
    <div class="bg-content container">
        <div class="hero-page-title">
            <!-- <span class="hero-sub-title">Hidden Charm</span> -->
            <h1 class="display-3 hero-title2">
                Gallery
            </h1>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                </ol>
            </div>
        </div>


    </div>
</section>
<!-- /Title -->

<section class="p-top-90 p-bottom-90 bg-gray-gradient">
    <div class="container">
        <!-- Photos -->



        <div class="row g-3 align-items-center">
            <?php
            $banner_sql = $mysqli->query("SELECT * FROM `gallery`");
            $i = 0;
            while ($banner_row = mysqli_fetch_array($banner_sql)) {
                $i++;
            ?>
            <div class="col-12 col-xl-4">
                <a href="uploads/gallery/<?php echo $banner_row['image']; ?>" class="glightbox"
                    data-gallery="tour-photos">
                    <figure class="image-hover image-hover-scale image-hover-overlay rounded mb-0">
                        <img src="uploads/gallery/<?php echo $banner_row['image']; ?>" alt="">
                        <i class="hicon hicon-zoom-bold image-hover-icon fs-5"></i>
                    </figure>
                </a>
            </div>

            <?php } ?>
        </div>

        <!-- /Photos -->
</section>

</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>