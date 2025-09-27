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
                         <li>About</li>
                     </ul>
                     <h2>About</h2>
                 </div>
             </div>
         </section>
         <!--Page Header End-->

         <!--About Two Start-->
         <section class="about-two">
             <div class="container">
                 <div class="row">
                     <div class="col-xl-5">
                         <div class="about-two__left">
                             <div class="section-title text-left">
                                 <span class="section-title__tagline">About us</span>
                                 {{-- <h2 class="section-title__title">We Make Difference in Your Homes</h2> --}}
                                 <div class="section-title__line"></div>
                             </div>
                             <p class="about-two__text-1">S’Designs was established in 2007 and is more than just a luxury
                                 interior
                                 design and decor firm — it is also a precision-driven manufacturer.</p>
                             <p class="about-two__text-2">Based in Coimbatore, S’Designs is a lifestyle and Luxury Interior
                                 Design firm
                                 dedicated to delivering personalized services tailored to each client's unique
                                 needs and vision. We partner with our clients from the initial concept through
                                 to the final execution, ensuring a seamless experience. S’Designs stands out
                                 as a luxury home furnishing company with a mindful, quality-focused
                                 manufacturing process.</p>

                             {{-- <div class="about-two__points-box">
                                <div class="about-two__points-left">
                                    <ul class="list-unstyled about-two__points">
                                        <li>
                                            <div class="icon">
                                                <span class="icon-confirmation"></span>
                                            </div>
                                            <div class="text">
                                                <p>Quality Material</p>
                                            </div>
                                        </li>
                                    </ul>
                                    <p class="about-two__points-text">Lorem ipsum dolor sit ame ed <br> consectetur nod.
                                    </p>
                                </div>
                                <div class="about-two__points-right">
                                    <ul class="list-unstyled about-two__points">
                                        <li>
                                            <div class="icon">
                                                <span class="icon-confirmation"></span>
                                            </div>
                                            <div class="text">
                                                <p>Unique Walls</p>
                                            </div>
                                        </li>
                                    </ul>
                                    <p class="about-two__points-text">Lorem ipsum dolor sit ame ed <br> consectetur nod.
                                    </p>
                                </div>
                            </div> --}}
                         </div>
                     </div>
                     <div class="col-xl-7">
                         <div class="about-two__right">
                             <div class="about-two__img-box wow slideInRight" data-wow-delay="100ms"
                                 data-wow-duration="2500ms">
                                 <div class="about-two__img-1">
                                     <img src="assets/images/resources/about-two-img-1.jpg" alt="">
                                 </div>
                                 <div class="about-two__img-2">
                                     <img src="assets/images/resources/about-two-img-2.jpg" alt="">
                                 </div>
                                 <div class="about-two__dot">
                                     <img src="assets/images/shapes/about-two-dots.png" alt="">
                                 </div>
                             </div>
                         </div>
                     </div>
                     <p class="about-two__text-2">We believe in the power of transformation that luxury interiors bring —
                         whether you’re selecting a few statement pieces to elevate your space or
                         working with us to craft a fully designed home that reflects your lifestyle.</p>
                 </div>
             </div>
         </section>
         <!--About Two End-->

         <!--Brand One Start-->
         {{-- <section class="brand-one brand-two">
             <div class="container">
                 <div class="brand-one__inner">
                     <div class="row">
                         <div class="col-xl-3">
                             <div class="brand-one__title">
                                 <h2>Trusted by More then 8800 Most Popular Brands</h2>
                             </div>
                         </div>
                         <div class="col-xl-9">
                             <div class="brand-one__main-content">
                                 <div class="thm-swiper__slider swiper-container"
                                     data-swiper-options='{"spaceBetween": 100, "slidesPerView": 5, "autoplay": { "delay": 5000 }, "breakpoints": {
                           "0": {
                               "spaceBetween": 30,
                               "slidesPerView": 2
                           },
                           "375": {
                               "spaceBetween": 30,
                               "slidesPerView": 2
                           },
                           "575": {
                               "spaceBetween": 30,
                               "slidesPerView": 3
                           },
                           "767": {
                               "spaceBetween": 50,
                               "slidesPerView": 4
                           },
                           "991": {
                               "spaceBetween": 50,
                               "slidesPerView": 5
                           },
                           "1199": {
                               "spaceBetween": 100,
                               "slidesPerView": 5
                           }
                       }}'>
                                     <div class="swiper-wrapper">
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-1.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-2.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-3.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-4.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-5.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-1.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-2.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-3.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-4.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                         <div class="swiper-slide">
                                             <img src="assets/images/brand/brand-1-5.png" alt="">
                                         </div><!-- /.swiper-slide -->
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section> --}}
         <!--Brand One End-->

         <!--Testimonial Two Start-->
         {{-- <section class="testimonial-two">
             <div class="testimonial-two-bg"
                 style="background-image: url(assets/images/backgrounds/testimonial-two-bg.jpg);"></div>
             <div class="container">
                 <div class="section-title text-center">
                     <span class="section-title__tagline">testimonials</span>
                     <h2 class="section-title__title">What They Say?</h2>
                     <div class="section-title__line"></div>
                 </div>
                 <div class="row">
                     <div class="col-xl-12">
                         <div class="testimonial-two__inner">
                             <div class="owl-carousel owl-theme thm-owl__carousel testimonial-one__carousel"
                                 data-owl-options='{
                                "loop": true,
                                "autoplay": false,
                                "margin": 30,
                                "nav": false,
                                "dots": true,
                                "smartSpeed": 500,
                                "autoplayTimeout": 10000,
                                "navText": ["<span class=\"fa fa-angle-left\"></span>","<span class=\"fa fa-angle-right\"></span>"],
                                "responsive": {
                                    "0": {
                                        "items": 1
                                    },
                                    "768": {
                                        "items": 2
                                    },
                                    "992": {
                                        "items": 2
                                    },
                                    "1200": {
                                        "items": 3
                                    }
                                }
                            }'>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-1.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">John Smith</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-2.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">Sarah Albert</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-3.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">Kevin Martin</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-1.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">John Smith</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-2.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">Sarah Albert</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-3.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">Kevin Martin</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-1.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">John Smith</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-2.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">Sarah Albert</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                                 <!--Testimonial One Single-->
                                 <div class="testimonial-one__single">
                                     <div class="testimonial-one__quote">
                                         <span class="icon-quotation"></span>
                                     </div>
                                     <p class="testimonial-one__text-2">Lorem ipsum dolor sit amet elit, sed do eiusmod
                                         tempor to incidut labore et dolore magna for aliqua. Quis ipsum suspendisse.</p>
                                     <div class="testimonial-one__client-info">
                                         <div class="testimonial-one__img">
                                             <img src="assets/images/testimonial/testimonial-1-3.jpg" alt="">
                                         </div>
                                         <div class="testimonial-one__client-content">
                                             <h4 class="testimonial-one__client-name">Kevin Martin</h4>
                                             <p class="testimonial-one__client-title">Our Customer</p>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section> --}}
         <!--Testimonial Two End-->

         <!--Leading Start-->
         {{-- <section class="leading">
             <div class="leading-bg-box">
                 <div class="leading-bg jarallax" data-jarallax data-speed="0.2" data-imgPosition="50% 0%"
                     style="background-image: url(assets/images/backgrounds/leading-bg.jpg);"></div>
             </div>
             <div class="container">
                 <div class="row">
                     <div class="col-xl-7 col-lg-6">
                         <div class="leading__left">
                             <div class="leading__video-link">
                                 <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                                     <div class="leading__video-icon">
                                         <span class="fa fa-play"></span>
                                         <i class="ripple"></i>
                                     </div>
                                 </a>
                             </div>
                             <h3 class="leading__title">Leadeing in Interior <br> Design Market</h3>
                         </div>
                     </div>
                     <div class="col-xl-5 col-lg-6">
                         <div class="leading__right">
                             <ul class="list-unstyled leading__points">
                                 <li>
                                     <div class="icon">
                                         <span class="fa fa-check"></span>
                                     </div>
                                     <div class="text">
                                         <p>We’re expert & certified designers</p>
                                     </div>
                                 </li>
                                 <li>
                                     <div class="icon">
                                         <span class="fa fa-check"></span>
                                     </div>
                                     <div class="text">
                                         <p>We use only quality materials</p>
                                     </div>
                                 </li>
                                 <li>
                                     <div class="icon">
                                         <span class="fa fa-check"></span>
                                     </div>
                                     <div class="text">
                                         <p>We care about our customers</p>
                                     </div>
                                 </li>
                                 <li>
                                     <div class="icon">
                                         <span class="fa fa-check"></span>
                                     </div>
                                     <div class="text">
                                         <p>Smart & unique wall designs</p>
                                     </div>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
             </div>
         </section> --}}
         <!--Leading End-->

         <!--Team One Start-->
         {{-- <section class="team-one team-two">
             <div class="container">
                 <div class="team-one__top">
                     <div class="row">
                         <div class="col-xl-7 col-lg-6">
                             <div class="team-one__top-left">
                                 <div class="section-title text-left">
                                     <span class="section-title__tagline">Team members</span>
                                     <h2 class="section-title__title">Meet the Expert Team</h2>
                                     <div class="section-title__line"></div>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xl-5 col-lg-6">
                             <div class="team-one__top-right">
                                 <p class="team-one__top-text">Lorem ipsum dolor sit amet elit, sed do eiusmod tempor to
                                     incidut labore et dolore magna for aliqua.</p>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="team-one__bottom">
                     <div class="row">
                         <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="100ms">
                             <!--Team One single-->
                             <div class="team-one__single">
                                 <div class="team-one__img-box">
                                     <div class="team-one__img">
                                         <img src="assets/images/team/team-1-1.jpg" alt="">
                                         <div class="team-one__social">
                                             <a href="#"><i class="fab fa-twitter"></i></a>
                                             <a href="#"><i class="fab fa-facebook"></i></a>
                                             <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                             <a href="#"><i class="fab fa-instagram"></i></a>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="team-one__content">
                                     <div class="team-one__title-box">
                                         <div class="team-one__title-shape">
                                             <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                             <div class="team-one__title-text">
                                                 <p class="team-one__title">Designer</p>
                                             </div>
                                         </div>
                                     </div>
                                     <h3 class="team-one__name"><a href="team-details.html">David Cooper</a></h3>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
                             <!--Team One single-->
                             <div class="team-one__single">
                                 <div class="team-one__img-box">
                                     <div class="team-one__img">
                                         <img src="assets/images/team/team-1-2.jpg" alt="">
                                         <div class="team-one__social">
                                             <a href="#"><i class="fab fa-twitter"></i></a>
                                             <a href="#"><i class="fab fa-facebook"></i></a>
                                             <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                             <a href="#"><i class="fab fa-instagram"></i></a>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="team-one__content">
                                     <div class="team-one__title-box">
                                         <div class="team-one__title-shape">
                                             <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                             <div class="team-one__title-text">
                                                 <p class="team-one__title">Designer</p>
                                             </div>
                                         </div>
                                     </div>
                                     <h3 class="team-one__name"><a href="team-details.html">Monica Manly</a></h3>
                                 </div>
                             </div>
                         </div>
                         <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="300ms">
                             <!--Team One single-->
                             <div class="team-one__single">
                                 <div class="team-one__img-box">
                                     <div class="team-one__img">
                                         <img src="assets/images/team/team-1-3.jpg" alt="">
                                         <div class="team-one__social">
                                             <a href="#"><i class="fab fa-twitter"></i></a>
                                             <a href="#"><i class="fab fa-facebook"></i></a>
                                             <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                             <a href="#"><i class="fab fa-instagram"></i></a>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="team-one__content">
                                     <div class="team-one__title-box">
                                         <div class="team-one__title-shape">
                                             <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                             <div class="team-one__title-text">
                                                 <p class="team-one__title">Designer</p>
                                             </div>
                                         </div>
                                     </div>
                                     <h3 class="team-one__name"><a href="team-details.html">Kevin Martin</a></h3>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </section> --}}
         <section class="team-section">
             <div class="container">
                 <div class="section-header">
                     <h2>WHY CHOOSE US</h2>
                     <div class="section-line"></div>
                 </div>

                 <div class="team-cards">
                     <!-- Team Member 1 -->
                     <div class="team-card ">
                         <div
                             style="display: flex; justify-content: center; gap: 40px; background: #f0f0f0; padding: 30px; border-radius: 10px;">
                             <i class="fa-solid fa-industry fa-4x" style="color: #74104e;"></i>

                         </div>
                         <h3 class="pt-4">100% Factory Made

                         </h3>
                         <p class="team-role">Customized To Your Requirements</p>
                     </div>

                     <!-- Team Member 2 -->
                     <div class="team-card">

                         <div
                             style="display: flex; justify-content: center; gap: 40px; background: #f0f0f0; padding: 30px; border-radius: 10px;">

                             <i class="fa-solid fa-clock fa-4x" style="color: #74104e;"></i>
                         </div>
                         <h3 class="pt-4">10 Years Warranty</h3>
                                                  <p class="team-role">Assured quality and long-lasting durability</p>


                     </div>

                     <!-- Team Member 3 -->
                     <div class="team-card">
                         <div
                             style="display: flex; justify-content: center; gap: 40px; background: #f0f0f0; padding: 20px; border-radius: 10px;">
                             <svg xmlns="http://www.w3.org/2000/svg" width="90" height="90" fill="#74104e"
                                 viewBox="0 0 24 24 ">
                                 <path
                                     d="M12 20a8 8 0 1 1 0-16 8 8 0 0 1 0 16zm-1-9h2V7h-2v4zm1 6a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z" />
                                 <path fill="#fff" d="M15.5 19.5l-2.5-2.5 1.06-1.06L15.5 17.38l3.44-3.44 1.06 1.06z" />
                             </svg>
                         </div>

                         <h3 class="pt-4">Timely Delivery</h3>
                                                                           <p class="team-role">On-time completion and reliable service</p>

                     </div>
                 </div>
             </div>
         </section>


         <div>
             <h2 class="pt-4" style="text-align: center">OUR <span>PROCESS</span></h2>

             <div class="process-container pt-5">

                 <!-- First Row -->
                 <div class="step">
                     <div class="step-icon"> <i class="fas fa-phone"></i></div>
                     <p>Book a Call</p>
                 </div>
                 <div class="step">
                     <div class="step-icon"><i class="ri-layout-line"></i></div>
                     <p>Floor Plan Analysis</p>
                 </div>
                 <div class="step">
                     <div class="step-icon"><i class="ri-map-pin-line"></i></div>
                     <p>Site Visit</p>
                 </div>
                 <div class="step new_step">
                     <div class="step-icon"><i class="ri-money-rupee-circle-line"></i></div>
                     <p>Commercial Confirmation</p>
                 </div>
                 <div></div>
                 <div></div>
                 <div></div>
                 <!-- Design Finalization below -->
                 <div class="step new_step">
                     <div class="step-icon"><i class="ri-draft-line"></i></div>
                     <p>Design Finalization</p>
                 </div>


                 <div class="st" id="step_2">
                     <div class="step-icon"><i class="ri-check-double-line"></i></div>
                     <p style="color: #272763;   font-weight: 600;
             font-size: 16px;">Follow-up & Evaluation</p>
                 </div>
                 <div class="step1" id="step_2">
                     <div class="step-icon"><i class="ri-hand-heart-line"></i></div>
                     <p style="color: #272763;">Project Handover</p>
                 </div>
                 <div class=" step1" id="step_2">
                     <div class="step-icon"><i class="ri-tools-line"></i></div>
                     <p  style="color: #272763;">Site Installation</p>
                 </div>
                 <div class="step1 " id="step_2">
                     <div class="step-icon"><i class="ri-building-2-line"></i></div>
                     <p  style="color: #272763;">Factory Fabrication</p>
                 </div>

             </div>


             <!--Newsletter Start-->
             {{-- <section class="newsletter pt-5">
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
             <section class="newsletter pt-5">
                 <div class="container">
                     <div class="newsletter__inner wow fadeInUp" data-wow-delay="100ms">
                         <div class="newsletter-shape-1"
                             style="background-image: url(assets/images/shapes/newsletter-shape-1.png);"></div>
                         <div class="newsletter__left">
                             <h3 class="newsletter__title">Quality Services provider</h3>
                             <p class="newsletter__text">Quality Services provider Need Our services?</p>
                         </div>
                         <div class="newsletter__right">
                             <div class="newsletter__input-box">

                                 <a href="/contact"> <button class="thm-btn  thm-bn">Contact</button></a>

                             </div>
                         </div>
                     </div>
                 </div>
             </section>
             <!--Newsletter End-->
         @endsection
