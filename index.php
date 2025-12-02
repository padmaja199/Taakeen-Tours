<?php include('common/header.php'); ?>
<!-- /Header -->

<!-- Main -->
<main>

    <!-- Hero -->
    <section class="hero" data-aos="fade">
        <h1 class="d-none">Moliva</h1>
        <!-- Carousel -->
        <div id="heroCarousel" class="hero-carousel carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $homeslide_sql = $mysqli->query("SELECT * FROM `homeslide`");
                $i = 0;
                while ($homeslide_row = mysqli_fetch_array($homeslide_sql)) {
                    $active = ($i == 0) ? 'active' : ''; // only first slide active
                ?>
                    <!-- Carousel item -->
                    <div class="hero-item carousel-item  <?php echo $active; ?>">
                        <div class="hero-bg">
                            <img src="uploads/package/<?php echo $homeslide_row['image']; ?>" alt="">
                        </div>
                        <div class="hero-caption text-sm-start">
                            <div class="container">
                                <div class="row">


                                    <h2 class="display-3 hero-title">
                                        <?php echo $homeslide_row['name']; ?>
                                    </h2>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Carousel item -->
                <?php
                    $i++; // increment after processing
                }
                ?>
            </div>
            <div class="carousel-control">
                <button class="carousel-control-next prev-custom" type="button" data-bs-target="#heroCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-prev next-custom" type="button" data-bs-target="#heroCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>

        </div>
        <!-- Carousel -->

        <!-- /Check tour -->
    </section>
    <!-- /Hero -->

    <!-- About -->
    <?php
    $discovermapaka_query = $mysqli->query("SELECT * FROM `discovermapaka` WHERE `id`='1'");
    $discovermapaka_row = mysqli_fetch_array($discovermapaka_query);
    ?>
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-xl-6 order-1 order-xl-0">
                    <div class="pe-xl-5">
                        <div class="image-info image-info-left image-info-right">
                            <div class="image-center">
                                <div class="abt-img">
                                    <img src="<?php echo $discovermapaka_row['image']; ?>" alt="">
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="pe-xl-5">
                        <div class="image-info image-info-right image-info-vertical">

                            <div class="image-center">

                            </div>
                            <div class="info-top-right">
                                <div class="vertical-award rounded shadow-sm">

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Image -->
                </div>
                <div class="col-12 col-xl-6 order-0 order-xl-1">
                    <!-- Content -->
                    <div class="mb-5 mb-xl-0">
                        <div class="block-title">
                            <!-- <small class="sub-title">About us</small> -->
                            <h2 class="h1 title"><?php echo $discovermapaka_row['title']; ?></h2>
                        </div>
                        <p>
                            <?php $string = html_entity_decode($discovermapaka_row['content']);
                            $string = strip_tags($string);
                            if (strlen($string) > 400) {


                                $stringCut = substr($string, 0, 400);
                                $endPoint = strrpos($stringCut, ' ');


                                $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 48);
                                $string .= '...';
                            }
                            echo $string; ?>
                        </p>

                        <div class="pt-3">
                            <a href="about.php" class="btn btn-primary btn-uppercase mnw-180">
                                <span>More About Us</span>
                                <i class="hicon hicon-flights-one-ways"></i>
                            </a>
                        </div>
                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section>
    <!-- /About -->


    <!-- destination -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="destination-slider splide__pagination__start splide">
                <!-- Title -->
                <div class="d-xl-flex align-items-xl-center mb-3">
                    <div class="block-title me-auto">
                        <small class="sub-title">Many tourists visit</small>
                        <h2 class="h1 title">Top Destination</h2>
                    </div>
                    <div class="d-lg-flex align-items-lg mt-3">
                        <!-- <div class="extra-info me-5">
                            <strong>+50</strong>
                            <span>Attractive destinations</span>
                        </div> -->
                        <div class="splide__arrows splide__arrows__right">
                            <button class="splide__arrow splide__arrow--prev me-2">
                                <i class="hicon hicon-edge-arrow-left"></i>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <i class="hicon hicon-edge-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- T/itle -->
                <!-- Destinations -->
                <div class="splide__track pt-2">
                    <ul class="splide__list">

                        <?php
                        $banner_sql = $mysqli->query("SELECT * FROM `airpackage`");
                        $i = 0;
                        while ($banner_row = mysqli_fetch_array($banner_sql)) {
                            $i = $i + 1;
                        ?>
                            <li class="splide__slide">
                                <a href="destination_details.php?dpid=<?php echo $banner_row['id']; ?>" class="destination bottom-overlay hover-effect rounded">
                                    <figure class="image-hover image-hover-overlay">
                                        <div class="desti-img">
                                            <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">

                                        </div>
                                        <!-- <i class="hicon hicon-plus-thin image-hover-icon"></i> -->
                                    </figure>
                                    <div class="bottom-overlay-content bottom-overlay-content-top">
                                        <span class="circle-icon circle-icon-link margin-safari-index1">
                                            <i class="fa-solid fa-sack-dollar"></i><?php echo $banner_row['price']; ?>
                                        </span>
                                    </div>
                                    <div class="bottom-overlay-content">

                                        <div class="destination-content">
                                            <div class="destination-info">
                                                <span><i class="hicon hicon-menu-calendar"></i><?php echo $banner_row['day_night']; ?></span>
                                                <h3 class="destination-title"><?php echo $banner_row['name']; ?></h3>

                                            </div>

                                        </div>
                                    </div>
                                </a>
                            </li>

                        <?php  } ?>


                    </ul>
                </div>
                <!-- /Destinations -->
            </div>

        </div>
    </section>
    <!-- /destination -->







    <!-- safari//// -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="tour-slider-1 splide splide__pagination__start w-100">
                <!-- Title -->
                <div class="d-xl-flex align-items-xl-center mb-3">
                    <div class="block-title me-auto">
                        <small class="sub-title">Many tourists choose</small>
                        <h2 class="h1 title">Top Kenya Safari</h2>
                    </div>
                    <div class="d-lg-flex align-items-lg mt-3">
                        <!-- <div class="extra-info me-md-5">
                            <strong>+80K</strong>
                            <span>Tourists have chosen these tours</span>
                        </div> -->
                        <div class="splide__arrows splide__arrows__right">
                            <button class="splide__arrow splide__arrow--prev me-2">
                                <i class="hicon hicon-edge-arrow-left"></i>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <i class="hicon hicon-edge-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /Title -->
                <!-- Tours list -->
                <div class="splide__track pt-2 pb-2">
                    <ul class="splide__list tour-grid">
                        <?php
                        $banner_sql = $mysqli->query("SELECT * FROM `package`");
                        $i = 0;
                        while ($banner_row = mysqli_fetch_array($banner_sql)) {
                            $i = $i + 1;
                        ?>
                            <li class="splide__slide">
                                <!-- Tour -->
                                <div class="tour-item rounded shadow-sm hover-effect">
                                    <div class="tour-img">
                                        <a href="safari_details.php?safid=<?php echo $banner_row['id']; ?>">
                                            <figure class="image-hover image-hover-overlay ">
                                                <div class="tour-img">
                                                    <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">
                                                </div>
                                                <!-- <i class="hicon hicon-plus-thin image-hover-icon"></i> -->
                                            </figure>
                                        </a>
                                    </div>
                                    <div class="tour-content tour-content1">
                                        <h3 class="tour-title tour-height-index tour-title1">
                                            <a href="safari_details.php?safid=<?php echo $banner_row['id']; ?>"
                                                class="link-dark link-hover"><?php echo $banner_row['name']; ?></a>
                                        </h3>
                                        <div class="tour-itinerary ">
                                            <span><i
                                                    class="hicon hicon-menu-calendar"></i><?php echo $banner_row['day_night']; ?></span>

                                            <span><i
                                                    class="hicon fa-solid fa-sack-dollar"></i><?php echo $banner_row['price']; ?></span>


                                        </div>

                                        <div class="tour-booking">

                                            <a href="safari_details.php?safid=<?php echo $banner_row['id']; ?>"
                                                class="btn-color">
                                                More details
                                                <i class="hicon hicon-flights-one-ways"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Tour -->
                            </li>
                        <?php } ?>

                    </ul>
                </div>
                <!-- /Tour List -->
            </div>

        </div>
    </section>
    <!--safari//// -->


    <!-- trekking//// -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="tour-slider-4 splide splide__pagination__start w-100">
                <!-- Title -->
                <div class="d-xl-flex align-items-xl-center mb-3">
                    <div class="block-title me-auto">
                        <small class="sub-title">Many tourists choose</small>
                        <h2 class="h1 title">Top Kenya Trekking</h2>
                    </div>
                    <div class="d-lg-flex align-items-lg mt-3">
                        <!-- <div class="extra-info me-md-5">
                            <strong>+80K</strong>
                            <span>Tourists have chosen these tours</span>
                        </div> -->
                        <div class="splide__arrows splide__arrows__right">
                            <button class="splide__arrow splide__arrow--prev me-2">
                                <i class="hicon hicon-edge-arrow-left"></i>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <i class="hicon hicon-edge-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /Title -->
                <!-- Tours list -->
                <div class="splide__track pt-2 pb-2">
                    <ul class="splide__list tour-grid">
                        <?php
                        $banner_sql = $mysqli->query("SELECT * FROM `trekkpackage`");
                        $i = 0;
                        while ($banner_row = mysqli_fetch_array($banner_sql)) {
                            $i = $i + 1;
                        ?>
                            <li class="splide__slide">
                                <!-- Tour -->
                                <div class="tour-item rounded shadow-sm hover-effect">
                                    <div class="tour-img">
                                        <a href="trekking_details.php?trid=<?php echo $banner_row['id']; ?>">
                                            <figure class="image-hover image-hover-overlay ">
                                                <div class="tour-img">
                                                    <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">
                                                </div>
                                                <!-- <i class="hicon hicon-plus-thin image-hover-icon"></i> -->
                                            </figure>
                                        </a>
                                    </div>
                                    <div class="tour-content tour-content1">
                                        <h3 class="tour-title tour-height-index">
                                            <a href="trekking_details.php?trid=<?php echo $banner_row['id']; ?>"
                                                class="link-dark link-hover"><?php echo $banner_row['name']; ?></a>
                                        </h3>
                                        <div class="tour-itinerary ">
                                            <span><i class="hicon hicon-menu-calendar"></i>
                                                <?php echo $banner_row['day_night']; ?></span>

                                            <span><i
                                                    class="hicon fa-solid fa-sack-dollar"></i><?php echo $banner_row['price']; ?></span>


                                        </div>

                                        <div class="tour-booking">

                                            <a href="trekking_details.php?trid=<?php echo $banner_row['id']; ?>"
                                                class="btn-color">
                                                More details
                                                <i class="hicon hicon-flights-one-ways"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Tour -->
                            </li>
                        <?php } ?>

                    </ul>
                </div>
                <!-- /Tour List -->
            </div>

        </div>
    </section>
    <!--trekking//// -->


    <!-- beach//// -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="tour-slider-2 splide splide__pagination__start w-100">
                <!-- Title -->
                <div class="d-xl-flex align-items-xl-center mb-3">
                    <div class="block-title me-auto">
                        <small class="sub-title">Many tourists choose</small>
                        <h2 class="h1 title">Top Kenya Beaches</h2>
                    </div>
                    <div class="d-lg-flex align-items-lg mt-3">

                        <div class="splide__arrows splide__arrows__right">
                            <button class="splide__arrow splide__arrow--prev me-2">
                                <i class="hicon hicon-edge-arrow-left"></i>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <i class="hicon hicon-edge-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /Title -->
                <!-- Tours list -->
                <div class="splide__track pt-2 pb-2">
                    <ul class="splide__list tour-grid">
                        <?php
                        $banner_sql = $mysqli->query("SELECT * FROM `bikingpackage`");
                        $i = 0;
                        while ($banner_row = mysqli_fetch_array($banner_sql)) {
                            $i = $i + 1;
                        ?>
                            <li class="splide__slide">
                                <!-- Tour -->
                                <div class="tour-item rounded shadow-sm hover-effect">
                                    <div class="tour-img">
                                        <a href="beach_details.php?bikid=<?php echo $banner_row['id']; ?>">
                                            <figure class="image-hover image-hover-overlay ">
                                                <div class="tour-img">
                                                    <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">
                                                </div>
                                                <!-- <i class="hicon hicon-plus-thin image-hover-icon"></i> -->
                                            </figure>
                                        </a>
                                    </div>
                                    <div class="tour-content tour-content1">
                                        <h3 class="tour-title tour-height-index">
                                            <a href="beach_details.php?bikid=<?php echo $banner_row['id']; ?>"
                                                class="link-dark link-hover"><?php echo $banner_row['name']; ?></a>
                                        </h3>
                                        <div class="tour-itinerary ">
                                            <span><i class="hicon hicon-menu-calendar"></i>
                                                <?php echo $banner_row['day_night']; ?></span>

                                            <span><i
                                                    class="hicon fa-solid fa-sack-dollar"></i><?php echo $banner_row['price']; ?></span>


                                        </div>

                                        <div class="tour-booking">

                                            <a href="beach_details.php?bikid=<?php echo $banner_row['id']; ?>"
                                                class="btn-color">
                                                More details
                                                <i class="hicon hicon-flights-one-ways"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Tour -->
                            </li>
                        <?php } ?>

                    </ul>
                </div>
                <!-- /Tour List -->
            </div>

        </div>
    </section>
    <!--beachs//// -->


    <!-- Whychoose us//// -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="tour-slider-5 splide splide__pagination__start w-100">
                <!-- Title -->
                <div class="d-xl-flex align-items-xl-center mb-3">
                    <div class="block-title me-auto">
                        <small class="sub-title">Many tourists choose</small>
                        <h2 class="h1 title">Why choose us</h2>
                    </div>
                    <div class="d-lg-flex align-items-lg mt-3">
                        <!-- <div class="extra-info me-md-5">
                            <strong>+80K</strong>
                            <span>Tourists have chosen these tours</span>
                        </div> -->
                        <div class="splide__arrows splide__arrows__right">
                            <button class="splide__arrow splide__arrow--prev me-2">
                                <i class="hicon hicon-edge-arrow-left"></i>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <i class="hicon hicon-edge-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /Title -->
                <!-- Tours list -->
                <div class="splide__track pt-2 pb-2">
                    <ul class="splide__list tour-grid">

                        <?php
                        $banner_sql = $mysqli->query("SELECT * FROM `whychosesus`");
                        $i = 0;
                        while ($banner_row = mysqli_fetch_array($banner_sql)) {
                            $i = $i + 1;
                        ?>

                            <li class="splide__slide">
                                <!-- Tour -->
                                <div class="col-12 col-xl-4 col-md-6 card_width">
                                    <a href="#" class="info-card hover-effect  shadow-sm text-center rounded">
                                        <div class="card-icon">
                                            <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">
                                        </div>
                                        <h3 class="h4 card-title"> <?php echo $banner_row['title']; ?></h3>
                                        <p class="card-desc"> <?php echo html_entity_decode($banner_row['description']); ?>
                                        </p>
                                        <!-- <span class="card-link">
                                        <span>View tours</span>
                                        <i class="hicon hicon-flights-one-ways"></i>
                                    </span> -->
                                    </a>
                                </div>
                                <!-- /Tour -->
                            </li>
                        <?php } ?>

                    </ul>
                </div>
                <!-- /Tour List -->
            </div>

        </div>
    </section>
    <!-- Whychoose us//// -->






    <?php
    $logo_query = $mysqli->query("SELECT * FROM `youtube` WHERE `id`='1'");
    $logo_row = mysqli_fetch_array($logo_query);
    ?>
    <!-- Booking -->
    <section class="p-top-110 p-bottom-110 bg-dark-blue" data-aos="fade"
        style="background-image: url('assets/img/hero/h13.jpg');">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-12 col-xl-8">
                    <div class="text-center">

                        <div class="block-title">
                            <small class="sub-title text-light">Start Exploring</small>
                            <h2 class="h1 title text-black">Are you ready for adventures to Kenya?</h2>
                        </div>
                        <div class="d-md-inline-flex align-items-md-center">
                            <a class="btn-video-play btn-video-play-sm media-glightbox"
                                href="<?php echo $logo_row['link']; ?>"><span></span></a>
                        </div>
                        <div class="d-md-inline-flex align-items-md-center">

                            <a href="make-my-trip.php" class="btn btn-primary btn-uppercase mnw-180 me-2 ms-2 mt-4">
                                <i class="hicon hicon hicon-bold hicon-menu-calendar"></i>
                                <span>Make My Trip</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Booking -->

    <!-- Testimonials -->
    <section class="p-top-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="testimonials-slider-1 splide mb-5">
                <!-- Title -->
                <div class="d-xl-flex align-items-xl-center mb-3">
                    <div class="block-title me-auto">
                        <small class="sub-title">Genuine Reviews</small>
                        <h2 class="h1 title">Tourists talk about us</h2>
                    </div>
                    <div class="d-lg-flex align-items-lg mt-3">
                        <div class="d-md-flex align-items-md-center me-md-4">

                        </div>
                        <div class="splide__arrows splide__arrows__right">
                            <button class="splide__arrow splide__arrow--prev me-2">
                                <i class="hicon hicon-edge-arrow-left"></i>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <i class="hicon hicon-edge-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /Title -->
                <!-- Reviews -->
                <div class="splide__track pt-2 pb-2">
                    <ul class="splide__list">
                        <?php
                        $banner_sql = $mysqli->query("SELECT * FROM `traveller_say_tab`");
                        $i = 0;
                        while ($banner_row = mysqli_fetch_array($banner_sql)) {
                            $i = $i + 1;
                        ?>
                            <li class="splide__slide">
                                <div class="testimonial-box shadow-sm rounded mb-1 hover-effect">
                                    <span class="testimonial-icon">
                                        <i class="hicon hicon-message-right"></i>
                                    </span>
                                    <div class="testimonial-client testi_img">
                                        <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">
                                        <div class="name">
                                            <h3 class="h5 mb-0"><?php echo $banner_row['name']; ?></h3>

                                        </div>
                                    </div>
                                    <div class="testimonial-content">
                                        <blockquote class="testimonial-review">
                                            <?php echo html_entity_decode($banner_row['descr']); ?>
                                        </blockquote>

                                    </div>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
                <!-- /Reviews -->
            </div>
        </div>
    </section>
    <!-- /testimonials -->
    <!-- Travel insight -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <!-- Title -->
            <div class="text-center mb-3">
                <div class="block-title">
                    <small class="sub-title">Our Resent Blog</small>
                    <h2 class="h1 title">Our Latest Blog Post</h2>
                </div>
            </div>
            <!-- /Title -->
            <!-- Post list -->
            <div class="blog-slider-2 splide mb-5">
                <div class="splide__arrows">
                    <button class="splide__arrow splide__arrow--prev">
                        <i class="hicon hicon-edge-arrow-left"></i>
                    </button>
                    <button class="splide__arrow splide__arrow--next">
                        <i class="hicon hicon-edge-arrow-right"></i>
                    </button>
                </div>
                <div class="splide__track pt-2 pb-2">
                    <ul class="splide__list">
                        <?php
                        $banner_sql = $mysqli->query("SELECT * FROM `blogs_tab`");
                        $i = 0;
                        while ($banner_row = mysqli_fetch_array($banner_sql)) {
                            $i = $i + 1;

                        ?>
                            <li class="splide__slide">
                                <!-- Post -->
                                <div class="post shadow-sm rounded hover-effect">
                                    <div class="post-img">
                                        <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>"
                                            class="float-text float-absolute"> <i class="hicon hicon-menu-calendar"></i>
                                            <span><?php echo $banner_row['blog_date']; ?></span></a>
                                        <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>">
                                            <figure class="image-hover image-hover-overlay rounded">
                                                <div class="img-height-blog-index">
                                                    <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">
                                                </div>

                                            </figure>
                                        </a>
                                    </div>
                                    <div class="post-content">
                                        <h3 class="post-title">
                                            <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>">
                                                <?php echo $banner_row['blog_title']; ?>
                                            </a>
                                        </h3>
                                        <div class="post-link">
                                            <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>"
                                                class="circle-icon circle-icon-link">More Details<i
                                                    class="hicon hicon-flights-one-ways fs-4"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Post -->
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
            <!-- /Blog list -->
        </div>
    </section>
    <!-- /Travel insight -->
</main>
<!-- /Main -->
<?php include('common/footer.php'); ?>