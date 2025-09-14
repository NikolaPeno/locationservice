<?php
require_once __DIR__ . '/../partials/header.php';
?>
<div class="card">
  <h2>Мапа објеката</h2>
  <p class="muted">Приказ објеката на мапи </p>
  <div id="map" class="map"></div>
</div>

<script>
const map = L.map('map').setView([44.7722, 17.1910], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
  attribution: '&copy; OpenStreetMap'
}).addTo(map);

fetch('api/markers.php')
  .then(r => r.json())
  .then(data => {
    data.forEach(o => {
      const m = L.marker([o.lat, o.lng]).addTo(map);
      m.bindPopup(`<b>${o.name}</b><br>${o.category || ''}<br>${o.description || ''}`);
    });
  })
  .catch(err => console.error(err));
</script>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
