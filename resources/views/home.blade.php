@php
    use Illuminate\Support\Facades\Auth;
@endphp

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>GeoWisata Pacitan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f5f7fb;
        }

        /* HERO */
        .hero {
            height: 90vh;
            background:
                linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
                url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-weight: 800;
            letter-spacing: 1px;
        }

        .hero p {
            opacity: 0.9;
        }

        /* CARD SECTION */
        .feature-card {
            border: none;
            border-radius: 12px;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        /* NAVBAR */
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/">
                <i class="fa-solid fa-map-location-dot"></i>
                GeoWisata Pacitan
            </a>

            <div class="d-flex gap-2">

                <a href="/peta" class="btn btn-warning btn-sm">
                    <i class="fa fa-map"></i> Peta
                </a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm">
                        <i class="fa fa-right-to-bracket"></i> Login
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-user-plus"></i> Register
                    </a>
                @endguest

                @auth
                    <span class="btn btn-light btn-sm disabled">
                        <i class="fa fa-user"></i> {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fa fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                @endauth

            </div>

        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div>
            <h1 class="display-4">
                GeoWisata Pacitan
            </h1>

            <p class="lead mt-3">
                Sistem Informasi Geografis Pariwisata Berbasis WebGIS
            </p>

            <a href="/peta" class="btn btn-warning btn-lg mt-3">
                <i class="fa fa-map"></i> Jelajahi Peta
            </a>
        </div>
    </section>

    <!-- FEATURE SECTION -->
    <div class="container py-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Kategori Wisata</h2>
            <p class="text-muted">Eksplorasi destinasi unggulan Kabupaten Pacitan</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card feature-card text-center p-3">
                    <div class="card-body">
                        <i class="fa-solid fa-umbrella-beach fa-2x text-primary mb-3"></i>
                        <h4>Pantai</h4>
                        <p class="text-muted">
                            Destinasi pantai indah dengan panorama laut selatan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card text-center p-3">
                    <div class="card-body">
                        <i class="fa-solid fa-mountain fa-2x text-success mb-3"></i>
                        <h4>Goa</h4>
                        <p class="text-muted">
                            Wisata goa alami khas Pacitan yang eksotis.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card text-center p-3">
                    <div class="card-body">
                        <i class="fa-solid fa-water fa-2x text-info mb-3"></i>
                        <h4>Air Terjun</h4>
                        <p class="text-muted">
                            Keindahan air terjun alami dan suasana sejuk.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <small>
            © {{ date('Y') }} GeoWisata Pacitan | WebGIS Project
        </small>
    </footer>

</body>

</html>
