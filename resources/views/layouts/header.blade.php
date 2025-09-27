<header class="main-header clearfix">
    <div class="main-header__top">
        <div class="container">
            <div class="main-header__top-inner clearfix">
                <div class="main-header__logo">
                    <a href="index.html">
                        <img src="assets/images/resources/Asset.png" alt="" class="dark-logo" style="width: 160px;">

                    </a>
                </div>


                <div class="main-header__top-right">
                    <div class="main-header__top-right-content">
                        <div class="main-header__top-address-box">
                            <ul class="list-unstyled main-header__top-address">
                                <li>
                                    <div class="icon">
                                        <span class="icon-phone-call"></span>
                                    </div>
                                    <div class="content">
                                        <p style="color: black;">Call anytime</p>
                                        <h5><a href="tel:9894311171">+ 98 (9431) - 1171</a></h5>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="icon-message"></span>
                                    </div>
                                    <div class="content">
                                        <p style="color: black;">Send email</p>
                                        <h5><a href="mailto:sdesignss099@gmail.com">sdesignss099@gmail.com</a></h5>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon icon--location">
                                        <span class="icon-location"></span>
                                    </div>
                                    <div class="content">
                                        <p style="color: black;">NO:8/53,4th Street, <br> Ranga Nagar Thiruneermalai,
                                        </p>
                                        <h5>Chennai-600 044</h5>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="main-header__top-right-social">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="main-menu clearfix">
        <div class="main-menu__wrapper clearfix">
            <div class="container">

                <div class="main-menu__wrapper-inner clearfix">
                    <div class="main-menu__left">

                        <div class="main-menu__main-menu-box">
   <li class=" d-stricky-header-block">
                                    <a href="">
                                        <img src="assets/images/resources/Asset.png" alt="" class="dark-logo"
                                            style="width: 160px;margin-right: 100px;">

                                    </a>
                                </li>
                            <a href="" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>

                            <ul class="main-menu__list">


                                <li class="dropdown megamenu">
                                    <a href="/">Home</a>
                                    <span class="main-menu-border"></span>
                                </li>
                                <li>
                                    <a href="/about">About</a>
                                    <span class="main-menu-border"></span>
                                </li>
                                <li class="dropdown">
                                    <a href="/Portfolio">Portfolio</a>
                                    <span class="main-menu-border"></span>
                                </li>
                                <li class="dropdown">
                                    <a href="/service">Services</a>
                                    <span class="main-menu-border"></span>
                                </li>
                                <li>
                                    <a href="/contact">Contact</a>
                                    <span class="main-menu-border"></span>
                                </li>
                            </ul>
                        </div>

                    </div>
                    <div class="main-menu__right">
                        <div class="main-menu__search-btn-box">

                            <div class="main-menu__btn-box">
                                <a href="/contact" class="thm-btn main-menu__btn">Book Appointment</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>

<script>
    const currentPath = window.location.pathname;

    document.querySelectorAll(".main-menu__list li a").forEach(link => {
        if (link.getAttribute("href") === currentPath) {

            document.querySelectorAll(".main-menu__list li").forEach(li => {
                li.classList.remove("current");
            });

            link.parentElement.classList.add("current");
        }
    });
</script>
