<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Website Profil</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background-color: #f5e6d3;
            font-family: Arial, sans-serif;
        }

        
        .navbar-custom {
            background-color: #6f4e37;
        }

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .navbar-custom .nav-link:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

       
        .content-wrapper {
            min-height: calc(100vh - 140px);
            padding-top: 40px;
            padding-bottom: 40px;
        }

       
        footer {
            background-color: #6f4e37;
            color: white;
            padding: 18px 0;
            font-size: 13px;
        }

        footer span {
            opacity: 0.9;
        }
    </style>
</head>

<body>


<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            Website Profil Mahasiswi
        </a>

        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-3">
                <li class="nav-item">
                    <a class="nav-link" href="/">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('skills.index') }}">Skill</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<div class="container content-wrapper">
    @yield('content')
</div>


<footer class="text-center">
    <span>
        © {{ date('Y') }} | Intan Khalimatu Sa'diyah — Ilmu Komputer Universitas Djuanda
    </span>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

