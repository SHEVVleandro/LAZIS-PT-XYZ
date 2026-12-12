<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAZIS PLN BATAM - Solusi Zakat & Pemberdayaan Umat</title>

    <!-- Memanggil File CSS Terpisah -->
    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v={{ time() }}">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="page-loaded">

    <div class="hero-header-container">
        <!-- NAVBAR -->
        <div class="pln-navbar-wrapper" id="navbarWrapper">
            <div class="mobile-overlay" id="mobileOverlay"></div>
            <div class="pln-navbar-inner">
                <a href="/" class="pln-logo">
                    <img src="{{ asset('images/lazis-pln.png') }}" alt="LAZIS PLN Batam Logo">
                </a>

                <nav class="pln-nav-links">
                    <a href="/tentang">Tentang Kami <i class="fa-solid fa-chevron-down"></i></a>
                    <a href="/program">Layanan Zakat, Infaq, dan Sedekah (ZIS) <i class="fa-solid fa-chevron-down"></i></a>
                    <a href="/program">Tata Kelola <i class="fa-solid fa-chevron-down"></i></a>
                    <a href="/program">Keberlanjutan <i class="fa-solid fa-chevron-down"></i></a>
                    <a href="/rekening">Hubungan Donatur <i class="fa-solid fa-chevron-down"></i></a>
                    <a href="/tentang">Mitra Strategis <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="nav-item-dropdown">
                        <a href="javascript:void(0)" class="dropbtn">Berita <i class="fa-solid fa-chevron-down"></i></a>
                        <div class="dropdown-content dropdown-large">
                            <a href="/berita" class="dropdown-main-item"><i class="fa-solid fa-newspaper"></i> Semua Berita</a>
                            <div class="dropdown-group-title">Laporan Penyaluran</div>
                            <a href="/berita/penyaluran">Laporan Penyaluran</a>
                            <div class="dropdown-divider"></div>
                            <div class="dropdown-group-title">Laporan Donasi</div>
                            <a href="/berita/donasi/zakat-maal">Zakat Maal</a>
                            <a href="/berita/donasi/infaq">Infaq</a>
                            <a href="/berita/donasi/sedekah">Sedekah</a>
                            <a href="/berita/donasi/pendidikan">Pendidikan</a>
                            <a href="/berita/donasi/kesehatan">Kesehatan</a>
                            <a href="/berita" class="dropdown-cta-item">Lihat Semua Berita <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <a href="/tentang">Kontak</a>
                </nav>

                <button class="pln-mobile-toggle" id="mobileToggle"><i class="fa-solid fa-bars"></i></button>
                <div class="pln-nav-right">
                    <a href="#" class="lang-selector">ID <i class="fa-solid fa-chevron-down"></i></a>
                    <a href="/donasi" class="btn-donate-nav"><i class="fa-solid fa-heart"></i> Donasi</a>
                </div>
            </div>
        </div>

        <!-- HERO SECTION -->
        <section class="pln-style-hero">
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1920&q=80" alt="Hero Background" class="hero-bg-img">
            <div class="hero-dark-overlay"></div>
            <div id="globalParticles" class="global-particles"></div>
            <div class="container pln-hero-body">
                <div class="pln-hero-content-box reveal-up">
                    <div class="pln-hero-tag">
                        <i class="fa-solid fa-hands-holding-child"></i> Lembaga Amil Zakat Resmi PLN BATAM
                    </div>
                    <h1 class="pln-hero-title">
                        Menebar Terang Kebaikan, Memberdayakan <span>Umat & Dhuafa</span> di Kepulauan Riau
                    </h1>
                    <p class="pln-hero-desc">
                        Menyalurkan amanah zakat, infaq, dan sedekah muzakki secara profesional dan transparan guna mewujudkan kemandirian serta kesejahteraan masyarakat pesisir Batam.
                    </p>
                </div>
            </div>
        </section>
    </div>

    <script src="{{ asset('js/particles.js') }}?v=1"></script>
    <script>
        window.addEventListener('scroll', function() {
            const navbarWrapper = document.getElementById('navbarWrapper');
            if (window.scrollY > 30) {
                navbarWrapper.classList.add('scrolled');
            } else {
                navbarWrapper.classList.remove('scrolled');
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            const mobileToggle = document.getElementById('mobileToggle');
            const navLinks = document.querySelector('.pln-nav-links');
            const mobileOverlay = document.getElementById('mobileOverlay');

            if (mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                    if (mobileOverlay) mobileOverlay.classList.toggle('active');
                    this.classList.toggle('active');
                    if (this.classList.contains('active')) {
                        this.innerHTML = '<i class="fa-solid fa-xmark"></i>';
                    } else {
                        this.innerHTML = '<i class="fa-solid fa-bars"></i>';
                    }
                });

                if (mobileOverlay) {
                    mobileOverlay.addEventListener('click', function() {
                        navLinks.classList.remove('active');
                        mobileOverlay.classList.remove('active');
                        mobileToggle.classList.remove('active');
                        mobileToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
                    });
                }
            }

            // Mobile dropdown toggle
            const dropdowns = document.querySelectorAll('.nav-item-dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', function(e) {
                    if (window.innerWidth <= 991) {
                        this.classList.toggle('active');
                    }
                });
            });

            const observerOptions = { root: null, rootMargin: '0px 0px -50px 0px', threshold: 0.1 };
            if (window.IntersectionObserver) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('active'); });
                }, observerOptions);
                document.querySelectorAll('.reveal-up, .reveal-scale').forEach(el => observer.observe(el));
            } else {
                document.querySelectorAll('.reveal-up, .reveal-scale').forEach(el => el.classList.add('active'));
            }
        });
    </script>
</body>
</html>
