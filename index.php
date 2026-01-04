<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable" data-theme="default" data-theme-colors="default">

<head>
    <meta charset="utf-8" />
    <title>FMS | Home </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Sweet Alert css-->
    <link href="assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="assets/css/custom.min.css" rel="stylesheet" type="text/css" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .marquee-container {
            background-color: #f4f4f4;
            padding: 10px;
            border: 2px solid #ccc;
            font-size: 18px;
            color: #333;
        }

        .marquee-container marquee {
            font-weight: bold;
            color: #ff5733;
            /* You can style the text color as desired */
        }

        .card.clickable-device:hover,
        .clickable-issue:hover,
        .clickable-model:hover,
        .clickable-submodel:hover {
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2) !important;
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }
    </style>
</head>

<body>

    <!-- Begin page -->
    <div class="layout-wrapper landing">
        <nav class="navbar navbar-expand-lg navbar-landing" id="navbar">
            <div class="container">
                <a class="navbar-brand" href="index.html">
                    <img src="assets/images/logo-dark.png" class="card-logo card-logo-dark" alt="logo dark" height="60">
                </a>
                <button class="navbar-toggler py-0 fs-20 text-body" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <i class="mdi mdi-menu"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mt-2 mt-lg-0" id="navbar-example">
                    </ul>
                    <div class="">
                        <a href="https://wa.me/2349075233892" onclick="window.location.href='tel:+2349075233892';" class="btn btn-primary btn-block d-flex align-items-center justify-content-center" style="width: 240px;">
                            <i class="fab fa-whatsapp me-2" style="font-size: 24px; font-weight: bold;"></i>
                            <span>Call Now: +2349075233892</span>
                        </a>
                    </div>

                </div>
            </div>
        </nav>
        <!-- end navbar -->

        <div class="marquee-container">
            <marquee behavior="scroll" direction="left" scrollamount="12">
                Selling Top-Quality Computers & Accessories! Find the best computers and accessories to meet your needs. Shop with us today for reliable tech solutions!
            </marquee>
        </div>

        <!-- start team -->
        <section class="section" id="team" style="background-color: #f1f1f1;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="text-center mb-5">
                            <h1 class="mb-3 fw-semibold">Get Instant Price <span class="text-danger"> Quote</span></h1>
                            <p class="text-muted mb-4 ff-secondary" style="font-size: 20px;"> Select Your Device.</p>
                        </div>
                        <div class="col-lg-12">
                            <form action="#" class="form-steps" autocomplete="off">
                                <div class="step-arrow-nav mb-4">
                                    <ul class="nav nav-pills custom-nav nav-justified" style="border-radius: 13px;" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="steparrow-device-info-tab"
                                                data-progressbar="custom-progress-bar" data-bs-toggle="pill"
                                                data-bs-target="#steparrow-device-info" type="button" role="tab"
                                                aria-controls="steparrow-device-info"
                                                aria-selected="true">Device</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="steparrow-model-info-tab"
                                                data-progressbar="custom-progress-bar" data-bs-toggle="pill"
                                                data-bs-target="#steparrow-model-info" type="button" role="tab"
                                                aria-controls="steparrow-model-info"
                                                aria-selected="false">Model</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="steparrow-issue-info-tab"
                                                data-progressbar="custom-progress-bar" data-bs-toggle="pill"
                                                data-bs-target="#steparrow-issue-info" type="button" role="tab"
                                                aria-controls="steparrow-issue-info"
                                                aria-selected="false">Issue</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="steparrow-quote-info-tab"
                                                data-progressbar="custom-progress-bar" data-bs-toggle="pill"
                                                data-bs-target="#steparrow-quote-info" type="button" role="tab"
                                                aria-controls="steparrow-quote-info"
                                                aria-selected="false">Quote</button>
                                        </li>
                                    </ul>
                                </div>

                                <div class="tab-content">
                                    <!-- Device Tab -->
                                    <div class="tab-pane fade show active" id="steparrow-device-info" role="tabpanel"
                                        aria-labelledby="steparrow-device-info-tab">
                                        <div>
                                            <div class="row">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="card clickable-device p-5 shadow-lg" style="border-radius: 13px;" data-device="iphone">
                                                            <div class="card-body text-center p-4">
                                                                <div class="avatar-xl mx-auto mb-4 position-relative">
                                                                    <img src="assets/images/iphones-02.jpeg" alt="" class="img-fluid mt-4">
                                                                </div>
                                                                <h4 class="mb-1 text-primary"><i class="mdi mdi-apple"></i> iPhone</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="card clickable-device p-5 shadow-lg" style="border-radius: 13px;" data-device="samsung">
                                                            <div class="card-body text-center p-4">
                                                                <div class="avatar-xl mx-auto mb-4 position-relative">
                                                                    <img src="assets/images/samsung-02.png" alt="" class="img-fluid mt-4">
                                                                </div>
                                                                <h4 class="mb-1 text-primary"><i class="mdi mdi-cellphone"></i> Android</h4>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="card clickable-device p-5 shadow-lg" style="border-radius: 13px;" data-device="tablet">
                                                            <div class="card-body text-center p-4">
                                                                <div class="avatar-xl mx-auto mb-4 position-relative">
                                                                    <img src="assets/images/tablet.png" alt="" class="img-fluid mt-4">
                                                                </div>
                                                                <h4 class="mb-1 text-primary"><i class="mdi mdi-tablet"></i> Tablet</h4>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Model Tab -->
                                    <div class="tab-pane fade" id="steparrow-model-info" role="tabpanel"
                                        aria-labelledby="steparrow-model-info-tab">
                                        <div class="row " id="model-content">
                                        </div>
                                        <div class="d-flex align-items-start gap-3 mt-4 "></div>
                                    </div>
                                    <!-- Issue Tab -->
                                    <div class="tab-pane fade" id="steparrow-issue-info" role="tabpanel"
                                        aria-labelledby="steparrow-issue-info-tab">
                                        <div class="row" id="issue-content">
                                        </div>
                                    </div>

                                    <!-- Quote Tab -->
                                    <div class="tab-pane fade" id="steparrow-quote-info" role="tabpanel" aria-labelledby="steparrow-quote-info-tab">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card p-4" style="border-radius: 15px;">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-7">
                                                                <div class="col-md-11 mb-3">
                                                                    <div>
                                                                        <input type="text" id="name" class="form-control" id="placeholderInput" placeholder="Name *">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-11 mb-3">
                                                                    <div>
                                                                        <input type="email" id="email" class="form-control" id="placeholderInput" placeholder="Email *">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-11 mb-3">
                                                                    <div class="input-group" data-input-flag>
                                                                        <button class="btn btn-light border" type="button" data-bs-toggle="dropdown" aria-expanded="false"><img src="assets/images/flags/us.svg" alt="flag img" height="20" class="country-flagimg rounded"><span class="ms-2 country-codeno">+ 1</span></button>
                                                                        <input type="text" class="form-control rounded-end flag-input" value="" placeholder="Enter number" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                                                                        <div class="dropdown-menu w-100">
                                                                            <div class="p-2 px-3 pt-1 searchlist-input">
                                                                                <input type="text" id="phone" class="form-control form-control-sm border search-countryList" placeholder="Search country name or country code..." />
                                                                            </div>
                                                                            <ul class="list-unstyled dropdown-menu-list mb-0"></ul>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-11 mb-3">
                                                                    <div>
                                                                        <textarea class="form-control" id="message" rows="3" placeholder="Message (Optional)"></textarea>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-11 mb-3 text-center">
                                                                    <div>
                                                                        <input type="button" id="sendQuote" value="Send Me Quote" class="btn btn-primary btn-block">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-5" style="border-left:1px solid black;">
                                                                <div class="row">
                                                                    <div class="col-md-1"></div>
                                                                    <div class="col-md-11">
                                                                        <h5 class="mb-5"><strong> <b class="rplw-quote-subtitle"> Quote Information </b> </strong></h5>
                                                                    </div>
                                                                </div>
                                                                <div id="quote-content"></div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <script>
                                const models = {
                                    iphone: {
                                        models: [{
                                                model: 'AppleIphone15ProMax',
                                                name: 'Apple iPhone 15 Pro Max',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 15 Pro Max.jpg'
                                            },
                                            {
                                                model: 'AppleIphone15Pro',
                                                name: 'Apple iPhone 15 Pro',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 15 Pro.jpg'
                                            },
                                            {
                                                model: 'AppleIphone15Plus',
                                                name: 'Apple iPhone 15 Plus',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 15 Plus.jpg'
                                            },
                                            {
                                                model: 'AppleIphone15',
                                                name: 'Apple iPhone 15',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 15.jpg'
                                            },
                                            {
                                                model: 'AppleIphone14ProMax',
                                                name: 'Apple iPhone 14 Pro Max',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 14 Pro Max.jpg'
                                            },
                                            {
                                                model: 'AppleIphone14Pro',
                                                name: 'Apple iPhone 14 Pro',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 14 Pro.jpg'
                                            },
                                            {
                                                model: 'AppleIphone14Plus',
                                                name: 'Apple iPhone 14 Plus',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 14 Plus.jpg'
                                            },
                                            {
                                                model: 'AppleIphone14',
                                                name: 'Apple iPhone 14',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 14.jpg'
                                            },
                                            {
                                                model: 'AppleIphone13ProMax',
                                                name: 'Apple iPhone 13 Pro Max',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 13 Pro Max.jpg'
                                            },
                                            {
                                                model: 'AppleIphone13Pro',
                                                name: 'Apple iPhone 13 Pro',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 13 Pro.jpg'
                                            },
                                            {
                                                model: 'AppleIphone13',
                                                name: 'Apple iPhone 13',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 13.jpeg'
                                            },
                                            {
                                                model: 'AppleIphone13Mini',
                                                name: 'Apple iPhone 13 Mini',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 13 mini.jpg'
                                            },
                                            {
                                                model: 'AppleIphone12ProMax',
                                                name: 'Apple iPhone 12 Pro Max',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 12 Pro Max.jpg'
                                            },
                                            {
                                                model: 'AppleIphone12Pro',
                                                name: 'Apple iPhone 12 Pro',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 12 Pro.jpg'
                                            },
                                            {
                                                model: 'AppleIphone12',
                                                name: 'Apple iPhone 12',
                                                imgSrc: 'assets/images/iphones/Apple iPhone12.jpg'
                                            },
                                            {
                                                model: 'AppleIphone12Mini',
                                                name: 'Apple iPhone 12 Mini',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 12 mini.jpeg'
                                            },
                                            {
                                                model: 'AppleIphone11ProMax',
                                                name: 'Apple iPhone 11 Pro Max',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 11 Pro Max.jpeg'
                                            },
                                            {
                                                model: 'AppleIphone11Pro',
                                                name: 'Apple iPhone 11 Pro',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 11Pro.jpg'
                                            },
                                            {
                                                model: 'AppleIphone11',
                                                name: 'Apple iPhone 11',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 11.jpg'
                                            },
                                            {
                                                model: 'AppleIphoneXr',
                                                name: 'Apple iPhone Xr',
                                                imgSrc: 'assets/images/iphones/Apple iPhone Xr.jpeg'
                                            },
                                            {
                                                model: 'AppleIphoneSE2022',
                                                name: 'Apple iPhone SE (2022)',
                                                imgSrc: 'assets/images/iphones/Apple ipjone SE (2022).jpg'
                                            },
                                            {
                                                model: 'AppleIphoneSE2020',
                                                name: 'Apple iPhone SE (2020)',
                                                imgSrc: 'assets/images/iphones/Apple iPhone SE (2020).jpg'
                                            },
                                            {
                                                model: 'AppleIphoneXSMax',
                                                name: 'Apple iPhone XS Max',
                                                imgSrc: 'assets/images/iphones/Apple iPhone Xs Max.jpg'
                                            },
                                            {
                                                model: 'AppleIphoneXS',
                                                name: 'Apple iPhone XS',
                                                imgSrc: 'assets/images/iphones/Apple iPhone Xs.jpg'
                                            },
                                            {
                                                model: 'AppleIphoneX',
                                                name: 'Apple iPhone X',
                                                imgSrc: 'assets/images/iphones/Apple iPhone X.jpg'
                                            },
                                            {
                                                model: 'AppleIphone8Plus',
                                                name: 'Apple iPhone 8 Plus',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 8 Plus.jpg'
                                            },
                                            {
                                                model: 'AppleIphone8',
                                                name: 'Apple iPhone 8',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 8.jpg'
                                            },
                                            {
                                                model: 'AppleIphone7Plus',
                                                name: 'Apple iPhone 7 Plus',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 7 Plus.jpeg'
                                            },
                                            {
                                                model: 'AppleIphone7',
                                                name: 'Apple iPhone 7',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 7.jpg'
                                            },
                                            {
                                                model: 'AppleIphone6sPlus',
                                                name: 'Apple iPhone 6s Plus',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 6 Plus.jpg'
                                            },
                                            {
                                                model: 'AppleIphone6s',
                                                name: 'Apple iPhone 6s',
                                                imgSrc: 'assets/images/iphones/Apple iPhone 6.jpeg'
                                            },
                                        ],
                                        issues: {
                                            AppleIphone15ProMax: [{
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone15Pro: [{
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone15Plus: [{
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone15: [{
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                            ],
                                            AppleIphone14ProMax: [{
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone14Pro: [{
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone14Plus: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                            ],
                                            AppleIphone14: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone13ProMax: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone13Pro: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone13: [{
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone13Mini: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone12ProMax: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                            ],
                                            AppleIphone12Pro: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone12: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone12Mini: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Genuine Apple Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-repair.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone11ProMax: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone11Pro: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone11: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphoneXr: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphoneSE2022: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphoneSE2020: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphoneXSMax: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphoneXS: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphoneX: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone8Plus: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone8: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone7Plus: [{
                                                    title: 'Aftermarket Quality  Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone7: [{
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone6sPlus: [{
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            AppleIphone6s: [{
                                                    title: 'Premium Quality Screen Repair',
                                                    imgSrc: 'assets/images/issues/iphone-screen-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Camera Back',
                                                    imgSrc: 'assets/images/issues/iphone-camera.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                        }
                                    },
                                    samsung: {
                                        models: [{
                                                model: 'GalaxySSeries',
                                                name: 'Galaxy S Series',
                                                imgSrc: 'assets/images/GalaxySSeries.jpeg'
                                            },
                                            {
                                                model: 'GalaxyNoteSeries',
                                                name: 'Galaxy Note Series',
                                                imgSrc: 'assets/images/GalaxyNoteSeries.jpeg'
                                            },
                                            {
                                                model: 'GalaxyASeries',
                                                name: 'Galaxy A Series',
                                                imgSrc: 'assets/images/GalaxyASeries.jpg'
                                            },
                                        ],
                                        submodels: {
                                            GalaxySSeries: [{
                                                    model: 'SamsungGalaxyS24Ultra',
                                                    name: 'Samsung Galaxy S24 Ultra',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S24 Ultra.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS24Plus',
                                                    name: 'Samsung Galaxy S24 +',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S24 +.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS23Ultra5G',
                                                    name: 'Samsung Galaxy S23 Ultra 5G',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S23 Ultra 5G.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS23Plus5G',
                                                    name: 'Samsung Galaxy S23 Plus 5G',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S23 Plus 5G.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS235G',
                                                    name: 'Samsung Galaxy S23 5G',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S23 5G.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS22Ultra5G',
                                                    name: 'Samsung Galaxy S22 Ultra 5G',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S22 Ultra 5G.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS22Plus5G',
                                                    name: 'Samsung Galaxy S22 Plus 5G',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S22 Plus 5G.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS225G',
                                                    name: 'Samsung Galaxy S22 5G',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S22 5G.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS21Ultra',
                                                    name: 'Samsung Galaxy S21 Ultra',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S21 Ultra.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS21Plus',
                                                    name: 'Samsung Galaxy S21 Plus',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S21 Plus.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS21',
                                                    name: 'Samsung Galaxy S21',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S21.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS21FE',
                                                    name: 'Samsung Galaxy S21 FE',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S21 FE.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS20Ultra',
                                                    name: 'Samsung Galaxy S20 Ultra',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S20 Ultra.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS20Plus',
                                                    name: 'Samsung Galaxy S20 Plus',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S20 Plus.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS20',
                                                    name: 'Samsung Galaxy S20',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S20.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS20FE',
                                                    name: 'Samsung Galaxy S20 FE',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S20 FE.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS10e',
                                                    name: 'Samsung Galaxy S10e',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S10e.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS9Plus',
                                                    name: 'Samsung Galaxy S9 Plus',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S9 Plus.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyS9',
                                                    name: 'Samsung Galaxy S9',
                                                    imgSrc: 'assets/images/Samsung/Galaxy S Series/Samsung Galaxy S9.jpg'
                                                },
                                            ],
                                            GalaxyNoteSeries: [{
                                                    model: 'SamsungGalaxyNote20Ultra',
                                                    name: 'Samsung Galaxy Note 20 Ultra',
                                                    imgSrc: 'assets/images/Samsung/Galaxy Note Series/Samsung Galaxy Note 20 Ultra.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyNote20',
                                                    name: 'Samsung Galaxy Note 20',
                                                    imgSrc: 'assets/images/Samsung/Galaxy Note Series/Samsung Galaxy Note 20.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyNote10Plus',
                                                    name: 'Samsung Galaxy Note 10 Plus',
                                                    imgSrc: 'assets/images/Samsung/Galaxy Note Series/Samsung Galaxy Note 10 Plus.jpg'
                                                },
                                            ],
                                            GalaxyASeries: [{
                                                    model: 'SamsungGalaxyA10',
                                                    name: 'Samsung Galaxy A10',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A10.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA10e',
                                                    name: 'Samsung Galaxy A10e',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A10e.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA12',
                                                    name: 'Samsung Galaxy A12',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A12.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA20',
                                                    name: 'Samsung Galaxy A20',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A20.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA21',
                                                    name: 'Samsung Galaxy A21',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A21.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA22',
                                                    name: 'Samsung Galaxy A22',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A22.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA02s',
                                                    name: 'Samsung Galaxy A02s',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A02s.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA42',
                                                    name: 'Samsung Galaxy A42',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A42.jpeg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA71',
                                                    name: 'Samsung Galaxy A71',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A71.jpg'
                                                },
                                                {
                                                    model: 'SamsungGalaxyA11',
                                                    name: 'Samsung Galaxy A11',
                                                    imgSrc: 'assets/images/Samsung/Galaxy A Series/Samsung Galaxy A11.jpeg'
                                                },
                                            ],
                                        },
                                        issues: {
                                            SamsungGalaxyS24Ultra: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS24Plus: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS23Ultra5G: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS23Plus5G: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS235G: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS22Ultra5G: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS22Plus5G: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS225G: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS21Ultra: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS21Plus: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS21: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS21FE: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS20Ultra: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS20Plus: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS20: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS20FE: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS10e: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS9Plus: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyS9: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyNote20Ultra: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyNote20: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyNote10Plus: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA10: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA10e: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA12: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA20: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA21: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA22: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA02s: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA42: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA71: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            SamsungGalaxyA11: [{
                                                    title: 'Back Glass',
                                                    imgSrc: 'assets/images/issues/iphone-back-glass.jpeg'
                                                },
                                                {
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'Ear Piece',
                                                    imgSrc: 'assets/images/issues/ear-piece-issue.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Water Damage',
                                                    imgSrc: 'assets/images/issues/waterdamage.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                        }
                                    },
                                    tablet: {
                                        models: [{
                                            model: 'Ipad',
                                            name: 'iPad',
                                            imgSrc: 'assets/images/Ipad/iPad Air 4.jpg'
                                        }, ],
                                        submodels: {
                                            Ipad: [{
                                                    model: 'iPad10thgen',
                                                    name: 'iPad 10th Gen',
                                                    imgSrc: 'assets/images/Ipad/Ipad 10th Gen.jpg'
                                                },
                                                {
                                                    model: 'iPad9thgen',
                                                    name: 'iPad 9th Gen',
                                                    imgSrc: 'assets/images/Ipad/Ipad 5th Gen.jpg'
                                                },
                                                {
                                                    model: 'iPad8thgen',
                                                    name: 'iPad 8th Gen',
                                                    imgSrc: 'assets/images/Ipad/Ipad 8th Gen.jpg'
                                                },
                                                {
                                                    model: 'iPad7thgen',
                                                    name: 'iPad 7th Gen',
                                                    imgSrc: 'assets/images/Ipad/Ipad 7th Gen.jpg'
                                                },
                                                {
                                                    model: 'iPad6thGen',
                                                    name: 'iPad 6th Gen',
                                                    imgSrc: 'assets/images/Ipad/iPad 6.jpg'
                                                },
                                                {
                                                    model: 'iPad5thGen',
                                                    name: 'iPad 5th Gen',
                                                    imgSrc: 'assets/images/Ipad/Ipad 5th Gen.jpg'
                                                },
                                                {
                                                    model: 'iPadPro6129inch',
                                                    name: 'iPad Pro 6 (12.9 inch)',
                                                    imgSrc: 'assets/images/Ipad/iPad 6 (12.9inch).jpg'
                                                },
                                                {
                                                    model: 'iPad597inch',
                                                    name: 'iPad 5 (9.7 inch)',
                                                    imgSrc: 'assets/images/Ipad/iPad 5 (9.7inch).jpg'
                                                },
                                                {
                                                    model: 'iPadPro1294thGen',
                                                    name: 'iPad Pro 12.9 (4th Gen)',
                                                    imgSrc: 'assets/images/Ipad/iPad Pro 12.9 inch (4th Gen).jpg'
                                                },
                                                {
                                                    model: 'iPadPro3129inch',
                                                    name: 'iPad Pro 3 (12.9 inch)',
                                                    imgSrc: 'assets/images/Ipad/iPad Pro 3 (12.9 inch).jpg'
                                                },
                                                {
                                                    model: 'iPadPro1129inch',
                                                    name: 'iPad Pro 1 (12.9 inch)',
                                                    imgSrc: 'assets/images/Ipad/iPad Pro 1(12.9 inch).jpeg'
                                                },
                                                {
                                                    model: 'iPadPro11M220224thGen',
                                                    name: 'iPad Pro 11" M2 2022 (4th Gen)',
                                                    imgSrc: 'assets/images/Ipad/iPad pro 11 inches M2 2022 (4rd Gen).jpg'
                                                },
                                                {
                                                    model: 'iPadPro11M120213rdGen',
                                                    name: 'iPad Pro 11" M1 2021 (3rd Gen)',
                                                    imgSrc: 'assets/images/Ipad/iPad pro 11 inches M1 2021 (3rd Gen).jpg'
                                                },
                                                {
                                                    model: 'iPadPro112ndGen',
                                                    name: 'iPad Pro 11" (2nd Gen)',
                                                    imgSrc: 'assets/images/Ipad/iPad Pro 11 inches (2nd Gen).jpg'
                                                },
                                                {
                                                    model: 'iPadPro111stGen',
                                                    name: 'iPad Pro 11" (1st Gen)',
                                                    imgSrc: 'assets/images/Ipad/ipad Pro 11 inches (1st Gen).jpg'
                                                },
                                                {
                                                    model: 'iPadPro105',
                                                    name: 'iPad Pro 10.5"',
                                                    imgSrc: 'assets/images/Ipad/iPad Pro 10.5 inches.jpg'
                                                },
                                                {
                                                    model: 'iPadPro197inch',
                                                    name: 'iPad Pro 1 (9.7 inch)',
                                                    imgSrc: 'assets/images/Ipad/iPad Pro 1 (9.7 inches).jpg'
                                                },
                                                {
                                                    model: 'iPadAir5',
                                                    name: 'iPad Air 5',
                                                    imgSrc: 'assets/images/Ipad/iPad Air 5.jpg'
                                                },
                                                {
                                                    model: 'iPadAir4',
                                                    name: 'iPad Air 4',
                                                    imgSrc: 'assets/images/Ipad/iPad Air 4.jpg'
                                                },
                                                {
                                                    model: 'iPadAir3',
                                                    name: 'iPad Air 3',
                                                    imgSrc: 'assets/images/Ipad/iPad Air 3.jpg'
                                                },
                                                {
                                                    model: 'iPadAir2',
                                                    name: 'iPad Air 2',
                                                    imgSrc: 'assets/images/Ipad/iPad Air 2.jpeg'
                                                },
                                                {
                                                    model: 'iPadAir1',
                                                    name: 'iPad Air 1',
                                                    imgSrc: 'assets/images/Ipad/iPad Air 1.jpeg'
                                                },
                                                {
                                                    model: 'iPadMini6',
                                                    name: 'iPad Mini 6',
                                                    imgSrc: 'assets/images/Ipad/iPad Mini 6.jpg'
                                                },
                                                {
                                                    model: 'iPadMini5',
                                                    name: 'iPad Mini 5',
                                                    imgSrc: 'assets/images/Ipad/iPad Mini 5.jpg'
                                                },
                                                {
                                                    model: 'iPadMini4',
                                                    name: 'iPad Mini 4',
                                                    imgSrc: 'assets/images/Ipad/iPad Mini 4.jpg'
                                                },
                                            ],
                                        },
                                        issues: {
                                            iPad10thgen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPad9thgen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPad8thgen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPad7thgen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPad6thGen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPad5thGen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro6129inch: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro1294thGen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro3129inch: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro1129inch: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro11M220224thGen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro11M120213rdGen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro112ndGen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro111stGen: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro105: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadPro197inch: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadAir5: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadAir4: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadAir3: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadAir2: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadAir1: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadAir5: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadMini6: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadMini5: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                            iPadMini4: [{
                                                    title: 'Battery',
                                                    imgSrc: 'assets/images/issues/iphone-battery-issue.jpeg'
                                                },
                                                {
                                                    title: 'Charging Port',
                                                    imgSrc: 'assets/images/issues/iphone-charging-port.jpeg'
                                                },
                                                {
                                                    title: 'LCD',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Screen',
                                                    imgSrc: 'assets/images/issues/lcd.jpeg'
                                                },
                                                {
                                                    title: 'Speaker',
                                                    imgSrc: 'assets/images/issues/speaker.jpeg'
                                                },
                                                {
                                                    title: 'Diagnostic',
                                                    imgSrc: 'assets/images/issues/dignostic.jpeg'
                                                },
                                                {
                                                    title: 'Data Recovery',
                                                    imgSrc: 'assets/images/issues/datarecovery.jpeg'
                                                },
                                            ],
                                        }
                                    },
                                };

                                let selectedDevice = '';
                                let selectedSubmodel = '';
                                let selectedIssue = '';

                                // Function to render models
                                function renderModels(device) {
                                    const modelContent = device.models.map(({
                                        model,
                                        name,
                                        imgSrc
                                    }) => `
                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                            <div class="card clickable-model" style="border-radius: 13px;" data-model="${model}">
                                                <div class="card-body text-center p-4">
                                                    <img src="${imgSrc}" alt="${name}" class="img-fluid iphone">
                                                    <h5 class="mt-3">${name}</h5>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('');

                                    document.getElementById('model-content').innerHTML = modelContent;

                                    // Attach click listeners to models
                                    attachModelListeners(device);
                                }

                                // Function to attach model listeners
                                function attachModelListeners(device) {
                                    document.querySelectorAll('.clickable-model').forEach(card => {
                                        card.addEventListener('click', function() {
                                            const modelType = this.getAttribute('data-model');
                                            if (selectedDevice == "iphone") {
                                                selectedSubmodel = modelType;
                                            } else
                                                selectedSubmodel = ''; // Reset submodel when a new model is clicked

                                            selectedIssue = ''; // Reset issue when a new model is clicked
                                            if (device.submodels && device.submodels[modelType]) {
                                                renderSubmodels(device.submodels[modelType], selectedDevice);
                                            } else {
                                                renderIssues(device.issues[modelType]);
                                                selectedIssue = modelType; // Store the selected issue if no submodel exists
                                                document.querySelector('[data-bs-target="#steparrow-issue-info"]').click();
                                            }
                                        });
                                    });
                                }



                                // Function to render submodels
                                function renderSubmodels(submodels, selectedDevice) {
                                    const submodelContent = submodels.map(({
                                        model,
                                        name,
                                        imgSrc
                                    }) => `
                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                            <div class="card clickable-submodel shadow-lg" style="border-radius: 13px;" data-submodel="${model}" data-model-type="${selectedDevice}">
                                                <div class="card-body text-center p-4">
                                                    <img src="${imgSrc}" alt="${name}" class="img-fluid samsung">
                                                    <h5 class="mt-3">${name}</h5>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('');

                                    document.getElementById('model-content').innerHTML = submodelContent;

                                    // Attach click listeners to submodels
                                    attachSubmodelListeners();
                                }

                                // Function to attach submodel listeners
                                // function attachSubmodelListeners() {
                                //     document.querySelectorAll('.clickable-submodel').forEach(card => {
                                //         card.addEventListener('click', function () {
                                //             const submodelType = this.getAttribute('data-submodel');
                                //             renderIssues(models.samsung.issues[submodelType]); // Modify to match the selected device dynamically
                                //             selectedSubmodel = submodelType; // Store the selected submodel
                                //             document.querySelector('[data-bs-target="#steparrow-issue-info"]').click();
                                //         });
                                //     });
                                // }

                                // Function to attach submodel listeners
                                function attachSubmodelListeners() {
                                    document.querySelectorAll('.clickable-submodel').forEach(card => {
                                        card.addEventListener('click', function() {
                                            const submodelType = this.getAttribute('data-submodel');
                                            const modelType = this.getAttribute('data-model-type'); // Add this line to get the model type (samsung, iphone, tablet, etc.)
                                            // Dynamically handle model type (samsung, iphone, tablet, etc.)
                                            if (models[modelType] && models[modelType].issues[submodelType]) {
                                                renderIssues(models[modelType].issues[submodelType]); // Select based on the model type dynamically
                                            } else {
                                                console.error("Issues not found for this submodel or model type.");
                                            }

                                            selectedSubmodel = submodelType; // Store the selected submodel
                                            document.querySelector('[data-bs-target="#steparrow-issue-info"]').click();
                                        });
                                    });
                                }


                                // Function to render issues
                                function renderIssues(issues) {
                                    console.log("issues", issues);
                                    const issueContent = issues.map(({
                                        title,
                                        imgSrc
                                    }) => `
                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                            <div class="card clickable-issue shadow-lg" style="border-radius: 13px;">
                                                <div class="card-body text-center p-4">
                                                    <div class="avatar-xl mx-auto mb-4 mt-2 position-relative">
                                                        <img src="${imgSrc}" style="max-height:100px;" alt="" class="img-fluid mt-4">
                                                    </div>
                                                    <h4 class="mb-1 mt-4">${title}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('');

                                    document.getElementById('issue-content').innerHTML = issueContent;

                                    // Attach click listeners to issues
                                    attachIssueListeners();
                                }

                                // Function to attach issue listeners
                                function attachIssueListeners() {
                                    document.querySelectorAll('.clickable-issue').forEach(card => {
                                        card.addEventListener('click', function() {
                                            const issueTitle = this.querySelector('h4').innerText;
                                            selectedIssue = issueTitle; // Store the selected issue
                                            document.querySelector('[data-bs-target="#steparrow-quote-info"]').click();
                                        });
                                    });
                                }


                                // Device click listener
                                document.querySelectorAll('.clickable-device').forEach(card => {
                                    card.addEventListener('click', function() {
                                        const deviceType = this.getAttribute('data-device');
                                        selectedDevice = deviceType; // Store the selected device
                                        selectedSubmodel = ''; // Reset submodel
                                        selectedIssue = ''; // Reset issue
                                        renderModels(models[deviceType]); // Render models for selected device
                                        document.querySelector('[data-bs-target="#steparrow-model-info"]').click();
                                    });
                                });

                                // Quote button functionality
                                document.querySelector('[data-bs-target="#steparrow-quote-info"]').addEventListener('click', function() {
                                    const quoteContent = `
                                        <div class="row">
                                            <div class="col-md-1"></div>
                                            <div class="col-md-4">
                                                <p> <strong> Device : </strong> </p>  
                                            </div>
                                            <div class="col-md-7">
                                                <p> ${selectedSubmodel || 'N/A'} </p>  
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-1"></div>
                                            <div class="col-md-4">
                                                <p> <strong> Problem : </strong></p>  
                                            </div>
                                            <div class="col-md-7">
                                                <p> ${selectedIssue || 'N/A'} </p>  
                                            </div>
                                        </div>
                                    `;
                                    document.getElementById('quote-content').innerHTML = quoteContent; // Display quote
                                });


                                document.querySelectorAll('.nexttab').forEach(button => {
                                    button.addEventListener('click', function() {
                                        const nextTabId = this.getAttribute('data-nexttab');
                                        document.querySelector(nextTabId).click();
                                    });
                                });

                                document.querySelectorAll('.previestab').forEach(button => {
                                    button.addEventListener('click', function() {
                                        const previousTabId = this.getAttribute('data-previous');
                                        document.querySelector(previousTabId).click();
                                    });
                                });
                            </script>
                        </div>

                        <div class="row mt-5">
                            <div class="col-md-12">
                                <div class="card p-4" style="border-radius: 15px;">
                                    <div class="card-body">
                                        <h1 style="font-size:36px; color:black;"><strong> Quick Fix , Mobile AL </strong></h1>
                                        <h6 style="color:#848484; font-size:16px;">We Fix iPhones And Samsung Phones..</h6>

                                        <div class="row mt-4">
                                            <div class="col-md-8">
                                                <h3 style="color:black;"> <i class="mdi mdi-map-marker text-primary"></i> Location</h3>
                                                <p style="margin-left:30px;">
                                                    Computer village Ikeja Lagos <br>
                                                    state Nigeria
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-8">
                                                <h3 style="color:black;"> <i class="mdi mdi-clock text-primary"></i> Store Hours</h3>
                                                <p style="margin-left:30px;">
                                                    Monday to Saturday: 09:00 am to 6:00 pm
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-8">
                                                <h3 style="color:black;"> <i class="mdi mdi-phone text-primary"></i> Phone Number</h3>
                                                <p style="margin-left:30px;">
                                                    +2349075233892
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- end row -->

                <!-- end row -->
            </div>
            <!-- end container -->


        </section>


        <!-- Start footer -->
        <footer class="custom-footer bg-dark py-4 position-relative">
            <div class="container">
                <div class="row text-center text-sm-start align-items-center">
                    <div class="col-sm-12">
                        <div>
                            <p class="copy-rights mb-0">
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> © Fix Mobile Service All Rights Reserved
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end footer -->


        <!--start back-to-top-->
        <button onclick="topFunction()" class="btn btn-danger btn-icon landing-back-top" id="back-to-top">
            <i class="ri-arrow-up-line"></i>
        </button>
        <!--end back-to-top-->

    </div>
    <!-- end layout wrapper -->


    <!-- JAVASCRIPT -->
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/feather-icons/feather.min.js"></script>
    <script src="assets/js/pages/plugins/lord-icon-2.1.0.js"></script>

    <!-- landing init -->
    <script src="assets/js/pages/landing.init.js"></script>
    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>

    <!-- Sweet alert init js-->
    <script src="assets/js/pages/sweetalerts.init.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        ! function() {
            var e, r, t, l = "";

            function a(n) {
                var e;
                n.querySelector(".country-flagimg") && (e = n.querySelector(".country-flagimg").getAttribute("src")),
                    Array.from(n.querySelectorAll(".dropdown-menu li")).forEach(function(r) {
                        var t = r.querySelector(".options-flagimg").getAttribute("src");
                        r.addEventListener("click", function() {
                                var e = r.querySelector(".countrylist-codeno").innerHTML;
                                n.querySelector("button") && (n.querySelector("button img").setAttribute("src", t),
                                    n.querySelector("button span")) && (n.querySelector("button span").innerHTML = e)
                            }),
                            e == t && r.classList.add("active")
                    }),
                    Array.from(document.querySelectorAll("[data-option-flag-img-name]")).forEach(function(n) {
                        var e = getComputedStyle(n.querySelector(".flag-input")).backgroundImage,
                            o = e.substring(e.indexOf("/as") + 1, e.lastIndexOf('"'));
                        Array.from(n.querySelectorAll(".dropdown-menu li")).forEach(function(r) {
                            var t = r.querySelector(".options-flagimg").getAttribute("src");
                            r.addEventListener("click", function() {
                                    var e = r.querySelector(".country-name").innerHTML;
                                    n.querySelector(".flag-input").style.backgroundImage = "url(" + t + ")",
                                        n.querySelector(".flag-input").value = e
                                }),
                                o == t && (r.classList.add("active"),
                                    n.querySelector(".flag-input").value = r.querySelector(".country-name").innerHTML)
                        })
                    }),
                    Array.from(document.querySelectorAll("[data-option-flag-name]")).forEach(function(t) {
                        var n = t.querySelector(".flag-input").value;
                        Array.from(t.querySelectorAll(".dropdown-menu li")).forEach(function(e) {
                            var r = e.querySelector(".country-name").innerHTML;
                            e.addEventListener("click", function() {
                                    t.querySelector(".flag-input").value = r
                                }),
                                n == r && (e.classList.add("active"),
                                    t.querySelector(".flag-input").value = e.querySelector(".country-name").innerHTML)
                        })
                    })
            }
            e = "country-list.json",
                r = function(e, r) {
                    if (null !== e)
                        console.log("Something went wrong: " + e);
                    else {
                        var e = l = r,
                            t = Array.from(document.querySelectorAll("[data-input-flag]")),
                            n = "",
                            o = Array.from(e);
                        for (let e = 0; e < o.length; e++)
                            n += '<li class="dropdown-item d-flex">            <div class="flex-shrink-0 me-2"><img src="' + o[e].flagImg + '" alt="country flag" class="options-flagimg" height="20"></div>                <div class="flex-grow-1">                <div class="d-flex"><div class="country-name me-1">' + o[e].countryName + '</div><span class="countrylist-codeno text-muted">' + o[e].countryCode + "</span></div>            </div>            </li>";
                        for (let e = 0; e < t.length; e++)
                            t[e].querySelector(".dropdown-menu-list").innerHTML = "",
                            t[e].querySelector(".dropdown-menu-list").innerHTML = n,
                            a(t[e])
                    }
                },
                (t = new XMLHttpRequest).open("GET", "assets/json/" + e, !0),
                t.responseType = "json",
                t.onload = function() {
                    var e = t.status;
                    r(200 === e ? null : e, t.response)
                },
                t.send(),
                Array.from(document.querySelectorAll("[data-input-flag]")).forEach(function(n) {
                    var o = n.querySelector(".search-countryList");
                    o && o.addEventListener("keyup", function() {
                        var e = o.value.toLowerCase();
                        r = e;
                        var r, t = l.filter(function(e) {
                            return -1 !== e.countryName.toLowerCase().indexOf(r.toLowerCase()) || -1 !== e.countryCode.indexOf(r)
                        });
                        setTimeout(function() {
                            n.querySelector(".dropdown-menu-list").innerHTML = "",
                                Array.from(t).forEach(function(e) {
                                    n.querySelector(".dropdown-menu-list").innerHTML += '<li class="dropdown-item d-flex"><div class="flex-shrink-0 me-2"><img src="' + e.flagImg + '" alt="country flag" class="options-flagimg" height="20"></div><div class="flex-grow-1"><div class="d-flex"><div class="country-name me-1">' + e.countryName + '</div><span class="countrylist-codeno text-muted">' + e.countryCode + "</span></div></div></li>"
                                }),
                                a(n)
                        }, 350)
                    })
                })
        }();


        $(document).ready(function() {
            $('#sendQuote').on('click', function() {
                var name = $('#name').val();
                var email = $('#email').val();
                var phone = $('.flag-input').val();
                var message = $('#message').val();

                $.ajax({
                    type: 'POST',
                    url: 'mail.php',
                    data: {
                        name: name,
                        email: email,
                        phone: phone,
                        message: message,
                        model: selectedSubmodel,
                        issue: selectedIssue
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {

                            Swal.fire({
                                html: '<div class="mt-3"><lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon><div class="mt-4 pt-2 fs-15"><h4>Your Quote has been Send Successfully</h4><p class="text-muted mx-4 mb-0"></p></div></div>',
                                showCancelButton: !0,
                                showConfirmButton: !1,
                                customClass: {
                                    cancelButton: "btn btn-primary w-xs mb-1"
                                },
                                cancelButtonText: "Okay",
                                buttonsStyling: !1,
                                showCloseButton: !0
                            });

                            // Clear the form fields
                            $('#name').val('');
                            $('#email').val('');
                            $('.flag-input').val('');
                            $('#message').val('');
                        } else {
                            Swal.fire({
                                html: '<div class="mt-3"><lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon><div class="mt-4 pt-2 fs-15"><h4>Oops...! Something went Wrong !</h4><p class="text-muted mx-4 mb-0">Your email Address is invalid</p></div></div>',
                                showCancelButton: !0,
                                showConfirmButton: !1,
                                customClass: {
                                    cancelButton: "btn btn-primary w-xs mb-1"
                                },
                                cancelButtonText: "Dismiss",
                                buttonsStyling: !1,
                                showCloseButton: !0
                            });
                        }
                    }
                });
            });
        });
    </script>

</body>

</html>