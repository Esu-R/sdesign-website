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
                    <li>Portfolio</li>
                </ul>
                <h2>Portfolio</h2>
            </div>
        </div>
    </section>
    <!--Page Header End-->






    {{-- <section class="gallery-page">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-5">
                    <div class="service-details__left">
                        <div class="service-details__category">
                            <ul class="service-details__category-list list-unstyled">
                                <li class="active">
                                    <a onclick="setActive(this); filterItems('residential')">
                                        Residential <span class="fa fa-angle-right"></span>
                                    </a>
                                </li>
                                <li>
                                    <a onclick="setActive(this); filterItems('commercial')">
                                        Commercial <span class="fa fa-angle-right"></span>
                                    </a>
                                </li>
                                <li>
                                    <a onclick="setActive(this); filterItems('other')">
                                        Other Products <span class="fa fa-angle-right"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Residential -->
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item residential">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-1.jpg" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-1.jpg">
                                    <span class="icon-plus-symbol"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commercial -->
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item commercial">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-2.jpg" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-2.jpg">
                                    <span class="icon-plus-symbol"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Other Products -->
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item other">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-3.jpg" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-3.jpg">
                                    <span class="icon-plus-symbol"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section> --}}
    <style>
        /* Category list horizontal */
        .service-details__category-list {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 10px;
            /* space between items */
        }

        .service-details__category-list li {
            list-style: none;
        }

        .service-details__category-list li a {
            display: inline-block;
            padding: 10px 20px;
            background: #f8f8f8;
            color: #444;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .service-details__category-list li a:hover {
            /* background: #eaeaea; */
        }

        .service-details__category-list li.active a {
            background: #1a0c4f;
            color: #fff;
        }
    </style>

    <section class="gallery-page">
        <div class="container">
            <div class="service-details__category text-center mb-4">
                <ul class="service-details__category-list list-unstyled">
                    <li class="active pt-2">
                        <a onclick="setActive(this); filterItems('residential')">
                            All

                        </a>
                    </li>
                    <li>
                        <a onclick="setActive(this); filterItems('residential')" class="cor">
                            Residential Interiors

                        </a>
                    </li>
                    <li>
                        <a onclick="setActive(this); filterItems('commercial')" class="cor">
                            Commercial Interiors
                        </a>
                    </li>
                    <li>
                        <a onclick="setActive(this); filterItems('other')" class="cor">
                            Beauty Parlour
                        </a>
                    </li>
                    <li>
                        <a onclick="setActive(this); filterItems('Kitchen')" class="cor">
                            Kitchen, Wardrobe & Cot
                        </a>
                    </li>

                </ul>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item residential">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-0001.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-0001.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item residential">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-001.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-001.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item residential">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-01.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-01.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item commercial">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-0002.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-0002.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item commercial">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-002.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-002.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item commercial">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-02.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-02.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item other">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-003.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-003.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item other">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-03.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-03.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item other">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-0003.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-0003.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item  Kitchen">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-00004.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-00004.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item  Kitchen">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-0004.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-0004.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item  Kitchen">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-004.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-004.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item  Kitchen">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-04.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-04.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 filter-item  Kitchen">
                    <!--Gallery Page Single-->
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-4.png" alt="">
                            <div class="gallery-page__icon">
                                <a class="img-popup" href="assets/images/gallery/gallery-page-4.png"><span
                                        class="icon-plus-symbol"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <section class="gallery-page">
        <div class="container">
            <!-- Top Horizontal Filter Menu -->
            <div class="service-details__category text-center mb-4">
                <ul class="service-details__category-list list-unstyled">
                    <li class="active pt-2">
                        <a onclick="setActive(this); filterItems('residential')">
                            All

                        </a>
                    </li>
                    <li>
                        <a onclick="setActive(this); filterItems('residential')">
                            Residential Interiors

                        </a>
                    </li>
                    <li>
                        <a onclick="setActive(this); filterItems('commercial')">
                            Commercial Interiors
                        </a>
                    </li>
                    <li>
                        <a onclick="setActive(this); filterItems('other')">
                            Beauty Parlour
                        </a>
                    </li>
                    <li>
                        <a onclick="setActive(this); filterItems('other')">
                            Kitchen, Wardrobe & Cot
                        </a>
                    </li>

                </ul>
            </div>

            <!-- Gallery Items -->
            <div class="row">
                <!-- Residential -->
                <div class="col-md-4 filter-item residential">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-1.jpg" alt="">
                        </div>
                    </div>
                </div>

                <!-- Commercial -->
                <div class="col-md-4 filter-item commercial">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-2.jpg" alt="">
                        </div>
                    </div>
                </div>

                <!-- Other -->
                <div class="col-md-4 filter-item other">
                    <div class="gallery-page__single">
                        <div class="gallery-page__img">
                            <img src="assets/images/gallery/gallery-page-3.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}


    <!--Newsletter Start-->
    {{-- <section class="newsletter">
        <div class="container">
            <div class="newsletter__inner wow fadeInUp" data-wow-delay="100ms">
                <div class="newsletter-shape-1"
                    style="background-image: url(assets/images/shapes/newsletter-shape-1.png);">
                </div>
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
    <section class="newsletter">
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

                        <a href="/contact"> <button class="thm-btn thm-bn ">Contact</button></a>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Newsletter End-->
@endsection
{{-- <script>
    function filterItems(category) {
        let items = document.querySelectorAll(".filter-item");
        items.forEach(item => {
            if (category === "all") {
                item.style.display = "block";
            } else {
                if (item.classList.contains(category)) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            }
        });
    }
</script>
<script>
    function setActive(el) {
        document.querySelectorAll('.service-details__category-list li')
            .forEach(li => li.classList.remove('active'));

        el.parentElement.classList.add('active');
    }
</script> --}}
<script>
    function setActive(el) {
        document.querySelectorAll('.service-details__category-list li')
            .forEach(li => li.classList.remove('active'));

        el.parentElement.classList.add('active');
    }

    function filterItems(category) {
        let items = document.querySelectorAll('.filter-item');
        items.forEach(item => {
            if (category === 'all' || item.classList.contains(category)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>
