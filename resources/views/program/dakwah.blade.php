<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Sosial Dakwah - LAZIS PLN BATAM</title>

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
        <img src="https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1920&q=80" alt="Sosial Dakwah" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div id="globalParticles" class="global-particles"></div>
        <div class="container pln-hero-body">
            <div class="pln-hero-content-box left-align reveal-up">
                <div class="pln-hero-tag"><i class="fa-solid fa-mosque"></i> PROGRAM SOSIAL DAKWAH</div>
                <h1 class="pln-hero-title">Syiarkan Kebaikan <span>Tumbuhkan Keimanan</span></h1>
                <p class="pln-hero-desc">Mendukung kegiatan syiar Islam dan fasilitas ibadah di daerah pesisir serta pedalaman untuk membangun masyarakat yang madani dan religius.</p>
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
                    <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?auto=format&fit=crop&w=800&q=80" alt="Program Dakwah">
                </div>
                <div class="about-content reveal-up">
                    <div class="section-badge"><i class="fa-solid fa-hands-praying"></i> Latar Belakang Program</div>
                    <h2>Dakwah Islam <span>Hingga Pelosok</span></h2>
                    <p>Program Sosial Dakwah merupakan bentuk kepedulian LAZIS PLN BATAM terhadap perkembangan syiar Islam, utamanya di daerah hinterland (pulau-pulau terluar) Kepulauan Riau yang minim akses pembinaan agama.</p>
                    <p>Mulai dari renovasi masjid, distribusi Al-Quran, hingga pembinaan Da'i pedalaman, kami berusaha menghadirkan cahaya hidayah bagi masyarakat yang membutuhkan.</p>

                    <div class="about-features" style="margin-top: 24px;">
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-mosque"></i></div> Bantuan Sarana & Renovasi Tempat Ibadah</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-quran"></i></div> Distribusi Al-Quran & Buku Islami</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-microphone"></i></div> Dukungan Da'i Pedalaman & Pesantren</div>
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
                <h2>Aksi Nyata <span>Penerang Umat</span></h2>
                <p>Upaya kami dalam menjaga akidah dan menghidupkan syiar Islam.</p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card reveal-up">
                    <div class="pillar-icon"><i class="fa-solid fa-person-praying"></i></div>
                    <h4>Tebar Da'i Pelosok Negeri</h4>
                    <p>Penyaluran tunjangan untuk ustadz dan da'i yang mengabdi di daerah minim akses (hinterland) agar terus semangat berdakwah dan membina mualaf.</p>
                </div>
                <div class="pillar-card reveal-up delay-100">
                    <div class="pillar-icon"><i class="fa-solid fa-book-open-reader"></i></div>
                    <h4>Wakaf Sejuta Al-Quran</h4>
                    <p>Pendistribusian Al-Quran terjemahan, Iqro, dan perlengkapan sholat (mukena, sarung) untuk masjid dan mushola yang masih kekurangan fasilitas ibadah.</p>
                </div>
                <div class="pillar-card reveal-up delay-200">
                    <div class="pillar-icon"><i class="fa-solid fa-hammer"></i></div>
                    <h4>Bedar (Bedah Surau & Masjid)</h4>
                    <p>Pemberian bantuan berupa material bangunan (semen, cat, seng) hingga dana tunai untuk merenovasi rumah ibadah yang sudah tidak layak pakai.</p>
                </div>
                <div class="pillar-card reveal-up delay-300">
                    <div class="pillar-icon"><i class="fa-solid fa-kaaba"></i></div>
                    <h4>Santunan Marbot & Guru Ngaji</h4>
                    <p>Bingkisan tali asih rutin dan bantuan sembako bulanan sebagai bentuk apresiasi bagi pahlawan tanpa tanda jasa penggerak dakwah di tingkat kampung.</p>
                </div>
            </div>
        </div>
    </section>



    <!-- 5. IMPACT METRICS -->
    <section class="prog-impact-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-chart-line"></i> Jejak Kebaikan Kami</div>
                <h2>Dampak Nyata <span>Program Dakwah</span></h2>
                <p>Cahaya hidayah terus menyebar hingga ke pulau-pulau terpencil berkat dukungan para muzaki yang ikhlas.</p>
            </div>
            <div class="prog-impact-cards-grid reveal-up">
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-quran"></i></div>
                    <h3 class="prog-impact-num">10.000+</h3>
                    <h4 class="prog-impact-label">Al-Quran Tersebar</h4>
                    <p class="prog-impact-desc">Mushaf yang sudah tersampaikan ke pelosok nusantara</p>
                </div>
                <div class="prog-impact-card featured">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-mosque"></i></div>
                    <h3 class="prog-impact-num">50+</h3>
                    <h4 class="prog-impact-label">Masjid Direnovasi</h4>
                    <p class="prog-impact-desc">Rumah ibadah yang sudah diperbaiki dan dibangun</p>
                </div>
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-person-praying"></i></div>
                    <h3 class="prog-impact-num">100+</h3>
                    <h4 class="prog-impact-label">Da'i Dibina</h4>
                    <p class="prog-impact-desc">Ustadz & Da'i yang mendapat dukungan dan pembinaan</p>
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
                <p class="prog-testi-body">"Saya berdakwah di pulau terpencil dengan segala keterbatasan. Bantuan insentif dan Al-Quran dari LAZIS PLN Batam membuat saya dan masyarakat di sini tidak merasa sendirian. Syukron jazakumullah."</p>
                <div class="prog-testi-divider"></div>
                <div class="prog-testi-meta">
                    <div class="prog-testi-avatar"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <h5 class="testi-name">Ustadz Ahmad Fauzi</h5>
                        <span class="testi-role">Da'i Pedalaman, Pulau Rupat Kepri</span>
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
            <div class="cta-prog-icon"><i class="fa-solid fa-hands-praying"></i></div>
            <h2>Jadikan Amal Anda Jariyah yang Mengalir Abadi</h2>
            <p>Setiap Al-Quran yang Anda wakafkan akan terus mengalirkan pahala selama ia dibaca, hingga hari kiamat.</p>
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

