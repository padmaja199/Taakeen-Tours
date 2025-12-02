<?php include('common/header.php'); ?>

<!-- Title -->
<section class="hero" data-aos="fade">
    <div class="hero-bg">
        <img src="assets/img/about/img1.jpg" alt="">
    </div>
    <div class="bg-content container">
        <div class="hero-page-title">
            <!-- <span class="hero-sub-title">Hidden Charm</span> -->
            <h1 class="display-3 hero-title2">
                Daytrip
            </h1>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Daytrip </li>
                </ol>
            </div>
        </div>


    </div>
</section>
<!-- /Title -->
<!-- Destination -->
<section class="p-top-90 p-bottom-90 bg-gray-gradient">
    <div class="container">
        <!-- Title -->

        <!-- Destination list -->
        <div class="row">
            <?php
            $nationalpcat_sql = $mysqli->query("SELECT * FROM `daytripscatparent`");
            $i = 0;
            while ($npcat_row = mysqli_fetch_array($nationalpcat_sql)) {
                $i = $i + 1;
            ?>
            <div class="col-12 col-xxl-4 col-xl-4 col-md-6" data-aos="fade">
                <!-- Destination -->
                <a href="daytrip_catagory.php?dayid=<?php echo $npcat_row['id']; ?>"
                    class="destination bottom-overlay hover-effect rounded mb-4">
                    <figure class="image-hover image-hover-overlay">
                        <div class="desti-img">
                            <img src="uploads/package/<?php echo $npcat_row['image']; ?>" alt="">
                        </div>

                    </figure>
                    <div class="bottom-overlay-content">
                        <div class="destination-content">
                            <div class="destination-info desti_font">
                                <h3 class="destination-title"><?php echo $npcat_row['name']; ?></h3>


                            </div>

                        </div>
                    </div>
                </a>
                <!-- /Destination -->
            </div>
            <?php } ?>
        </div>

    </div>
</section>
<!-- /Destination -->

</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>