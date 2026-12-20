<!DOCTYPE html>
<html lang="en" class="scroll-smooth" dir="ltr">

<!-- Mirrored from themihub.com/html/morex-demo/morex/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 29 Mar 2024 09:44:07 GMT -->

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <title>NIPUL SOLANKI</title>

    <link rel="shortcut icon" type="image/x-icon" href="assets1/images/favicon.ico">
    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@300;400;500;600;700;800;900&amp;family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300&amp;display=swap"
        rel="stylesheet">

    <!-- Plugins css -->
    <link rel="stylesheet" href="assets1/css/mobilemenu.css" />
    <!-- <link rel="stylesheet" href="./assets1/css/glightbox.min.css" /> -->
    <link rel="stylesheet" href="../../../../cdn.jsdelivr.net/npm/swiper%408/swiper-bundle.min.css" />
    <!-- Tailwind css -->
    <link rel="stylesheet" href="assets1/css/styles.css" />

<style>
    .relative .hidden {
    transition: transform 0.3s ease !important; /* Transition effect for scaling */
}

.relative .hidden:hover {
    transform: scale(1.05) !important; /* Scale the image on hover */
    transition-delay: 0.3s !important; /* Add a delay of 0.5 seconds */
}

</style>
    <script>
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem("theme-color") === "dark" || (!("theme-color" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("dark");
        }
        if (localStorage.getItem("theme-color") === "light") {
            document.documentElement.classList.remove("dark");
        } 
    </script>
</head>

<body class="">

    <!-- Preloader start -->


    <main>
        <!-- Hero section start -->

        <div class="relative only-xl:max-w-[70%]">
            <img class="hidden dark:block" src="assets/images/logo/logo.jpg" alt="" data-aos="fade-up">
            <!--<img class="dark:hidden" src="assets1/images/hero-man.png" alt="" data-aos="fade-up">-->
            <span
                class="absolute top-[100px] lg:top-[210px] right-[-20px] only-md:right-[-10px] only-xl:max-w-[65px] lg:max-w-[80px] xl:max-w-[105px] sm:max-w-[50px] only-md:max-w-[70px] animateUpDown"><img
                    src="assets1/images/photoshop-logo.png" alt=""></span>
            <span
                class="absolute top-[80px] left-[-40px] md:left-[-10px] only-xl:max-w-[65px] lg:max-w-[80px] xl:max-w-[105px] sm:max-w-[50px] only-md:max-w-[70px] animateUpDown"><img
                    src="assets1/images/figma.png" alt=""></span>

            <div
                class="flex items-center absolute bottom-0 right-0 dark:bg-dark_accent1 rounded-[50px] px-[15px] py-[15px] shadow-[0_0_50px_0_rgba(196,206,213,0.2)] dark:shadow-[0_0_50px_0_rgba(0,0,0,0.2)]">
                <div class="text-accent1 w-[45px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-check-circle">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <div class="pl-[10px] pr-[15px]">
                    <span
                        class="block text-[20px] lg:text-[26px] font-bold dark:text-white font-heebo leading-[1]">150+</span>
                    <span class="block text-paragraph dark:text-slate-200 text-[17px]">Completed
                        projects</span>
                </div>
            </div>

        </div>


    </main>

    <button id="scroll__top"
        class="fixed bottom-12 ltr:right-5 rtl:left-5 z-50 bg-accent1 text-white shadow-[0_2px_22px_rgba(0,0,0,0.16)] cursor-pointer translate-y-12 opacity-0 invisible transition-all duration-300 leading-[1] w-11 h-11 rounded-full border-none flex items-center justify-center hover:bg-primary dark:hover:bg-dark_accent1">
        <svg xmlns="http://www.w3.org/2000/svg" class="ionicon w-6 leading-[1]" viewBox="0 0 512 512">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="48"
                d="M112 244l144-144 144 144M256 120v292" />
        </svg>
    </button>

    <!-- Swiper js -->
    <script src="../../../../cdn.jsdelivr.net/npm/swiper%408/swiper-bundle.min.js"></script>

    <!-- imagesloaded js -->
    <script src="assets1/js/imagesloaded.pkgd.min.js" defer></script>

    <!-- Isotope js -->
    <script src="assets1/js/isotope.pkgd.min.js" defer></script>

    <!-- Custom js -->
    <script src="assets1/js/script.js" defer></script>

    <script>
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem("theme-color") === "dark" || (!("theme-color" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.getElementById("light__to--dark")?.classList.add("dark--version");
        }
        if (localStorage.getItem("theme-color") === "light") {
            document.getElementById("light__to--dark")?.classList.remove("dark--version");
        } 
    </script>
</body>

</html>