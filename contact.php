<?php include('common/header.php'); ?>
<!-- /Header -->

<!-- Main -->
<main>

    <!-- Title -->
    <section class="hero" data-aos="fade">
        <div class="hero-bg">
            <img src="assets/img/about/img5.jpg" alt="">
        </div>
        <div class="bg-content container">
            <div class="hero-page-title">
                <span class="hero-sub-title">Connect with us</span>
                <h1 class="display-4 hero-title2">
                    Contact Us
                </h1>
            </div>

        </div>
    </section>
    <!-- /Title -->

    <!-- About -->
    <section class="bg-gray-gradient p-bottom-90" data-aos="fade">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6">
                    <!-- Contac Information -->
                    <div class="p-top-90 mb-4">
                        <div class="border-bottom pb-4 mb-4">
                            <h2 class="me-auto mb-0">Ready to help you!</h2>
                        </div>
                        <!-- <p class="mb-4">We're here to help and answer any question you might have.</p> -->
                        <div class="row">
                            <div class="col-12">
                                <div class="fw-medium mb-3">
                                    <i class="hicon hicon-flights-pin text-primary me-2"></i>
                                    <span>BrandonEthan House
                                        Kolobot Road, Parklands
                                    </span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="fw-medium mb-3">
                                    <i class="hicon hicon-telephone text-primary me-2"></i>
                                    <span>+254 757 057 057</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="fw-medium mb-3">
                                    <i class="hicon hicon-email-envelope text-primary me-2"></i>
                                    <span>info@taakensafaris.com</span><br>
                                    <span>taakensafaris@gmail.com</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Contac Information -->
                </div>
                <div class="col-12 col-xl-6">
                    <!-- Contact Form -->
                    <div class="form-contact rounded shadow-sm">
                        <form class="needs-validation" method="post" id="contactform" onsubmit="contactsend_enq(event)"
                            name="contactform2">
                            <div class="border-bottom pb-4 mb-4">
                                <h2 class="text-white mb-0">Looking for any help?</h2>
                            </div>
                            <div class="alert d-none" role="alert" id="msg_alert"></div>
                            <div class="form-floating mb-4">
                                <input name="fname" id="fname" type="text" class="form-control shadow-sm"
                                    placeholder="Your Name" required>
                                <label for="txtYourName">Your Name *</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input name="eemail" id="eemail" type="email" class="form-control shadow-sm"
                                    placeholder="Email" required>
                                <label for="txtEmail">Your Email *</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input name="ephone" id="ephone" type="text" class="form-control shadow-sm"
                                    placeholder="Subject" required>
                                <label for="txtSubject">Phoneno *</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input name="esubject" id="esubject" type="text" class="form-control shadow-sm"
                                    placeholder="Subject" required>
                                <label for="txtSubject">Subject *</label>
                            </div>
                            <div class="form-floating mb-4">
                                <textarea name="ecomments" id="ecomments" class="form-control shadow-sm"
                                    placeholder="Message" style="height: 150px" required></textarea>
                                <label for="txtMessage">Message *</label>
                            </div>
                            <button type="submit" class="btn btn-light mnw-180">
                                <i class="hicon hicon-email-envelope"></i>
                                <span> Send message</span>
                            </button>
                            <div class="row">
                                <div class="col-12">
                                </div>
                            </div>
                        </form>
                        <div id="contaenq"></div>
                        <script>
                        function contactsend_enq(event) {
                            // Prevent default form submission
                            if (event) event.preventDefault();

                            // Get form values
                            var name = $("#fname").val().trim();
                            var email = $("#eemail").val().trim();
                            var phoneno = $("#ephone").val().trim();
                            var esubject = $("#esubject").val().trim();
                            var message = $("#ecomments").val().trim();

                            // Validation
                            if (name === '') {
                                alert("Full Name cannot be blank");
                                return false;
                            }
                            if (email === '') {
                                alert("Email cannot be blank");
                                return false;
                            }
                            if (phoneno === '') {
                                alert("Phone No. cannot be blank");
                                return false;
                            }
                            if (esubject === '') {
                                alert("Email Subject cannot be blank");
                                return false;
                            }
                            if (message === '') {
                                alert("Message cannot be blank");
                                return false;
                            }

                            // Ajax submission
                            $.ajax({
                                type: "POST",
                                url: "function.php",
                                data: {
                                    name: name,
                                    email: email,
                                    phoneno: phoneno,
                                    esubject: esubject,
                                    message: message,
                                    action: "contact_submit"
                                },
                                success: function(edata) {
                                    console.log(edata);
                                    if ($.trim(edata) === "successenq") {
                                        $("#contactform").fadeOut();
                                        $("#contaenq").html(
                                            "<p>Your enquiry was successfully sent.</p>");
                                    } else {
                                        $("#contaenq").html(
                                            "<p class='text-danger'>Something went wrong. Please check your input and try again.</p>"
                                        );
                                    }
                                },
                                error: function() {
                                    $("#contaenq").html(
                                        "<p class='text-danger'>Server error. Please try again later.</p>"
                                    );
                                }
                            });

                            return false; // stop default form action
                        }
                        </script>
                    </div>
                    <!-- /Contact Form -->
                </div>
            </div>
        </div>
    </section>
    <!-- /About -->
    <div class="row">
        <div class="col-12">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15955.407888594198!2d36.80652104340015!3d-1.2610626296307457!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f17199c297e71%3A0x7019c24cbb4896d4!2sParklands%2C%20Nairobi%2C%20Kenya!5e0!3m2!1sen!2sin!4v1762249809544!5m2!1sen!2sin"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</main>
<!-- /Main -->

<!-- Footer -->
<?php include('common/footer.php'); ?>