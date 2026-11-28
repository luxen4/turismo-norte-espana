
<?php
$pageTitle = 'Playa de Sopela (Bizkaia) | Surf, acantilados y naturaleza';
$pageDescription = 'Descubre las playas de Sopela, en Bizkaia. Surf en Arriatera y Atxabiribil, la playa de Barinatxe La Salvaje, acantilados, paseos y paisajes espectaculares de la costa vasca.';
$canonical = 'https://www.tudominio.com/pais-vasco/bizkaia/sopela/lugares-interes/playa-de-sopela/';
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="theme-color" content="#092d36">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="./../../../styles-playa.css">
</head>

<body>

<!-- MENÚ -->
<nav class="navbar" id="navbar">
    <div class="nav-inner">

        <a href="/turismo-norte-espana/playas-cantabrico/" class="logo">
            PLAYAS <span>DEL CANTÁBRICO</span>
        </a>

        <div class="nav-links">
            <a href="#descubre">Las playas</a>
            <a href="#surf">Surf</a>
            <a href="#naturaleza">Naturaleza</a>
            <a href="#consejos">Consejos</a>
            <a href="#actividades" class="nav-cta">Experiencias</a>
        </div>

    </div>
</nav>

<!-- PORTADA -->
<header class="hero" id="inicio">

    <div class="hero-content">

        <div class="hero-label">
            ✦ SOPELA · BIZKAIA · COSTA VASCA
        </div>

        <h1>
            Sopela.<br>
            <span>Donde nacen las olas.</span>
        </h1>

        <p class="hero-description">
            Acantilados imponentes, playas de arena dorada
            y olas que atraen a surfistas de toda la costa.
            Descubre uno de los destinos más especiales de Bizkaia.
        </p>

        <div class="hero-actions">
            <a href="#descubre" class="button button-primary">
                Descubrir Sopela ↓
            </a>

            <a href="#surf" class="button button-outline">
                Explorar el surf
            </a>
        </div>

    </div>

    <div class="hero-bottom">
        <span>43°22' N · COSTA DE BIZKAIA</span>

        <div class="scroll-label">
            DESLIZA PARA DESCUBRIR
            <span class="scroll-line"></span>
        </div>
    </div>

</header>

<!-- INTRODUCCIÓN -->
<section class="intro" id="descubre">

    <div class="container intro-grid">

        <div class="reveal">

            <p class="kicker">La esencia de la costa vasca</p>

            <h2 class="section-title">
                Un litoral donde el surf y la naturaleza se encuentran.
            </h2>

            <p class="section-text">
                Sopela, situada en la costa de Bizkaia, es uno de
                los destinos más conocidos del País Vasco para
                disfrutar del mar y los deportes acuáticos.
                Sus playas, rodeadas de acantilados y abiertas
                al Cantábrico, ofrecen paisajes de gran belleza.
            </p>

            <p class="section-text">
                Arriatera y Atxabiribil forman uno de sus arenales
                más emblemáticos. Muy cerca se encuentra Barinatxe,
                conocida como La Salvaje, una playa de ambiente
                natural y gran tradición surfera.
            </p>

            <a href="#experiencias" class="button button-primary" style="margin-top:28px;">
                Descubrir sus encantos →
            </a>

        </div>

        <div class="intro-image reveal">

            <img
                src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1100&q=85"
                alt="Olas y paisaje de una playa del Cantábrico"
                loading="lazy"
            >

            <div class="image-caption">
                ✦ La fuerza del Cantábrico
            </div>

        </div>

    </div>

</section>

<!-- DATOS -->
<section class="facts">

    <div class="container facts-grid">

        <div class="fact reveal">
            <strong>826 m</strong>
            <span>Longitud de Arriatera-Atxabiribil</span>
        </div>

        <div class="fact reveal">
            <strong>Surf</strong>
            <span>Una de las grandes referencias de Bizkaia</span>
        </div>

        <div class="fact reveal">
            <strong>Arena</strong>
            <span>Dorada y de grano fino</span>
        </div>

        <div class="fact reveal">
            <strong>Acantilados</strong>
            <span>Un paisaje costero espectacular</span>
        </div>

    </div>

</section>

<!-- EXPERIENCIAS -->
<section class="experiences" id="experiencias">

    <div class="container">

        <div class="heading-row reveal">

            <div>
                <p class="kicker">Mucho por descubrir</p>
                <h2 class="section-title">Sopela se vive al aire libre.</h2>
            </div>

            <p class="section-text">
                Un destino que combina deporte, playa,
                naturaleza y paisajes inolvidables.
            </p>

        </div>

        <div class="experience-grid">

            <article class="experience-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=1100&q=85"
                    alt="Surf en el océano"
                    loading="lazy"
                >

                <div class="experience-content">
                    <small>01 / AVENTURA</small>
                    <h3>El paraíso del surf</h3>
                    <p>Descubre las olas de Arriatera y Atxabiribil y su ambiente surfero.</p>
                </div>

            </article>

            <article class="experience-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=850&q=85"
                    alt="Arena y agua del mar"
                    loading="lazy"
                >

                <div class="experience-content">
                    <small>02 / PLAYA</small>
                    <h3>La Salvaje</h3>
                    <p>Disfruta de Barinatxe, una playa extensa rodeada de naturaleza.</p>
                </div>

            </article>

            <article class="experience-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1473116763249-2faaef81ccda?auto=format&fit=crop&w=850&q=85"
                    alt="Naturaleza y paisaje costero"
                    loading="lazy"
                >

                <div class="experience-content">
                    <small>03 / NATURALEZA</small>
                    <h3>Acantilados y horizonte</h3>
                    <p>Recorre los paisajes costeros y contempla el Cantábrico desde las alturas.</p>
                </div>

            </article>

        </div>

    </div>

</section>

<!-- SURF -->
<section class="surf" id="surf">

    <div class="container">

        <div class="surf-box reveal">

            <div class="surf-content">

                <p class="kicker" style="color:#79d5c7;">
                    La cultura de las olas
                </p>

                <h2>
                    Sopela tiene el surf en su ADN.
                </h2>

                <p>
                    Sopela es uno de los destinos más reconocidos
                    de Bizkaia para practicar surf. Arriatera y
                    Atxabiribil cuentan con diferentes rompientes
                    que atraen a surfistas de distintos niveles.
                </p>

                <p>
                    Barinatxe, conocida como La Salvaje, también
                    destaca por sus olas y su entorno natural.
                    En la zona encontrarás escuelas y clubes
                    relacionados con el surf y otros deportes acuáticos.
                </p>

                <a href="#actividades" class="button button-primary">
                    Buscar experiencias →
                </a>

            </div>

        </div>

    </div>

</section>

<!-- NATURALEZA -->
<section class="nature" id="naturaleza">

    <div class="container nature-grid">

        <div class="nature-image reveal">

            <img
                src="https://images.unsplash.com/photo-1473116763249-2faaef81ccda?auto=format&fit=crop&w=1100&q=85"
                alt="Paisaje natural de costa y vegetación"
                loading="lazy"
            >

        </div>

        <div class="reveal">

            <p class="kicker">Naturaleza y horizonte</p>

            <h2 class="section-title">
                De las playas de Sopela a los acantilados de Bizkaia.
            </h2>

            <p class="section-text">
                La costa de Sopela combina playas abiertas,
                formaciones rocosas y acantilados que ofrecen
                panorámicas impresionantes del mar Cantábrico.
                Es un entorno ideal para caminar, fotografiar
                el paisaje y descubrir la riqueza geológica
                del litoral vasco.
            </p>

            <div class="nature-points">

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>Barinatxe, La Salvaje.</strong>
                        Una extensa playa natural de arena fina,
                        rodeada de acantilados y conocida por
                        su ambiente surfero.
                    </p>
                </div>

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>Arriatera y Atxabiribil.</strong>
                        Dos playas que comparten arenal y que,
                        con la marea adecuada, se recorren
                        como un único espacio de arena.
                    </p>
                </div>

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>Meñakoz.</strong>
                        Una playa de carácter salvaje,
                        conocida por su paisaje rocoso
                        y sus olas para surfistas experimentados.
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- CONSEJOS -->
<section class="tips" id="consejos">

    <div class="container">

        <div class="reveal">
            <p class="kicker">Prepara tu visita</p>
            <h2 class="section-title">Disfruta Sopela al máximo.</h2>

            <p class="section-text" style="max-width:570px;">
                Algunas recomendaciones para disfrutar de las playas,
                el mar y su entorno con seguridad.
            </p>
        </div>

        <div class="tips-grid">

            <article class="tip-card reveal">
                <div class="tip-icon">🏄</div>
                <h3>Si quieres hacer surf</h3>
                <p>
                    Consulta las condiciones del mar y las zonas
                    habilitadas. Si estás empezando, puedes acudir
                    a una escuela de surf y seguir las indicaciones
                    de sus monitores.
                </p>
            </article>

            <article class="tip-card reveal">
                <div class="tip-icon">🌊</div>
                <h3>Respeta el océano</h3>
                <p>
                    Las playas de Sopela están abiertas al mar
                    y pueden presentar oleaje y corrientes fuertes.
                    Comprueba las banderas y las indicaciones
                    de los servicios de salvamento antes de bañarte.
                </p>
            </article>

            <article class="tip-card reveal">
                <div class="tip-icon">🌿</div>
                <h3>Cuida los acantilados</h3>
                <p>
                    Utiliza los senderos habilitados y mantén
                    una distancia prudente de los bordes.
                    No dejes residuos y respeta la vegetación
                    del entorno natural.
                </p>
            </article>

        </div>

    </div>

</section>

<!-- GALERÍA -->
<section class="gallery" id="galeria">

    <div class="container">

        <div class="reveal">
            <p class="kicker">Postales de Bizkaia</p>
            <h2 class="section-title">Sopela en imágenes.</h2>
        </div>

        <div class="gallery-grid">

            <div class="gallery-item reveal">
                <img
                    src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1100&q=85"
                    alt="Mar y olas del Cantábrico"
                    loading="lazy"
                >
            </div>

            <div class="gallery-item reveal">
                <img
                    src="https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=800&q=85"
                    alt="Surf en la costa vasca"
                    loading="lazy"
                >
            </div>

            <div class="gallery-item reveal">
                <img
                    src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=85"
                    alt="Playa de arena dorada"
                    loading="lazy"
                >
            </div>

            <div class="gallery-item reveal">
                <img
                    src="https://images.unsplash.com/photo-1473116763249-2faaef81ccda?auto=format&fit=crop&w=800&q=85"
                    alt="Naturaleza y paisaje costero"
                    loading="lazy"
                >
            </div>

            <div class="gallery-item reveal">
                <img
                    src="https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=85"
                    alt="Paisaje de la costa de Bizkaia"
                    loading="lazy"
                >
            </div>

        </div>

    </div>

</section>

<!-- UBICACIÓN -->
<section class="location">

    <div class="container">

        <div class="location-card reveal">

            <div>
                <p class="kicker">Cómo llegar</p>

                <h2 class="section-title">
                    Tu próxima escapada está en Sopela.
                </h2>

                <p>
                    Playas de Sopela, Bizkaia.
                    Puedes llegar por carretera o utilizar
                    el metro de Bilbao hasta la estación
                    de Larrabasterra y continuar a pie
                    o en transporte local hacia las playas.
                    En temporada estival también puede haber
                    servicios especiales de autobús.
                </p>
            </div>

            <a
                href="https://www.google.com/maps/search/?api=1&query=Playas+de+Sopela+Bizkaia"
                target="_blank"
                rel="noopener noreferrer"
                class="button button-primary"
            >
                Ver ubicación en el mapa ↗
            </a>

        </div>

    </div>

</section>

<!-- CTA -->
<section class="container">

    <div class="final-cta reveal">

        <p class="kicker" style="color:#79d5c7;">
            Descubre la costa vasca
        </p>

        <h2>Las olas te están esperando.</h2>

        <p>
            Prepara tu escapada, descubre nuevos rincones
            y disfruta de la esencia marinera de Sopela.
        </p>

        <a href="#actividades" class="button button-primary">
            Descubrir experiencias →
        </a>

    </div>

</section>

<!-- GETYOURGUIDE -->
<section class="container gyg-container" id="actividades">

    <div class="gyg-heading reveal">

        <span>✈️ DESCUBRE EXPERIENCIAS</span>

        <h2>Qué hacer en Sopela y alrededores</h2>

        <p>
            Encuentra actividades, excursiones y experiencias
            para completar tu escapada por Bizkaia y la costa vasca.
        </p>

    </div>

    <div
        data-gyg-widget="auto"
        data-gyg-partner-id="VW16GKQ">
    </div>

</section>

<!-- PUBLICIDAD -->
<div class="container" style="padding-bottom:45px;">
    <div id="adcash-zone" style="width:100%;"></div>
</div>

<!-- FOOTER -->
<footer>

    <div class="container footer-inner">

        <a href="/turismo-norte-espana/playas-cantabrico/" class="logo">
            PLAYAS <span>DEL CANTÁBRICO</span>
        </a>

        <p>
            © <?= date('Y'); ?> Playas del Cantábrico · Turismo Norte de España
        </p>

        <a href="#inicio" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
            Volver arriba ↑
        </a>

    </div>

</footer>

<script src="././../../../script-playa.js"></script>

<!-- Conserva aquí los scripts oficiales de AdCash y GetYourGuide
     si no están cargados ya globalmente en tu proyecto. -->

</body>
</html>
