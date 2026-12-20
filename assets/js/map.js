const libraryPoint = [35.332934, 25.128741];
const map = L.map("map").setView(libraryPoint, 15);

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap contributors"
}).addTo(map);

L.marker(libraryPoint)
    .addTo(map)
    .bindPopup("Δημοτική Βιβλιοθήκη")
    .openPopup();
