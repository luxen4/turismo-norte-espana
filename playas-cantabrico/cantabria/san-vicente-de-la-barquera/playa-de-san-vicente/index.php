

<?php
$pageTitle = 'Playa de San Vicente de la Barquera | Playas, surf y naturaleza';
$pageDescription = 'Descubre las playas de San Vicente de la Barquera, en Cantabria. El arenal de Merón, El Tostadero, La Maza, Oyambre y Fuentes: surf, paseos, paisajes y naturaleza junto al Cantábrico.';
$canonical = 'https://www.tudominio.com/cantabria/san-vicente-de-la-barquera/lugares-interes/playa-de-san-vicente-de-la-barquera/';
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
            ✦ SAN VICENTE DE LA BARQUERA · CANTABRIA
        </div>

        <h1>
            San Vicente.<br>
            <span>Mar, arena y horizonte.</span>
        </h1>

        <p class="hero-description">
            Grandes arenales, playas junto a la ría y paisajes
            donde el Cantábrico se encuentra con las montañas.
            Descubre uno de los destinos más emblemáticos de Cantabria.
        </p>

        <div class="hero-actions">
            <a href="#descubre" class="button button-primary">
                Descubrir sus playas ↓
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
                Un litoral donde la villa marinera y la naturaleza se encuentran.
            </h2>

            <p class="section-text">
                San Vicente de la Barquera es uno de los destinos
                costeros más conocidos de Cantabria. Su paisaje
                combina playas abiertas al Cantábrico, rías,
                marismas, dunas y vistas hacia los Picos de Europa.
            </p>

            <p class="section-text">
                El municipio cuenta con playas muy diferentes.
                El Sable de Merón y Oyambre destacan por sus
                extensos arenales y su ambiente surfero, mientras
                que El Tostadero y La Maza se encuentran cerca
                de la villa y de la ría.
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
                ✦ La fuerza y la belleza del Cantábrico
            </div>

        </div>

    </div>

</section>

<!-- DATOS -->
<section class="facts">

    <div class="container facts-grid">

        <div class="fact reveal">
            <strong>4 km</strong>
            <span>Longitud aproximada del Sable de Merón</span>
        </div>

        <div class="fact reveal">
            <strong>Surf</strong>
            <span>Merón y Oyambre, playas de referencia</span>
        </div>

        <div class="fact reveal">
            <strong>Ría</strong>
            <span>Playas urbanas junto al estuario</span>
        </div>

        <div class="fact reveal">
            <strong>Oyambre</strong>
            <span>Un entorno natural protegido</span>
        </div>

    </div>

</section>

<!-- EXPERIENCIAS -->
<section class="experiences" id="experiencias">

    <div class="container">

        <div class="heading-row reveal">

            <div>
                <p class="kicker">Mucho por descubrir</p>
                <h2 class="section-title">San Vicente se vive junto al mar.</h2>
            </div>

            <p class="section-text">
                Playas para practicar deporte, pasear,
                disfrutar de la ría y descubrir paisajes naturales.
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
                    <h3>El Sable de Merón</h3>
                    <p>Un gran arenal abierto al Cantábrico, ideal para caminar y disfrutar de las olas.</p>
                </div>

            </article>

            <article class="experience-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=850&q=85"
                    alt="Arena y agua del mar"
                    loading="lazy"
                >

                <div class="experience-content">
                    <small>02 / PLAYA URBANA</small>
                    <h3>El Tostadero</h3>
                    <p>Una playa junto a la ría, con vistas a la villa y a las montañas del horizonte.</p>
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
                    <h3>Oyambre</h3>
                    <p>Un paisaje de dunas, arena y mar dentro del entorno del Parque Natural de Oyambre.</p>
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
                    San Vicente tiene el surf en su horizonte.
                </h2>

                <p>
                    El Sable de Merón y la Playa de Oyambre son
                    dos de los arenales más conocidos de la zona
                    para practicar surf. Su exposición al mar abierto
                    favorece la presencia de olas y atrae a surfistas
                    durante buena parte del año.
                </p>

                <p>
                    En los alrededores se pueden encontrar escuelas
                    y actividades relacionadas con el surf. Si estás
                    empezando, elige condiciones adecuadas para tu
                    nivel y sigue las recomendaciones de profesionales.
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
                De las playas de San Vicente a los paisajes de Oyambre.
            </h2>

            <p class="section-text">
                El litoral de San Vicente de la Barquera forma
                parte de un entorno de gran valor natural.
                Playas, dunas, estuarios, marismas y acantilados
                crean un paisaje diverso junto al mar Cantábrico.
            </p>

            <div class="nature-points">

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>El Sable de Merón.</strong>
                        Un amplio arenal de varios kilómetros,
                        dividido en diferentes tramos y conocido
                        por sus olas y sus vistas hacia Oyambre.
                    </p>
                </div>

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>El Tostadero y La Maza.</strong>
                        Playas próximas a la villa, junto a la ría,
                        que permiten disfrutar del paisaje urbano
                        y marinero de San Vicente.
                    </p>
                </div>

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>Oyambre y Fuentes.</strong>
                        Espacios de costa donde descubrir
                        arenales, calas y rincones naturales
                        alejados del centro de la localidad.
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
            <h2 class="section-title">Disfruta San Vicente al máximo.</h2>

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
                    Merón y Oyambre están abiertas al Cantábrico
                    y pueden presentar oleaje y corrientes fuertes.
                    Comprueba las banderas y las indicaciones
                    de los servicios de salvamento antes de bañarte.
                </p>
            </article>

            <article class="tip-card reveal">
                <div class="tip-icon">🌿</div>
                <h3>Cuida el entorno natural</h3>
                <p>
                    Utiliza los accesos habilitados, respeta
                    las dunas y la vegetación y no dejes residuos
                    en las playas ni en los caminos costeros.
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
            <h2 class="section-title">San Vicente en imágenes.</h2>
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
                    Tu próxima escapada está en San Vicente.
                </h2>

                <p>
                    San Vicente de la Barquera, Cantabria.
                    Desde el centro de la villa puedes acceder
                    a las playas urbanas de El Tostadero y La Maza.
                    Para llegar a Merón y Oyambre, sigue las
                    indicaciones hacia sus accesos y aparcamientos.
                </p>

                <p>
                    En temporada alta, planifica la llegada con
                    antelación y comprueba la disponibilidad
                    de aparcamiento y los servicios de playa.
                </p>
            </div>

            <a
                href="https://www.google.com/maps/search/?api=1&query=Playas+San+Vicente+de+la+Barquera+Cantabria"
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

        <h2>El Cantábrico te está esperando.</h2>

        <p>
            Prepara tu escapada, descubre nuevos rincones
            y disfruta de la esencia marinera de
            San Vicente de la Barquera.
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

        <h2>Qué hacer en San Vicente y alrededores</h2>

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
