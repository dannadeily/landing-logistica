<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tu Logo | Soluciones de seguridad</title>
    <!-- Favicon -->
    <link rel="icon" href="assets/img/favicon.svg" type="image/x-icon" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="assets/css/tailwind.css?v=<?php echo filemtime(__DIR__ . '/assets/css/tailwind.css'); ?>" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
</head>

<body
    class="z-10 bg-primary-navy text-primary-navy"
    style="
      background-image: url(&quot;assets/img/fondo.webp&quot;);
      background-repeat: repeat;
      background-size: cover;
      background-position: center;
      min-height: 100vh;
    ">
    <!-- ================= HEADER ================= -->

    <header id="header" class="fixed top-0 left-0 z-50 w-full transition-all duration-300 bg-primary-navy pointer-events-auto">


        <div class="container ">

            <div class="flex items-center justify-between gap-4 py-3 md:py-[18px]">

                <!-- Logo -->
                <div>
                    <img
                        src="assets/img/logo.svg"
                        alt="Tu Logo"
                        class="w-[125px] md:w-[146px]">
                </div>

                <div class="flex-col items-center justify-center hidden gap-1 md:flex lg:gap-3 lg:flex-row md:items-center md:justify-between">

                    <div class="flex items-center gap-3">
                        <img src="assets/img/email.svg" alt="" class="w-5 h-5 shrink-0">
                        <a href="mailto:info@example.com"
                            class="text-primary-accent body4 hover:underline">
                            info@example.com
                        </a>
                    </div>



                    <div class="flex items-center gap-3">
                        <img src="assets/img/phone-footer.svg" alt="" class="w-5 h-5 shrink-0">
                        <p class="text-primary-accent body4">
                            <a href="#">+00 000 000 0000</a>
                        </p>
                    </div>

                </div>


                <!-- Botón -->
                <div class="flex items-center gap-2 md:gap-3">

                    <a
                        href="mailto:info@example.com"
                        aria-label="Enviar correo"
                        class="flex items-center justify-center w-[34px] h-[34px] transition-transform duration-300 md:hidden hover:scale-110 bg-primary-accent rounded-4 text-primary-navy">
                        <i class="fa-solid fa-envelope text-[18px]" aria-hidden="true"></i>
                    </a>

                    <a
                        href="#"
                        aria-label="Llamar"
                        class="flex items-center justify-center w-[34px] h-[34px] transition-transform duration-300 md:hidden hover:scale-110 bg-primary-accent rounded-4 text-primary-navy">
                        <i class="fa-solid fa-phone text-[18px]" aria-hidden="true"></i>
                    </a>

                    <a
                        href="#"
                        class="transition-transform duration-300 hover:scale-110 bg-primary-accent rounded-4">
                        <img
                            src="assets/img/facebook.svg"
                            alt="Facebook"
                            class="object-contain w-[34px] h-[34px] md:w-[30px] md:h-[30px]">
                    </a>

                    <a
                        href="#"
                        class="transition-transform duration-300 hover:scale-110 bg-primary-accent rounded-4">
                        <img
                            src="assets/img/instagram.svg"
                            alt="Instagram"
                            class="object-contain w-[34px] h-[34px] md:w-[30px] md:h-[30px]">
                    </a>

                </div>

            </div>

        </div>
    </header>