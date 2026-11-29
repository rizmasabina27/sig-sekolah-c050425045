@extends('layouts.public')
@section('title', 'Peta Sekolah')
@section('content')
<div class="toolbar">
    <label>Jenjang
        <select id="filter-jenjang">
            <option value="">Semua jenjang</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
            <option value="SMA">SMA</option>
            <option value="SMK">SMK</option>
        </select>
    </label>
    <label>Status
        <select id="filter-status">
            <option value="">Semua status</option>
            <option value="Negeri">Negeri</option>
            <option value="Swasta">Swasta</option>
        </select>
    </label>
    <button id="unduh" type="button" class="btn">Unduh GeoJSON</button>
    <span id="jumlah"></span>
</div>
<div id="peta" class="peta"></div>
@endsection
@push('scripts')
<script>
    const map = Peta.buat('peta');
    const lapisan = L.layerGroup().addTo(map);

    function filterAktif() {
        const b = map.getBounds();
        return {
            jenjang: document.getElementById('filter-jenjang').value,
            status: document.getElementById('filter-status').value,
            bbox: [b.getWest(), b.getSouth(), b.getEast(), b.getNorth()].join(','),
        };
    }

    async function muat() {
        try {
            const fitur = await Peta.ambilSekolah(filterAktif());
            lapisan.clearLayers();
            fitur.forEach((f) => {
                L.marker(Peta.latlng(f))
                    .bindPopup(Peta.popup(f))
                    .addTo(lapisan);
            });
            document.getElementById('jumlah').textContent =
                fitur.length + ' sekolah';
        } catch (e) {
            document.getElementById('jumlah').textContent = 'Gagal memuat data';
        }
    }

    document.getElementById('filter-jenjang').addEventListener('change', muat);
    document.getElementById('filter-status').addEventListener('change', muat);

    let waktuTunda = null;
    map.on('moveend', () => {
        clearTimeout(waktuTunda);
        waktuTunda = setTimeout(muat, 300);
    });

    document.getElementById('unduh').addEventListener('click', async () => {
        const params = new URLSearchParams(
            Object.fromEntries(
                Object.entries(filterAktif()).filter(([k, v]) => k !== 'bbox' && v !== '')
            )
        );
        const data = await (await fetch(`${window.PETA_URL.data}?${params}`)).json();
        const blob = new Blob([JSON.stringify(data, null, 2)], {
            type: 'application/geo+json',
        });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'sekolah.geojson';
        a.click();
        URL.revokeObjectURL(a.href);
    });

    muat();
</script>
@endpush=