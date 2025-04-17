<script setup lang="ts">
import L from 'leaflet';
import { onMounted } from 'vue';

onMounted(() => {
  const map = L.map('map').setView([7.545082, 80.493055], 15);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  L.marker([7.545082, 80.493055])
    .addTo(map)
    .openPopup();
});
</script>
<template>
    <div class="map-container">
      <div id="map" class="w-full h-[400px] rounded-xl shadow z-30" />
    </div>
</template>
