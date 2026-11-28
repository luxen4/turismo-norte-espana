
<?php
$pageTitle = 'Playa de Oyambre (Cantabria) | Surf, dunas y naturaleza';
$pageDescription = 'Descubre la Playa de Oyambre, en Cantabria. Un extenso arenal dentro del Parque Natural de Oyambre, ideal para practicar surf, pasear entre dunas y disfrutar de uno de los paisajes más bellos del Cantábrico.';
$canonical = 'https://www.tudominio.com/cantabria/san-vicente-de-la-barquera/lugares-interes/playa-de-oyambre/';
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
            <a href="#descubre">La playa</a>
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
            ✦ OYAMBRE · CANTABRIA · PARQUE NATURAL
        </div>

        <h1>
            Oyambre.<br>
            <span>Un horizonte de libertad.</span>
        </h1>

        <p class="hero-description">
            Un extenso arenal de arena dorada, dunas naturales
            y olas abiertas al Cantábrico. Descubre una de las
            playas más especiales de la costa occidental de Cantabria.
        </p>

        <div class="hero-actions">
            <a href="#descubre" class="button button-primary">
                Descubrir Oyambre ↓
            </a>

            <a href="#surf" class="button button-outline">
                Explorar el surf
            </a>
        </div>

    </div>

    <div class="hero-bottom">
        <span>43°23' N · COSTA OCCIDENTAL DE CANTABRIA</span>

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

            <p class="kicker">La esencia de la costa cántabra</p>

            <h2 class="section-title">
                Una playa donde las dunas y el Cantábrico se encuentran.
            </h2>

            <p class="section-text">
                La <strong>Playa de Oyambre</strong> es uno de los
                grandes paisajes naturales de la costa occidental
                de Cantabria. Situada dentro del Parque Natural
                de Oyambre, destaca por su amplio arenal,
                sus dunas y su entorno de gran valor paisajístico.
            </p>

            <p class="section-text">
                La playa se extiende junto a la desembocadura
                de la Ría de la Rabia, formando un paisaje
                donde se mezclan el mar, la arena, la vegetación
                y las marismas.
            </p>

            <p class="section-text">
                Su carácter abierto y natural la convierte
                en un destino ideal para surfistas, amantes
                de los paseos junto al mar y quienes buscan
                disfrutar de la naturaleza.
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
                ✦ La belleza natural de Oyambre
            </div>

        </div>

    </div>

</section>

<!-- DATOS -->
<section class="facts">

    <div class="container facts-grid">

        <div class="fact reveal">
            <strong>1,8 km</strong>
            <span>Longitud aproximada de la playa</span>
        </div>

        <div class="fact reveal">
            <strong>Surf</strong>
            <span>Un arenal abierto a las olas del Cantábrico</span>
        </div>

        <div class="fact reveal">
            <strong>Dunas</strong>
            <span>Un paisaje natural de arena y vegetación</span>
        </div>

        <div class="fact reveal">
            <strong>Parque Natural</strong>
            <span>Oyambre, un entorno protegido</span>
        </div>

    </div>

</section>

<!-- EXPERIENCIAS -->
<section class="experiences" id="experiencias">

    <div class="container">

        <div class="heading-row reveal">

            <div>
                <p class="kicker">Mucho por descubrir</p>
                <h2 class="section-title">Oyambre se vive al aire libre.</h2>
            </div>

            <p class="section-text">
                Un destino que combina playa, deporte,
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
                    <p>Disfruta de las olas de Oyambre, una playa muy apreciada por los surfistas.</p>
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
                    <h3>Un arenal para pasear</h3>
                    <p>Recorre su extensa orilla y disfruta de las vistas abiertas al Cantábrico.</p>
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
                    <h3>Dunas y paisaje protegido</h3>
                    <p>Descubre un entorno de dunas, vegetación, rías y vida silvestre.</p>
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
                    Oyambre tiene el surf en su ADN.
                </h2>

                <p>
                    La Playa de Oyambre es uno de los lugares
                    más conocidos de Cantabria para practicar surf.
                    Su extensión y su exposición al mar abierto
                    ofrecen diferentes zonas para disfrutar
                    de las olas según las condiciones.
                </p>

                <p>
                    La playa atrae tanto a surfistas locales
                    como a visitantes que desean iniciarse
                    en este deporte. En los alrededores se
                    pueden encontrar escuelas y actividades
                    relacionadas con el surf.
                </p>

                <p>
                    Antes de entrar al agua, consulta el estado
                    del mar y elige una zona adecuada a tu nivel.
                    El viento, las corrientes y el oleaje pueden
                    cambiar a lo largo del día.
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
                Un paisaje protegido entre dunas, rías y mar.
            </h2>

            <p class="section-text">
                Oyambre forma parte de un espacio natural
                de gran diversidad. En el parque se encuentran
                playas, sistemas dunares, marismas, rías,
                praderas y zonas de acantilados.
            </p>

            <p class="section-text">
                La Playa de Oyambre se encuentra junto
                a la Ría de la Rabia, un entorno especialmente
                interesante para observar el paisaje y
                descubrir la riqueza natural de la costa.
            </p>

            <div class="nature-points">

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>Las dunas de Oyambre.</strong>
                        Un sistema natural de arena y vegetación
                        que contribuye a proteger la playa
                        y forma parte de su paisaje característico.
                    </p>
                </div>

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>La Ría de la Rabia.</strong>
                        Un estuario próximo a la playa donde
                        las mareas transforman el paisaje
                        y crean espacios para la fauna acuática.
                    </p>
                </div>

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>El Parque Natural de Oyambre.</strong>
                        Un espacio protegido que reúne
                        diferentes ecosistemas de la costa
                        occidental de Cantabria.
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
            <h2 class="section-title">Disfruta Oyambre al máximo.</h2>

            <p class="section-text" style="max-width:570px;">
                Algunas recomendaciones para disfrutar de la playa,
                el mar y su entorno con seguridad.
            </p>
        </div>

        <div class="tips-grid">

            <article class="tip-card reveal">
                <div class="tip-icon">🏄</div>
                <h3>Si quieres hacer surf</h3>
                <p>
                    Consulta las condiciones del mar y las zonas
                    habilitadas. Si estás empezando, acude
                    a una escuela de surf y sigue las indicaciones
                    de sus monitores.
                </p>
            </article>

            <article class="tip-card reveal">
                <div class="tip-icon">🌊</div>
                <h3>Respeta el océano</h3>
                <p>
                    Oyambre es una playa abierta al Cantábrico
                    y puede presentar oleaje y corrientes fuertes.
                    Comprueba las banderas y las indicaciones
                    del servicio de salvamento antes de bañarte.
                </p>
            </article>

            <article class="tip-card reveal">
                <div class="tip-icon">🌿</div>
                <h3>Protege las dunas</h3>
                <p>
                    Camina por los accesos y senderos habilitados.
                    Evita pisar la vegetación dunar, no dejes
                    residuos y respeta la fauna del parque natural.
                </p>
            </article>

        </div>

    </div>

</section>

<!-- GALERÍA -->
<section class="gallery" id="galeria">

    <div class="container">

        <div class="reveal">
            <p class="kicker">Postales de Cantabria</p>
            <h2 class="section-title">Oyambre en imágenes.</h2>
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
                    alt="Surf en la costa cántabra"
                    loading="lazy"
                >
            </div>

            <div class="gallery-item reveal">
                <img
                    src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=85"
                    alt="Playa de arena junto al mar"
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
                    alt="Paisaje de la costa de Cantabria"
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
                    Tu próxima escapada está en Oyambre.
                </h2>

                <p>
                    La Playa de Oyambre se encuentra en la costa
                    occidental de Cantabria, entre San Vicente
                    de la Barquera y Comillas, dentro del Parque
                    Natural de Oyambre.
                </p>

                <p>
                    Se puede acceder en coche desde la carretera
                    CA-131, siguiendo las indicaciones hacia
                    la playa y sus zonas de aparcamiento.
                    Desde allí, los accesos a la arena se realizan
                    a pie por los pasos habilitados.
                </p>

                <p>
                    En temporada alta, conviene llegar con tiempo
                    y respetar las zonas de estacionamiento
                    reguladas y los accesos al espacio protegido.
                </p>
            </div>

            <a
                href="https://www.google.com/maps/search/?api=1&query=Playa+de+Oyambre+Cantabria"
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
            Descubre la costa cántabra
        </p>

        <h2>Las dunas y las olas te esperan.</h2>

        <p>
            Prepara tu escapada, descubre nuevos rincones
            y disfruta de la naturaleza en la Playa de Oyambre.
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

        <h2>Qué hacer en Oyambre y alrededores</h2>

        <p>
            Encuentra actividades, excursiones y experiencias
            para completar tu escapada por Cantabria y la costa
            occidental del Cantábrico.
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
