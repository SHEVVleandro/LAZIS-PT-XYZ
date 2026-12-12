<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Pendidikan - LAZIS PLN BATAM</title>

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
        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1920&q=80" alt="Pendidikan" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div id="globalParticles" class="global-particles"></div>
        <div class="container pln-hero-body">
            <div class="pln-hero-content-box left-align reveal-up">
                <div class="pln-hero-tag"><i class="fa-solid fa-graduation-cap"></i> PROGRAM PENDIDIKAN CAHAYA</div>
                <h1 class="pln-hero-title">Membangun Generasi Cerdas <span>Berakhlak Mulia</span></h1>
                <p class="pln-hero-desc">Melalui program pendidikan, LAZIS PLN BATAM berkomitmen memberikan akses pendidikan terbaik bagi para dhuafa dan yatim agar mereka mampu meraih masa depan yang gemilang.</p>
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
                    <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=800&q=80" alt="Detail Program Pendidikan">
                </div>
                <div class="about-content reveal-up">
                    <div class="section-badge"><i class="fa-solid fa-book-open"></i> Latar Belakang Program</div>
                    <h2>Pendidikan Cahaya <span>Untuk Anak Bangsa</span></h2>
                    <p>Program Pendidikan Cahaya adalah inisiatif penyaluran dana Zakat, Infaq, dan Sedekah (ZIS) yang difokuskan pada pemberian beasiswa, pemenuhan perlengkapan sekolah, dan pembinaan karakter bagi anak-anak dari keluarga pra-sejahtera di Kepulauan Riau.</p>
                    <p>Kami percaya bahwa pendidikan adalah kunci utama untuk memutus mata rantai kemiskinan dan mencetak generasi penerus yang berdaya guna.</p>

                    <div class="about-features" style="margin-top: 24px;">
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-user-graduate"></i></div> Beasiswa Pelajar Berprestasi & Dhuafa</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-school"></i></div> Bantuan Fasilitas & Perlengkapan Sekolah</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-book-quran"></i></div> Pembinaan Akhlak & Karakter</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. KEGIATAN UTAMA PROGRAM (TAMBAHAN KONTEN) -->
    <section class="pillars-section" style="background-color: #f8fafc; padding: 80px 0;">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-list-check"></i> Sub Program Utama</div>
                <h2>Kegiatan Pilar <span>Pendidikan</span></h2>
                <p>Berikut adalah beberapa sub-program yang kami jalankan di lapangan untuk memaksimalkan dampak pendidikan.</p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card reveal-up">
                    <div class="pillar-icon"><i class="fa-solid fa-medal"></i></div>
                    <h4>Beasiswa Generasi Cahaya</h4>
                    <p>Pemberian biaya SPP dan uang saku bulanan untuk siswa SD hingga jenjang Perguruan Tinggi yang kurang mampu namun memiliki kemauan belajar tinggi.</p>
                </div>
                <div class="pillar-card reveal-up delay-100">
                    <div class="pillar-icon"><i class="fa-solid fa-book"></i></div>
                    <h4>Paket Kembali ke Sekolah</h4>
                    <p>Distribusi seragam, tas, sepatu, dan alat tulis gratis setiap awal ajaran baru untuk meringankan beban orang tua wali murid dhuafa.</p>
                </div>
                <div class="pillar-card reveal-up delay-200">
                    <div class="pillar-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                    <h4>Bina Karakter Yatim</h4>
                    <p>Program mentoring mingguan dan pengajian khusus anak-anak yatim binaan untuk membekali mereka dengan adab dan akhlak Islam yang kokoh.</p>
                </div>
                <div class="pillar-card reveal-up delay-300">
                    <div class="pillar-icon"><i class="fa-solid fa-building-columns"></i></div>
                    <h4>Renovasi Fasilitas Sekolah</h4>
                    <p>Bantuan perbaikan madrasah, TPA, atau sekolah di daerah pesisir yang kondisinya memprihatinkan agar proses belajar mengajar menjadi nyaman.</p>
                </div>
            </div>
        </div>
    </section>



    <!-- 5. IMPACT METRICS -->
    <section class="prog-impact-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-chart-line"></i> Jejak Kebaikan Kami</div>
                <h2>Dampak Nyata <span>Program Pendidikan</span></h2>
                <p>Bersama para muzaki, kami telah menghadirkan perubahan nyata bagi pendidikan anak-anak Indonesia.</p>
            </div>
            <div class="prog-impact-cards-grid reveal-up">
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-box-open"></i></div>
                    <h3 class="prog-impact-num">5.200+</h3>
                    <h4 class="prog-impact-label">Paket Sekolah</h4>
                    <p class="prog-impact-desc">Seragam, tas, dan alat tulis yang sudah terdistribusikan</p>
                </div>
                <div class="prog-impact-card featured">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                    <h3 class="prog-impact-num">120+</h3>
                    <h4 class="prog-impact-label">Beasiswa Disalurkan</h4>
                    <p class="prog-impact-desc">Pelajar aktif yang menerima bantuan SPP dan uang saku</p>
                </div>
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-school"></i></div>
                    <h3 class="prog-impact-num">15</h3>
                    <h4 class="prog-impact-label">Sekolah Dibantu</h4>
                    <p class="prog-impact-desc">Madrasah & TPA yang sudah direnovasi dan difasilitasi</p>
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
                <p class="prog-testi-body">"Bantuan SPP dari LAZIS PLN Batam mengubah hidup saya. Dulu saya hampir putus sekolah karena biaya. Sekarang saya bisa belajar dengan tenang dan meraih cita-cita menjadi dokter."</p>
                <div class="prog-testi-divider"></div>
                <div class="prog-testi-meta">
                    <div class="prog-testi-avatar"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <h5 class="testi-name">Siti Nurhaliza</h5>
                        <span class="testi-role">Penerima Beasiswa Generasi Cahaya, Batam</span>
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
            <div class="cta-prog-icon"><i class="fa-solid fa-book-open"></i></div>
            <h2>Satu Donasi Anda = Satu Masa Depan Cerah</h2>
            <p>Anak-anak dhuafa yang cerdas sedang menunggu uluran tangan Anda. Bantu mereka hari ini.</p>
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

