<?php include('common/header.php'); ?>
<?php
if(isset($_GET['scid']))
{
$tcidcat=$_GET['scid'];
$dest_sql=$mysqli->query("SELECT * FROM `safaricatparent` where `id`='$tcidcat'");
$dest_row=mysqli_fetch_array($dest_sql);
$sdestid = $dest_row['id'];
}
?>
<!-- Title -->
<section class="hero" data-aos="fade">
    <div class="hero-bg">
        <img src="uploads/package/<?php echo $dest_row['image']; ?>" alt="">
    </div>
    <div class="bg-content container">
        <div class="hero-page-title">
            <!-- <span class="hero-sub-title">Hidden Charm</span> -->
            <h1 class="display-3 hero-title2">
                <?php echo $dest_row['name']; ?>
            </h1>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>

                    <li class="breadcrumb-item active" aria-current="page"><?php echo $dest_row['name']; ?> </li>
                </ol>
            </div>
        </div>


    </div>
</section>
<!-- /Title -->
<!-- Destination -->
<section class="p-top-90 p-bottom-90 bg-gray-gradient">
    <div class="container">
        <section>
            <div class="col-12 col-xl-12 order-0 order-xl-1">
                <!-- Content -->
                <div class="text-siz text_siz_justify">
                    <p>
                        <?php echo html_entity_decode($dest_row['description']);?>
                    </p>
                </div>


                <!-- /Content -->
            </div>
        </section>
        <!-- Destination list -->
        <div class="row">

            <div class="col-12 col-xxl-4 col-xl-4 col-md-6" data-aos="fade">
                <!-- Destination -->
                <a href="budget_safari.php?catid=<?php echo $dest_row['id']; ?>"
                    class="destination bottom-overlay hover-effect rounded mb-4">
                    <figure class="image-hover image-hover-overlay">
                        <div class="desti-img">
                            <img src="assets/img/tours/ta1.jpg" alt="">
                        </div>

                    </figure>
                    <div class="bottom-overlay-content">
                        <div class="destination-content">
                            <div class="destination-info desti_font">
                                <h3 class="destination-title">Budget safari</h3>


                            </div>

                        </div>
                    </div>
                </a>
                <!-- /Destination -->
            </div>
            <div class="col-12 col-xxl-4 col-xl-4 col-md-6" data-aos="fade">
                <!-- Destination -->
                <a href="mid_rangesafari.php?mcatid=<?php echo $dest_row['id']; ?>"
                    class="destination bottom-overlay hover-effect rounded mb-4">
                    <figure class="image-hover image-hover-overlay">
                        <div class="desti-img">
                            <img src="assets/img/tours/ta1.jpg" alt="">
                        </div>

                    </figure>
                    <div class="bottom-overlay-content">
                        <div class="destination-content">
                            <div class="destination-info desti_font">
                                <h3 class="destination-title">Mid-range safari</h3>


                            </div>

                        </div>
                    </div>
                </a>
                <!-- /Destination -->
            </div>
            <div class="col-12 col-xxl-4 col-xl-4 col-md-6" data-aos="fade">
                <!-- Destination -->
                <a href="luxury_safari.php?lcatid=<?php echo $dest_row['id']; ?>"
                    class="destination bottom-overlay hover-effect rounded mb-4">
                    <figure class="image-hover image-hover-overlay">
                        <div class="desti-img">
                            <img src="assets/img/tours/ta1.jpg" alt="">
                        </div>

                    </figure>
                    <div class="bottom-overlay-content">
                        <div class="destination-content">
                            <div class="destination-info desti_font">
                                <h3 class="destination-title">Luxury safari</h3>


                            </div>

                        </div>
                    </div>
                </a>
                <!-- /Destination -->
            </div>

        </div>

    </div>
</section>
<!-- /Destination -->

</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>