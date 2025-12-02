<?php include('common/header.php'); ?>


<!-- Main -->
<main>
    <?php
    if (isset($_GET['bid'])) {
        $bid_id = $_GET['bid'];
        $blogs_tab_sql = $mysqli->query("SELECT * FROM `blogs_tab` where `id`='$bid_id'");
        $blogs_tab_row = mysqli_fetch_array($blogs_tab_sql);
    }
    ?>
    <!-- Title -->
    <section class="hero" data-aos="fade">
        <div class="hero-bg">
            <img src="uploads/package/<?php echo $blogs_tab_row['image']; ?>" alt="">
        </div>
        <div class="bg-content container">
            <div class="hero-page-title">
                <!-- <span class="hero-sub-title">Hidden Charm</span> -->
                <h1 class="display-3 hero-title2">
                    <?php echo $blogs_tab_row['blog_title']; ?>
                </h1>
                <div aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>

                        <li class="breadcrumb-item active" aria-current="page">
                            <?php echo $blogs_tab_row['blog_title']; ?></li>
                    </ol>
                </div>
            </div>


        </div>
    </section>
    <!-- /Title -->

    <!-- Post -->
    <section class="pt-5 pb-5 bg-gray-gradient">
        <div class="container">
            <div class="row g-0">
                <div class=" col-lg-8">
                    <div class="pe-xxl-4 me-xxl-2">
                        <!-- post detail -->
                        <div class="card border-0 p-xxl-2 shadow-sm mb-4" data-aos="fade">
                            <div class="card-body">
                                <div class="post-content mb-4">

                                    <div class="blog-image ">
                                        <img src="uploads/package/<?php echo $blogs_tab_row['image']; ?>" alt="">
                                    </div>

                                    <h2><?php echo $blogs_tab_row['blog_title']; ?></h2>
                                    <p>
                                        <?php echo html_entity_decode($blogs_tab_row['description']); ?>
                                    </p>

                                </div>

                            </div>
                        </div>
                        <!-- /post detail -->
                        <!-- Commnents -->
                        <div class="card border-0 shadow-sm" data-aos="fade">
                            <div class="card-body">
                                <div class="mb-5">
                                    <div class="border-bottom pb-4 mb-4">
                                        <h3 class="h4 me-auto mb-0">Comments</h3>
                                    </div>
                                    <?php
                                    $blog_csql = $mysqli->query("SELECT * FROM reviewform where blogid='$bid_id'");
                                    $i = 0;
                                    while ($blog_csql_row = mysqli_fetch_array($blog_csql)) {
                                        $i = $i + 1;
                                    ?>
                                        <div class="comment-list">

                                            <div class="comment-item">
                                                <div class="comment-client">

                                                    <div class="comment-name">
                                                        <strong><?php echo $blog_csql_row['fname']; ?></strong>
                                                        <small><?php echo $blog_csql_row['commentdate']; ?></small>
                                                    </div>

                                                </div>
                                                <p>
                                                    <?php echo html_entity_decode($blog_csql_row['comment']); ?>
                                                </p>
                                            </div>

                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="mb-4" data-aos="fade">
                                    <div class="border-bottom pb-4 mb-4">
                                        <h3 class="h4 me-auto mb-0">Leave a comment</h3>
                                    </div>
                                    <form method="post" id="blogcommentsform" onsubmit="blog_comments(event)">
                                        <div class="row g-4">
                                            <input type="hidden" name="blogidds" id="blogidds"
                                                value="<?php echo $bid_id; ?>">
                                            <div class="col-12 col-md-6">
                                                <div class="form-floating mb-4">

                                                    <input class="form-control shadow-sm" name="fname" id="fname"
                                                        placeholder="name@example.com" required>
                                                    <label for="txtFullname20">Full Name</label>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="form-floating mb-4">
                                                    <input type="email" class="form-control shadow-sm" id="emails"
                                                        name="emails" placeholder="name@example.com" required>
                                                    <label for="txtEmail20">Your Email</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-4">
                                            <textarea class="form-control shadow-sm" placeholder="Enter message..."
                                                name="bmessage" id="bmessage" style="height:180px" required></textarea>
                                            <label for="txtMessage20">Comment</label>
                                        </div>
                                        <button type="submit" class="btn btn-primary" id="btnSubmit20">
                                            <span>Submit</span>
                                        </button>
                                    </form>
                                    <div id="bcoments"></div>

                                    <script>
                                        function blog_comments(event) {
                                            event.preventDefault(); // Prevent default form submission

                                            const blogidds = $("#blogidds").val().trim();
                                            const fname = $("#fname").val().trim();
                                            const emailids = $("#emails").val().trim();
                                            const blogmessage = $("#bmessage").val().trim();

                                            // Simple validation
                                            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                                            if (!fname) {
                                                alert("Name cannot be blank");
                                                return;
                                            }

                                            if (!emailids || !emailRegex.test(emailids)) {
                                                alert("Please enter a valid email address");
                                                return;
                                            }

                                            if (!blogmessage) {
                                                alert("Comment cannot be blank");
                                                return;
                                            }

                                            // Disable the button while submitting
                                            $(".vs-btn").prop("disabled", true).text("Posting...");

                                            $.ajax({
                                                type: "POST",
                                                url: "function.php",
                                                data: {
                                                    blogidds: blogidds,
                                                    fname: fname,
                                                    emailids: emailids,
                                                    blogmessage: blogmessage,
                                                    action: "blogcomments"
                                                },
                                                success: function(edata) {
                                                    console.log(edata);

                                                    if (edata.trim() === "blogsuccessenq") {
                                                        $("#blogcommentsform").fadeOut();
                                                        $("#bcoments").html(
                                                            "<div class='alert alert-success'>Your comment was successfully posted.</div>"
                                                        );
                                                    } else {
                                                        $("#bcoments").html(
                                                            "<div class='alert alert-danger'>Something went wrong. Please try again.</div>"
                                                        );
                                                    }
                                                },
                                                error: function() {
                                                    $("#bcoments").html(
                                                        "<div class='alert alert-danger'>An error occurred while posting your comment. Please try again later.</div>"
                                                    );
                                                },
                                                complete: function() {
                                                    $(".vs-btn").prop("disabled", false).text("Post Comment");
                                                }
                                            });
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>
                        <!-- /Commnent-->
                    </div>
                </div>
                <div class=" col-lg-4">
                    <aside class="ps-xl-4 ms-xl-2 ps-xxl-0 ms-xxl-0">


                        <!-- Popular posts -->
                        <div class="card border-0 shadow-sm mb-4" data-aos="fade">
                            <div class="card-body">
                                <div class="border-bottom mb-4">
                                    <h3>Recent posts</h3>
                                </div>

                                <ul class="list-unstyled border-bottom mb-4">
                                    <?php
                                    $banner_sql = $mysqli->query("SELECT * FROM `blogs_tab` where `id`!='$bid_id'");
                                    $i = 0;
                                    while ($banner_row = mysqli_fetch_array($banner_sql)) {
                                        $i = $i + 1;
                                    ?>
                                        <li class="mb-4">
                                            <div class="display-flex-blog">
                                                <figure class="img-height-blog blog-cover-img">
                                                    <img src="uploads/package/<?php echo $banner_row['image']; ?>" alt="">
                                                </figure>
                                                <a href="blog-details.php?bid=<?php echo $banner_row['id']; ?>"
                                                    class="d-block link-dark link-hover fw-medium">
                                                    <h4 class="h6 mb-2"><?php echo $banner_row['blog_title']; ?></h4>
                                                    <div class="text-secondary fw-normal fsm-4">
                                                        <div class="d-inline-block me-2">
                                                            <i class="hicon hicon-menu-calendar"></i>
                                                            <span> <?php echo $banner_row['blog_date']; ?></span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-4" data-aos="fade">
                            <div class="widget  ">
                                <h3 class="widget-title">Help &amp; Support<br> <img src="assets/img/icon/line2.png"
                                        alt="">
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
                                                href="tel:‪+254 757 057 057">‪+254 757 057 057</a></div>
                                    </div>

                                    <div class="footer-contact">
                                        <div class="contact-icon mynew-icon"><i class="fa-solid fa-envelope"></i></div>
                                        <div class="contact-text1 call-details"><a
                                                href="charlesndegwa01@gmail.com">charlesndegwa01@gmail.com</a>
                                        </div>
                                    </div>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-4" data-aos="fade">
                            <div class="widget widget-category">
                                <h3 class="widget-title">Social media <br> <img src="assets/img/icon/line2.png" alt="">
                                </h3>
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





                        <!-- /Popular posts -->

                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- Post -->



</main>
<!-- /Main -->

<?php include('common/footer.php'); ?>