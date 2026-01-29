<?php

require 'includes/app.php';
incluirTemplate('header');
?>

<main class="contenedor">
    <h1>Conoce sobre Nosotros</h1>

    <div class="contenido-nosotros">
        <div class="imagen">
            <picture>
                <source srcset="build/img/nosotros.webp" type="image/webp">
                <source srcset="build/img/nosotros.jpg" type="image/jpeg">
                <img loading="lazy" src="build/img/nosotros.jpg" alt="Sobre Nosotros">
            </picture>
        </div>
        <div class="texto-nosotros">
            <blockquote>25 años de experiencia</blockquote>
            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Itaque quas tempora, veritatis expedita, iusto suscipit voluptas eaque molestiae, animi explicabo consequuntur. Sit, sint est? Reiciendis aliquid quidem fugiat reprehenderit debitis numquam placeat voluptates molestias natus laudantium et nemo, cumque facilis quo quaerat non modi delectus aspernatur praesentium minus at! Facere, repudiandae dolorum natus officiis laudantium nemo ex adipisci. Quia, commodi. Autem inventore deserunt ipsa, numquam nobis dolore ab expedita culpa corporis beatae totam harum saepe nihil! Voluptatibus exercitationem atque aspernatur asperiores illo, ipsam officia minima quasi qui aut tempore similique laborum itaque in quae unde, nesciunt quidem ullam! Expedita accusamus fuga porro iure quod delectus explicabo nesciunt quibusdam obcaecati laboriosam, ad magni ullam dolorum ipsum rem maiores quaerat commodi?</p>

            <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Error consectetur tempore voluptate ex reiciendis totam voluptas libero, provident, vitae temporibus veritatis id deserunt possimus ab accusantium porro quam tempora itaque? Quidem quaerat voluptatum quasi veritatis, porro modi eius, iste optio nulla facere iure necessitatibus ipsum nesciunt adipisci assumenda aliquid cumque.</p>
        </div>

    </div>
</main>

<section class="contenedor">
    <h1>Mas Sobre Nosotros</h1>
    <div class="iconos-nosotros">
        <div class="icono">
            <img src="build/img/icono1.svg" alt="Icono seguridad" loading="lazy">
            <h3>Seguridad</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quae. Lorem ipsum dolor sit amet
                consectetur adipisicing elit. Tempore ipsam odio fugiat. Culpa libero assumenda hic odit molestiae,
                dolorem vitae quibusdam laboriosam tempore, optio, numquam dolores minima odio voluptas cum?</p>
        </div>
        <div class="icono">
            <img src="build/img/icono2.svg" alt="Icono precio" loading="lazy">
            <h3>Precio</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quae. Lorem ipsum dolor sit amet
                consectetur adipisicing elit. Tempore ipsam odio fugiat. Culpa libero assumenda hic odit molestiae,
                dolorem vitae quibusdam laboriosam tempore, optio, numquam dolores minima odio voluptas cum?</p>
        </div>
        <div class="icono">
            <img src="build/img/icono3.svg" alt="Icono tiempo" loading="lazy">
            <h3>A Tiempo</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quae. Lorem ipsum dolor sit amet
                consectetur adipisicing elit. Tempore ipsam odio fugiat. Culpa libero assumenda hic odit molestiae,
                dolorem vitae quibusdam laboriosam tempore, optio, numquam dolores minima odio voluptas cum?</p>
        </div>
    </div>
</section>

<?php

incluirTemplate('footer');
?>