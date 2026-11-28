
<?php
$pageTitle = 'Playa de Langre (Cantabria) | Acantilados, surf y naturaleza';
$pageDescription = 'Descubre la Playa de Langre, en Ribamontán al Mar, Cantabria. Una espectacular playa de arena dorada rodeada de acantilados, ideal para disfrutar del surf, el mar y la naturaleza.';
$canonical = 'https://www.tudominio.com/cantabria/ribamontan-al-mar/langre/lugares-interes/playa-de-langre/';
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
            ✦ LANGRE · RIBAMONTÁN AL MAR · CANTABRIA
        </div>

        <h1>
            Langre.<br>
            <span>Un paraíso entre acantilados.</span>
        </h1>

        <p class="hero-description">
            Arena dorada, impresionantes paredes de roca
            y el mar Cantábrico en estado puro.
            Descubre una de las playas más espectaculares
            de la costa de Cantabria.
        </p>

        <div class="hero-actions">
            <a href="#descubre" class="button button-primary">
                Descubrir Langre ↓
            </a>

            <a href="#surf" class="button button-outline">
                Explorar el surf
            </a>
        </div>

    </div>

    <div class="hero-bottom">
        <span>RIBAMONTÁN AL MAR · CANTABRIA</span>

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
                Una playa espectacular protegida por enormes acantilados.
            </h2>

            <p class="section-text">
                La <strong>Playa de Langre</strong>, situada en
                Ribamontán al Mar, es uno de los rincones más
                reconocibles de la costa de Cantabria. Su paisaje
                destaca por una extensa franja de arena dorada
                encajada entre altos acantilados y abierta al
                mar Cantábrico.
            </p>

            <p class="section-text">
                El arenal está dividido por un saliente rocoso
                en dos zonas conocidas como Langre Grande y
                Langre Pequeña. La combinación de paredes
                verticales, praderas verdes y mar abierto
                crea una panorámica especialmente atractiva.
            </p>

            <a href="#experiencias" class="button button-primary" style="margin-top:28px;">
                Descubrir sus encantos →
            </a>

        </div>

        <div class="intro-image reveal">

            <img
                src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1100&q=85"
                alt="Mar Cantábrico y paisaje de costa"
                loading="lazy"
            >

            <div class="image-caption">
                ✦ La belleza salvaje del Cantábrico
            </div>

        </div>

    </div>

</section>

<!-- DATOS -->
<section class="facts">

    <div class="container facts-grid">

        <div class="fact reveal">
            <strong>Langre</strong>
            <span>Dos zonas de playa separadas por roca</span>
        </div>

        <div class="fact reveal">
            <strong>Surf</strong>
            <span>Una playa abierta al oleaje del Cantábrico</span>
        </div>

        <div class="fact reveal">
            <strong>Arena</strong>
            <span>Arenal dorado rodeado de acantilados</span>
        </div>

        <div class="fact reveal">
            <strong>Naturaleza</strong>
            <span>Praderas, roca y paisaje costero</span>
        </div>

    </div>

</section>

<!-- EXPERIENCIAS -->
<section class="experiences" id="experiencias">

    <div class="container">

        <div class="heading-row reveal">

            <div>
                <p class="kicker">Mucho por descubrir</p>
                <h2 class="section-title">Langre se vive al aire libre.</h2>
            </div>

            <p class="section-text">
                Un destino para disfrutar del mar,
                practicar deporte, contemplar los acantilados
                y descubrir la naturaleza de Cantabria.
            </p>

        </div>

        <div class="experience-grid">

            <article class="experience-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=1100&q=85"
                    alt="Surfista disfrutando de las olas"
                    loading="lazy"
                >

                <div class="experience-content">
                    <small>01 / AVENTURA</small>
                    <h3>El atractivo del surf</h3>
                    <p>Disfruta de una playa abierta al Cantábrico, frecuentada por surfistas que buscan sus olas.</p>
                </div>

            </article>

            <article class="experience-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=850&q=85"
                    alt="Playa de arena junto al mar"
                    loading="lazy"
                >

                <div class="experience-content">
                    <small>02 / PLAYA</small>
                    <h3>Un arenal entre acantilados</h3>
                    <p>Relájate sobre la arena y contempla uno de los paisajes más singulares de la costa cántabra.</p>
                </div>

            </article>

            <article class="experience-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1473116763249-2faaef81ccda?auto=format&fit=crop&w=850&q=85"
                    alt="Paisaje natural y sendero"
                    loading="lazy"
                >

                <div class="experience-content">
                    <small>03 / NATURALEZA</small>
                    <h3>Paseos junto al mar</h3>
                    <p>Recorre los caminos del entorno y disfruta de las vistas desde la parte alta de los acantilados.</p>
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
                    Langre, un escenario natural para el surf.
                </h2>

                <p>
                    La Playa de Langre es conocida por su exposición
                    al mar abierto y por las condiciones de oleaje
                    que ofrece. Su entorno natural y su paisaje
                    convierten esta zona en un lugar atractivo
                    para quienes practican deportes acuáticos.
                </p>

                <p>
                    Las condiciones del mar pueden variar bastante
                    según el viento, el tamaño de las olas y las
                    mareas. Es importante comprobar el estado
                    del agua antes de entrar y tener en cuenta
                    el nivel de experiencia de cada surfista.
                </p>

                <p>
                    Si prefieres disfrutar desde la arena,
                    también puedes contemplar el espectáculo
                    de las olas y el paisaje de los acantilados.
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
                Un paisaje donde la tierra se encuentra con el Cantábrico.
            </h2>

            <p class="section-text">
                Uno de los grandes atractivos de Langre es
                su entorno natural. Los acantilados forman
                una impresionante pared sobre la playa,
                mientras que las praderas de la parte superior
                aportan un intenso contraste de colores.
            </p>

            <p class="section-text">
                La zona permite disfrutar de paseos,
                fotografía de paisaje y vistas panorámicas
                de la costa. Es un entorno que merece la pena
                conocer con calma y respetando sus espacios
                naturales.
            </p>

            <div class="nature-points">

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>Langre Grande.</strong>
                        La zona principal del arenal, con una
                        amplia extensión de arena protegida
                        visualmente por los acantilados.
                    </p>
                </div>

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>Langre Pequeña.</strong>
                        Una zona de playa más recogida,
                        separada del arenal principal por
                        un saliente rocoso.
                    </p>
                </div>

                <div class="nature-point">
                    <span>✦</span>
                    <p>
                        <strong>Los acantilados.</strong>
                        El elemento más característico
                        del paisaje, con espectaculares
                        vistas sobre el mar Cantábrico.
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
            <h2 class="section-title">Disfruta Langre al máximo.</h2>

            <p class="section-text" style="max-width:570px;">
                Algunas recomendaciones para disfrutar
                de esta playa cántabra con seguridad
                y respetando su entorno.
            </p>
        </div>

        <div class="tips-grid">

            <article class="tip-card reveal">
                <div class="tip-icon">👟</div>
                <h3>Prepara el acceso</h3>
                <p>
                    El acceso a la playa incluye una bajada
                    por escaleras. Utiliza calzado cómodo
                    y ten en cuenta que el regreso será cuesta arriba.
                </p>
            </article>

            <article class="tip-card reveal">
                <div class="tip-icon">🌊</div>
                <h3>Respeta el océano</h3>
                <p>
                    Langre está abierta al mar y puede presentar
                    oleaje y corrientes fuertes. Consulta las
                    banderas y las indicaciones de seguridad
                    antes de bañarte.
                </p>
            </article>

            <article class="tip-card reveal">
                <div class="tip-icon">⛰️</div>
                <h3>Precaución en los acantilados</h3>
                <p>
                    Mantén una distancia prudente del borde
                    y evita acercarte a zonas inestables,
                    especialmente después de lluvias o temporales.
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
            <h2 class="section-title">Langre en imágenes.</h2>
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
                    alt="Surf en el mar"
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
                    alt="Paisaje natural de costa"
                    loading="lazy"
                >
            </div>

            <div class="gallery-item reveal">
                <img
                    src="https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=85"
                    alt="Paisaje de playa y mar"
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
                    Tu próxima escapada está en Langre.
                </h2>

                <p>
                    La Playa de Langre se encuentra en la localidad
                    del mismo nombre, en el municipio de
                    Ribamontán al Mar, Cantabria.
                </p>

                <p>
                    Se puede llegar por carretera hasta las
                    zonas de aparcamiento próximas a la playa.
                    Desde allí, el acceso al arenal se realiza
                    a pie mediante escaleras.
                </p>

                <p>
                    Conviene planificar la visita en temporada
                    alta, cuando puede haber más afluencia
                    de vehículos y visitantes.
                </p>
            </div>

            <a
                href="https://www.google.com/maps/search/?api=1&query=Playa+de+Langre+Cantabria"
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

        <h2>Los acantilados de Langre te esperan.</h2>

        <p>
            Prepara tu escapada, descubre sus paisajes
            y disfruta de una de las playas más especiales
            del litoral de Cantabria.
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

        <h2>Qué hacer en Langre y alrededores</h2>

        <p>
            Encuentra actividades, excursiones y experiencias
            para completar tu escapada por Ribamontán al Mar
            y la costa de Cantabria.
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
