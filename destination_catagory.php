<?php include('common/header.php'); ?>
<?php
if(isset($_GET['npcatid']))
{
$tcidcat=$_GET['npcatid'];
$dest_sql=$mysqli->query("SELECT * FROM `nationalpcat` where `id`='$tcidcat'");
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
                    <li class="breadcrumb-item"><a href="destination.php">Destination</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $dest_row['name']; ?></li>
                </ol>
            </div>
        </div>


    </div>
</section>

<!-- /Title -->

<!-- Tours -->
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

        <div class="tour-grid">
            <div class="row">
                <?php 
                    $banner_sql=$mysqli->query("SELECT * FROM `airpackage` where `nparkcatid`='$sdestid'");
                    $i=0;
                    while($banner_row=mysqli_fetch_array($banner_sql))
                    {
                    $i=$i+1;
                    ?>
                <div class="col-12 col-xxl-4 col-xl-4 col-md-6" data-aos="fade">
                    <!-- Tour -->
                    <div class="tour-item rounded shadow-sm hover-effect mb-4">
                        <div class="tour-imgg">
                            <a href="destination_details.php?dpid=<?php echo $banner_row['id']; ?>">
                                <figure class="image-hover image-hover-overlay ">
                                    <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">

                                </figure>
                            </a>

                        </div>
                        <div class="tour-content tour-content1">
                            <h3 class="tour-title">
                                <a href="destination_details.php?dpid=<?php echo $banner_row['id']; ?>"
                                    class="link-dark link-hover"><?php echo $banner_row['name']; ?></a>
                            </h3>
                            <div class="tour-itinerary">
                                <span><i class="hicon hicon-menu-calendar"></i>
                                    <?php echo $banner_row['day_night']; ?></span>
                                <span><i
                                        class="fa-solid fa-sack-dollar hicon"></i></i><?php echo $banner_row['price']; ?></span>
                            </div>

                            <div class="tour-booking more-btnn">

                                <a href="destination_details.php?dpid=<?php echo $banner_row['id']; ?>"
                                    class="circle-icon-link">More details
                                    <i class="hicon hicon-flights-one-ways"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- /Tour -->
                </div>

                <?php } ?>
            </div>

        </div>
        <!-- /Tour grid -->
    </div>
</section>
<!-- /Tour -->

</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>