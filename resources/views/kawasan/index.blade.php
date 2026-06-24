<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Kawasan Wisata</title>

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
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
        }

        .btn {
            border-radius: 8px;
        }

        #tabelKawasan th,
        #tabelKawasan td {
            padding: 16px 20px;
            vertical-align: middle;
        }

        #tabelKawasan thead th {
            font-weight: 600;
        }

        #tabelKawasan tbody tr:hover {
            background: #f8f9fa;
        }

        .action-btn {
            width: 38px;
            height: 38px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        .deskripsi {
            max-width: 500px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 20px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 6px 10px;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 8px;
            border: 1px solid #ced4da;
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

        .deskripsi {
            max-width: 500px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container">

            <a class="navbar-brand fw-bold">
                <i class="fa-solid fa-draw-polygon"></i>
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

                <a href="/wisata" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-location-dot"></i> Wisata
                </a>
            </div>

        </div>
    </nav>

    <div class="container mt-4">

        <div class="card-box">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h3 class="fw-bold mb-1">
                        Data Kawasan Wisata
                    </h3>

                    <small class="text-muted">
                        Kelola data polygon kawasan wisata Kabupaten Pacitan
                    </small>

                </div>

                <a href="/kawasan/create" class="btn btn-success">

                    <i class="fa-solid fa-plus"></i>
                    Tambah Kawasan

                </a>

            </div>

            <div class="table-responsive">

                <table id="tabelKawasan" class="table table-striped table-hover align-middle">

                    <thead class="table-success text-center">
                        <tr>
                            <th width="70">No</th>
                            <th>Foto</th>
                            <th>Nama Kawasan</th>
                            <th>Deskripsi</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($kawasan as $k)
                            <tr>

                                <td class="text-start">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    @if ($k->foto)
                                        <img src="{{ asset('storage/kawasan/' . $k->foto) }}" alt="Foto Kawasan">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td class="fw-semibold text-start">
                                    {{ $k->nama_kawasan }}
                                </td>

                                <td class="text-start deskripsi">
                                    {{ $k->deskripsi }}
                                </td>

                                <td class="text-start">

                                    <a href="/kawasan/edit/{{ $k->id }}"
                                        class="btn btn-warning btn-sm action-btn me-2">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <a href="/kawasan/delete/{{ $k->id }}"
                                        class="btn btn-danger btn-sm action-btn"
                                        onclick="return confirm('Hapus kawasan ini?')">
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

    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#tabelKawasan').DataTable({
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
