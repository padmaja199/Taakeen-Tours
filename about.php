<?php include('common/header.php'); ?>

<!-- Main -->
<main>

    <?php
$aboutus_sql = $mysqli->query("SELECT * FROM `discovermapaka` where `id`='1'");
$aboutus_row = mysqli_fetch_array($aboutus_sql);
?>
    <!-- Title -->
    <section class="hero" data-aos="fade">
        <div class="hero-bg">
            <img src="<?php echo $aboutus_row['image']; ?>" alt="">
        </div>
        <div class="bg-content container">
            <div class="hero-page-title">
                <!-- <span class="hero-sub-title">Hidden Charm</span> -->
                <h1 class="display-3 hero-title2">
                    <?php echo $aboutus_row['title']; ?>
                </h1>
                <div aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About</li>
                    </ol>
                </div>
            </div>


        </div>
    </section>
    <!-- /Title -->



    <!-- About -->
    <section class="p-top-90 p-bottom-90 bg-gray-gradient" data-aos="fade">
        <div class="container">
            <div class="row g-0">

                <div class="col-12 col-xl-12 order-0 order-xl-1">
                    <!-- Content -->
                    <div class="mb-5 mb-xl-0">
                        <div class="block-title">
                            <h2 class="h1 title"><?php echo $aboutus_row['title']; ?></h2>
                        </div>
                        <div class="text-siz text_siz_justify">
                            <p>
                                <?php echo html_entity_decode($aboutus_row['content']); ?></p>
                        </div>

                    </div>
                    <!-- /Content -->
                </div>
            </div>
        </div>
    </section>
    <!-- /About -->


</main>
<!-- /Main -->

<?php include('common/footer.php'); ?>