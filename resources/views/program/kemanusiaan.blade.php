<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Kemanusiaan - LAZIS PLN BATAM</title>

    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v=31">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="tentang-kami-page page-loaded">

    <!-- PRELOADER -->
    <div id="preloader">
        <div class="preloader-card">
            <div class="preloader-logo-wrap">
                <img src="{{ asset('images/lazis-pln.png') }}" alt="LAZIS PLN Batam Logo">
            </div>
            <div class="preloader-progress-track">
                <div class="preloader-progress-bar"></div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            var isInternal = document.referrer.includes(window.location.hostname);
            var isReload = performance.navigation.type === 1;
            if (isInternal && !isReload) {
                var preloader = document.getElementById('preloader');
                if (preloader) preloader.style.display = 'none';
            }
        })();
    </script>

    <!-- 1. DYNAMIC NAVBAR -->
    <div class="hero-header-container">
        <div class="pln-navbar-wrapper" id="navbarWrapper">
    <div class="mobile-overlay" id="mobileOverlay"></div>
        <div class="pln-navbar-inner">
            <a href="/" class="pln-logo">
                <img src="{{ asset('images/lazis-pln.png') }}" alt="LAZIS PLN Batam Logo">
            </a>
            <nav class="pln-nav-links">
                <a href="/">Beranda</a>
                <a href="/tentang">Tentang Kami</a>
                <div class="nav-item-dropdown">
                    <a href="javascript:void(0)" class="dropbtn" style="color: var(--pln-aqua-light);">Program <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="/program/pendidikan">Pendidikan</a>
                        <a href="/program/kesehatan">Kesehatan</a>
                        <a href="/program/ekonomi">Ekonomi</a>
                        <a href="/program/dakwah">Sosial Dakwah</a>
                        <a href="/program/kemanusiaan">Kemanusiaan</a>
                    </div>
                </div>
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
                <a href="/kalkulator">Kalkulator Zakat</a>
                <a href="/donasi">Donasi</a>
                <a href="/kontak">Kontak</a>
            </nav>
            <button class="pln-mobile-toggle" id="mobileToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="pln-nav-right">
                <a href="/donasi" class="btn-donate-nav"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
            </div>
        </div>
    </div>

    <!-- 2. HERO SECTION PROGRAM -->
    <section class="pln-style-hero">
        <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=1920&q=80" alt="Kemanusiaan" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div id="globalParticles" class="global-particles"></div>
        <div class="container pln-hero-body">
            <div class="pln-hero-content-box left-align reveal-up">
                <div class="pln-hero-tag"><i class="fa-solid fa-hands-holding-child"></i> PROGRAM KEMANUSIAAN</div>
                <h1 class="pln-hero-title">Hadir di Saat <span>Mereka Membutuhkan</span></h1>
                <p class="pln-hero-desc">Penyaluran bantuan cepat tanggap untuk korban bencana alam, krisis kemanusiaan, dan dhuafa yang membutuhkan pertolongan mendesak.</p>
                <div class="hero-buttons-wrap">
                    <a href="/donasi" class="btn-hero-primary"><i class="fa-solid fa-heart"></i> Dukung Program Ini</a>
                </div>
            </div>
        </div>
    </section>
    </div>

    <!-- 3. DETAIL PROGRAM -->
    <section class="about-section" style="padding: 80px 0;">
        <div class="container">
            <div class="about-grid">
                <div class="about-img-wrap reveal-scale">
                    <img src="https://images.unsplash.com/photo-1494832944834-a08818c634b0?auto=format&fit=crop&w=800&q=80" alt="Program Kemanusiaan">
                </div>
                <div class="about-content reveal-up">
                    <div class="section-badge"><i class="fa-solid fa-parachute-box"></i> Latar Belakang Program</div>
                    <h2>Aksi Peduli <span>Tanpa Batas</span></h2>
                    <p>Bencana alam dan krisis sosial seringkali datang tanpa diduga, meninggalkan kerugian besar bagi para korbannya. Program Kemanusiaan hadir sebagai bentuk respon cepat dari LAZIS PLN BATAM.</p>
                    <p>Kami menyalurkan donasi dalam bentuk paket sembako, makanan siap saji, kebutuhan darurat, hingga bantuan pemulihan pasca-bencana demi mengembalikan senyum mereka.</p>

                    <div class="about-features" style="margin-top: 24px;">
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-truck-fast"></i></div> Respon Cepat Bencana Alam</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-box-open"></i></div> Distribusi Sembako & Kebutuhan Pokok</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-house-chimney-medical"></i></div> Bantuan Pemulihan Pasca Bencana</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. KEGIATAN UTAMA PROGRAM -->
    <section class="pillars-section" style="background-color: #f8fafc; padding: 80px 0;">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-list-check"></i> Sub Program Utama</div>
                <h2>Meringankan Beban <span>Sesama Kita</span></h2>
                <p>Bergerak nyata di lapangan untuk menghadirkan kebahagiaan di tengah duka dan kesulitan hidup.</p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card reveal-up">
                    <div class="pillar-icon"><i class="fa-solid fa-fire-extinguisher"></i></div>
                    <h4>Tanggap Darurat Bencana</h4>
                    <p>Penyaluran bantuan logistik, dapur umum, dan evakuasi untuk korban kebakaran, angin puting beliung, maupun musibah laut di Kepulauan Riau.</p>
                </div>
                <div class="pillar-card reveal-up delay-100">
                    <div class="pillar-icon"><i class="fa-solid fa-basket-shopping"></i></div>
                    <h4>Sembako Bahagia Dhuafa</h4>
                    <p>Pembagian paket bahan pangan pokok setiap bulan bagi janda tua, lansia sebatang kara, serta buruh harian lepas yang hidup di bawah garis kemiskinan.</p>
                </div>
                <div class="pillar-card reveal-up delay-200">
                    <div class="pillar-icon"><i class="fa-solid fa-house-crack"></i></div>
                    <h4>Bedah Rumah Tidak Layak Huni</h4>
                    <p>Merenovasi hunian masyarakat pra-sejahtera yang atapnya bocor, dinding rapuh, dan hampir rubuh agar memiliki tempat tinggal yang aman & nyaman.</p>
                </div>
                <div class="pillar-card reveal-up delay-300">
                    <div class="pillar-icon"><i class="fa-solid fa-baby-carriage"></i></div>
                    <h4>Santunan Yatim Piatu</h4>
                    <p>Memberikan santunan rutin, santunan hari raya (Idul Fitri/Adha), serta kegiatan rekreasi edukatif untuk mengembalikan keceriaan anak yatim.</p>
                </div>
            </div>
        </div>
    </section>



    <!-- 5. IMPACT METRICS -->
    <section class="prog-impact-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-chart-line"></i> Jejak Kebaikan Kami</div>
                <h2>Dampak Nyata <span>Program Kemanusiaan</span></h2>
                <p>Hadir cepat, bergerak nyata. Ribuan keluarga sudah merasakan manfaat program kemanusiaan kami.</p>
            </div>
            <div class="prog-impact-cards-grid reveal-up">
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-basket-shopping"></i></div>
                    <h3 class="prog-impact-num">8.000+</h3>
                    <h4 class="prog-impact-label">Paket Sembako</h4>
                    <p class="prog-impact-desc">Bahan pangan yang sudah tersalurkan ke keluarga dhuafa</p>
                </div>
                <div class="prog-impact-card featured">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-fire-extinguisher"></i></div>
                    <h3 class="prog-impact-num">20+</h3>
                    <h4 class="prog-impact-label">Tanggap Bencana</h4>
                    <p class="prog-impact-desc">Respons darurat yang berhasil kami lakukan di lapangan</p>
                </div>
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-house-chimney"></i></div>
                    <h3 class="prog-impact-num">150+</h3>
                    <h4 class="prog-impact-label">Rumah Dibedah</h4>
                    <p class="prog-impact-desc">Hunian tidak layak yang sudah direnovasi menjadi layak</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. TESTIMONIAL -->
    <section class="prog-testi-section">
        <div class="container reveal-scale">
            <div class="section-badge" style="display:inline-flex; margin-bottom:24px;"><i class="fa-solid fa-star"></i> Kisah Nyata Penerima Manfaat</div>
            <div class="prog-testi-card">
                <div class="prog-testi-quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                <p class="prog-testi-body">"Rumah kami nyaris roboh, atap bocor parah, dan dinding miring. Kami tidak punya biaya untuk memperbaikinya. Alhamdulillah LAZIS PLN Batam datang dan sekarang rumah kami sudah layak huni."</p>
                <div class="prog-testi-divider"></div>
                <div class="prog-testi-meta">
                    <div class="prog-testi-avatar"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <h5 class="testi-name">Keluarga Bapak Herman</h5>
                        <span class="testi-role">Penerima Bantuan Bedah Rumah, Batam</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. CTA BANNER -->
    <section class="cta-prog-section">
        <div class="cta-prog-deco deco-1"></div>
        <div class="cta-prog-deco deco-2"></div>
        <div class="container cta-prog-content reveal-up">
            <div class="cta-prog-icon"><i class="fa-solid fa-hands-holding-heart"></i></div>
            <h2>Satu Langkah Kecil Anda, Harapan Besar bagi Mereka</h2>
            <p>Di balik setiap bencana ada tangis yang menunggu dihibur. Donasi Anda adalah cahaya di ujung terowongan gelap mereka.</p>
            <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap; margin-top:32px;">
                <a href="/donasi" class="btn-hero-primary"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
                <a href="/rekening" class="btn-hero-outline" style="border-color:white; color:white;"><i class="fa-solid fa-building-columns"></i> Lihat Rekening</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-rich">
        <div class="container">
            <div class="footer-bottom">
                &copy; {{ date('Y') }} LAZIS PLN BATAM. All Rights Reserved. Professional & Trusted Zakat Institution.
            </div>
        </div>
    </footer>

    <!-- SCRIPT -->
    <script>
        window.addEventListener('scroll', function() {
            const navbarWrapper = document.getElementById('navbarWrapper');
            if (window.scrollY > 30) {
                navbarWrapper.classList.add('scrolled');
            } else {
                navbarWrapper.classList.remove('scrolled');
            }
        });

        window.addEventListener('load', function() {
            hidePreloader();
        });

        setTimeout(function() {
            hidePreloader();
        }, 1200);

        function hidePreloader() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.classList.add('preloader-hidden');
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const observerOptions = { root: null, rootMargin: '0px 0px -50px 0px', threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal-up, .reveal-scale').forEach((el) => {
                observer.observe(el);
            });
        });
    </script>
    <script src="{{ asset('js/particles.js') }}?v=1"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const mobileToggle = document.getElementById('mobileToggle');
            const navLinks = document.querySelector('.pln-nav-links');
            const mobileOverlay = document.getElementById('mobileOverlay');

            if (mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                    mobileOverlay.classList.toggle('active');
                    this.classList.toggle('active');
                    if (this.classList.contains('active')) {
                        this.innerHTML = '<i class="fa-solid fa-xmark"></i>';
                    } else {
                        this.innerHTML = '<i class="fa-solid fa-bars"></i>';
                    }
                });

                mobileOverlay.addEventListener('click', function() {
                    navLinks.classList.remove('active');
                    mobileOverlay.classList.remove('active');
                    mobileToggle.classList.remove('active');
                    mobileToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
                });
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
        });
    </script>
</body>
</html>

