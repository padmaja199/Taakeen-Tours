<?php include('common/header.php'); ?>

<!-- Title -->
<!-- Title -->
<section class="hero" data-aos="fade">
    <div class="hero-bg">
        <img src="assets/img/about/img8.jpg" alt="">
    </div>
    <div class="bg-content container">
        <div class="hero-page-title">
            <!-- <span class="hero-sub-title">Hidden Charm</span> -->
            <h1 class="display-3 hero-title2">
                Make MY Trip
            </h1>
            <div aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Make My Trip</li>
                </ol>
            </div>
        </div>


    </div>
</section>
<!-- /Title -->
<!-- /Title -->
<section class="p-top-90 p-bottom-90 bg-gray-gradient">
    <div class="container">
        <div class="row g-0">

            <div class="col-12 col-xl-12 p-top-90">
                <!-- Contact Form -->
                <div class="form-contact rounded shadow-sm">
                    <form class="needs-validation" method="post" id="makeMyTripForm" onsubmit="makemytrip_form(event)">
                        <div class="border-bottom pb-4 mb-4">
                            <h2 class="text-white mb-0">Make My Trip</h2>
                        </div>
                        <div class="alert d-none" role="alert" id="msg_alert"></div>
                        <div class="row g-3">
                            <div class="col-12 col-md-12">
                                <label for="txtYourName" class="color-text-lable">First Name *</label>
                                <div class="form-floating mb-4">
                                    <input name="username" id="username" type="text" class="form-control shadow-sm"
                                        placeholder="Your Name" required>

                                </div>
                            </div>

                            <div class="col-12 col-md-6">

                                <label for="txtEmail" class="color-text-lable">Your Email *</label>
                                <div class="form-floating mb-4">
                                    <input name="uemail" id="uemail" type="email" class="form-control shadow-sm"
                                        placeholder="Email" required>

                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="txtYourName" class="color-text-lable">Phone*</label>
                                <div class="form-floating mb-4">
                                    <input name="mmphone" id="mmphone" type="text" class="form-control shadow-sm"
                                        placeholder="Phone" required>


                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="txtYourName" class="color-text-lable">Nationality *</label>
                                <div class="form-floating mb-4">
                                    <input name="nationality" id="nationality" type="text"
                                        class="form-control shadow-sm" placeholder="Nationality" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="txtYourName" class="color-text-lable">Destination *</label>
                                <div class="form-floating mb-4">
                                    <input name="destnm" id="destnm" type="text" class="form-control shadow-sm"
                                        placeholder="Destination" required>

                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="txtYourName" class="color-text-lable">No. Of Adult *</label>
                                <div class="form-floating mb-4">
                                    <input name="adults" id="adults" type="number" class="form-control shadow-sm"
                                        placeholder="No. Of Adult" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="txtYourName" class="color-text-lable">No. Of Children *</label>
                                <div class="form-floating mb-4">
                                    <input name="nochilds" id="nochilds" type="number" class="form-control shadow-sm"
                                        placeholder="child" required>

                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="txtYourName" class="color-text-lable">Start Date *</label>
                                <div class="form-floating mb-4">
                                    <input name="book_date" id="book_date" type="date" class="form-control shadow-sm"
                                        placeholder="Your Name" required>

                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="txtYourName" class="color-text-lable">End Date *</label>
                                <div class="form-floating mb-4">
                                    <input name="return_date" id="return_date" type="date"
                                        class="form-control shadow-sm" placeholder="Your Name" required>

                                </div>
                            </div>
                            <div class="col-12 col-md-12">
                                <label for="txtYourName" class="color-text-lable">Message *</label>
                                <div class="form-floating mb-4">
                                    <textarea name="mmmessage" id="mmmessage" class="form-control shadow-sm"
                                        placeholder="Message" style="height: 150px" required></textarea>

                                </div>
                            </div>
                            <button type="submit" class="btn btn-light mnw-180   btn-hight-maketrip">
                                <i class="hicon hicon-email-envelope"></i>
                                <span> Send message</span>
                            </button>
                            <div class="row">
                                <div class="col-12">
                                </div>
                            </div>
                    </form>
                    <script type="text/javascript">
                    function makemytrip_form(event) {
                        // Prevent default form submission
                        if (event) event.preventDefault();

                        // Get form values
                        var name = $("#username").val();
                        var confirm_email = $("#uemail").val();
                        var number = $("#mmphone").val();
                        var nationality = $("#nationality").val();
                        var destnm = $("#destnm").val();
                        var book_date = $("#book_date").val();
                        var return_date = $("#return_date").val();
                        var adults = $("#adults").val();
                        var childs = $("#nochilds").val();
                        var message = $("#mmmessage").val();

                        // Validation
                        if (name === '') {
                            alert("Name cannot be blank");
                            return false;
                        }
                        if (confirm_email === '') {
                            alert("Email cannot be blank");
                            return false;
                        }
                        if (number === '') {
                            alert("Phone cannot be blank");
                            return false;
                        }
                        if (nationality === '') {
                            alert("Nationality cannot be blank");
                            return false;
                        }
                        if (book_date === '') {
                            alert("Book Date cannot be blank");
                            return false;
                        }
                        if (return_date === '') {
                            alert("Return Date cannot be blank");
                            return false;
                        }
                        if (message === '') {
                            alert("Message cannot be blank");
                            return false;
                        }

                        // AJAX request
                        $.ajax({
                            type: "POST",
                            url: "function.php",
                            data: {
                                name: name,
                                confirm_email: confirm_email,
                                number: number,
                                nationality: nationality,
                                destnm: destnm,
                                adults: adults,
                                childs: childs,
                                book_date: book_date,
                                return_date: return_date,
                                message: message,
                                action: "make_my_submit"
                            },
                            success: function(data) {
                                console.log(data);
                                if ($.trim(data) === "success") {
                                    alert("Thank you!");
                                    window.location = "make-my-trip.php";
                                } else {
                                    alert("Something went wrong. Please try again.");
                                    window.location = "index.php";
                                }
                            },
                            error: function() {
                                alert("Server error. Please try again later.");
                            }
                        });

                        return false; // Prevent normal form submission
                    }
                    </script>
                </div>
                <!-- /Contact Form -->
            </div>
        </div>
    </div>
    </div>
</section>
<!-- /Checkout -->

</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>