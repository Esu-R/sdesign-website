 @extends('layouts.default')
 @section('main-page')
     {{-- <section class="main-slider clearfix">
         <div class="swiper-container "
             data-swiper-options='{"slidesPerView": 1, "loop": true,
                "effect": "fade",
                "pagination": {
                "el": "#main-slider-pagination",
                "type": "bullets",
                "clickable": true
                },
                "navigation": {
                "nextEl": "#main-slider__swiper-button-next",
                "prevEl": "#main-slider__swiper-button-prev"
                },
                "autoplay": {
                "delay": 5000
                }}'>
             <div class="swiper-wrapper">

                 <div class="swiper-slide">
                     <div class="image-layer" style="background-image: url(assets/images/backgrounds/main-slider-1-1.jpg);">
                     </div>
                     <div class="container">
                         <div class="row">
                             <div class="col-xl-12">
                                 <div class="main-slider__content">
                                     <div class="main-slider__icon">
                                         <img src="assets/images/shapes/main-slider-icon.png" alt="">
                                     </div>
                                     <div class="main-slider__sub-title-box">
                                         <p class="main-slider__sub-title">welcome to ambed</p>
                                         <div class="main-slider__border-left"></div>
                                         <div class="main-slider__border-right"></div>
                                     </div>
                                     <h2 class="main-slider__title">Quality <br> Wallpapers <span>&</span> <br>
                                         Painting For Home</h2>
                                     <div class="main-slider__btn-box">
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>

             </div>



         </div>
     </section> --}}
     <!-- Your Slider Section -->
     {{-- <section class="main-slider clearfix">
    <div class="swiper-container"
        data-swiper-options='{"slidesPerView":1,"loop":true,"effect":"fade","pagination":{"el":"#main-slider-pagination","type":"bullets","clickable":true},"navigation":{"nextEl":"#main-slider__swiper-button-next","prevEl":"#main-slider__swiper-button-prev"},"autoplay":{"delay":5000}}'>
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="image-layer" style="background-image: url(assets/images/backgrounds/main-slider-1-1.jpg);">
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="main-slider__content">
                                <div class="main-slider__icon">
                                    <img src="assets/images/shapes/main-slider-icon.png" alt="">
                                </div>
                                <div class="main-slider__sub-title-box">
                                    <p class="main-slider__sub-title">welcome to ambed</p>
                                    <div class="main-slider__border-left"></div>
                                    <div class="main-slider__border-right"></div>
                                </div>
                                <h2 class="main-slider__title">
                                    Quality <br> Wallpapers <span>&</span> <br> Painting For Home
                                </h2>
                                <div class="main-slider__btn-box"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Popup Modal -->
<div class="modal fade" id="welcomePopup" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:10px;">
      <div class="modal-header">
        <h5 class="modal-title">Welcome to Ambed</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Thank you for visiting our website. Get in touch with us for offers & services!</p>
        <form>
          <input type="text" class="form-control mb-2" placeholder="Your Name" required>
          <input type="email" class="form-control mb-2" placeholder="Your Email" required>
          <button type="submit" class="btn btn-primary w-100">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Script to show popup on page load -->
<script>
  window.addEventListener("load", function(){
      var popup = new bootstrap.Modal(document.getElementById('welcomePopup'));
      popup.show();
  }); --}}
     {{-- </script> --}}
     <!-- Your Slider Section -->
     <section class="main-slider clearfix">
         <div class="swiper-container"
             data-swiper-options='{"slidesPerView":1,"loop":true,"effect":"fade","pagination":{"el":"#main-slider-pagination","type":"bullets","clickable":true},"navigation":{"nextEl":"#main-slider__swiper-button-next","prevEl":"#main-slider__swiper-button-prev"},"autoplay":{"delay":5000}}'>
             <div class="swiper-wrapper">
                 <div class="swiper-slide">
                     <div class="image-layer" style="background-image: url(assets/images/backgrounds/main-slider-1-1.jpg);">
                     </div>
                     <div class="container">
                         <div class="row">
                             <div class="col-xl-12">
                                 <div class="main-slider__content">
                                     <div class="main-slider__icon">
                                         <img src="assets/images/shapes/main-slider-icon.png" alt="">
                                     </div>
                                     <div class="main-slider__sub-title-box">
                                         <p class="main-slider__sub-title">welcome to ambed</p>
                                         <div class="main-slider__border-left"></div>
                                         <div class="main-slider__border-right"></div>
                                     </div>
                                     <h2 class="main-slider__title">
                                         Quality <br> Wallpapers <span>&</span> <br> Painting For Home
                                     </h2>
                                     <div class="main-slider__btn-box"></div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>


     <!-- Popup Modal -->
     <!-- Modal -->
     <div class="modal fade" id="welcomePopup" tabindex="-1" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content shadow-lg border-0 rounded-4 animate__animated animate__zoomIn">



                 <div class="modal-body p-0">
                     <div class="row g-0">

                         <!-- Left Side -->
                         <div class="col-md-6 d-flex flex-column justify-content-center align-items-center p-5 text-white"
                             style="    background: linear-gradient(135deg, #ffffff 0%, #131331 100%);">
                             <img src="assets/images/resources/Asset.png" alt="Logo"
                                 style="max-width:180px; margin-bottom:20px;">
                             <h4 class="fw-bold">Welcome to s'Designs</h4>
                             <p class="text-center opacity-75">
                                 We provide the best solutions for your needs.<br>
                                 Fill the form to request a callback.
                             </p>
                         </div>

                         <!-- Right Side (Form) -->
                         <div class="col-md-6 p-5">
                             <div class="modal-header border-0">
                                 <h5 class="fw-bold m-0" style="color: black">Enquiry Form</h5>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                             </div>

                             {{-- <div class="modal-header border-0">
                                 <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                             </div>
                             <h5 class="mb-4 fw-bold " style="color: black">Request Form</h5> --}}
                             <form>
                                 <div class="form-floating mb-3">
                                     <input type="text" class="form-control rounded-3" id="name"
                                         placeholder="Your Name" required>
                                     <label for="name">Name</label>
                                 </div>
                                 <div class="form-floating mb-3">
                                     <input type="email" class="form-control rounded-3" id="email"
                                         placeholder="Your Email" required>
                                     <label for="email">Email</label>
                                 </div>
                                 <div class="form-floating mb-3">
                                     <input type="tel" class="form-control rounded-3" id="phone"
                                         placeholder="Your Phone" required>
                                     <label for="phone">Phone</label>
                                 </div>
                                 <div class="form-floating mb-3">
                                     <input type="text" class="form-control rounded-3" id="request"
                                         placeholder="Request For" required>
                                     <label for="request">Request For</label>
                                 </div>
                                 <button type="submit" class="btn w-50 py-2 text-white rounded-3"
                                     style="background:#131331 ">
                                     Submit
                                 </button>
                             </form>
                         </div>

                     </div>
                 </div>

             </div>
         </div>
     </div>

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />




     <script>
         window.addEventListener("load", function() {
             var popup = new bootstrap.Modal(document.getElementById('welcomePopup'));
             popup.show();
         });
     </script>


     <section class="about-one">
         <div class="about-one-shape-2 float-bob-x"></div>
         <div class="about-one-wall">
             <img src="assets/images/shapes/about-one-wall.png" alt="">
         </div>
         <div class="container">
             <div class="row">
                 <div class="col-xl-6">
                     <div class="about-one__left">
                         <div class="section-title text-left">
                             <span class="section-title__tagline">About company</span>
                             <h2 class="section-title__title">We’re Providing Quality Wall Designs</h2>
                             <div class="section-title__line"></div>
                         </div>
                         <p class="about-one__text-1">S’Designs was established in 2007 and is more than just a luxury
                             interior
                             design and decor firm — it is also a precision-driven manufacturer.</p>
                         <ul class="list-unstyled about-one__points">
                             <li>
                                 <div class="about-one__points-content-box">
                                     <div class="about-one__points-icon">
                                         <span class="icon-wallpaper"></span>
                                     </div>
                                     <div class="about-one__points-text-box">
                                         <p class="about-one__points-text">Smart & Unique Wall Work</p>
                                     </div>
                                 </div>
                             </li>
                             <li>
                                 <div class="about-one__points-content-box">
                                     <div class="about-one__points-icon">
                                         <span class="icon-high-quality"></span>
                                     </div>
                                     <div class="about-one__points-text-box">
                                         <p class="about-one__points-text">The Best Quality Standards</p>
                                     </div>
                                 </div>
                             </li>
                         </ul>
                         <p class="about-one__text-2">We believe in the power of transformation that luxury interiors bring
                             —
                             whether you’re selecting a few statement pieces to elevate your space or
                             working with us to craft a fully designed home that reflects your lifestyle.</p>
                         <div class="about-one__contact-us">
                             <div class="about-one__btn-box">
                                 <a href="/about" class="thm-btn about-one__btn">Read More About</a>
                             </div>
                             <div class="about-one__call">
                                 <div class="about-one__call-icon">
                                     <span class="icon-phone-call"></span>
                                 </div>
                                 <div class="about-one__call-text">
                                     <p>Call anytime</p>
                                     <a href="tel:9894311171">+ 98 (9431) - 1171</a>
                                 </div>
                             </div>

                             {{-- <div class="about-one__call">
                                 <div class="about-one__call-icon">
                                     <span class="icon-phone-call"></span>
                                 </div>
                                 <div class="about-one__call-text">
                                     <p>Call anytime</p>
                                     <a href="tel:9894311171">+ 98 (9431) - 1171</a>
                                 </div>
                             </div> --}}
                         </div>
                     </div>
                 </div>
                 <div class="col-xl-6">
                     <div class="about-one__right">
                         <div class="about-one__img-box wow slideInRight" data-wow-delay="100ms"
                             data-wow-duration="2500ms">
                             <div class="about-one__img">
                                 <img src="assets/images/resources/about-one-img-1.jpg" alt="">
                             </div>
                             <div class="about-one__small-img">
                                 <img src="assets/images/resources/about-one-small-img.jpg" alt="">
                             </div>
                             <div class="about-one__project">
                                 <div class="about-one__project-icon">
                                     <span class="icon-wallpaper-1"></span>
                                 </div>
                                 <div class="about-one__project-content">
                                     <h3 class="odometer" data-count="3690">00</h3>
                                     <p class="about-one__project-text">Successful Project</p>
                                 </div>
                             </div>
                             <div class="about-one__shape-1 float-bob-y" style="    background-color: #272763;"></div>
                             <div class="about-one__dot">
                                 <img src="assets/images/shapes/about-one-dots.png" alt="">
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>

     <section class="feature-one">
         <div class="container">
             <ul class="list-unstyled feature-one__list">
                 <!--Feature One Single-->
                 <li class="feature-one__single wow fadeInLeft" data-wow-delay="100ms">
                     <div class="feature-one__content">
                         <div class="feature-one__shape-1">
                             <img src="assets/images/shapes/feature-one-shape-1.png" alt="">
                         </div>
                         <div class="feature-one__shape-2">
                             <img src="assets/images/shapes/feature-one-shape-2.png" alt="">
                         </div>
                         <div class="feature-one__icon">
                             <span class="icon-mind"></span>
                         </div>
                         <h3 class="feature-one__title"><a>Smart Work</a></h3>
                         <p class="feature-one__text">We blend creativity with strategic planning to craft interiors that
                             are both functional and elegant.</p>
                         {{-- <div class="feature-one__arrow">
                             <a href="about.html"><i class="fa fa-arrow-right"></i></a>
                         </div> --}}
                     </div>
                 </li>
                 <!--Feature One Single-->
                 <li class="feature-one__single wow fadeInLeft" data-wow-delay="200ms">
                     <div class="feature-one__content">
                         <div class="feature-one__shape-1">
                             <img src="assets/images/shapes/feature-one-shape-1.png" alt="">
                         </div>
                         <div class="feature-one__shape-2">
                             <img src="assets/images/shapes/feature-one-shape-2.png" alt="">
                         </div>
                         <div class="feature-one__icon">
                             <span class="icon-wallpaper-2"></span>
                         </div>
                         <h3 class="feature-one__title"><a>Unique Designs</a></h3>
                         <p class="feature-one__text">Each space is curated with originality, reflecting your personality
                             and lifestyle in every detail.</p>
                         {{-- <div class="feature-one__arrow">
                             <a href="about.html"><i class="fa fa-arrow-right"></i></a>
                         </div> --}}
                     </div>
                 </li>
                 <!--Feature One Single-->
                 <li class="feature-one__single wow fadeInLeft" data-wow-delay="300ms">
                     <div class="feature-one__content">
                         <div class="feature-one__shape-1">
                             <img src="assets/images/shapes/feature-one-shape-1.png" alt="">
                         </div>
                         <div class="feature-one__shape-2">
                             <img src="assets/images/shapes/feature-one-shape-2.png" alt="">
                         </div>
                         <div class="feature-one__icon">
                             <span class="icon-programmer"></span>
                         </div>
                         <h3 class="feature-one__title"><a>Skilled Team</a></h3>
                         <p class="feature-one__text">Our experienced designers & craftsmen work together to deliver
                             seamless, high-quality results.</p>
                         {{-- <div class="feature-one__arrow">
                             <a href="team.html"><i class="fa fa-arrow-right"></i></a>
                         </div> --}}
                     </div>
                 </li>
                 <!--Feature One Single-->
                 <li class="feature-one__single wow fadeInLeft" data-wow-delay="400ms">
                     <div class="feature-one__content">
                         <div class="feature-one__shape-1">
                             <img src="assets/images/shapes/feature-one-shape-1.png" alt="">
                         </div>
                         <div class="feature-one__shape-2">
                             <img src="assets/images/shapes/feature-one-shape-2.png" alt="">
                         </div>
                         <div class="feature-one__icon">
                             <span class="icon-best-price"></span>
                         </div>
                         <h3 class="feature-one__title"><a>Best Pricing</a></h3>
                         <p class="feature-one__text">We offer premium design solutions tailored to your budget—no
                             compromise on style or quality.</p>
                         {{-- <div class="feature-one__arrow">
                             <a href="contact.html"><i class="fa fa-arrow-right"></i></a>
                         </div> --}}
                     </div>
                 </li>
             </ul>
         </div>
     </section>

     <section class="services-one">
         <div class="services-one-bg-box">
             <div class="services-one-bg jarallax" data-jarallax data-speed="0.2" data-imgPosition="50% 0%"
                 style="background-image: url(assets/images/backgrounds/services-one-bg.jpg);"></div>
         </div>
         <div class="container">
             <div class="section-title text-center">
                 <span class="section-title__tagline" style="color: rgb(39, 39, 99);">Our Services</span>
                 <h2 class="section-title__title" style="color: black">Services We’re Offering</h2>
                 <div class="section-title__line"></div>
             </div>
             <div class="row">
                 <div class="col-xl-4 col-lg-4">
                     <!--Services One Single-->
                     <div class="services-one__single wow fadeInUp" data-wow-delay="100ms">
                         <div class="services-one__img">
                             <img src="assets/images/services/services-1-1.jpg" alt="">
                             <div class="services-one__icon">
                                 <span class="icon-wallpaper-3"></span>
                             </div>
                         </div>
                         <div class="services-one__content">
                             <h3 class="services-one__title"><a href="/service">Residential</a></h3>
                             <p class="services-one__text">Transforming houses into elegant, personalized homes that
                                 reflect your unique style and comfort.
                             </p>
                         </div>
                     </div>
                 </div>
                 <div class="col-xl-4 col-lg-4">
                     <!--Services One Single-->
                     <div class="services-one__single wow fadeInUp" data-wow-delay="200ms">
                         <div class="services-one__img">
                             <img src="assets/images/services/services-1-2.jpg" alt="">
                             <div class="services-one__icon">
                                 <span class="icon-wallpaper-4"></span>
                             </div>
                         </div>
                         <div class="services-one__content">
                             <h3 class="services-one__title"><a href="/service">Commercial</a></h3>
                             <p class="services-one__text">We design interiors for offices, retail spaces, and hospitality
                                 that leave a lasting impression.
                             </p>
                         </div>
                     </div>
                 </div>
                 <div class="col-xl-4 col-lg-4">
                     <!--Services One Single-->
                     <div class="services-one__single wow fadeInUp" data-wow-delay="300ms">
                         <div class="services-one__img">
                             <img src="assets/images/services/services-1-3.jpg" alt="">
                             <div class="services-one__icon">
                                 <span class="icon-paint"></span>
                             </div>
                         </div>
                         <div class="services-one__content">
                             <h3 class="services-one__title"><a href="/service">Other Products</a></h3>
                             <p class="services-one__text">Custom furniture, decor accents, and space-saving solutions
                                 tailored to complete your interior design vision.
                             </p>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>

     <section class="quality-work">
         <div class="quality-work-shape-1 float-bob-x">
             <img src="assets/images/shapes/quality-work-shape-1.png" alt="">
         </div>
         <div class="quality-work-shape-2 float-bob-y">
             <img src="assets/images/shapes/Frame.png" alt="">
         </div>
         <div class="quality-work-shape-3 float-bob-x">
             <img src="assets/images/shapes/quality-work-shape-3.png" alt="">
         </div>
         <div class="quality-work-shape-4">
             <img src="assets/images/shapes/quality-work-shape-4.png" alt="">
         </div>
         <div class="quality-work-shape-5 float-bob-x">
             <img src="assets/images/shapes/quality-work-shape-5.png" alt="">
         </div>
         <div class="container">
             <div class="row">
                 <div class="col-xl-6">
                     <div class="quality-work__left">
                         {{-- <div class="quality-work__img-box">
                             <div class="quality-work__img">
                                 <img src="assets/images/resources/quality-work-img-1.png" alt="">
                             </div>
                             <div class="quality-work__small-img">
                                 <img src="assets/images/resources/quality-work-small-img.jpg" alt="">
                             </div>
                             <div class="quality-work__video-box">
                                 <div class="quality-work__curved-circle-box">
                                     <div class="curved-circle">
                                         <span class="curved-circle--item" style="font-size: 12px">S'DESIGNS WAS
                                             ESTABLISHED IN 2007.</span>
                                     </div>
                                     <div class="quality-work__video-link">
                                         <div>
                                             <span class="fa fa-home" style="font-size: 50px;color: #ffff;"></span>

                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div> --}}
                         <div class="quality-work__img-box">
                             <div class="quality-work__img">
                                 <img src="assets/images/resources/quality-work-img-1.png" alt="">
                             </div>
                             <div class="quality-work__small-img">
                                 <img src="assets/images/resources/quality-work-small-img.jpg" alt="">
                             </div>
                             <div class="quality-work__video-box">
                                 <div class="quality-work__curved-circle-box" style="background-color: black">
                                     <div class="curved-circle">
                                         <span class="curved-circle--item" style="font-size: 12px"><span class="char1"
                                                 style="position: absolute; left: 50%; margin-left: -0.477273em; transform: rotate(-169.292deg); transform-origin: center 3.91735em;">S'</span><span
                                                 class="char2"
                                                 style="position: absolute; left: 50%; margin-left: -0.431818em; transform: rotate(-148.895deg); transform-origin: center 3.91735em;">DESIGNS</span><span
                                                 class="char3"
                                                 style="position: absolute; left: 50%; margin-left: -0.522727em; transform: rotate(-127.479deg); transform-origin: center 3.91735em;">WAS</span><span
                                                 class="char4"
                                                 style="position: absolute; left: 50%; margin-left: -0.25em; transform: rotate(-110.142deg); transform-origin: center 3.91735em;">ESTABLISHED</span><span
                                                 class="char5"
                                                 style="position: absolute; left: 50%; margin-left: -0.454545em; transform: rotate(-94.3343deg); transform-origin: center 3.91735em;">IN</span><span
                                                 class="char6"
                                                 style="position: absolute; left: 50%; margin-left: -0.454545em; transform: rotate(-73.9377deg); transform-origin: center 3.91735em;">2007.</span><span
                                                 class="char7"
                                                 style="position: absolute; left: 50%; margin-left: -0.25em; transform: rotate(174.391deg); transform-origin: center 3.91735em;"></span></span>
                                     </div>
                                     <div class="quality-work__video-link">
                                         <div>
                                             <span class="fa fa-home" style="font-size: 50px;color: #ffff;"></span>

                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>

                     </div>
                 </div>
                 <div class="col-xl-6">
                     <div class="quality-work__right">
                         <div class="section-title text-left">
                             <span class="section-title__tagline">Interior designing</span>
                             <h2 class="section-title__title">Quality Work That Meets Your Expectations</h2>
                             <div class="section-title__line"></div>
                         </div>
                         <p class="quality-work__text-1">We deliver stylish, functional, and lasting interior solutions
                             tailored to your taste and space.</p>
                         <ul class="list-unstyled quality-work__feature">
                             <li>
                                 <div class="icon">
                                     <span class="icon-image-gallery1"></span>
                                 </div>
                                 <div class="text">
                                     <p>Innovative <br> Wallpaper Designs</p>
                                 </div>
                             </li>
                             <li>
                                 <div class="icon">
                                     <span class="icon-wallpaper-5"></span>
                                 </div>
                                 <div class="text">
                                     <p>High Quality Wall <br> Materials</p>
                                 </div>
                             </li>
                         </ul>
                         <p class="quality-work__text-2">Our team blends creativity with craftsmanship to elevate every
                             corner of your space—whether residential or commercial.</p>
                         <div class="quality-work__progress">
                             <div class="quality-work__progress-single">
                                 <h4 class="quality-work__progress-title">Residential Interiors</h4>
                                 <div class="bar">
                                     <div class="bar-inner count-bar" data-percent="98%">
                                         <div class="count-text">98%</div>
                                     </div>
                                 </div>
                             </div>
                             <div class="quality-work__progress-single">
                                 <h4 class="quality-work__progress-title">Commercial Interiors</h4>
                                 <div class="bar marb-0">
                                     <div class="bar-inner count-bar" data-percent="90%">
                                         <div class="count-text">90%</div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>

     <section class="project-one">
         <div class="container">
             <div class="section-title text-center">
                 <span class="section-title__tagline">Successful Project</span>
                 <h2 class="section-title__title">Keep your Eye on Our <br> Latest Projects</h2>
                 <div class="section-title__line"></div>
             </div>
             <div class="project-one__inner">
                 <div class="project-one__main-content">
                     <div class="swiper-container" id="project-one__carousel">
                         <div class="swiper-wrapper">
                             <div class="swiper-slide">
                                 <div class="row">
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__left">
                                             <div class="project-one__img">
                                                 <img src="assets/images/project/about-one-small-img-0.png"
                                                     alt="">
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__right">
                                             <div class="project-one__content-box">
                                                 <div class="project-one-shape-1 float-bob-y">
                                                     <img src="assets/images/shapes/project-one-shape-1.png"
                                                         alt="">
                                                 </div>
                                                 <div class="project-one__content">
                                                     <h4 class="project-one__title">Residential Interiors</h4>
                                                     <p class="project-one__text">Quisque sit amet tincidunt enim.
                                                         Sed dignissim vulputate orci, non lobortis turpis luctus
                                                         eget. Sed sit amet pharetra felis. Nulla semper velit non
                                                         tempus sollicitudin.</p>
                                                     <a href="/Portfolio" class="thm-btn project-one__btn">Read
                                                         More About</a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div><!-- /.swiper-slide -->
                             <div class="swiper-slide">
                                 <div class="row">
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__left">
                                             <div class="project-one__img">
                                                 <img src="assets/images/project/about-one-small-img-2.png"
                                                     alt="">
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__right">
                                             <div class="project-one__content-box">
                                                 <div class="project-one-shape-1 float-bob-y">
                                                     <img src="assets/images/shapes/project-one-shape-1.png"
                                                         alt="">
                                                 </div>
                                                 <div class="project-one__content">
                                                     <h4 class="project-one__title">Commercial Interiors</h4>
                                                     <p class="project-one__text">Quisque sit amet tincidunt enim.
                                                         Sed dignissim vulputate orci, non lobortis turpis luctus
                                                         eget. Sed sit amet pharetra felis. Nulla semper velit non
                                                         tempus sollicitudin.</p>
                                                     <a href="/Portfolio" class="thm-btn project-one__btn">Read
                                                         More About</a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div><!-- /.swiper-slide -->
                             <div class="swiper-slide">
                                 <div class="row">
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__left">
                                             <div class="project-one__img">
                                                 <img src="assets/images/project/about-one-small-img-3.png"
                                                     alt="">
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__right">
                                             <div class="project-one__content-box">
                                                 <div class="project-one-shape-1 float-bob-y">
                                                     <img src="assets/images/shapes/project-one-shape-1.png"
                                                         alt="">
                                                 </div>
                                                 <div class="project-one__content">
                                                     <h4 class="project-one__title">Beauty Parlour</h4>
                                                     <p class="project-one__text">Quisque sit amet tincidunt enim.
                                                         Sed dignissim vulputate orci, non lobortis turpis luctus
                                                         eget. Sed sit amet pharetra felis. Nulla semper velit non
                                                         tempus sollicitudin.</p>
                                                     <a href="/Portfolio" class="thm-btn project-one__btn">Read
                                                         More About</a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div><!-- /.swiper-slide -->
                             <div class="swiper-slide">
                                 <div class="row">
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__left">
                                             <div class="project-one__img">
                                                 <img src="assets/images/project/about-one-small-img-4.png"
                                                     alt="">
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__right">
                                             <div class="project-one__content-box">
                                                 <div class="project-one-shape-1 float-bob-y">
                                                     <img src="assets/images/shapes/about-one-small-img-3.png"
                                                         alt="">
                                                 </div>
                                                 <div class="project-one__content">
                                                     <h4 class="project-one__title">Kitchen</h4>
                                                     <p class="project-one__text">Quisque sit amet tincidunt enim.
                                                         Sed dignissim vulputate orci, non lobortis turpis luctus
                                                         eget. Sed sit amet pharetra felis. Nulla semper velit non
                                                         tempus sollicitudin.</p>
                                                     <a href="/Portfolio" class="thm-btn project-one__btn">Read
                                                         More About</a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div><!-- /.swiper-slide -->
                             <div class="swiper-slide">
                                 <div class="row">
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__left">
                                             <div class="project-one__img">
                                                 <img src="assets/images/project/about-one-small-img-5.png"
                                                     alt="">
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__right">
                                             <div class="project-one__content-box">
                                                 <div class="project-one-shape-1 float-bob-y">
                                                     <img src="assets/images/shapes/project-one-shape-1.png"
                                                         alt="">
                                                 </div>
                                                 <div class="project-one__content">
                                                     <h4 class="project-one__title">Wardrobe</h4>
                                                     <p class="project-one__text">Quisque sit amet tincidunt enim.
                                                         Sed dignissim vulputate orci, non lobortis turpis luctus
                                                         eget. Sed sit amet pharetra felis. Nulla semper velit non
                                                         tempus sollicitudin.</p>
                                                     <a href="/Portfolio" class="thm-btn project-one__btn">Read
                                                         More About</a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="swiper-slide">
                                 <div class="row">
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__left">
                                             <div class="project-one__img">
                                                 <img src="assets/images/project/about-one-small-img-1.png"
                                                     alt="">
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-xl-6 col-lg-6">
                                         <div class="project-one__right">
                                             <div class="project-one__content-box">
                                                 <div class="project-one-shape-1 float-bob-y">
                                                     <img src="assets/images/shapes/project-one-shape-1.png"
                                                         alt="">
                                                 </div>
                                                 <div class="project-one__content">
                                                     <h4 class="project-one__title">Cot</h4>
                                                     <p class="project-one__text">Quisque sit amet tincidunt enim.
                                                         Sed dignissim vulputate orci, non lobortis turpis luctus
                                                         eget. Sed sit amet pharetra felis. Nulla semper velit non
                                                         tempus sollicitudin.</p>
                                                     <a href="/Portfolio" class="thm-btn project-one__btn">Read
                                                         More About</a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>

                 <div class="project-one__thumb-box">
                     <div class="swiper-container" id="project-one__thumb">
                         <div class="swiper-wrapper">
                             <div class="swiper-slide">
                                 <div class="project-one__img-holder">
                                     <img src="assets/images/project/about-one-small-img-0.png" alt="">
                                 </div>
                             </div><!-- /.swiper-slide -->
                             <div class="swiper-slide">
                                 <div class="project-one__img-holder">
                                     <img src="assets/images/project/about-one-small-img-2.png" alt="">
                                 </div>
                             </div><!-- /.swiper-slide -->
                             <div class="swiper-slide">
                                 <div class="project-one__img-holder">
                                     <img src="assets/images/project/about-one-small-img-3.png" alt="">
                                 </div>
                             </div><!-- /.swiper-slide -->
                             <div class="swiper-slide">
                                 <div class="project-one__img-holder">
                                     <img src="assets/images/project/about-one-small-img-4.png" alt="">
                                 </div>
                             </div><!-- /.swiper-slide -->
                             <div class="swiper-slide">
                                 <div class="project-one__img-holder">
                                     <img src="assets/images/project/about-one-small-img-5.png" alt="">
                                 </div>
                             </div>
                             <div class="swiper-slide">
                                 <div class="project-one__img-holder">
                                     <img src="assets/images/project/about-one-small-img-1.png" alt="">
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="project-one__nav">
                         <div class="swiper-button-prev" id="project-one__swiper-button-next">
                             <i class="fa fa-angle-right angle-left"></i>
                         </div>
                         <div class="swiper-button-next" id="project-one__swiper-button-prev">
                             <i class="fa fa-angle-right"></i>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="row">
                 <div class="col-xl-12">
                     <div class="project-one__more-project">
                         <div class="project-one__more-project-content">
                             <p><a href="/Portfolio">View more
                                     projects</a></p>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>


     <section class="brand-one">
         <h2 style="text-align: center">Materials</h2>

         <div class="container">
             <div class="brand-one__inner">
                 <div class="row">
                     <div class="col-xl-12">
                         <div class="brand-one__main-content">
                             <div class="thm-swiper__slider swiper-container"
                                 data-swiper-options='{
                "spaceBetween": 50,
                "slidesPerView": 5,
                "autoplay": { "delay": 3000 },
                "breakpoints": {
                  "0": { "spaceBetween": 20, "slidesPerView": 2 },
                  "575": { "spaceBetween": 20, "slidesPerView": 3 },
                  "767": { "spaceBetween": 30, "slidesPerView": 4 },
                  "991": { "spaceBetween": 40, "slidesPerView": 5 }
                }
              }'>

                                 <div class="swiper-wrapper pt-3">

                                     <div class="swiper-slide">
                                         <div class="material-card">
                                             <img src="assets/images/project/m1.jpg" alt="">
                                             <h5>Plywood</h5>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="material-card">
                                             <img src="assets/images/project/m2.jpg" alt="">
                                             <h5>Engineered Wood</h5>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="material-card">
                                             <img src="assets/images/project/m3.jpg" alt="">
                                             <h5>MDF Board</h5>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="material-card">
                                             <img src="assets/images/project/m4.jpg" alt="">
                                             <h5>HDHMR</h5>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="material-card">
                                             <img src="assets/images/project/m5.jpg" alt="">
                                             <h5>Laminates</h5>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="material-card">
                                             <img src="assets/images/project/m6.jpg" alt="">
                                             <h5>Acrylic Board</h5>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="material-card">
                                             <img src="assets/images/project/m7.jpg" alt="">
                                             <h5>Veneer Finish</h5>
                                         </div>
                                     </div>

                                     <div class="swiper-slide">
                                         <div class="material-card">
                                             <img src="assets/images/project/m8.jpg" alt="">
                                             <h5>PU Finish</h5>
                                         </div>
                                     </div>

                                 </div>
                             </div><!-- swiper end -->
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>




     <section class="newsletter">
         <div class="container">
             <div class="newsletter__inner wow fadeInUp" data-wow-delay="10ms">
                 <div class="newsletter-shape-1"
                     style="background-image: url(assets/images/shapes/newsletter-shape-1.png);"></div>
                 <div class="newsletter__left">
                     <h3 class="newsletter__title">Quality Services provider</h3>
                     <p class="newsletter__text">Quality Services provider Need Our services?</p>
                 </div>
                 <div class="newsletter__right">
                     <div class="newsletter__input-box">

                         <a href="/contact"> <button class="thm-btn thm-bn ">Contact</button></a>

                     </div>
                 </div>
             </div>
         </div>
     </section>
 @endsection
