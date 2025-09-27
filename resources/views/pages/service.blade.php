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
                    <li><a>Services</a></li>
                </ul>
                <h2>Services</h2>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <!--Service Details Start-->
    {{-- <section class="service-details">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-5">
                    <div class="service-details__left">
                        <div class="service-details__category">
                            <ul class="service-details__category-list list-unstyled">
                                <li class="active"><a href="room-wallpapers.html">Residential<span
                                            class="fa fa-angle-right"></span></a></li>

                                <li><a href="wall-sheets.html">Commercial <span class="fa fa-angle-right"></span></a></li>

                                <li><a href="wall-painting.html">Other Products <span class="fa fa-angle-right"></span></a>
                                </li>


                            </ul>
                        </div>

                    </div>
                </div>
                <div class="col-xl-8 col-lg-7">
                    <div class="service-details__right">

                        <div class="service-details__points-two">
                            <div class="row">

                                <!-- Pooja Room -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-long-paper-roll"></span>
                                            </div>
                                            <h4>Pooja Room</h4>
                                            <p>Dedicated spiritual and peaceful space designed for prayers and rituals.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Crockery -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-wallpaper-8"></span>
                                            </div>
                                            <h4>Crockery</h4>
                                            <p>Stylish crockery units to organize and showcase your fine dinnerware.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dining -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-long-paper-roll"></span>
                                            </div>
                                            <h4>Dining</h4>
                                            <p>Functional and elegant dining spaces designed for comfort and style.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mirror Unit -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-wallpaper-8"></span>
                                            </div>
                                            <h4>Mirror Unit</h4>
                                            <p>Beautiful mirror units that enhance the interior and add depth to rooms.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Partitions -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-long-paper-roll"></span>
                                            </div>
                                            <h4>Partitions</h4>
                                            <p>Modern partitions to create functional divisions in open spaces.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Foyer -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-wallpaper-8"></span>
                                            </div>
                                            <h4>Foyer</h4>
                                            <p>Welcoming foyer designs that leave a lasting first impression.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Living Room -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-long-paper-roll"></span>
                                            </div>
                                            <h4>Living Room</h4>
                                            <p>Comfortable and stylish living room setups for relaxation and gatherings.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- TV Units -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-wallpaper-8"></span>
                                            </div>
                                            <h4>TV Units</h4>
                                            <p>Custom TV units that blend with interiors and maximize storage.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bedrooms -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-long-paper-roll"></span>
                                            </div>
                                            <h4>Bedrooms</h4>
                                            <p>Elegant bedroom designs ensuring comfort, privacy, and modern aesthetics.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vanity Unit -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-wallpaper-8"></span>
                                            </div>
                                            <h4>Vanity Unit</h4>
                                            <p>Functional vanity units designed for style and convenience.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modular Kitchen -->
                                <div class="col-xl-6">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span class="icon-long-paper-roll"></span>
                                            </div>
                                            <h4>Modular Kitchen</h4>
                                            <p>Modern modular kitchens with smart storage and efficient layouts.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <section class="service-details">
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
                    <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-9101e6d"
                        data-id="9101e6d" data-element_type="column">
                        <div class="elementor-widget-wrap elementor-element-populated">

                            <div class="elementor-element elementor-element-fe64095 elementor-widget elementor-widget-footer-sidebar-call-to-action"
                                data-id="fe64095" data-element_type="widget"
                                data-widget_type="footer-sidebar-call-to-action.default">
                                <div class="elementor-widget-container">
                                    <div class="service-details__need-help">
                                        <div class="service-details__need-help-bg"
                                            style="background-image: url(https://bracketweb.com/ambedwp/wp-content/uploads/2022/04/service-details-need-help-bg.jpg)">
                                        </div>
                                        <div class="service-details__need-help-icon icon-svg-large">
                                            <span aria-hidden="true" class="icon-phone-call"></span>
                                        </div>
                                        <h2 class="service-details__need-help-title">
                                            Easy Solutions<br>to Your Wall<br>Beauty
                                        </h2>
                                        <div class="service-details__need-help-contact">
                                            <p>Call Anytime</p>
                                            <a href="tel:+9894311171">+9894311171</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="service-details__download" style="display:flex; gap:10px; margin-top:15px;">
                                <!-- Contact Button -->
                                <a href="/contact" class="thm-btn service-details__download-btn">
                                    Contact
                                </a>

                                <!-- Enquiry Button -->
                                <a href="javascript:void(0)" class="thm-btn service-details__download-btn"
                                    data-bs-toggle="modal" data-bs-target="#enquiryModal">
                                    Enquiry
                                </a>
                            </div>
                        </div>
                    </div>


                </div>
                <!-- Enquiry Modal -->
                {{-- <div class="modal fade" id="enquiryModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-md">
                        <div class="modal-content modern-modal">

                            <!-- Modal Header -->
                            <div class="modal-header modern-header">
                                <h5 class="modal-title">Enquiry Form</h5>
                                <button type="button" class="btn-close " data-bs-dismiss="modal"></button>
                            </div>

                            <!-- Modal Body -->
                            <div class="modal-body p-4">
                                <form>
                                    <div class="form-group mb-3">
                                        <input type="text" class="inner-input" placeholder="Name" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="tel" class="inner-input" placeholder="Phone Number" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="email" class="inner-input" placeholder="Email" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <select class="inner-select" required>
                                            <option value="" disabled selected>Select Services</option>
                                            <option value="residential">Residential</option>
                                            <option value="commercial">Commercial</option>
                                            <option value="other">Other Products</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <textarea class="inner-textarea" placeholder="Your Enquiry" rows="3"></textarea>
                                    </div>
                                    <button type="submit" class="inner-btn w-50">Submit Enquiry</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div> --}}
                <div class="modal fade" id="enquiryModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-md">
                        <div class="modal-content shadow-lg border-0 rounded-4 animate__animated animate__zoomIn">
                            {{-- <div class="modal fade" id="enquiryModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-md">
                        <div class="modal-content modern-modal"> --}}



                            <div class="modal-body p-0">
                                <div class="row g-0">

                                    <div class="col-md-12 p-5">
                                        <div class="modal-header border-0">
    <h5 class="fw-bold m-0" style="color: black">Enquiry Form</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

                                        {{-- <div class="modal-header border-0">
                                            <button type="button" class="btn-close ms-auto"
                                                data-bs-dismiss="modal"></button>
                                        </div>
                                        <h5 class="mb-4 fw-bold " style="color: black">Enquiry Form</h5> --}}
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
                                            {{-- <div class="form-floating mb-3">
                                                <select class="inner-select form-control rounded-3 " required
                                                    style="color: #76478d;">
                                                    <option value="" disabled selected>Select Services</option>
                                                    <option value="residential">Residential</option>
                                                    <option value="commercial">Commercial</option>
                                                    <option value="other">Other Products</option>
                                                </select>
                                            </div> --}}
                                            <div class="form-floating mb-3">
                                                <select class="form-control inner-select rounded-3" required >
                                                    <option value="" disabled selected hidden></option>
                                                    <option value="residential">Residential</option>
                                                    <option value="commercial">Commercial</option>
                                                    <option value="other">Other Products</option>
                                                </select>
                                                <label for="" style="font-size: 19px;color: #1b1b83 !important;">Services</label>
                                            </div>
                                            {{-- <div class="form-floating mb-3">
                                                <select class="inner-select form-control rounded-3" required>
                                                    <option value="" disabled selected hidden>Select Services</option>
                                                    <option value="residential">Residential</option>
                                                    <option value="commercial">Commercial</option>
                                                    <option value="other">Other Products</option>
                                                </select>
                                            </div> --}}
                                            {{-- <div class="form-floating mb-3">
                                                <input type="text" class=" inner-textarea" id="request" required
                                                    rows="3">
                                                <label for="request">Request For</label>
                                            </div> --}}
                                            {{-- <div class="form-control rounded-3">
                                                <textarea class="inner-textarea" placeholder="Your Enquiry" rows="3"></textarea>
                                            </div> --}}
                                            <div class="form-floating mb-3">
                                                <textarea class="form-control rounded-3" placeholder="Your Enquiry" id="enquiry" rows="3" required style="height: 100px"></textarea>
                                                <label for="enquiry">Your Enquiry</label>
                                            </div>

                                            <button type="submit" class="btn w-50 py-2 text-white rounded-3"
                                                style="background:#131331 ">
                                                Submit Enquiry
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- CSS for Inner Style -->
                <style>
                    /* Modal header */
                    .modern-header {
                        /* background:; */
                        color: white;
                        border-bottom: none;
                        text-align: center;
                    }

                    /* Inner form inputs */
                    .inner-input,
                    .inner-select,
                    .inner-textarea {
                        width: 100%;
                        padding: 12px 15px;
                        border-radius: 10px;
                        border: 2px solid #ddd;
                        transition: all 0.3s;
                        font-size: 14px;
                    }

                    /* Focus effect */
                    .inner-input:focus,
                    .inner-select:focus,
                    .inner-textarea:focus {
                        border-color: #131331;
                        box-shadow: 0 0 8px #131331;
                        outline: none;
                    }

                    /* Textarea */
                    .inner-textarea {
                        resize: none;
                    }

                    /* Select styling */
                    .inner-select {
                        appearance: none;
                        background: url("data:image/svg+xml,%3Csvg viewBox='0 0 140 140' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolyline points='10,50 70,110 130,50' fill='none' stroke='%23ff7e5f' stroke-width='15'/%3E%3C/svg%3E") no-repeat right 12px center/15px;
                        padding-right: 40px;
                        background-color: white;
                    }

                    /* Button styling */
                    .inner-btn {
                        background: #131331;
                        border: none;
                        color: white;
                        padding: 12px;
                        border-radius: 12px;
                        font-weight: bold;
                        transition: all 0.3s;
                    }

                    .inner-btn:hover {
                        transform: translateY(-3px);
                        box-shadow: 0 6px 15px #131331;
                    }

                    /* Modal bounce effect */
                    @keyframes bounceIn {
                        0% {
                            transform: scale(0.7);
                            opacity: 0;
                        }

                        60% {
                            transform: scale(1.05);
                            opacity: 1;
                        }

                        80% {
                            transform: scale(0.95);
                        }

                        100% {
                            transform: scale(1);
                        }
                    }

                    .modern-modal {
                        border-radius: 15px;
                        overflow: hidden;
                        animation: bounceIn 0.5s ease forwards;
                    }
                </style>




                <div class="col-xl-8 col-lg-7">
                    <div class="service-details__right">
                        <div class="service-details__points-two">
                            <div class="row">

                                <div class="col-xl-6 filter-item residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <img src="assets/images/services/ser.1.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                                {{-- <span
                                                    class="icon-long-paper-roll"></span> --}}
                                            </div>
                                            <h4>Pooja Room</h4>
                                            <p style="color: black">Dedicated spiritual and peaceful space designed for
                                                prayers and rituals.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <img src="assets/images/services/ser.2.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Living Room</h4>
                                            <p style="color: black">Comfortable and stylish living room setups for
                                                relaxation and gatherings.</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- <div class="col-xl-6 filter-item residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <span
                                                    class="icon-long-paper-roll"></span>
                                                </div>
                                            <h4>Bedrooms</h4>
                                            <p>Elegant bedroom designs ensuring comfort, privacy, and modern aesthetics.</p>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="col-xl-6 filter-item residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon">
                                                <!-- Replace icon with image -->
                                                <img src="assets/images/services/ser.3.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>

                                            <h4>Bedrooms</h4>
                                            <p style="color: black">Elegant bedroom designs ensuring comfort, privacy, and
                                                modern aesthetics.</p>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-xl-6 filter-item residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.4.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Partitions</h4>
                                            <p style="color: black">Modern partitions to create functional divisions in
                                                open spaces.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.5.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Crockery</h4>
                                            <p style="color: black">Stylish crockery units to organize and showcase your
                                                fine dinnerware.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item  residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.6.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Mirror Unit</h4>
                                            <p style="color: black">Beautiful mirror units that enhance the interior and
                                                add depth to rooms.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item  residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.7.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Vanity Unit</h4>
                                            <p style="color: black">Functional vanity units designed for style and
                                                convenience.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item  residential">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.8.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Modular Kitchen</h4>
                                            <p style="color: black">Modern modular kitchens with smart storage and
                                                efficient layouts.</p>
                                        </div>
                                    </div>
                                </div>




                                <div class="col-xl-6 filter-item commercial">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.9.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Work Space</h4>
                                            <p style="color: black">Modern and functional design for a productive work
                                                environment at home or
                                                office.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item commercial">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.10.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Conference Room</h4>
                                            <p style="color: black">Well-structured meeting space with elegant interiors
                                                and efficient layouts.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item commercial">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.11.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Show Case</h4>
                                            <p style="color: black">Stylish display units crafted to highlight your
                                                collections and decor items.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item commercial">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.12.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Cabin</h4>
                                            <p style="color: black">Private and comfortable cabins designed for focus,
                                                privacy, and productivity.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item commercial">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.13.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Home Office</h4>
                                            <p style="color: black">Smart and ergonomic home office designs to create a
                                                professional workspace at
                                                home.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item other">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.14.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Signages</h4>
                                            <p style="color: black">Custom-designed signages that enhance branding and
                                                provide clear direction.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item other">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.15.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Side Tables</h4>
                                            <p style="color: black">Compact and stylish side tables that complement your
                                                living and bedroom
                                                spaces.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item other">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.16.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Storage Units</h4>
                                            <p style="color: black">Functional storage units designed to maximize space and
                                                keep things
                                                organized.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item other">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.17.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Cot & Headboard</h4>
                                            <p style="color: black">Elegant cots with matching headboards for style,
                                                comfort, and durability.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item other">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.18.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Dining Table</h4>
                                            <p style="color: black">Beautiful dining tables that bring families together
                                                over meals and
                                                conversations.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item other">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.19.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:50px;">
                                            </div>
                                            <h4>Coffee Table</h4>
                                            <p style="color: black">Modern coffee tables designed for style and everyday
                                                utility in your living
                                                room.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 filter-item other">
                                    <div class="service-details__points-two-single">
                                        <div class="service-details__points-two-content">
                                            <div class="service-details__points-two-icon"> <img
                                                    src="assets/images/services/ser.20.jpg" alt="Bedroom Design"
                                                    style="width:75px; height:75px; object-fit:cover; border-radius:100px;">
                                            </div>
                                            <h4>Study Table</h4>
                                            <p style="color: black">Functional study tables designed for productivity,
                                                comfort, and focused
                                                learning.</p>
                                        </div>
                                    </div>
                                </div>


                            </div> <!-- row end -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Service Details End-->

    {{-- <section class="team-page">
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
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated residential" data-wow-delay="100ms"
                    style="visibility: visible; animation-delay: 100ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-1.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Pooja Room</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Dedicated
                                    spiritual and peaceful space
                                    designed for prayers and rituals.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated residential" data-wow-delay="200ms"
                    style="visibility: visible; animation-delay: 200ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-2.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Living Room</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a
                                    href="team-details.html">Comfortable and stylish living room setups for relaxation and
                                    gatherings.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated residential" data-wow-delay="300ms"
                    style="visibility: visible; animation-delay: 300ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-3.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Bedrooms</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Elegant
                                    bedroom designs ensuring comfort, privacy, and modern aesthetics.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated residential" data-wow-delay="400ms"
                    style="visibility: visible; animation-delay: 400ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-4.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Partitions</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Modern
                                    partitions to create functional
                                    divisions in open spaces.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated residential" data-wow-delay="500ms"
                    style="visibility: visible; animation-delay: 500ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-5.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Crockery</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Stylish
                                    crockery units to organize and
                                    showcase your fine dinnerware.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated residential" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Mirror Unit</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Beautiful
                                    mirror units that enhance the
                                    interior and add depth to rooms.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated residential" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Vanity Unit</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Functional
                                    vanity units designed for
                                    style and convenience.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated residential" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Modular Kitchen</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Modern
                                    modular kitchens with smart
                                    storage and efficient layouts.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated commercial" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Work Space</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Modern and
                                    functional design for a
                                    productive work environment at home or
                                    office.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated commercial" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Conference Room</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a
                                    href="team-details.html">Well-structured meeting space with
                                    elegant interiors and efficient layouts.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated commercial" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Show Case</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Stylish
                                    display units crafted to
                                    highlight your collections and decor items.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated commercial" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Cabin</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Private
                                    and comfortable cabins designed
                                    for focus, privacy, and productivity.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated commercial" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Home Office</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Smart and
                                    ergonomic home office designs
                                    to create a professional workspace at
                                    home.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated other" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Signages</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a
                                    href="team-details.html">Custom-designed signages that enhance branding and provide
                                    clear direction.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated other" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Side Tables</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Compact
                                    and stylish side tables that complement your living and bedroom
                                    spaces.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated other" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Storage Units</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Functional
                                    storage units designed to maximize space and keep things
                                    organized.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated other" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Cot & Headboard</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Elegant
                                    cots with matching headboards for style, comfort, and durability.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated other" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Dining Table</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Beautiful
                                    dining tables that bring families together over meals and
                                    conversations.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated other" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Coffee Table</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Modern
                                    coffee tables designed for style and everyday utility in your living
                                    room.</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp animated other" data-wow-delay="600ms"
                    style="visibility: visible; animation-delay: 600ms; animation-name: fadeInUp;">
                    <!--Team One single-->
                    <div class="team-one__single">
                        <div class="team-one__img-box">
                            <div class="team-one__img">
                                <img src="assets/images/team/team-1-6.jpg" alt="">

                            </div>
                        </div>
                        <div class="team-one__content">
                            <div class="team-one__title-box">
                                <div class="team-one__title-shape">
                                    <img src="assets/images/shapes/team-one-title-box-shape.png" alt="">
                                    <div class="team-one__title-text">
                                        <p class="team-one__title">Study Table</p>
                                    </div>
                                </div>
                            </div>
                            <h3 class="team-one__name" style="text-align: justify"><a href="team-details.html">Functional
                                    study tables designed for productivity, comfort, and focused
                                    learning.s.</a></h3>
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
<script>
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
</script>
<style>
    .team-one__title {
        font-size: 11px !important;
        color: var(--ambed-white, #ffffff);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.2em;
    }
</style>

<style>
    /* Default placeholder color */
    .inner-select option[disabled][selected] {
        color: #76478d !important;
    }

    /* Normal selected text (after user chooses) */
    .inner-select {
        color: black !important;
    }
</style>

<script>
    document.querySelector('.inner-select').addEventListener('change', function() {
        this.style.color = "black";
    });
</script>
