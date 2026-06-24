<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Kawasan</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-draw/dist/leaflet.draw.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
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

    <!-- NAVBAR (SAMA DENGAN WISATA/EDIT) -->
    <nav class="navbar navbar-dark bg-success shadow-sm">
        <div class="container-fluid px-4">

            <span class="navbar-brand fw-bold">
                <i class="fa-solid fa-draw-polygon"></i> Edit Kawasan
            </span>

            <a href="/kawasan" class="btn btn-light btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>

        </div>
    </nav>

    <div class="container-fluid px-4 mt-4">

        <div class="row g-3">

            <!-- FORM -->
            <div class="col-md-5">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <form action="/kawasan/update/{{ $kawasan->id }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Kawasan</label>
                                <input class="form-control" name="nama_kawasan" value="{{ $kawasan->nama_kawasan }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="deskripsi">{{ $kawasan->deskripsi }}</textarea>
                            </div>

                            <input type="hidden" id="wkt" name="wkt">

                            <button class="btn btn-success w-100">
                                <i class="fa-solid fa-floppy-disk"></i> Update Kawasan
                            </button>

                        </form>

                    </div>
                </div>

            </div>

            <!-- MAP -->
            <div class="col-md-7">

                <div class="card shadow-sm">
                    <div class="card-body p-2">

                        <label class="form-label mb-2">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Polygon Kawasan
                        </label>

                        <div id="map"></div>

                    </div>
                </div>

            </div>

        </div>

    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-draw/dist/leaflet.draw.js"></script>

    <script>
        var map = L.map('map').setView([-8.1940, 111.1050], 11);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        /* LOAD DATA */
        var geojson = @json(json_decode($kawasan->geojson));

        if (geojson) {
            var layer = L.geoJSON(geojson);
            layer.eachLayer(l => drawnItems.addLayer(l));
            map.fitBounds(drawnItems.getBounds());
        }

        /* EDIT CONTROL */
        var drawControl = new L.Control.Draw({
            draw: false,
            edit: {
                featureGroup: drawnItems
            }
        });

        map.addControl(drawControl);

        /* UPDATE WKT */
        function updateWKT(layer) {

            var latlngs = layer.getLatLngs()[0];

            var wkt = "POLYGON((";

            latlngs.forEach(function(p, i) {
                wkt += p.lng + " " + p.lat;
                if (i < latlngs.length - 1) wkt += ",";
            });

            wkt += "," + latlngs[0].lng + " " + latlngs[0].lat;
            wkt += "))";

            document.getElementById('wkt').value = wkt;
        }

        map.on('draw:edited', function(e) {
            e.layers.eachLayer(updateWKT);
        });
    </script>

</body>

</html>
