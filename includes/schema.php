<?php
// Restaurant JSON-LD partial (not included by index.php, which carries the same block inline).
$config = isset($config) ? $config : json_decode(file_get_contents(__DIR__ . '/../config.json'), true);
$restaurant = $config['restaurant'];
?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Restaurant",
  "@id": "https://rossellinisrestaurantfl.com/",
  "name": "Rossellini's Italian Cuisine",
  "url": "https://rossellinisrestaurantfl.com/",
  "telephone": "+1-386-253-8333",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "136 S Atlantic Ave",
    "addressLocality": "Daytona Beach",
    "addressRegion": "FL",
    "postalCode": "32118",
    "addressCountry": "US"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": <?php echo $restaurant['geo']['latitude']; ?>,
    "longitude": <?php echo $restaurant['geo']['longitude']; ?>
  },
  "servesCuisine": "Italian",
  "acceptsReservations": true,
  "menu": "https://rossellinisrestaurantfl.com/menu/",
  "logo": "https://rossellinisrestaurantfl.com/assets/images/logo.png"
}
</script>
