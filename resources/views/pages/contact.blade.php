@extends('layouts.default')


@section('main-page')
    <!--Page Header Start-->
    <section class="page-header">
        <div class="page-header-bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg)">
        </div>
        <div class="container">
            <div class="page-header__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="/">Home</a></li>
                    <li><span>/</span></li>
                    <li>Contact</li>
                </ul>
                <h2>Contact</h2>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <!--Contact Page Start-->
    <section class="contact-page">
        <div class="contact-page-shape-1 float-bob-x">
            <img src="assets/images/shapes/contact-page-shape-1.png" alt="">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div class="contact-page__left">
                        <div class="section-title text-left">
                            <span class="section-title__tagline">Contact us</span>
                            <h2 class="section-title__title">Feel Free to Write</h2>
                            <div class="section-title__line"></div>
                        </div>
                        <div class="contact-page__form">
                            {{-- <form action="assets/inc/sendemail.php" class="comment-one__form contact-form-validated"
                                novalidate="novalidate">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="comment-form__input-box">
                                            <input type="text" placeholder="Your name" name="name">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="comment-form__input-box">
                                            <input type="email" placeholder="Email address" name="email">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="comment-form__input-box">
                                            <input type="text" placeholder="Phone number" name="Phone">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="comment-form__input-box">
                                            <input type="text" placeholder="Place" name="place">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="comment-form__input-box text-message-box">
                                            <textarea name="message" placeholder="Write a message"></textarea>
                                        </div>
                                        <div class="comment-form__btn-box">
                                            <button type="submit" class="thm-btn comment-form__btn">Send a
                                                Message</button>
                                        </div>
                                    </div>
                                </div>
                            </form> --}}
                            <form id="contactForm" action="assets/inc/sendemail.php" method="POST" class="comment-one__form" novalidate>
    <div class="row">
        <div class="col-xl-6">
            <div class="comment-form__input-box">
                <input type="text" placeholder="Your name" name="name" id="name">
                <small class="error text-danger"></small>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="comment-form__input-box">
                <input type="email" placeholder="Email address" name="email" id="email">
                <small class="error text-danger"></small>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="comment-form__input-box">
                <input type="text" placeholder="Phone number" name="phone" id="phone">
                <small class="error text-danger"></small>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="comment-form__input-box">
                <input type="text" placeholder="Place" name="place" id="place">
                <small class="error text-danger"></small>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="comment-form__input-box text-message-box">
                <textarea name="message" id="message" placeholder="Write a message"></textarea>
                <small class="error text-danger"></small>
            </div>
            <div class="comment-form__btn-box pt-3">
                <button type="submit" class="thm-btn comment-form__btn">Send a Message</button>
            </div>
        </div>
    </div>
</form>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
    let valid = true;

    // Clear previous errors
    document.querySelectorAll(".error").forEach(el => el.textContent = "");

    // Name
    const name = document.getElementById("name");
    if (name.value.trim().length < 3) {
        name.nextElementSibling.textContent = "Name must be at least 3 characters.";
        valid = false;
    }

    // Email
    const email = document.getElementById("email");
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
    if (!emailPattern.test(email.value.trim())) {
        email.nextElementSibling.textContent = "Enter a valid email address.";
        valid = false;
    }

    // Phone
    const phone = document.getElementById("phone");
    if (!/^[0-9]{10}$/.test(phone.value.trim())) {
        phone.nextElementSibling.textContent = "Phone must be 10 digits.";
        valid = false;
    }

    // Place
    const place = document.getElementById("place");
    if (place.value.trim() === "") {
        place.nextElementSibling.textContent = "Place is required.";
        valid = false;
    }

    // Message
    const message = document.getElementById("message");
    if (message.value.trim().length < 5) {
        message.nextElementSibling.textContent = "Message must be at least 5 characters.";
        valid = false;
    }

    if (!valid) e.preventDefault(); // stop submission
});
</script>

                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="contact-page__right">
                        <div class="contact-page__details">
                            <ul class="list-unstyled contact-page__details-list">
                                <li>
                                    <span>Call anytime</span>
                                    <p><a href="tel:9894311171">+ 98 (9431) - 1171</a></p>
                                    <p><a href="tel:9025511171">+ 90 (2551) - 1171</a></p>
                                </li>
                                <li>
                                    <span>Send email</span>
                                    <p><a href="mailto:sdesignss099@gmail.com">sdesignss099@gmail.com</a></p>
                                </li>


  <li>
                                    <span>Head Office </span>
                                    <p>12/1B, Gandhiji Road North,
Kannappa Nagar, Sanganoor,</p>
                                    <h5>Coimbatore - 641 027</h5>
                                </li>
                                <li>
                                    <span>Branch</span>
                                    <p>NO:8/53,4th Street, <br> Ranga Nagar Thiruneermalai,</p>
                                    <h5>Chennai-600 044</h5>
                                </li>
                            </ul>
                            {{-- <div class="contact-page__social">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-facebook"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Contact Page End-->

    <!--Google Map Start-->
    <section class="google-map-two">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3888.17887375969!2d80.1251602!3d12.9604032!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a525fb8dd8ce151%3A0xdaad8a67546df8a9!2s8%2C%204th%20St%2C%20Ranga%20Nagar%2C%20Chromepet%2C%20Chennai%2C%20Tamil%20Nadu%20600044!5e0!3m2!1sen!2sin!4v1755926468928!5m2!1sen!2sin"
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>

    </section>
    <!--Google Map End-->

    <!--Newsletter Start-->

    {{-- <section class="newsletter newsletter-two">
            <div class="container">
                <div class="newsletter__inner wow fadeInUp" data-wow-delay="100ms">
                    <div class="newsletter-shape-1"
                        style="background-image: url(assets/images/shapes/newsletter-shape-1.png);"></div>
                    <div class="newsletter__left">
                        <h3 class="newsletter__title">Join Our Newsletter</h3>
                        <p class="newsletter__text">Lorem ipsum dolor amet, elit do eiusmod sed</p>
                    </div>
                    <div class="newsletter__right">
                        <form class="newsletter__form">
                            <div class="newsletter__input-box">
                                <input type="email" placeholder="Enter your email" name="email">
                                <button type="submit" class="thm-btn newsletter__btn">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section> --}}
    <!--Newsletter End-->
@endsection
<style>
    .site-footer__top{
        /* padding: unset !important; */
        margin-top: 120px;
    }
</style>
<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
    let valid = true;

    // Name
    const name = document.getElementById("name");
    if (name.value.trim().length < 3) {
        alert("Name must be at least 3 characters long.");
        name.focus();
        valid = false;
    }

    // Email
    const email = document.getElementById("email");
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!emailPattern.test(email.value)) {
        alert("Please enter a valid email address.");
        email.focus();
        valid = false;
    }

    // Phone
    const phone = document.getElementById("phone");
    if (!/^[0-9]{10}$/.test(phone.value)) {
        alert("Phone number must be 10 digits.");
        phone.focus();
        valid = false;
    }

    // Place
    const place = document.getElementById("place");
    if (place.value.trim() === "") {
        alert("Please enter your place.");
        place.focus();
        valid = false;
    }

    // Message
    const message = document.getElementById("message");
    if (message.value.trim().length < 5) {
        alert("Message must be at least 5 characters long.");
        message.focus();
        valid = false;
    }

    if (!valid) e.preventDefault(); // stop form submit if invalid
});
</script>
