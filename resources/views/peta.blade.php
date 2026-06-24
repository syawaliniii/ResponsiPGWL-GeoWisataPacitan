<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Peta Wisata Pacitan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        #map {
            height: 75vh;
            border-radius: 12px;
        }

        .leaflet-control-layers {
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .15);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container-fluid px-4">

            <a class="navbar-brand fw-bold">
                <i class="fa-solid fa-map-location-dot"></i>
                GeoWisata Pacitan
            </a>

            <div class="d-flex gap-2">
                <a href="/" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-house"></i> Beranda
                </a>

                <a href="/wisata" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-location-dot"></i> Wisata
                </a>

                <a href="/jalur" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-route"></i> Jalur
                </a>

                <a href="/kawasan" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-draw-polygon"></i> Kawasan
                </a>
            </div>

        </div>
    </nav>

    <!-- INFO CARD -->
    <div class="container-fluid px-4 mt-3">
        <div class="row g-3">

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Total Wisata</h6>
                        <h3 class="fw-bold text-success">{{ count($wisata) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Total Jalur</h6>
                        <h3 class="fw-bold text-danger">{{ count($jalur ?? []) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Total Kawasan</h6>
                        <h3 class="fw-bold text-success">{{ count($kawasan ?? []) }}</h3>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- SEARCH & FILTER -->
    <div class="container-fluid px-4 mt-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <input type="text" id="searchWisata" class="form-control" placeholder=" Cari wisata...">
                    </div>

                    <div class="col-md-6">
                        <select id="filterKategori" class="form-select">
                            <option value="Semua">Semua Kategori</option>
                            <option value="Pantai">Pantai</option>
                            <option value="Gua">Gua</option>
                            <option value="Air Terjun">Air Terjun</option>
                            <option value="Bukit">Bukit</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- MAP -->
    <div class="container-fluid px-4 mt-3 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div id="map"></div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        var map = L.map('map').setView([-8.1940, 111.1050], 11);

        var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        });

        var satellite = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: '© Esri'
            });

        osm.addTo(map);

        var baseMaps = {
            "OpenStreetMap": osm,
            "Satellite": satellite
        };

        var wisataLayer = L.layerGroup().addTo(map);
        var jalurLayer = L.layerGroup().addTo(map);
        var kawasanLayer = L.layerGroup().addTo(map);

        var markers = [];

        /* ===================== WISATA ===================== */
        @foreach ($wisata as $w)
            @if ($w->latitude && $w->longitude)

                var marker = L.marker([{{ $w->latitude }}, {{ $w->longitude }}])
                    .addTo(wisataLayer)
                    .bindPopup(`
    <div style="width:220px; max-width:100%; line-height:1.4;">

        @if ($w->foto)
            <img src="/storage/wisata/{{ $w->foto }}"
                 style="width:100%;
                 max-height:120px;
                 object-fit:cover;
                 border-radius:8px;
                 margin-bottom:6px;">
        @endif

        <div style="font-size:14px; font-weight:700; margin-bottom:4px;">
            {{ $w->nama_wisata }}
        </div>

        <span class="badge bg-primary" style="font-size:10px;">
            <i class="fa fa-tag"></i> {{ $w->kategori }}
        </span>

        <div style="font-size:12px; margin-top:6px; margin-bottom:4px;">
            <i class="fa fa-map-marker-alt"></i>
            {{ $w->kecamatan }}
        </div>

        <div style="font-size:12px; margin-bottom:6px;">
            <i class="fa fa-ticket-alt"></i>
            Rp {{ number_format($w->harga_tiket, 0, ',', '.') }}
        </div>

        <div class="d-flex gap-2" style="margin-top:6px;">

            <a href="/wisata/edit/{{ $w->id }}"
               class="btn btn-warning btn-sm"
               style="font-size:11px; padding:4px 8px;">
                <i class="fa fa-edit"></i> Edit
            </a>

            <a href="/wisata/delete/{{ $w->id }}"
               class="btn btn-danger btn-sm"
               style="font-size:11px; padding:4px 8px;">
                <i class="fa fa-trash"></i> Hapus
            </a>

        </div>

    </div>
`);

                marker.kategori = "{{ $w->kategori }}";
                marker.nama = "{{ $w->nama_wisata }}";

                markers.push(marker);
            @endif
        @endforeach

        /* ===================== JALUR ===================== */
        @foreach ($jalur as $j)
            @if ($j->geojson)

                L.geoJSON(@json(json_decode($j->geojson)), {
                    style: {
                        color: 'red',
                        weight: 4
                    },
                    onEachFeature: function(feature, layer) {
                        layer.bindPopup(`
    <div style="width:220px; max-width:100%; line-height:1.4;">

        @if ($j->foto)
            <img src="/storage/jalur/{{ $j->foto }}"
                 style="width:100%;
                 max-height:120px;
                 object-fit:cover;
                 border-radius:8px;
                 margin-bottom:6px;">
        @endif

        <div style="font-size:14px; font-weight:700; margin-bottom:4px;">
            <i class="fa fa-route"></i> {{ $j->nama_jalur }}
        </div>

        <span class="badge bg-danger" style="font-size:10px;">
            Jalur Wisata
        </span>

        <p style="font-size:12px; margin-top:6px; margin-bottom:6px;">
            {{ $j->deskripsi ?? '-' }}
        </p>

        <div class="d-flex gap-2" style="margin-top:6px;">

            <a href="/jalur/edit/{{ $j->id }}"
               class="btn btn-warning btn-sm"
               style="font-size:11px; padding:4px 8px;">
                <i class="fa fa-edit"></i> Edit
            </a>

            <a href="/jalur/delete/{{ $j->id }}"
               class="btn btn-danger btn-sm"
               style="font-size:11px; padding:4px 8px;">
                <i class="fa fa-trash"></i> Hapus
            </a>

        </div>

    </div>
`);
                    }
                }).addTo(jalurLayer);
            @endif
        @endforeach

        /* ===================== KAWASAN ===================== */
        @foreach ($kawasan as $k)
            @if ($k->geojson)

                var geo = JSON.parse(@json($k->geojson));

                L.geoJSON(geo, {
                    style: {
                        color: '#198754',
                        weight: 3,
                        fillColor: '#20c997',
                        fillOpacity: 0.5
                    },
                    onEachFeature: function(feature, layer) {
                        layer.bindPopup(`
    <div style="width:220px; max-width:100%; line-height:1.4;">

        @if ($k->foto)
            <img src="/storage/kawasan/{{ $k->foto }}"
                 style="width:100%;
                 max-height:120px;
                 object-fit:cover;
                 border-radius:8px;
                 margin-bottom:6px;">
        @endif

        <div style="font-size:14px; font-weight:700; margin-bottom:4px;">
            <i class="fa fa-draw-polygon"></i> {{ $k->nama_kawasan }}
        </div>

        <span class="badge bg-success" style="font-size:10px;">
            Kawasan Wisata
        </span>

        <p style="font-size:12px; margin-top:6px; margin-bottom:6px;">
            {{ $k->deskripsi ?? '-' }}
        </p>

        <div class="d-flex gap-2" style="margin-top:6px;">

            <a href="/kawasan/edit/{{ $k->id }}"
               class="btn btn-warning btn-sm"
               style="font-size:11px; padding:4px 8px;">
                <i class="fa fa-edit"></i> Edit
            </a>

            <a href="/kawasan/delete/{{ $k->id }}"
               class="btn btn-danger btn-sm"
               style="font-size:11px; padding:4px 8px;">
                <i class="fa fa-trash"></i> Hapus
            </a>

        </div>

    </div>
`);
                    }
                }).addTo(kawasanLayer);
            @endif
        @endforeach

        /* ===================== FILTER ===================== */
        document.getElementById('filterKategori').addEventListener('change', function() {
            var kategori = this.value;

            markers.forEach(function(m) {
                if (kategori === 'Semua' || m.kategori === kategori) {
                    map.addLayer(m);
                } else {
                    map.removeLayer(m);
                }
            });
        });

        /* ===================== SEARCH ===================== */
        document.getElementById('searchWisata').addEventListener('keyup', function() {
            var keyword = this.value.toLowerCase();

            markers.forEach(function(m) {
                if (m.nama.toLowerCase().includes(keyword)) {
                    map.addLayer(m);
                } else {
                    map.removeLayer(m);
                }
            });
        });

        /* ===================== LAYER CONTROL ===================== */
        L.control.layers(baseMaps, {
            "Wisata Point": wisataLayer,
            "Jalur Wisata": jalurLayer,
            "Kawasan Wisata": kawasanLayer
        }).addTo(map);

        /* ===================== LEGENDA ===================== */
        var legenda = L.control({
            position: 'bottomright'
        });

        legenda.onAdd = function() {

            var div = L.DomUtil.create('div');

            div.innerHTML = `
        <div style="
            background:white;
            padding:12px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
            line-height:1.6;
        ">

            <b>Legenda</b><br><br>

            <!-- Titik Wisata -->
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="
                    width:10px;
                    height:10px;
                    background:#0d6efd;
                    border-radius:50%;
                    display:inline-block;
                "></span>
                Titik Wisata
            </div>

            <!-- Jalur -->
            <div style="display:flex;align-items:center;gap:8px;margin-top:5px;">
                <span style="color:red;">━━</span>
                Jalur Wisata
            </div>

            <!-- Kawasan -->
            <div style="display:flex;align-items:center;gap:8px;margin-top:5px;">
                <span style="
                    width:15px;
                    height:15px;
                    background:#20c997;
                    display:inline-block;
                "></span>
                Kawasan Wisata
            </div>

        </div>
    `;

            return div;
        };

        legenda.addTo(map);
    </script>

</body>

</html>
