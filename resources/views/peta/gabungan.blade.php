@extends('layouts.public')
@section('title', 'Gabungan')
@section('content')
<div class="toolbar">
    <span id="jumlah"></span>
</div>
<div id="peta" class="peta"></div>
@endsection
@push('scripts')
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
<script>
    const map = Peta.buat('peta');
    const markerLayer = L.layerGroup();
    const klasterLayer = L.markerClusterGroup();

    Peta.ambilSekolah().then((fitur) => {
        fitur.forEach((f) => {
            L.marker(Peta.latlng(f)).bindPopup(Peta.popup(f)).addTo(markerLayer);
            klasterLayer.addLayer(L.marker(Peta.latlng(f)).bindPopup(Peta.popup(f)));
        });

        const titikPanas = fitur.map((f) => [...Peta.latlng(f), 0.35]);
        const heatLayer = L.heatLayer(titikPanas, { radius: 30, blur: 25 });

        markerLayer.addTo(map);

        L.control.layers(null, {
            'Marker': markerLayer,
            'Klaster': klasterLayer,
            'Peta Panas': heatLayer,
        }, { collapsed: false }).addTo(map);

        document.getElementById('jumlah').textContent = fitur.length + ' sekolah';
        if (fitur.length > 0) {
            map.fitBounds(L.latLngBounds(fitur.map(Peta.latlng)).pad(0.1));
        }
    });
</script>
@endpush