<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Tambah Jalur Wisata</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <!-- Leaflet Draw -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-draw/dist/leaflet.draw.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-success shadow-sm">
        <div class="container-fluid px-4">

            <span class="navbar-brand fw-bold">
                <i class="fa-solid fa-route"></i> Tambah Jalur Wisata
            </span>

            <a href="/jalur" class="btn btn-light btn-sm">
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

                        <form action="/jalur/store" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Jalur</label>
                                <input type="text" name="nama_jalur" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" rows="4" class="form-control"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Jalur</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                            </div>

                            <input type="hidden" id="wkt" name="wkt">

                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Jalur
                            </button>

                        </form>

                        <hr>

                        <small class="text-muted">
                            <i class="fa-solid fa-location-dot"></i> Gambar jalur di peta menggunakan polyline tool
                        </small>

                    </div>
                </div>

            </div>

            <!-- MAP -->
            <div class="col-md-8">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <label class="form-label mb-2">
                            <i class="fa-solid fa-map"></i> Gambar Jalur pada Peta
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
                polygon: false,
                rectangle: false,
                circle: false,
                circlemarker: false,
                marker: false,
                polyline: true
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

            var latlngs = layer.getLatLngs();

            var wkt = "LINESTRING(";

            latlngs.forEach(function(point, index) {

                wkt += point.lng + " " + point.lat;

                if (index < latlngs.length - 1) {
                    wkt += ",";
                }

            });

            wkt += ")";

            document.getElementById('wkt').value = wkt;

            console.log(wkt);
        });
    </script>

</body>

</html>
