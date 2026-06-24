<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Jalur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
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

    <!-- NAVBAR (SAMAKAN) -->
    <nav class="navbar navbar-dark bg-success shadow-sm">
        <div class="container-fluid px-4">

            <span class="navbar-brand fw-bold">
                <i class="fa-solid fa-route"></i> Edit Jalur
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

                        <form action="/jalur/update/{{ $jalur->id }}" method="POST">
                            @csrf

                            <input type="hidden" id="wkt" name="wkt" value="{{ $jalur->wkt }}">

                            <div class="mb-3">
                                <label class="form-label">Nama Jalur</label>
                                <input type="text" name="nama_jalur" class="form-control"
                                    value="{{ $jalur->nama_jalur }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3">{{ $jalur->deskripsi }}</textarea>
                            </div>

                            <button class="btn btn-success w-100">
                                <i class="fa-solid fa-floppy-disk"></i> Update Jalur
                            </button>

                        </form>

                    </div>
                </div>

            </div>

            <!-- MAP -->
            <div class="col-md-8">

                <div class="card shadow-sm">
                    <div class="card-body p-2">

                        <label class="form-label mb-2">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Jalur Wisata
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

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        /* LOAD DATA */
        var geojson = {!! $jalur->geojson !!};

        var layerGeo = L.geoJSON(geojson, {
            style: {
                color: 'red',
                weight: 4
            }
        });

        layerGeo.eachLayer(function(layer) {
            drawnItems.addLayer(layer);
        });

        map.fitBounds(drawnItems.getBounds());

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

            var latlngs = layer.getLatLngs();

            var wkt = "LINESTRING(";

            latlngs.forEach(function(p, i) {
                wkt += p.lng + " " + p.lat;
                if (i < latlngs.length - 1) wkt += ",";
            });

            wkt += ")";

            document.getElementById('wkt').value = wkt;
        }

        map.on('draw:edited', function(e) {
            e.layers.eachLayer(updateWKT);
        });
    </script>

</body>

</html>
