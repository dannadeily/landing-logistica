
console.log("main.js cargó");
document.addEventListener("DOMContentLoaded", () => {
    new Swiper(".companiesSwiper", {
        loop: true,
        speed: 5000,
        spaceBetween: 40,
        allowTouchMove: false,
        autoplay: {
            delay: 0,
            disableOnInteraction: false,
        },
        breakpoints: {
            0: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            1024: {
                slidesPerView: 6,
            },
        },
    });
});

/* ========= FORMULARIO (MAQUETA) =========
   Simula el envío: valida, espera un momento y guarda los datos en
   localStorage. NO envía nada a ningún servidor ni correo. */
document.addEventListener("DOMContentLoaded", () => {
    const CLAVE = "maqueta_contactos";
    const form = document.getElementById("contactForm");
    if (!form) return;

    const exito = document.getElementById("formExito");
    const boton = document.getElementById("btnEnviar");
    const botonTexto = document.getElementById("btnEnviarTexto");

    const reglas = {
        nombre: (campo) => campo.value.trim() !== "",
        telefono: (campo) => campo.value.trim() !== "",
        correo: (campo) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(campo.value.trim()),
        ciudad: (campo) => campo.value.trim() !== "",
        terminos: (campo) => campo.checked,
    };

    const alerta = document.getElementById("formAlerta");
    const mostrarAlerta = (visible) => {
        alerta.classList.toggle("hidden", !visible);
        alerta.classList.toggle("flex", visible);
    };

    const validar = (id) => {
        const campo = document.getElementById(id);
        const valido = reglas[id](campo);
        document.getElementById(id + "Error").classList.toggle("hidden", valido);
        campo.setAttribute("aria-invalid", String(!valido));
        return valido;
    };

    // Una vez marcado un error, se revisa de nuevo mientras la persona corrige
    Object.keys(reglas).forEach((id) => {
        const campo = document.getElementById(id);
        campo.setAttribute("aria-describedby", id + "Error");
        campo.addEventListener("input", () => {
            if (campo.getAttribute("aria-invalid") === "true") validar(id);
            if (!form.querySelector('[aria-invalid="true"]')) mostrarAlerta(false);
        });
    });

    const guardar = (datos) => {
        try {
            const previos = JSON.parse(localStorage.getItem(CLAVE));
            const lista = Array.isArray(previos) ? previos : [];
            lista.push(datos);
            localStorage.setItem(CLAVE, JSON.stringify(lista));
        } catch (error) {
            console.warn("No se pudo guardar en localStorage:", error);
        }
    };

    const mostrarExito = (visible) => {
        form.classList.toggle("hidden", visible);
        form.classList.toggle("flex", !visible);
        exito.classList.toggle("hidden", !visible);
        exito.classList.toggle("flex", visible);
    };

    form.addEventListener("submit", (evento) => {
        evento.preventDefault();
        if (boton.disabled) return;

        const invalidos = Object.keys(reglas).filter((id) => !validar(id));
        mostrarAlerta(invalidos.length > 0);
        if (invalidos.length) {
            document.getElementById(invalidos[0]).focus();
            return;
        }

        const datos = {
            nombre: form.elements.nombre.value.trim(),
            telefono: form.elements.telefono.value.trim(),
            correo: form.elements.correo.value.trim(),
            ciudad: form.elements.ciudad.value.trim(),
            mensaje: form.elements.mensaje.value.trim(),
            fecha: new Date().toISOString(),
        };

        boton.disabled = true;
        botonTexto.textContent = "Enviando...";

        setTimeout(() => {
            guardar(datos);
            document.getElementById("exitoNombre").textContent = datos.nombre.split(/\s+/)[0];
            form.reset();
            boton.disabled = false;
            botonTexto.textContent = "enviar";
            mostrarExito(true);
            exito.focus({ preventScroll: true });
        }, 1500);
    });

    document.getElementById("btnOtro").addEventListener("click", () => {
        mostrarExito(false);
        form.elements.nombre.focus();
    });
});
