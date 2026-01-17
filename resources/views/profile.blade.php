<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya | Website Profil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .navbar {
            position: absolute;
            top: 0;
            width: 100%;
            z-index: 10;
            background: transparent;
        }

        .navbar a {
            color: white !important;
            font-size: 14px;
            text-decoration: none;
        }

       
        .hero {
            height: 100vh;
            background-image: url('{{ asset("images/intan.jpg.jpg") }}');
            background-size: cover;
            background-position: center;
            position: relative;
            color: white;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.5);
        }

        .hero-content {
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero-content h1 {
            font-size: 44px;
            font-weight: 700;
            letter-spacing: 1px;
            animation: fadeUp 1.2s ease forwards;
        }

        .hero-content p {
            font-size: 16px;
            opacity: 0.9;
            animation: fadeUp 1.5s ease forwards;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

       
        .content-section {
            background-color: #f5e6d3;
            padding: 100px 0;
        }

        .card-custom {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
            margin-bottom: 40px;
            text-align: center;
            padding: 40px;
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
        }

        .card-custom.show {
            opacity: 1;
            transform: translateY(0);
        }

        .card-title {
            font-weight: 700;
            color: #6f4e37;
        }

        .divider {
            width: 70px;
            height: 3px;
            background: #c19a6b;
            margin: 15px auto 25px;
            border-radius: 10px;
        }

        .card-custom p,
        .card-custom li {
            color: #5a4634;
            font-size: 15px;
            line-height: 1.8;
        }

        .card-custom ul {
            list-style: none;
            padding: 0;
        }

        .card-custom ul li::before {
            content: "• ";
            color: #c19a6b;
            font-weight: bold;
        }


        .profile-photo {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #d2b48c;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .footer {
            background: #3e2a1f;
            color: #f5e6d3;
            padding: 60px 0;
            text-align: center;
        }

        .footer-divider {
            width: 70px;
            height: 3px;
            background: #c19a6b;
            margin: 20px auto;
            border-radius: 10px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .footer-links a {
            color: #f5e6d3;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 30px;
            }

            .hero-content p {
                font-size: 14px;
            }

            .navbar .container {
                flex-direction: column;
                gap: 10px;
            }

            .content-section {
                padding: 60px 20px;
            }

            .card-custom {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>


<nav class="navbar">
    <div class="container d-flex justify-content-between py-3">
        <span class="fw-bold text-white">Website Profil</span>

        <div class="d-flex gap-4 flex-wrap justify-content-center">
            <a href="https://instagram.com/intaniintt" target="_blank">Instagram</a>
            <a href="https://wa.me/6289506193727" target="_blank">WhatsApp</a>
            <a href="https://maps.app.goo.gl/VMHXNkbvLiQyMKvR6" target="_blank">Lokasi</a>
            <a href="{{ route('skills.index') }}">Skill</a>
        </div>
    </div>
</nav>


<section class="hero">
    <div class="hero-content">
        <h1>Intan Khalimatu Sa'diyah</h1>
        <p>Mahasiswi Ilmu Komputer • Universitas Djuanda</p>
    </div>
</section>


<section class="content-section">
    <div class="container">

        
        <div class="card-custom animate">
            <h5 class="card-title">Biodata</h5>
            <div class="divider"></div>

            <div class="row align-items-center">
                <div class="col-md-8 text-md-start text-center">
                    <p>
                        <b>Nama Lengkap:</b> Intan Khalimatu Sa'diyah<br>
                        <b>Tempat, Tanggal Lahir:</b> Sukabumi, 31 Desember 2006<br>
                        <b>Hobi:</b> Memasak
                    </p>
                </div>

                <div class="col-md-4 text-center mt-3 mt-md-0">
                    <img src="{{ asset('images/profile.jpg') }}"
                         alt="Foto Intan"
                         class="profile-photo">
                </div>
            </div>
        </div>

       
        <div class="card-custom animate">
            <h5 class="card-title">Tentang Saya</h5>
            <div class="divider"></div>
            <p>
                Saya merupakan mahasiswi Ilmu Komputer yang memiliki ketertarikan pada bidang teknologi informasi,
                 khususnya pengembangan website, sistem informasi, serta jaringan komputer. Saya senang mempelajari 
                 hal-hal baru di dunia teknologi dan terus berusaha mengembangkan kemampuan agar dapat beradaptasi
                  dengan perkembangan teknologi yang semakin pesat.
            </p>
        </div>

        <div class="card-custom animate">
            <h5 class="card-title">Riwayat Pendidikan</h5>
            <div class="divider"></div>
            <ul>
                <li>TK RA Azzahra</li>
                <li>SD IT Nur Alif</li>
                <li>SMP An-Nur Klapanunggal</li>
                <li>SMK Muhammadiyah 2 Cileungsi</li>
                <li>Universitas Djuanda (Sekarang)</li>
            </ul>
        </div>

    </div>
</section>


<footer class="footer">
    <div class="container">
        <h5>Intan Khalimatu Sa'diyah</h5>
        <p>“Belajar hari ini untuk masa depan yang lebih baik.”</p>

        <div class="footer-divider"></div>

        <div class="footer-links">
            <a href="https://instagram.com/intaniintt">Instagram</a>
            <a href="https://wa.me/6289506193727">WhatsApp</a>
            <a href="https://maps.app.goo.gl/VMHXNkbvLiQyMKvR6">Lokasi</a>
        </div>

        <small>© {{ date('Y') }} • Website Profil Pribadi</small>
    </div>
</footer>


<script>
    const cards = document.querySelectorAll('.card-custom');

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
            }
        });
    }, { threshold: 0.2 });

    cards.forEach(card => observer.observe(card));
</script>

</body>
</html>


