<?php include('common/header.php'); ?>

<!-- Title -->
<section class="hero" data-aos="fade">
    <div class="hero-bg">
        <img src="assets/img/about/img7.jpg" alt="">
    </div>
    <div class="bg-content container">
        <div class="hero-page-title">
            <!-- <span class="hero-sub-title">Hidden Charm</span> -->
            <h1 class="display-3 hero-title2">
                Team
            </h1>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Team</li>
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
            <!-- Title -->
            <div class="block-title text-center pb-3">
                <small class="sub-title">Enthusiastic people</small>
                <h2 class="h1 title">Meet our team</h2>
            </div>
            <!-- /Title -->
            <?php
                $homeslide_sql = $mysqli->query("SELECT * FROM `tourguides`");
                $i = 0;
                while ($homeslide_row = mysqli_fetch_array($homeslide_sql)) {
                    $i = $i + 1;
                ?>
            <div class="col-12 col-xl-3 col-md-6" data-aos="fade">
                <div class="team shadow-sm rounded hover-effect mb-4">
                    <figure class="image-hover image-hover-overlay team_img">
                        <img src="uploads/package/<?php echo $homeslide_row['image']; ?>" alt="">
                    </figure>
                    <div class="team-info1">
                        <h3 class="h5 team-name1"> <?php echo $homeslide_row['name']; ?></h3>
                        <span class="team-city1"> <?php echo $homeslide_row['description']; ?></span>

                    </div>
                </div>
            </div>

            <?php } ?>

        </div>
        <!-- /Post list -->

    </div>
</section>
<!-- /Posts -->

</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>