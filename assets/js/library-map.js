const mapElement = document.querySelector('#library-map');

if (mapElement && window.L) {
    const coordinates = [Number(mapElement.dataset.latitude), Number(mapElement.dataset.longitude)];
    const map = L.map(mapElement, { scrollWheelZoom: false, zoomControl: false })
        .setView(coordinates, Number(mapElement.dataset.zoom));

    L.control.zoom({ zoomInTitle: 'Zoom in', zoomOutTitle: 'Zoom out' }).addTo(map);

    const label = mapElement.dataset.label;
    const popup = document.createElement('span');
    popup.textContent = label;
    L.marker(coordinates, { alt: label, title: label }).addTo(map).bindPopup(popup);

    const mapStatus = document.querySelector('#map-status');
    const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    });

    tiles.once('tileload', () => { mapStatus.hidden = true; });
    tiles.addTo(map);
}
