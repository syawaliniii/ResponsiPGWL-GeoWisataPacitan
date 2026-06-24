<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Tambah Kawasan Wisata</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <!-- Leaflet Draw -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-draw/dist/leaflet.draw.css" />

    <style>
        body {
            background: #f4f6f9;
        }

        #map {
            height: 500px;
            border-radius: 12px;
        }

        .card {
            border-radius: 12px;
        }

        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <!-- NAVBAR (SAMA SEPERTI JALUR) -->
    <nav class="navbar navbar-dark bg-success shadow-sm">
        <div class="container-fluid px-4">

            <span class="navbar-brand fw-bold">
                <i class="fa-solid fa-draw-polygon"></i> Tambah Kawasan Wisata
            </span>

            <a href="/kawasan" class="btn btn-light btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>

        </div>
    </nav>

    <div class="container-fluid px-4 mt-4">

        <div class="row g-3">

            <!-- FORM -->
            <div class="col-md-4">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <form action="/kawasan/store" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Kawasan</label>
                                <input type="text" name="nama_kawasan" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" rows="4" class="form-control"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Kawasan</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                            </div>

                            <input type="hidden" name="wkt" id="wkt">

                            <button class="btn btn-success w-100">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Kawasan
                            </button>

                        </form>

                        <hr>

                        <small class="text-muted">
                            <i class="fa-solid fa-location-dot"></i> Gambar polygon kawasan di peta
                        </small>

                    </div>
                </div>

            </div>

            <!-- MAP -->
            <div class="col-md-8">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <label class="form-label mb-2">
                            <i class="fa-solid fa-map-location-dot"></i> Gambar Kawasan pada Peta
                        </label>

                        <div id="map"></div>

                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- SCRIPT -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-draw/dist/leaflet.draw.js"></script>

    <script>
        var map = L.map('map').setView([-8.1940, 111.1050], 11);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var drawControl = new L.Control.Draw({
            draw: {
                polygon: true,
                polyline: false,
                rectangle: false,
                circle: false,
                marker: false,
                circlemarker: false
            },
            edit: {
                featureGroup: drawnItems
            }
        });

        map.addControl(drawControl);

        map.on(L.Draw.Event.CREATED, function(e) {

            drawnItems.clearLayers();

            var layer = e.layer;
            drawnItems.addLayer(layer);

            var latlngs = layer.getLatLngs()[0];

            var wkt = "POLYGON((";

            latlngs.forEach(function(p, i) {
                wkt += p.lng + " " + p.lat;
                if (i < latlngs.length - 1) wkt += ",";
            });

            wkt += "," + latlngs[0].lng + " " + latlngs[0].lat;
            wkt += "))";

            document.getElementById('wkt').value = wkt;
        });
    </script>

</body>

</html>
