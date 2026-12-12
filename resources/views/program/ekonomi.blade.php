<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Ekonomi - LAZIS PLN BATAM</title>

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
        <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1920&q=80" alt="Ekonomi Mandiri" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div id="globalParticles" class="global-particles"></div>
        <div class="container pln-hero-body">
            <div class="pln-hero-content-box left-align reveal-up">
                <div class="pln-hero-tag"><i class="fa-solid fa-briefcase"></i> PROGRAM EKONOMI MANDIRI</div>
                <h1 class="pln-hero-title">Memberdayakan Mustahik <span>Menjadi Muzakki</span></h1>
                <p class="pln-hero-desc">Meningkatkan kemandirian finansial dan kesejahteraan keluarga pra-sejahtera melalui pembinaan UMKM dan bantuan modal usaha produktif.</p>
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
                    <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=800&q=80" alt="Program Ekonomi">
                </div>
                <div class="about-content reveal-up">
                    <div class="section-badge"><i class="fa-solid fa-chart-line"></i> Latar Belakang Program</div>
                    <h2>Ekonomi Mandiri <span>Berkelanjutan</span></h2>
                    <p>Zakat bukan hanya sekadar santunan, tetapi juga instrumen pemberdayaan. Program Ekonomi Mandiri LAZIS PLN BATAM fokus pada pendampingan pelaku usaha mikro dari kalangan mustahik.</p>
                    <p>Melalui injeksi modal, pelatihan keterampilan, dan pendampingan bisnis, kami bertujuan mentransformasi para mustahik agar perlahan dapat berdiri sendiri dan berbalik menjadi pemberi manfaat.</p>

                    <div class="about-features" style="margin-top: 24px;">
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-money-bill-trend-up"></i></div> Bantuan Modal Usaha Mikro</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-chalkboard-user"></i></div> Pelatihan Keterampilan & Bisnis</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-handshake-angle"></i></div> Pendampingan Ekonomi Berkelanjutan</div>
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
                <h2>Membangun <span>Pondasi Usaha</span></h2>
                <p>Berikut adalah bentuk dukungan kami untuk mendongkrak ekonomi umat.</p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card reveal-up">
                    <div class="pillar-icon"><i class="fa-solid fa-store"></i></div>
                    <h4>Gerobak Usaha Berkah</h4>
                    <p>Pemberian modal berupa gerobak jualan atau booth beserta perlengkapannya bagi para pedagang kaki lima agar bisa berdagang dengan layak.</p>
                </div>
                <div class="pillar-card reveal-up delay-100">
                    <div class="pillar-icon"><i class="fa-solid fa-money-bills"></i></div>
                    <h4>Bantuan Modal Bergulir</h4>
                    <p>Injeksi modal tanpa bunga dan tanpa agunan untuk pengusaha mikro yang kesulitan bahan baku agar mereka terlepas dari jeratan rentenir.</p>
                </div>
                <div class="pillar-card reveal-up delay-200">
                    <div class="pillar-icon"><i class="fa-solid fa-users-gear"></i></div>
                    <h4>Pelatihan Keterampilan</h4>
                    <p>Mengadakan workshop menjahit, memasak, atau perbaikan elektronik bagi pemuda pengangguran agar siap masuk dunia kerja atau wirausaha.</p>
                </div>
                <div class="pillar-card reveal-up delay-300">
                    <div class="pillar-icon"><i class="fa-solid fa-comments-dollar"></i></div>
                    <h4>Pendampingan Pemasaran UMKM</h4>
                    <p>Bimbingan berkelanjutan cara mengemas produk, berjualan online, hingga pencatatan keuangan sederhana bagi penerima bantuan modal.</p>
                </div>
            </div>
        </div>
    </section>



    <!-- 5. IMPACT METRICS -->
    <section class="prog-impact-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-chart-line"></i> Jejak Kebaikan Kami</div>
                <h2>Dampak Nyata <span>Program Ekonomi</span></h2>
                <p>Zakat produktif terbukti mengangkat derajat mustahik dari penerima menjadi pemberi (muzaki).</p>
            </div>
            <div class="prog-impact-cards-grid reveal-up">
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-store"></i></div>
                    <h3 class="prog-impact-num">300+</h3>
                    <h4 class="prog-impact-label">UMKM Dibina</h4>
                    <p class="prog-impact-desc">Usaha mikro yang mendapat modal dan pendampingan</p>
                </div>
                <div class="prog-impact-card featured">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-seedling"></i></div>
                    <h3 class="prog-impact-num">10</h3>
                    <h4 class="prog-impact-label">Desa Mandiri</h4>
                    <p class="prog-impact-desc">Komunitas yang berhasil mengembangkan ekonomi lokal</p>
                </div>
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-money-bill-trend-up"></i></div>
                    <h3 class="prog-impact-num">Rp 500Jt+</h3>
                    <h4 class="prog-impact-label">Modal Disalurkan</h4>
                    <p class="prog-impact-desc">Total dana bergulir yang diberikan kepada mustahik</p>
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
                <p class="prog-testi-body">"Dulu saya hanya buruh cuci dengan penghasilan tidak menentu. Dengan modal gerobak dan bimbingan dari LAZIS PLN Batam, kini usaha gorengan saya sudah punya 3 karyawan."</p>
                <div class="prog-testi-divider"></div>
                <div class="prog-testi-meta">
                    <div class="prog-testi-avatar"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <h5 class="testi-name">Ibu Maimunah</h5>
                        <span class="testi-role">Penerima Program Ekonomi Mandiri, Batam</span>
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
            <div class="cta-prog-icon"><i class="fa-solid fa-handshake"></i></div>
            <h2>Ubah Zakat Anda Menjadi Modal Usaha</h2>
            <p>Dengan zakat produktif, Anda tidak hanya memberi ikan — Anda mengajarkan cara memancing untuk selamanya.</p>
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

