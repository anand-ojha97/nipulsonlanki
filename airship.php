<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
     <title>NIPUL SOLANKI</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.ico">
    <!-- CSS 
    
    ============================================ -->
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/vendor/slick.css">
    <link rel="stylesheet" href="assets/css/vendor/slick-theme.css">
    <link rel="stylesheet" href="assets/css/vendor/aos.css">
    <link rel="stylesheet" href="assets/css/plugins/feature.css">
    <!-- Style css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .slide .skill-share-inner .skill-share li img {
            max-height: 33px;

        }

        .slide .skill-share-inner .skill-share {
            margin: 10px -12px !important;
        }

        nav ul li a:hover {
            color: #c4cfde !important;
            transition-delay: 0.1s;
        }

        .page {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .page__inner {
            display: flex;
            justify-content: center;
            width: 100%;
        }

        .cursor {
            position: fixed;
            left: 0;
            top: 0;
            pointer-events: none;
        }

        .cursor--small {
            width: 5px;
            height: 5px;
            left: -2.5px;
            top: -2.5px;
            border-radius: 50%;
            z-index: 11000;
            background: white;
        }

        .cursor--canvas {
            width: 100vw;
            height: 100vh;
            z-index: 12000;
        }

        .page,
        .page a {
            cursor: none;
        }
        @media only screen and (max-width: 600px) {
            .cursor--small{
                width:0 !important;
            }
            .cursor{
                position:unset !important;
            }
          .logo a img{
                width:60px !important;
            }   
           .row .col .jen-img{
                margin-top:80px !important;
            }
            canvas{
display:none !important;                
            }
        }
    </style>
    <style>
      
        .img-fluid {
            transition: transform 0.3s ease;
        }

        .img-fluid:hover {
            transform: scale(1.05) !important;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/paper.js/0.12.0/paper-core.min.js"></script>
    <!-- Include SimplexNoise library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/simplex-noise/2.4.0/simplex-noise.min.js"></script>

</head>



<body class="spybody tutorial" data-spy="scroll" data-target=".navbar-example2" data-offset="70">

    <!-- Start Header -->
    <header class="rn-header haeder-default black-logo-version header--fixed header--sticky">
        <div class="header-wrapper rn-popup-mobile-menu m--0 row align-items-center">
            <!-- Start Header Left -->
            <div class="col-lg-2 col-6">
                <div class="header-left">
                    <div class="logo">
                        <a href="index.php" style="display:flex; justify-content:center;align-items:center;">
                            <img src="assets/images/logo/logo.jpg" alt="logo"
                                style="border-radius:50px; width:100px; border-radius:50px;">
                            <p style="margin-left:10px; font-size:19px;">Nipul Solanki</p>
                        </a>
                    </div>
                </div>
            </div>
            <!-- End Header Left -->
            <!-- Start Header Center -->
            <div class="col-lg-10 col-6">
                <div class="header-center">
                    <nav id="sideNav" class="mainmenu-nav navbar-example2 d-none d-xl-block onepagenav">
                        <!-- Start Mainmanu Nav -->
                        <ul class="">
                            <li class=""><a href="#"
                                    style="color:black; font-size:25px; letter-spacing: 2px; text-transform: ; font-weight: bold; font-family: monospace;">Airship
                                    105
                                </a>
                            </li>
                        </ul>
                        <!-- End Mainmanu Nav -->
                    </nav>
                    <div class="header-right">

                        <div class="hamberger-menu d-block d-xl-none">
                            <i id="menuBtn" class="feather-menu humberger-menu"></i>
                        </div>
                        <div class="close-menu d-block">
                            <span class="closeTrigger">
                                <i data-feather="x"></i>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
            <!-- End Header Center -->
        </div>
    </header>
    <!-- End Header Area -->
    <!-- Start Popup Mobile Menu  -->
    <div class="popup-mobile-menu">
        <div class="inner">
            <div class="menu-top">
                <div class="menu-header">
                    <a class="logo" href="index.html">
                        <img src="assets/images/logo/logos-circle.jpg" alt="Personal Portfolio">
                    </a>
                    <div class="close-button">
                        <button class="close-menu-activation close"><i data-feather="x"></i></button>
                    </div>
                </div>
                <p class="discription">Inbio is a personal portfolio template. You can customize all.</p>
            </div>
            <div class="content">
                <ul class="primary-menu nav nav-pills onepagenav">
                    <li class="nav-item current"><a class="nav-link smoth-animation active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link smoth-animation" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link smoth-animation" href="#portfolio">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link smoth-animation" href="#resume">Resume</a></li>
                    <li class="nav-item"><a class="nav-link smoth-animation" href="#clients">Clients</a></li>
                    <li class="nav-item"><a class="nav-link smoth-animation" href="#pricing">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link smoth-animation" href="#blog">blog</a></li>
                    <li class="nav-item"><a class="nav-link smoth-animation" href="#contacts">Contact</a></li>
                </ul>
                <!-- social sharea area -->
                <div class="social-share-style-1 mt--40">
                    <span class="title">find with me</span>
                    <ul class="social-share d-flex liststyle">
                        <li class="facebook"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-facebook">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                </svg></a>
                        </li>
                        <li class="instagram"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-instagram">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg></a>
                        </li>
                        <li class="linkedin"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-linkedin">
                                    <path
                                        d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z">
                                    </path>
                                    <rect x="2" y="9" width="4" height="12"></rect>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg></a>
                        </li>
                    </ul>
                </div>
                <!-- end -->
            </div>
        </div>
    </div>
    <main class="main-page-wrapper">
        <div class="container" style="max-width:unset !important;">
            <!-- First Row -->
            <div class="row">
                <div class="col" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 4-100.jpg" class="img-fluid jen-img" alt="Banner Image"
                        style="margin-top:122px;" data-aos="fade-up">
                </div>
            </div>
            <!-- Second Row -->
            <div class="row">
                <div class="col-md-6" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset-5-100.jpg" class="img-fluid" alt="First Image"
                        data-aos="fade-up">
                </div>
                <div class="col-md-6" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset-6-100.jpg" class="img-fluid" alt="Second Image"
                        data-aos="fade-up">
                </div>
            </div>
            <div class="row">
                <div class="col" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 7-100.jpg" class="img-fluid" alt="Banner Image"
                        data-aos="fade-up">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 8-100.jpg" class="img-fluid" alt="First Image"
                        data-aos="fade-up">
                </div>
                <div class="col-md-6" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 9-100.jpg" class="img-fluid" alt="Second Image"
                        data-aos="fade-up">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 10-100.jpg" class="img-fluid" alt="First Image"
                        data-aos="fade-up">
                </div>
                <div class="col-md-6" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 11-100.jpg" class="img-fluid" alt="Second Image"
                        data-aos="fade-up">
                </div>
            </div>
            <div class="row">
                <div class="col" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 12-100.jpg" class="img-fluid" alt="Banner Image"
                        data-aos="fade-up">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 13-100.jpg" class="img-fluid" alt="First Image"
                        data-aos="fade-up">
                </div>
                <div class="col-md-6" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 14-100.jpg" class="img-fluid" alt="Second Image"
                        data-aos="fade-up">
                </div>
            </div>
            <div class="row">
                <div class="col" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 15-100.jpg" class="img-fluid" alt="Banner Image"
                        data-aos="fade-up">
                </div>
            </div>
            <div class="row">
                <div class="col" style="padding:unset !important;">
                    <img src="assets/images/portfolio-airship/Asset 16-100.jpg" class="img-fluid" alt="Banner Image"
                        data-aos="fade-up">
                </div>
            </div>
        </div>

    </main>
    <div class="cursor cursor--small"></div>
    <canvas class="cursor cursor--canvas" resize></canvas>

    <!-- <div class="rn-footer-area rn-section-gap" style="background: #212428 !important;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="footer-area text-center">

                        <div class="logo">
                            <a href="index.html">
                                <img src="assets/images/logo/logo-vertical.jpg" alt="logo">
                            </a>
                        </div>

                        <p class="description mt--30">© 2022. All rights reserved by <a target="_blank"
                                href="https://themeforest.net/user/rainbow-themes/portfolio">Rainbow-Themes.</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- End Footer Area -->
    <!-- JS ============================================ -->
    <script src="assets/js/vendor/jquery.js"></script>
    <script src="assets/js/vendor/modernizer.min.js"></script>
    <script src="assets/js/vendor/feather.min.js"></script>
    <script src="assets/js/vendor/slick.min.js"></script>
    <script src="assets/js/vendor/bootstrap.js"></script>
    <script src="assets/js/vendor/text-type.js"></script>
    <script src="assets/js/vendor/wow.js"></script>
    <script src="assets/js/vendor/aos.js"></script>
    <script src="assets/js/vendor/particles.js"></script>
    <script src="assets/js/vendor/jquery-one-page-nav.js"></script>
    <!-- main JS -->
    <script src="assets/js/main.js"></script>
    <script>
        // set the starting position of the cursor outside of the screen
        let clientX = 100;
        let clientY = 100;
        const innerCursor = document.querySelector(".cursor--small");

        const initCursor = () => {
            // add listener to track the current mouse position
            document.addEventListener("mousemove", e => {
                clientX = e.clientX;
                clientY = e.clientY;
            });

            // transform the innerCursor to the current mouse position
            // use requestAnimationFrame() for smooth performance
            const render = () => {
                innerCursor.style.transform = `translate(${clientX}px, ${clientY}px)`;
                // if you are already using TweenMax in your project, you might as well
                // use TweenMax.set() instead
                // TweenMax.set(innerCursor, {
                //   x: clientX,
                //   y: clientY
                // });

                requestAnimationFrame(render);
            };
            requestAnimationFrame(render);
        };

        initCursor();

        let lastX = 0;
        let lastY = 0;
        let isStuck = false;
        let showCursor = false;
        let group, stuckX, stuckY, fillOuterCursor;

        const initCanvas = () => {
            const canvas = document.querySelector(".cursor--canvas");
            const shapeBounds = {
                width: 75,
                height: 75
            };
            paper.setup(canvas);
            const strokeColor = "white";
            const strokeWidth = 2;
            const segments = 8;
            const radius = 20;

            // we'll need these later for the noisy circle
            const noiseScale = 150; // speed
            const noiseRange = 4; // range of distortion
            let isNoisy = false; // state

            // the base shape for the noisy circle
            const polygon = new paper.Path.RegularPolygon(
                new paper.Point(0, 0),
                segments,
                radius
            );
            polygon.strokeColor = strokeColor;
            polygon.strokeWidth = strokeWidth;
            polygon.smooth();
            group = new paper.Group([polygon]);
            group.applyMatrix = false;

            const noiseObjects = polygon.segments.map(() => new SimplexNoise());
            let bigCoordinates = [];

            // function for linear interpolation of values
            const lerp = (a, b, n) => {
                return (1 - n) * a + n * b;
            };

            // function to map a value from one range to another range
            const map = (value, in_min, in_max, out_min, out_max) => {
                return (
                    ((value - in_min) * (out_max - out_min)) / (in_max - in_min) + out_min
                );
            };

            // the draw loop of Paper.js 
            // (60fps with requestAnimationFrame under the hood)
            paper.view.onFrame = event => {
                // using linear interpolation, the circle will move 0.2 (20%)
                // of the distance between its current position and the mouse
                // coordinates per Frame
                lastX = lerp(lastX, clientX, 0.2);
                lastY = lerp(lastY, clientY, 0.2);
                group.position = new paper.Point(lastX, lastY);
            }
        }

        initCanvas();
    </script>
</body>

</html>