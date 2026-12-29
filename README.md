# Landing Logística

Landing page responsive de logística y envíos seguros, hecha con PHP, Tailwind CSS y JavaScript.

> **Proyecto de maqueta.** La marca, los clientes, las cifras y los datos de contacto son de ejemplo. El formulario no envía información a ningún servidor.

## Características

- Diseño adaptable a móvil, tablet y escritorio.
- Formulario de contacto con validación, mensajes de error y envío simulado con `localStorage`.
- Carrusel automático de clientes.
- Efectos hover en las tarjetas de cifras y de productos.
- Logo, fondo principal e ilustraciones propias en SVG.
- Paleta de colores definida en `tailwind.config.js`.

## Tecnologías

| Herramienta | Uso |
| --- | --- |
| PHP | Divide la página en encabezado, contenido y pie |
| Tailwind CSS 3.4 | Estilos |
| JavaScript | Validación y envío simulado del formulario |
| Swiper 11 (CDN) | Carrusel de clientes |
| Font Awesome 6 (CDN) | Iconos |

## Cómo ejecutarlo

Necesitas PHP. Node.js solo hace falta si vas a modificar los estilos.

```bash
git clone https://github.com/dannadeily/landing-logistica.git
cd landing-logistica
php -S localhost:8000
```

Abre `http://localhost:8000` en el navegador. También puedes copiar la carpeta dentro de `htdocs` si usas XAMPP.

## Modificar los estilos

```bash
npm install
npm run dev     # recompila al guardar
npm run build   # genera el CSS minificado
```

Los estilos se editan en `assets/css/input.css` y `tailwind.config.js`. El archivo `assets/css/tailwind.css` se genera automáticamente.

## Estructura

```
├── index.php             Contenido principal
├── header.php            Encabezado
├── footer.php            Pie de página y botón de WhatsApp
├── tailwind.config.js    Colores, sombras y tamaños
└── assets/
    ├── css/              Estilos
    ├── font/             Tipografías
    ├── img/              Logo, iconos e ilustraciones
    └── js/main.js        Carrusel y formulario
```

## Formulario

Los envíos se guardan solo en el navegador, en la clave `maqueta_contactos` de `localStorage`. Para usarlo en un sitio real hay que conectarlo a un correo o a una base de datos.
