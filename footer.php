    <!-- ================= FOOTER ================= -->
    <footer class="py-4 bg-primary-navy md:py-10">
        <div class="container">

            <div class="flex flex-col gap-5 md:grid md:grid-cols-12 lg:gap-10">

                <!-- Logo -->
                <div class="flex flex-col items-start md:col-span-12 lg:col-span-4">

                    <img
                        src="assets/img/logo.svg"
                        alt="Tu Logo"
                        class="w-[146px] mb-5">

                    <p class="max-w-sm mb-8 text-primary-mist body4">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.
                    </p>

                    <p class="text-primary-mist body4">
                        © <?php echo date('Y'); ?> Tu Logo. Todos los derechos reservados.
                    </p>

                </div>

                <!-- Menú -->
                <div class="md:col-span-6 lg:col-span-4">

                    <ul class="flex flex-col gap-5">

                        <li>
                            <a href="#portafolio" class="transition text-primary-accent hover:text-white body4">
                                Precintos
                            </a>
                        </li>

                        <li>
                            <a href="#portafolio" class="transition text-primary-accent hover:text-white body4">
                                Sellos con cable
                            </a>
                        </li>

                        <li>
                            <a href="#portafolio" class="transition text-primary-accent hover:text-white body4">
                                Bolsas de envío
                            </a>
                        </li>

                        <li>
                            <a href="#portafolio" class="transition text-primary-accent hover:text-white body4">
                                Etiquetas
                            </a>
                        </li>

                    </ul>

                </div>

                <!-- Contacto -->
                <div class="flex md:col-span-6 lg:col-span-4 ">

                    <div class="flex flex-col gap-6">

                        <div class="flex items-center gap-5">
                            <img src="assets/img/phone-footer.svg" alt="" class="w-5 h-5 shrink-0">
                            <a href="#" class="break-all transition text-primary-accent body4 hover:text-white">
                                +00 000 000 0000
                            </a>
                        </div>

                        <div class="flex items-center gap-5">
                            <img src="assets/img/phone-footer.svg" alt="" class="w-5 h-5 shrink-0">
                            <a href="#" class="break-all transition text-primary-accent body4 hover:text-white">
                                +00 000 000 0000
                            </a>
                        </div>

                        <div class="flex items-center gap-5">
                            <img src="assets/img/phone-footer.svg" alt="" class="w-5 h-5 shrink-0">
                            <a href="#" class="break-all transition text-primary-accent body4 hover:text-white">
                                +00 000 000 0000
                            </a>
                        </div>

                        <div class="flex items-center gap-5">
                            <img src="assets/img/email-footer.svg" alt="" class="w-5 h-5 shrink-0">

                            <a
                                href="mailto:info@example.com"
                                class="break-all transition text-primary-accent body4 hover:text-white">
                                info@example.com
                            </a>
                        </div>

                        <div class="flex items-center gap-5">
                            <img src="assets/img/location-footer.svg" alt="" class="w-5 h-5 shrink-0">

                            <p class="text-primary-accent body4">
                                Calle 00 # 00-00, Ciudad, País
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </footer>

<a
    href="#"
    class="fixed right-0 z-50 flex items-center bottom-6 group"
>
    <!-- Texto -->
    <div
        class="overflow-hidden transition-all duration-300 ease-in-out opacity-0 max-w-0 group-hover:max-w-xs group-hover:opacity-100"
    >
        <div
            class="-mr-[20px] whitespace-nowrap rounded-full bg-primary-navy-light px-6 pr-12 py-3 text-white font-semibold text-[18px]"
        >
            Chatea con nosotros
        </div>
    </div>

    <!-- Botón -->
    <div
        class="relative z-10 flex h-[56px] w-[56px] md:h-[76px] md:w-[76px] items-center justify-center rounded-full rounded-br-none bg-primary-accent shadow-xl transition-colors duration-300 hover:bg-primary-navy-light"
    >
        <img
            src="assets/img/whatsApp.svg"
            alt="WhatsApp"
            class="h-[41px] w-[41px] md:h-[61px] md:w-[61px]"
        >
    </div>
</a>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assets/js/main.js?v=<?php echo filemtime(__DIR__ . '/assets/js/main.js'); ?>"></script>
    </body>

    </html>