<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Express</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* ====== THEME COLORS (Tosca + Putih + Abu muda) ====== */
        :root {
            --primary-color: #1abc9c;   /* Tosca */
            --accent-color: #16a085;    /* Tosca lebih gelap */
            --light-color: #ecf0f1;     /* Abu muda */
            --dark-color: #2c3e50;      /* Abu tua untuk teks */
        }

        /* Navbar */
        .navbar {
            transition: background 0.3s ease;
        }
        .navbar.scrolled {
            background: var(--primary-color) !important;
        }

        /* Hero section */
        .hero {
            background: url('{{ asset("images/bg_laundry.jpg") }}') center/cover no-repeat;
            height: 90vh;
            display: flex;
            align-items: center;
            color: white;
            text-shadow: 1px 1px 3px rgba(0,0,0,.6);
            position: relative;
        }
        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.35);
        }
        .hero .container {
            position: relative;
            z-index: 2;
        }
        .hero h1 {
            font-size: 3rem;
        }

        /* Services */
        .services i {
            font-size: 3rem;
            color: var(--primary-color);
        }

        /* Section Titles */
        h2 {
            color: var(--dark-color);
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }

        /* Footer */
        footer {
            background: var(--primary-color);
            color: white;
            padding: 20px 0;
        }

        /* ====== ANIMATIONS ====== */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Background sections */
        section.bg-light {
            background: var(--light-color) !important;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Laundry Express</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#harga">Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tracking">Tracking</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="container text-center">
            <h1 class="fw-bold fade-in">Laundry Cepat, Bersih & Terpercaya</h1>
            <p class="lead fade-in">Antar jemput gratis, harga terjangkau, layanan express</p>
            <a href="#tracking" class="btn btn-light btn-lg mt-3 fade-in">Cek Pesanan</a>
        </div>
    </section>

    <!-- Kenapa Memilih Kami -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Kenapa Memilih Kami?</h2>
            <div class="row g-4">
                <div class="col-md-3 fade-in">
                    <div class="p-3 border rounded services bg-white shadow-sm">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <h5 class="mt-3">Cepat</h5>
                        <p>Laundry selesai dalam hitungan jam.</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in">
                    <div class="p-3 border rounded services bg-white shadow-sm">
                        <i class="bi bi-droplet-fill"></i>
                        <h5 class="mt-3">Bersih</h5>
                        <p>Hasil cucian wangi & higienis.</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in">
                    <div class="p-3 border rounded services bg-white shadow-sm">
                        <i class="bi bi-truck"></i>
                        <h5 class="mt-3">Antar Jemput</h5>
                        <p>Layanan antar jemput gratis.</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in">
                    <div class="p-3 border rounded services bg-white shadow-sm">
                        <i class="bi bi-cash-coin"></i>
                        <h5 class="mt-3">Harga Terjangkau</h5>
                        <p>Paket laundry mulai dari Rp10.000/kg.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan -->
    <section class="py-5 bg-light" id="layanan">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Layanan Kami</h2>
            <div class="row g-4">
                <div class="col-md-4 fade-in">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title" style="color: var(--primary-color);">Laundry Kiloan</h5>
                            <p class="card-text">Cocok untuk pakaian sehari-hari, hemat & praktis.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 fade-in">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title" style="color: var(--primary-color);">Laundry Satuan</h5>
                            <p class="card-text">Untuk pakaian spesial seperti jas, kebaya, dll.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 fade-in">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title" style="color: var(--primary-color);">Laundry Express</h5>
                            <p class="card-text">Selesai hanya dalam 3-5 jam.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Harga -->
    <section class="py-5" id="harga">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Harga Laundry</h2>
            <table class="table table-bordered w-75 mx-auto">
                <thead style="background: var(--primary-color); color: white;">
                    <tr>
                        <th>Layanan</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Laundry Kiloan</td><td>Rp10.000 / kg</td></tr>
                    <tr><td>Laundry Express</td><td>Rp20.000 / kg</td></tr>
                    <tr><td>Cuci Sepatu</td><td>Rp30.000 / pasang</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tracking Order -->
    <section class="py-5 bg-light" id="tracking">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Tracking Order</h2>
            <form action="/tracking" method="GET" class="d-flex justify-content-center">
                <input type="text" name="kode" class="form-control w-50" placeholder="Masukkan Kode Order" required>
                <button class="btn btn-primary ms-2">Cek</button>
            </form>
        </div>
    </section>

    <!-- Kontak -->
    <section class="py-5" id="kontak">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Kontak Kami</h2>
            <p>Alamat: Jl. Contoh No.123, Jakarta</p>
            <p>Telp/WA: 0812-3456-7890</p>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18..." 
                width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p>&copy; {{ date('Y') }} Laundry Express. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animasi fade-in saat scroll
        document.addEventListener("DOMContentLoaded", function() {
            const elements = document.querySelectorAll('.fade-in');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if(entry.isIntersecting){
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            elements.forEach(el => observer.observe(el));
        });

        // Navbar berubah saat scroll
        window.addEventListener("scroll", function() {
            const navbar = document.querySelector(".navbar");
            navbar.classList.toggle("scrolled", window.scrollY > 50);
        });
    </script>
</body>
</html>
