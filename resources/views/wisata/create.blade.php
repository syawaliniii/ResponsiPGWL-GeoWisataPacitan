<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Tambah Wisata</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        #map {
            height: 100%;
            min-height: 500px;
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

    <!-- HEADER -->
    <nav class="navbar navbar-dark bg-success shadow-sm">
        <div class="container-fluid px-4">
            <span class="navbar-brand fw-bold">
                <i class="fa-solid fa-circle-plus"></i> Tambah Wisata
            </span>

            <a href="/wisata" class="btn btn-light btn-sm">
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

                        <form action="/wisata/store" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Wisata</label>
                                <input type="text" name="nama_wisata" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option>Pantai</option>
                                    <option>Gua</option>
                                    <option>Air Terjun</option>
                                    <option>Bukit</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <input type="text" name="alamat" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" rows="3" class="form-control"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga Tiket</label>
                                <input type="number" name="harga_tiket" class="form-control">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Latitude</label>
                                    <input type="text" id="latitude" name="latitude" class="form-control" readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Longitude</label>
                                    <input type="text" id="longitude" name="longitude" class="form-control" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Wisata</label>
                                <input type="file" name="foto" class="form-control">
                            </div>

                            <button class="btn btn-success w-100">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Simpan Data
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
                            <i class="fa-solid fa-location-dot text-danger"></i>
                            Klik Peta untuk Pilih Lokasi
                        </label>

                        <div id="map"></div>

                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- SCRIPT -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        var map = L.map('map').setView([-8.1940, 111.1050], 11);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var marker;

        map.on('click', function(e) {

            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([lat, lng]).addTo(map);
        });
    </script>

</body>

</html>
