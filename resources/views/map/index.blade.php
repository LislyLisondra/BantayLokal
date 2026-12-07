@extends('layouts.app')

@section('title', 'Live Incident Map')
@section('page_title', 'Barangay Map')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
@endpush

@section('content')
    <div class="panel">
        <div id="barangay-map" class="bl-map" role="application" aria-label="Interactive barangay hazard map. Select a marker to view the households in that area."></div>

        <div class="map-legend">
            <div class="legend-item">
                <svg class="legend-marker risk-high" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 1 21h22z" fill="#D32F2F" stroke="#fff" stroke-width="1.2" stroke-linejoin="round"/><rect x="11" y="9" width="2" height="6" rx="1" fill="#fff"/><rect x="11" y="16.5" width="2" height="2" rx="1" fill="#fff"/></svg>
                High Risk
            </div>
            <div class="legend-item"><span class="legend-dot risk-moderate" aria-hidden="true"></span> Moderate Risk</div>
            <div class="legend-item"><span class="legend-dot risk-low" aria-hidden="true"></span> Low Risk</div>

            <a class="btn btn-bl btn-bl-outline ms-lg-auto" target="_blank" rel="noopener"
               href="https://www.google.com/maps/@?api=1&map_action=map&center={{ $center['lat'] }},{{ $center['lng'] }}&zoom=17&basemap=satellite">
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Open in Google Maps
            </a>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    const ZONES  = @json($zones);
    const CENTER = @json($center);

    const satellite = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        { maxZoom: 19, attribution: 'Imagery &copy; Esri, Maxar, Earthstar Geographics' }
    );
    const street = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
    });

    const map = L.map('barangay-map', { center: [CENTER.lat, CENTER.lng], zoom: CENTER.zoom, layers: [satellite] });
    L.control.layers({ 'Satellite': satellite, 'Street': street }, null, { position: 'topright' }).addTo(map);

    const WARNING_SVG =
        '<svg viewBox="0 0 24 24" aria-hidden="true">' +
        '<path d="M12 2 1 21h22z" fill="#D32F2F" stroke="#fff" stroke-width="1.2" stroke-linejoin="round"/>' +
        '<rect x="11" y="9" width="2" height="6" rx="1" fill="#fff"/>' +
        '<rect x="11" y="16.5" width="2" height="2" rx="1" fill="#fff"/></svg>';

    function iconFor(risk) {
        const cls = 'risk-marker risk-' + risk.toLowerCase();
        return L.divIcon({
            className: 'risk-icon',
            html: '<div class="' + cls + '">' + (risk === 'High' ? WARNING_SVG : '') + '</div>',
            iconSize: [36, 36],
            iconAnchor: [18, 18]
        });
    }

    function esc(s) {
        const d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    const bounds = [];
    ZONES.forEach(function (z) {
        const label = z.name + ' · ' + z.risk + ' risk · ' + z.households + (z.households === 1 ? ' household' : ' households');
        const marker = L.marker([z.lat, z.lng], { icon: iconFor(z.risk), title: label, alt: label, keyboard: true })
            .addTo(map)
            .bindTooltip(esc(z.name) + '<br>' + esc(z.risk) + ' risk · ' + z.households + (z.households === 1 ? ' household' : ' households'), { direction: 'top', offset: [0, -14] });
        marker.on('click', function () { window.location.href = z.url; });
        bounds.push([z.lat, z.lng]);
    });

    if (bounds.length > 1) { map.fitBounds(bounds, { padding: [60, 60], maxZoom: 17 }); }

     map.on('contextmenu', function (e) {
        L.popup().setLatLng(e.latlng)
            .setContent('<strong>' + e.latlng.lat.toFixed(5) + ', ' + e.latlng.lng.toFixed(5) + '</strong>')
            .openOn(map);
    });
</script>
@endpush
