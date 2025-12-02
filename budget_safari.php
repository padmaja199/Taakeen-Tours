<?php include('common/header.php'); ?>

<?php
$sdestid = isset($_GET['catid']) ? intval($_GET['catid']) : 0;

// Optional: if you want to show category name in title
$category_name = '';
if ($sdestid > 0) {
    $dest_sql = $mysqli->query("SELECT * FROM `safaricatparent` WHERE `id`='$sdestid'");
    if ($dest_sql && mysqli_num_rows($dest_sql) > 0) {
        $dest_row = mysqli_fetch_array($dest_sql);
        $category_name = $dest_row['name']; // adjust column name if different
    }
}
?>
<!-- Title -->
<section class="hero" data-aos="fade">
    <div class="hero-bg">
        <img src="assets/img/about/img1.jpg" alt="">
    </div>
    <div class="bg-content container">
        <div class="hero-page-title">
            <!-- <span class="hero-sub-title">Hidden Charm</span> -->
            <h1 class="display-3 hero-title2">
                Budget Safari<?php echo $category_name ? ' - ' . htmlspecialchars($category_name) : ''; ?>
            </h1>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"> Budget
                        Safari<?php echo $category_name ? ' - ' . htmlspecialchars($category_name) : ''; ?></li>

                </ol>
            </div>
        </div>


    </div>
</section>

<!-- /Title -->

<!-- Tours -->
<section class="p-top-90 p-bottom-90 bg-gray-gradient">
    <div class="container">


        <div class="tour-grid">
            <div class="row">
                <?php 
        $query = "SELECT * FROM `package` WHERE `scat`='budget'";
        if ($sdestid > 0) {
            $query .= " AND `categoryid`='$sdestid'";
        }
        $banner_sql = $mysqli->query($query);

        while($banner_row = mysqli_fetch_array($banner_sql)) {
      ?>
                <div class="col-12 col-xxl-4 col-xl-4 col-md-6" data-aos="fade">
                    <!-- Tour -->
                    <div class="tour-item rounded shadow-sm hover-effect mb-4">
                        <div class="tour-imgg">
                            <a href="safari_details.php?safid=<?php echo $banner_row['id']; ?>">
                                <figure class="image-hover image-hover-overlay ">
                                    <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">

                                </figure>
                            </a>

                        </div>
                        <div class="tour-content tour-content1">
                            <h3 class="tour-title tour-title1">
                                <a href="safari_details.php?safid=<?php echo $banner_row['id']; ?>"
                                    class="link-dark link-hover"><?php echo $banner_row['name']; ?></a>
                            </h3>
                            <div class="tour-itinerary">
                                <span><i
                                        class="hicon hicon-menu-calendar"></i><?php echo $banner_row['day_night']; ?></span>
                                <span><i
                                        class="fa-solid fa-sack-dollar hicon"></i><?php echo $banner_row['price']; ?></span>
                            </div>

                            <div class="tour-booking more-btnn">

                                <a href="safari_details.php?safid=<?php echo $banner_row['id']; ?>"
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