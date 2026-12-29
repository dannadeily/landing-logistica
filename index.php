<?php include 'header.php'; ?>

<!-- ================= MAIN ================= -->
<main class="relative">

  <section id="cotizacion" class="relative z-30 pt-[90px] md:pt-[140px] w-full overflow-hidden bg-[10%_100%] lg:bg-bottom bg-cover bg-primary-navy pb-4 md:pb-10" style="background-image: url(&quot;assets/img/hero-puerto.svg&quot;);">
    <div class="container ">
      <div class="flex flex-col gap-2 lg:grid lg:grid-cols-12 md:gap-[10px] pb-4 md:pb-10">
        <div class="flex items-center lg:col-span-6">
          <div class="w-full  lg:max-w-[440px] flex flex-col gap-5 md:mr-6">
            <h1 class="leading-tight text-white uppercase md:max-w-[520px] lg:max-w-none">Cuidamos cada envío con <span class="text-primary-accent">soluciones seguras</span> de principio a fin.</h1>

            <div class="mx-auto max-w-[268px] lg:mx-0">
              <a
                href="#portafolio"
                class="group relative w-full px-4 py-[1px] btn-text text-center bg-primary-accent rounded-[8px] border border-primary-accent uppercase flex justify-center items-center text-primary-navy  hover:bg-primary-accent/70  transition-all duration-300">

                <span>conocer soluciones</span>
              </a>
            </div>


          </div>

        </div>
        <div class="flex justify-center lg:col-span-6">
          <div class="w-full p-5 bg-white rounded-[20px] flex flex-col h-full">
            <!-- Header -->
            <div class="flex flex-col gap-5 mb-5 text-center">
              <h3 class=" text-[24px] uppercase">
                contáctanos
              </h3>

              <p class="max-w-2xl mx-auto leading-tight body2 text-primary-slate">
                Déjanos tus datos y te responderemos lo antes posible.

              </p>

            </div>

            <!-- Formulario -->
            <form id="contactForm" class="flex flex-col flex-1" novalidate>
              <div class="space-y-5 ">
                <!-- Primera fila -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                  <!-- Nombre -->
                  <div class="relative">

                    <input
                      id="nombre"
                      name="nombre"
                      type="text"
                      placeholder="Nombre completo *"
                      class="w-full px-4 h-[56px] border rounded-[4px] border-primary-slate outline-none transition focus:border-primary-navy placeholder:text-primary-navy" />

                    <span id="nombreError" class="hidden mt-1 text-sm text-red-600">
                      Este campo es obligatorio.
                    </span>
                  </div>


                  <!-- Celular -->
                  <div class="relative">

                    <input
                      id="telefono"
                      name="telefono"
                      type="tel"
                      placeholder=" Celular / WhatsApp *"
                      class="w-full px-4 h-[56px] border rounded-[4px] border-primary-slate outline-none transition focus:border-primary-navy placeholder:text-primary-navy" />

                    <span id="telefonoError" class="hidden mt-1 text-sm text-red-600">
                      Este campo es obligatorio.
                    </span>
                  </div>


                </div>

                <!-- Correo -->
                <div class="relative">

                  <input
                    id="correo"
                    name="correo"
                    type="email"
                    placeholder="Correo electrónico*"
                    class="w-full px-4 h-[56px] border rounded-[4px] border-primary-slate outline-none transition focus:border-primary-navy placeholder:text-primary-navy" />

                  <span id="correoError" class="hidden mt-1 text-sm text-red-600">
                    Ingresa un correo válido.
                  </span>
                </div>
                <!-- Ciudad -->
                <div class="relative">

                  <input
                    id="ciudad"
                    name="ciudad"
                    type="text"
                    placeholder="Ciudad *"
                    class="w-full px-4 h-[56px] border rounded-[4px] border-primary-slate outline-none transition focus:border-primary-navy placeholder:text-primary-navy" />

                  <span id="ciudadError" class="hidden mt-1 text-sm text-red-600">
                    Este campo es obligatorio.
                  </span>
                </div>
                <!-- Mensaje -->
                <div class="relative">

                  <textarea
                    id="mensaje"
                    name="mensaje"
                    placeholder="¿En qué podemos ayudarte? (opcional)"
                    class="w-full min-h-[56px] text-[18px] px-4 py-4 border rounded-[4px] border-primary-slate outline-none resize-y transition focus:border-primary-navy placeholder:text-primary-navy"></textarea>
                </div>



                <!-- Checkbox -->
                <div class="flex flex-col gap-2">
                  <div class="flex items-start gap-5">

                    <input
                      id="terminos"
                      name="terminos"
                      type="checkbox"
                      class="w-5 h-5 mt-1 rounded accent-primary-accent" />

                    <label
                      for="terminos"
                      class="cursor-pointer body3 text-primary-slate">

                      Acepto los
                      <a href="#" class="text-primary-navy underline">
                       términos y condiciones.
                      </a>
                      
                    </label>

                  </div>

                  <span id="terminosError" class="hidden mt-1 text-sm text-red-600">
                    Es necesario aceptar los términos.
                  </span>
                </div>
              </div>

              <!-- Alerta general -->
              <div id="formAlerta" role="alert" class="items-center hidden gap-3 px-4 py-3 mt-5 text-red-700 border border-red-600 rounded-4 bg-red-50 body3">
                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                <span>Revisa los campos marcados en rojo antes de enviar.</span>
              </div>

              <!-- Botón -->
              <div class="pt-5 mt-auto max-w-[200px] mx-auto">
                <button
                  id="btnEnviar"
                  type="submit"
                  class="group uppercase relative w-full px-10 py-[1px] btn-text text-center bg-primary-accent rounded-[8px] border border-primary-accent  flex justify-center items-center text-primary-navy hover:bg-primary-accent/70 disabled:opacity-60 disabled:cursor-not-allowed transition-all duration-300">
                  <span id="btnEnviarTexto">enviar</span>
                </button>
              </div>

            </form>

            <!-- Confirmación (se muestra al terminar el envío simulado) -->
            <div id="formExito" role="status" tabindex="-1" class="flex-col items-center justify-center flex-1 hidden gap-5 py-10 text-center outline-none">
              <i class="text-[64px] fa-solid fa-circle-check text-primary-accent" aria-hidden="true"></i>
              <h3 class="text-primary-navy">¡Gracias, <span id="exitoNombre" class="break-words"></span>!</h3>
              <p class="max-w-sm leading-tight body2 text-primary-slate">Recibimos tu mensaje. Te responderemos lo antes posible.</p>
              <button id="btnOtro" type="button" class="px-6 py-[1px] uppercase transition-all duration-300 border btn-text rounded-8 border-primary-accent-dark text-primary-accent-dark hover:bg-primary-accent hover:text-primary-navy">
                Enviar otro mensaje
              </button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CIFRAS ================= -->
  <section class="pt-8 pb-4 bg-white lg:pt-[70px] lg:pb-0">
    <div class="container">
      <div class="grid grid-cols-2 gap-4 px-2 lg:grid-cols-4 lg:gap-6 lg:px-4">

        <div class="px-4 py-6 border-l-[6px] skew-x-6 lg:skew-x-12 transition-transform duration-500 ease-in-out hover:scale-105 hover:z-10 motion-reduce:transition-none rounded-8 bg-primary-navy border-primary-accent shadow-box2">
          <div class="flex flex-col items-center justify-center h-full gap-2 text-center -skew-x-6 lg:-skew-x-12">
            <div class="flex items-center justify-center h-[42px]">
              <p class="font-bold text-primary-accent-light body-number">+10</p>
            </div>
            <p class="leading-tight text-white body2">Años de experiencia</p>
          </div>
        </div>

        <div class="px-4 py-6 border-l-[6px] skew-x-6 lg:skew-x-12 transition-transform duration-500 ease-in-out hover:scale-105 hover:z-10 motion-reduce:transition-none rounded-8 bg-primary-navy border-primary-accent shadow-box2">
          <div class="flex flex-col items-center justify-center h-full gap-2 text-center -skew-x-6 lg:-skew-x-12">
            <div class="flex items-center justify-center h-[42px]">
              <p class="font-bold text-primary-accent-light body-number">+100</p>
            </div>
            <p class="leading-tight text-white body2">Proyectos realizados</p>
          </div>
        </div>

        <div class="px-4 py-6 border-l-[6px] skew-x-6 lg:skew-x-12 transition-transform duration-500 ease-in-out hover:scale-105 hover:z-10 motion-reduce:transition-none rounded-8 bg-primary-navy border-primary-accent shadow-box2">
          <div class="flex flex-col items-center justify-center h-full gap-2 text-center -skew-x-6 lg:-skew-x-12">
            <div class="flex items-center justify-center h-[42px]">
              <p class="font-bold text-primary-accent-light body-number">24/7</p>
            </div>
            <p class="leading-tight text-white body2">Atención al cliente</p>
          </div>
        </div>

        <div class="px-4 py-6 border-l-[6px] skew-x-6 lg:skew-x-12 transition-transform duration-500 ease-in-out hover:scale-105 hover:z-10 motion-reduce:transition-none rounded-8 bg-primary-navy border-primary-accent shadow-box2">
          <div class="flex flex-col items-center justify-center h-full gap-2 text-center -skew-x-6 lg:-skew-x-12">
            <div class="flex items-center justify-center h-[42px]">
              <img src="assets/img/cobertura.svg" alt="" class="w-9 h-9">
            </div>
            <p class="leading-tight text-white body2">Amplia cobertura</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section id="portafolio" class="py-4  md:py-10 lg:py-[70px] bg-white scroll-mt-20 ">

    <div class="container">

      <!-- Encabezado -->
      <div class="flex flex-col gap-5 pb-5 text-center">

        <h3 class="uppercase text-primary-accent-dark">
          Portafolio
        </h3>

        <h2 class="max-w-[530px] mx-auto leading-tight text-primary-navy">
          Una solución para cada necesidad de tu negocio.
        </h2>

        <p class="max-w-4xl mx-auto text-primary-slate body1 leading-tight">
          Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        </p>

      </div>

      <!-- Cards -->
      <div class="grid grid-cols-12 gap-[10px] 2xl:gap-5">

        <!-- Card -->
        <div class="flex items-start justify-center h-full col-span-12 sm:col-span-6 lg:col-span-3">

          <div class="flex flex-col w-full h-full overflow-hidden transition-shadow duration-300 ease-in-out bg-white rounded-[20px] shadow-box2 hover:shadow-accent max-w-[241px] xl:max-w-[300px]">

            <img
              src="assets/img/producto-precintos.svg"
              alt="Ilustración de precintos de seguridad"
              class="object-cover w-full h-[155px] xl:h-[200px]">

            <div class="flex flex-col flex-1 gap-5 p-5 lg:p-3 xl:p-5">

              <h3 class="text-primary-navy ">
                Precintos
              </h3>

              <p class="text-primary-slate body4 leading-tight">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.
              </p>

              <!-- Botón -->
              <div class="mx-auto mt-auto w-full max-w-[202px] ">
                <a
                  href="#cotizacion"
                  class="group relative w-full px-1 py-[1px] btn-text bg-transparent rounded-[8px] border border-primary-accent-dark uppercase flex justify-center items-center text-primary-accent-dark hover:text-primary-navy  hover:bg-primary-accent  transition-all duration-300 text-center">

                  <span>solicitar información </span>
                </a>
              </div>

            </div>

          </div>

        </div>

        <!-- Card -->
        <div class="flex items-start justify-center col-span-12 sm:col-span-6 lg:col-span-3">

          <div class="flex flex-col w-full h-full overflow-hidden transition-shadow duration-300 ease-in-out bg-white rounded-[20px] shadow-box2 hover:shadow-accent max-w-[241px] xl:max-w-[300px]">

            <img
              src="assets/img/producto-sellos.svg"
              alt="Ilustración de sellos con cable"
              class="object-cover w-full h-[155px] xl:h-[200px]">

            <div class="flex flex-col flex-1 gap-5 p-5 lg:p-3 xl:p-5">

              <h3 class="text-primary-navy ">
                Sellos con cable
              </h3>

              <p class="text-primary-slate body4 leading-tight">
                Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo.
              </p>

              <!-- Botón -->
              <div class="mx-auto mt-auto w-full max-w-[202px] ">
                <a
                  href="#cotizacion"
                  class="group relative w-full px-1 py-[1px] btn-text bg-transparent rounded-[8px] border border-primary-accent-dark uppercase flex justify-center items-center text-primary-accent-dark hover:text-primary-navy  hover:bg-primary-accent  transition-all duration-300 text-center">

                  <span>solicitar información </span>
                </a>
              </div>

            </div>

          </div>

        </div>

        <!-- Card -->
        <div class="flex items-start justify-center col-span-12 sm:col-span-6 lg:col-span-3">

          <div class="flex flex-col w-full h-full overflow-hidden transition-shadow duration-300 ease-in-out bg-white rounded-[20px] shadow-box2 hover:shadow-accent max-w-[241px] xl:max-w-[300px]">

            <img
              src="assets/img/producto-bolsas.svg"
              alt="Ilustración de una bolsa de envío"
              class="object-cover w-full h-[155px] xl:h-[200px]">

            <div class="flex flex-col flex-1 gap-5 p-5 lg:p-3 xl:p-5">

              <h3 class="text-primary-navy ">
                Bolsas de envío
              </h3>

              <p class="text-primary-slate body4 leading-tight">
                Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
              </p>

              <!-- Botón -->
              <div class="mx-auto mt-auto w-full max-w-[202px] ">
                <a
                  href="#cotizacion"
                  class="group relative w-full px-1 py-[1px] btn-text bg-transparent rounded-[8px] border border-primary-accent-dark uppercase flex justify-center items-center text-primary-accent-dark hover:text-primary-navy  hover:bg-primary-accent  transition-all duration-300 text-center">

                  <span>solicitar información </span>
                </a>
              </div>

            </div>

          </div>

        </div>

        <!-- Card -->
        <div class="flex items-start justify-center col-span-12 sm:col-span-6 lg:col-span-3">

          <div class="flex flex-col w-full h-full overflow-hidden transition-shadow duration-300 ease-in-out bg-white rounded-[20px] shadow-box2 hover:shadow-accent max-w-[241px] xl:max-w-[300px]">

            <img
              src="assets/img/producto-etiquetas.svg"
              alt="Ilustración de etiquetas adhesivas"
              class="object-cover w-full h-[155px] xl:h-[200px]">

            <div class="flex flex-col flex-1 gap-5 p-5 lg:p-3 xl:p-5">

              <h3 class="text-primary-navy ">
                Etiquetas
              </h3>

              <p class="text-primary-slate body4 leading-tight">
                Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim.

              </p>

              <!-- Botón -->
              <div class="mx-auto mt-auto w-full max-w-[202px] ">
                <a
                  href="#cotizacion"
                  class="group relative w-full px-1 py-[1px] btn-text bg-transparent rounded-[8px] border border-primary-accent-dark uppercase flex justify-center items-center text-primary-accent-dark hover:text-primary-navy  hover:bg-primary-accent  transition-all duration-300 text-center">

                  <span>solicitar información </span>
                </a>
              </div>

            </div>

          </div>

        </div>


      </div>

      <!-- Botón -->
      <div class="mx-auto max-w-[220px] mt-5 ">
        <a
          href="#cotizacion"
          class="group relative w-full px-1 py-[1px] btn-text bg-primary-accent rounded-[8px] border border-primary-accent uppercase flex justify-center items-center text-primary-navy  hover:bg-primary-accent/70  transition-all duration-300 text-center">

          <span>Solicitar catálogo </span>
        </a>
      </div>

    </div>

  </section>
  <section class="py-4  md:py-10 lg:py-[70px] bg-primary-navy-light">
    <div class="container">

      <div class="flex flex-col gap-10 lg:gap-[60px]">

        <!-- Encabezado -->
        <div class="flex flex-col items-center gap-5 text-center">

          <h3 class="uppercase text-primary-accent">
            Por qué elegirnos
          </h3>

          <h2 class="max-w-[800px] leading-tight text-white">
            UN EQUIPO CERCANO PARA PROTEGER LO QUE MUEVE TU NEGOCIO.
          </h2>


          <a
            href="#portafolio"
            class="group relative w-full max-w-[262px] px-4 py-[1px] btn-text text-center bg-primary-accent rounded-[8px] border border-primary-accent uppercase flex justify-center items-center text-primary-navy  hover:bg-primary-accent/70  transition-all duration-300">

            <span>ver productos </span>
          </a>

        </div>

        <!-- Beneficios e imagen -->
        <div class="grid items-center grid-cols-1 gap-10 lg:grid-cols-2">

          <!-- Izquierda: beneficios -->
          <div class="flex flex-col gap-6 lg:gap-8">

            <!-- Item -->
            <div class="flex items-center gap-5">

              <div class="flex items-center justify-center flex-shrink-0 w-[30px] h-[30px]">
                <img
                  src="assets/img/check.svg"
                  alt=""
                  class="object-contain w-full h-full">
              </div>

              <div>

                <h3 class=" text-primary-accent-light">
                  Experiencia en varios sectores
                </h3>

                <p class="text-white body4">
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.
                </p>

              </div>

            </div>

            <!-- Item -->
            <div class="flex items-center gap-5">

              <div class="flex items-center justify-center flex-shrink-0 w-[30px] h-[30px]">
                <img
                  src="assets/img/check.svg"
                  alt=""
                  class="object-contain w-full h-full">
              </div>

              <div>

                <h3 class=" text-primary-accent-light">
                  Materiales de calidad
                </h3>

                <p class="text-white body4">
                  Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip.
                </p>

              </div>

            </div>

            <!-- Item -->
            <div class="flex items-center gap-5">

              <div class="flex items-center justify-center flex-shrink-0 w-[30px] h-[30px]">
                <img
                  src="assets/img/check.svg"
                  alt=""
                  class="object-contain w-full h-full">
              </div>

              <div>

                <h3 class=" text-primary-accent-light">
                  Acompañamiento personalizado
                </h3>

                <p class="text-white body4">
                  Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.
                </p>

              </div>

            </div>

            <!-- Item -->
            <div class="flex items-center gap-5">

              <div class="flex items-center justify-center flex-shrink-0 w-[30px] h-[30px]">
                <img
                  src="assets/img/check.svg"
                  alt=""
                  class="object-contain w-full h-full">
              </div>

              <div>

                <h3 class=" text-primary-accent-light">
                  Opciones responsables
                </h3>

                <p class="text-white body4">
                  Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt.
                </p>

              </div>

            </div>

          </div>

          <!-- Derecha: imagen -->
          <div class="flex justify-center lg:justify-end">
            <img
              src="assets/img/equipo-logistica.svg"
              alt="Ilustración de un camión de reparto junto a cajas y un escudo de seguridad"
              class="w-full max-w-[600px] h-auto rounded-[20px]">
          </div>

        </div>

      </div>

    </div>
  </section>
  <section class="py-4 bg-white md:py-10 lg:py-[70px]">
    <div class="container">

      <h2 class="mb-2 leading-tight text-center text-primary-navy ">
        Nuestros clientes
      </h2>

      <div class="swiper companiesSwiper">

        <div class="swiper-wrapper">

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-1.svg"
              alt="Logo de ejemplo 1"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-2.svg"
              alt="Logo de ejemplo 2"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-3.svg"
              alt="Logo de ejemplo 3"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-4.svg"
              alt="Logo de ejemplo 4"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-5.svg"
              alt="Logo de ejemplo 5"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-6.svg"
              alt="Logo de ejemplo 6"
              class="object-contain w-full h-full">
          </div>

          <!-- Duplicados -->
          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-1.svg"
              alt="Logo de ejemplo 1"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-2.svg"
              alt="Logo de ejemplo 2"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-3.svg"
              alt="Logo de ejemplo 3"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-4.svg"
              alt="Logo de ejemplo 4"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-5.svg"
              alt="Logo de ejemplo 5"
              class="object-contain w-full h-full">
          </div>

          <div class="flex items-center justify-center swiper-slide h-[50px] md:h-[128px]">
            <img src="assets/img/cliente-6.svg"
              alt="Logo de ejemplo 6"
              class="object-contain w-full h-full">
          </div>
        </div>

      </div>

    </div>
  </section>


</main>


<?php include 'footer.php'; ?>