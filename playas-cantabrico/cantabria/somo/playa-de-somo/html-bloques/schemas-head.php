<?php

$baseUrl = 'https://' . $_SERVER['HTTP_HOST'];

$schemaUrl = $baseUrl . strtok($_SERVER['REQUEST_URI'], '?');

$schemaImage = $baseUrl . '/turismo-norte-espana/playas-cantabrico/img/hero-somo.jpg';

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'TouristAttraction',
    '@id' => $schemaUrl . '#playa-somo',
    'name' => 'Playa de Somo',
    'description' => 'Descubre la Playa de Somo, en Ribamontán al Mar, Cantabria. Una extensa playa de arena dorada junto al mar Cantábrico, ideal para disfrutar del paisaje y practicar surf.',
    'url' => $schemaUrl,
    'image' => $schemaImage,
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Somo',
        'addressRegion' => 'Cantabria',
        'addressCountry' => 'ES'
    ]
];

?>

<script type="application/ld+json">
<?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>
</script>