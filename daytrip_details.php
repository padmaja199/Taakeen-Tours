<?php include('common/header.php'); ?>


<?php
if (isset($_GET['dyid'])) {
    $package_id = $_GET['dyid'];
    $package_sql = $mysqli->query("SELECT * FROM `daytripspackage` where `id`='$package_id'");
    $package_row = mysqli_fetch_array($package_sql);
    $packagename = $package_row['name'];
    $durations = $package_row['day_night'];
    $priceperperson = $package_row['price'];
    $covered = $package_row['covered'];

    $npcid = $package_row['categoryid'];
    $nationalpcat_sql = $mysqli->query("SELECT * FROM `daytripscatparent` where `id`='$npcid'");
    $nationalpcat_row = mysqli_fetch_array($nationalpcat_sql);
    $nationalpcatnm = $nationalpcat_row['name'];


    $packagebannersSql = $mysqli->query("select * from `daytripspackage_banner` where `uid`='$package_id'");

    $packagehighlightsSql = $mysqli->query("select * from `daytripspackage_highlights` where `package_id`='$package_id'");

    $airpacktab = $mysqli->query("SELECT * FROM `daytripspackage_title_desc_tab` WHERE `package_id`='$package_id'");
}
?>
<!-- Title -->
<section class="hero" data-aos="fade">
    <div class="hero-bg">
        <img src="uploads/package/<?php echo $package_row['image']; ?>" alt="">
    </div>
    <div class="bg-content container">
        <div class="hero-page-title">
            <!-- <span class="hero-sub-title">Hidden Charm</span> -->
            <h1 class="display-3 hero-title2">
                <?php echo $package_row['name']; ?>
            </h1>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="destination.php">Destination</a></li>
                    <li class="breadcrumb-item"><a
                            href="destination_catagory.php?npcatid=<?php echo $nationalpcat_row['id']; ?>"><?php echo $nationalpcatnm; ?></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $package_row['name']; ?></li>
                </ol>
            </div>
        </div>


    </div>
</section>
<!-- /Title -->


<!-- Tours -->
<section class="p-top-90 p-bottom-90 bg-gray-gradient">
    <div class="container">
        <!-- Title -->

        <!-- /Title -->
        <!-- Tours & Filters -->
        <div class="row">
            <div class=" col-lg-8">
                <div class="carousel-inner">
                    <h3><?php echo $package_row['name']; ?></h3>
                    <div class="my-item">
                        <div class="post-meta-inner">

                            <div class="time-info pricr-detpag">
                                <h5><i class="fa-solid fa-clock myclock"></i>
                                    <?php echo $package_row['day_night']; ?>
                                </h5>
                            </div>

                        </div>
                        <div class="time-info pricr-detpag">
                            <h5><i
                                    class="fa-solid fa-sack-dollar mysack-dollarr"></i><?php echo $package_row['price']; ?>
                            </h5>
                        </div>
                    </div>








                </div>




                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <?php
            $images = [];
            while ($ban_fetch = mysqli_fetch_array($packagebannersSql)) {
                $images[] = $ban_fetch['image'];
            }
            $total = count($images);
            for ($idx = 0; $idx < $total; $idx++):
        ?>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="<?= $idx ?>"
                            class="<?= $idx === 0 ? 'active' : '' ?>"
                            aria-current="<?= $idx === 0 ? 'true' : 'false' ?>"
                            aria-label="Slide <?= $idx + 1 ?>"></button>
                        <?php endfor; ?>
                    </div>

                    <div class="carousel-inner">
                        <?php foreach ($images as $idx => $img): ?>
                        <div class="carousel-item carousel_hei <?= $idx === 0 ? 'active' : '' ?>">
                            <img src="uploads/package_banner/<?= htmlspecialchars($img) ?>"
                                class="d-block w-100 img-height-safari-slider" alt="Banner <?= $idx + 1 ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>



                <div class="highlight highlight-title">
                    <h3>Highlight</h3>
                    <ul>
                        <?php
                                $m = 0;
                                while ($highlights_fetch = mysqli_fetch_array($packagehighlightsSql)) {
                                    $m++;
                                ?>
                        <li><i class="hicon hicon-bold hicon-positive"></i>
                            <span><?php echo $highlights_fetch['highlights']; ?></span>
                        </li>
                        <?php } ?>

                    </ul>
                </div>



                <div class="highlight">
                    <div class="tab mb-4">

                        <?php
        $airpacktabm = $mysqli->query("SELECT * FROM `daytripspackage_title_desc_tab` WHERE `package_id`='$package_id'");
        $tabs = [];

        while ($tab_fetch = mysqli_fetch_array($airpacktabm)) {
            $tabs[] = $tab_fetch;
        }

        foreach ($tabs as $index => $tab_fetch) {
            $activeClass = ($index === 0) ? 'active' : '';
            $tabId = "title" . ($index + 1);
        ?>
                        <button class="tablinks <?= $activeClass; ?>" onclick="openCity(event, '<?= $tabId; ?>')"
                            id="<?= ($index === 0) ? 'defaultOpen' : ''; ?>">
                            <?= html_entity_decode($tab_fetch['package_title']); ?>
                        </button>
                        <?php } ?>
                    </div>

                    <?php foreach ($tabs as $index => $tab_fetch) {
        $tabId = "title" . ($index + 1);
    ?>
                    <div id="<?= $tabId; ?>" class="tabcontent <?= ($index === 0) ? 'show active' : ''; ?>"
                        style="display: <?= ($index === 0) ? 'block' : 'none'; ?>;">

                        <div class="card border-0 p-xl-3 shadow-sm" data-aos="fade">
                            <div class="card-body">
                                <?= html_entity_decode($tab_fetch['package_desc']); ?>
                            </div>
                        </div>

                    </div>
                    <?php } ?>

                </div>












            </div>

            <!-- /Tour details -->



            <div class=" col-lg-4">
                <!-- Filter -->
                <aside class="mb-4 ps-xl-2  " data-aos="fade">
                    <div class="blog-sidebar">
                        <!-- </div> -->
                        <!-- Categories -->

                        <div class="widget">
                            <div class="border-bottom mb-3">
                                <h3>Cover Places</h3>
                            </div>
                            <ul class="post-category fw-medium mb-0">
                                <?php
                                $myArray = explode(',', $covered);
                                $length = count($myArray);
                                if ($length >= 1) {
                                    for ($i = 0; $i < $length; $i++) { ?>
                                <li><a><?php print $myArray[$i]; ?></a></li>
                                <?php
                                    }
                                } else { ?>
                                <li>
                                    <a href="#"><?php echo $covered; ?></a>
                                </li>
                                <?php
                                }
                                ?>

                            </ul>
                        </div>

                        <!-- /Categories -->




                        <!-- Booking & Payment -->

                        <div class="widget">
                            <h3 class="widget-title">Enquiry &amp; Form<br> <img src="assets/img/icon/line2.png" alt="">
                            </h3>
                            <!-- <div class="border-bottom pb-4 mb-4">
                                        <h2 class="h3 ff-primary mb-0 text-body-emphasis">Enquiry Form</h2>
                                    </div> -->
                            <form method="post" id="contact-form-main" onsubmit="bookingdaytrips_enq(event)">
                                <div class="border-bottom pb-4 mb-4">

                                    <div class="row g-3">
                                        <div class="col-12 col-md-12">
                                            <div class="mb-2">
                                                <label class="form-label" for="txtFirtname">Your Name<span
                                                        class="text-danger">*</span></label>
                                                <input type="hidden" name="cid" id="cid" value="<?php echo $npcid; ?>">
                                                <input type="hidden" name="airpackageid" id="airpackageid"
                                                    value="<?php echo $package_id; ?>">
                                                <input type="hidden" name="airpackagenm" id="airpackagenm"
                                                    value="<?php echo $packagename; ?>">
                                                <input type="hidden" name="price" id="price"
                                                    value="<?php echo $priceperperson; ?>">
                                                <input type="text" class="form-control shadow-sm" id="tob_name"
                                                    name="tob_name" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12">
                                            <div class="mb-2">
                                                <label class="form-label" for="txtEmail">Your Email<span
                                                        class="text-danger">*</span></label>
                                                <input type="email" class="form-control shadow-sm" id="tob_email"
                                                    name="tob_email" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <div class="mb-2">
                                                <label class="form-label" for="txtPhone">Phone Number<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control shadow-sm" id="tob_phone"
                                                    name="tob_phone" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12">
                                            <div class="mb-2">
                                                <label class="form-label" for="txtCity">Message<span
                                                        class="text-danger">*</span></label>
                                                <textarea class="form-control shadow-sm" id="mess" name="mess"
                                                    required></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="mt-4 ">
                                    <button type="submit" class="btn btn-primary btn-width">
                                        <i class="hicon hicon-bold hicon-pay-on-checkin"></i>
                                        Submit
                                    </button>
                                </div>
                            </form>
                            <div id="npsucc"></div>

                            <script>
                            function bookingdaytrips_enq(event) {
                                event.preventDefault();

                                const airpackageid = $("#airpackageid").val().trim();
                                const airpackagenm = $("#airpackagenm").val().trim();
                                const tob_name = $("#tob_name").val().trim();
                                const tob_email = $("#tob_email").val().trim();
                                const tob_phone = $("#tob_phone").val().trim();
                                const mess = $("#mess").val().trim();
                                const price = $("#price").val().trim();

                                // Basic validation
                                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                                const phoneRegex = /^[0-9+\-\s()]{7,15}$/;

                                if (!tob_name) {
                                    alert("Name cannot be blank");
                                    return;
                                }
                                if (!tob_email || !emailRegex.test(tob_email)) {
                                    alert("Please enter a valid email address");
                                    return;
                                }
                                if (!tob_phone || !phoneRegex.test(tob_phone)) {
                                    alert("Please enter a valid phone number");
                                    return;
                                }
                                if (!mess) {
                                    alert("Message cannot be blank");
                                    return;
                                }

                                // Disable button during submission
                                $(".vs-btn").prop("disabled", true).text("Sending...");

                                $.ajax({
                                    type: "POST",
                                    url: "function.php",
                                    data: {
                                        airpackageid,
                                        airpackagenm,
                                        tob_name,
                                        tob_email,
                                        tob_phone,
                                        mess,
                                        price,
                                        action: "daytripssptourenquiry"
                                    },
                                    success: function(edata) {
                                        console.log(edata);
                                        if (edata.trim() === "daytripssuccessenq") {
                                            $("#contact-form-main").fadeOut();
                                            $("#npsucc").html(
                                                "<div class='alert alert-success'>Your enquiry was successfully sent.</div>"
                                            );
                                        } else {
                                            $("#npsucc").html(
                                                "<div class='alert alert-danger'>Something went wrong. Please check your details and try again.</div>"
                                            );
                                        }
                                    },
                                    error: function() {
                                        $("#npsucc").html(
                                            "<div class='alert alert-danger'>An error occurred while sending your enquiry. Please try again later.</div>"
                                        );
                                    },
                                    complete: function() {
                                        $(".vs-btn").prop("disabled", false).text("Submit");
                                    }
                                });
                            }
                            </script>

                        </div>

                        <!-- /Booking & Payment -->

                        <div class="widget ">
                            <h3 class="widget-title">Help &amp; Support<br> <img src="assets/img/icon/line2.png" alt="">
                            </h3>
                            <div class="footer-widget-contact">
                                <div class="footer-contact">
                                    <div class="contact-icon"><i class="fa-solid fa-house"></i></div>
                                    <div class="contact-text1 call-details"><a href="#">BrandonEthan House
Kolobot Road, Parklands</a></div>
                                </div>

                                <div class="footer-contact">
                                    <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
                                    <div class="contact-text1 call-details"><a
                                            href="tel:+254723903930">+254723903930</a></div>
                                </div>

                                <div class="footer-contact">
                                    <div class="contact-icon mynew-icon"><i class="fa-solid fa-envelope"></i></div>
                                    <div class="contact-text1 call-details"><a
                                            href="info@hotbedholidaysandtravel.com">info@hotbedholidaysandtravel.com</a>
                                    </div>
                                </div>
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            </div>
                        </div>
                        <div class="widget widget-category">
                            <h3 class="widget-title">Social media <br> <img src="assets/img/icon/line2.png" alt=""></h3>
                            <div class="sidebar-widget-content">
                                <div class="sidebar-widget-content">
                                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                                    <a href="#"><i class="fa-brands fa-pinterest-p"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
                <!-- /Filter form -->
            </div>
        </div>
        <!-- /Tours & Filters -->
    </div>
</section>
<!-- /Tour -->

<!-- About -->

<!-- /About -->

<!-- Travel Insight -->
<section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
    <div class="container">
        <div class="tour-slider-1 splide splide__pagination__start w-100">
            <!-- Title -->
            <div class="d-xl-flex align-items-xl-center mb-3">
                <div class="block-title me-auto">
                    <small class="sub-title">Many tourists choose</small>
                    <h2 class="h1 title"> Related Daytrips </h2>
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
            $packair_sql = $mysqli->query("SELECT * FROM `daytripspackage` where `id`!='$package_id'");
            $i = 0;
            while ($packair_sql_row = mysqli_fetch_array($packair_sql)) {
                $i = $i + 1;
            ?>
                    <li class="splide__slide">
                        <!-- Tour -->
                        <div class="tour-item rounded shadow-sm hover-effect">
                            <div class="tour-img">
                                <a href="daytrip_catagory.php?dyid=<?php echo $packair_sql_row['id']; ?>">
                                    <figure class="image-hover image-hover-overlay ">
                                        <div class="tour-img">
                                            <img src="uploads/package/<?php echo $packair_sql_row['image']; ?>" alt="">
                                        </div>
                                        <!-- <i class="hicon hicon-plus-thin image-hover-icon"></i> -->
                                    </figure>
                                </a>

                            </div>
                            <div class="tour-content">
                                <h3 class="tour-title">
                                    <a href="daytrip_catagory.php?dyid=<?php echo $packair_sql_row['id']; ?>"
                                        class="link-dark link-hover"><?php echo $packair_sql_row['name']; ?></a>
                                </h3>
                                <div class="tour-itinerary">
                                    <span><i class="hicon hicon-menu-calendar"></i>
                                        <?php echo $packair_sql_row['day_night']; ?></span>

                                    <strong><i
                                            class="hicon fa-solid fa-sack-dollar"></i><?php echo $packair_sql_row['price']; ?></strong>


                                </div>

                                <div class="tour-booking">

                                    <a href="daytrip_catagory.php?dyid=<?php echo $packair_sql_row['id']; ?>" class=" ">
                                        Explore Now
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
<!-- /Travel Insigh -->

</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>