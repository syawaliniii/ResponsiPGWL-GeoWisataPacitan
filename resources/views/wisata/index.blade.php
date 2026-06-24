<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Wisata Pacitan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, .1);
        }

        .card-box {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
        }

        table img {
            width: 90px;
            height: 65px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn {
            border-radius: 8px;
        }

        #tabelWisata th,
        #tabelWisata td {
            padding: 16px 20px !important;
            vertical-align: middle;
        }

        #tabelWisata thead th {
            font-weight: 600;
        }

        #tabelWisata tbody tr {
            height: 90px;
        }

        #tabelWisata tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            font-size: 13px;
            padding: 6px 10px;
        }

        .action-btn {
            width: 38px;
            height: 38px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        /* ===== DATATABLES ===== */

        .dataTables_wrapper {
            margin-top: 10px;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 25px;
        }

        .dataTables_wrapper .dataTables_length {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dataTables_wrapper .dataTables_filter {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dataTables_wrapper .dataTables_length select {
            min-width: 75px;
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #ced4da;
        }

        .dataTables_wrapper .dataTables_filter input {
            min-width: 250px;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #ced4da;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: #198754;
            box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .15);
        }

        .dataTables_info {
            margin-top: 15px;
        }

        .dataTables_paginate {
            margin-top: 15px;
        }

        .table th,
        .table td {
            text-align: center;
            vertical-align: middle !important;
        }

        .table thead th {
            text-align: center;
        }

        .table img {
            width: 90px;
            height: 65px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold">
                <i class="fa-solid fa-map-location-dot"></i>
                GeoWisata Pacitan
            </a>

            <div class="d-flex gap-2">
                <a href="/peta" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-map"></i>
                    Peta
                </a>

                <a href="/jalur" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-route"></i> Jalur
                </a>

                <a href="/kawasan" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-draw-polygon"></i> Kawasan
                </a>
            </div>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container mt-4">

        <div class="card-box">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h3 class="fw-bold mb-1">Data Wisata</h3>
                    <small class="text-muted">
                        Kelola data destinasi wisata
                    </small>
                </div>

                <a href="/wisata/create" class="btn btn-success">
                    <i class="fa fa-plus"></i> Tambah
                </a>

            </div>

            <div class="table-responsive">

                <table id="tabelWisata" class="table table-striped table-hover align-middle">

                    <thead class="table-success text-center">
                        <tr>
                            <th width="70">No</th>
                            <th width="120">Image</th>
                            <th>Nama Wisata</th>
                            <th>Kategori</th>
                            <th>Kecamatan</th>
                            <th>Harga Tiket</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($wisata as $w)
                            <tr>

                                <td class="text-start">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="text-start">
                                    @if ($w->foto)
                                        <img src="{{ asset('storage/wisata/' . $w->foto) }}">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td class="fw-semibold text-start">
                                    {{ $w->nama_wisata }}
                                </td>

                                <td class="fw-semibold text-start">
                                    <span class="badge bg-success">
                                        {{ $w->kategori }}
                                    </span>
                                </td>

                                <td class="text-start">
                                    {{ $w->kecamatan }}
                                </td>

                                <td class="text-start">
                                    Rp {{ number_format($w->harga_tiket, 0, ',', '.') }}
                                </td>

                                <td class="text-start">

                                    <a href="/wisata/edit/{{ $w->id }}"
                                        class="btn btn-warning btn-sm action-btn me-2">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <a href="/wisata/delete/{{ $w->id }}"
                                        class="btn btn-danger btn-sm action-btn"
                                        onclick="return confirm('Hapus data?')">
                                        <i class="fa fa-trash"></i>
                                    </a>

                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tabelWisata').DataTable({
                pageLength: 5,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "Prev",
                        next: "Next"
                    }
                }
            });
        });
    </script>

</body>

</html>
