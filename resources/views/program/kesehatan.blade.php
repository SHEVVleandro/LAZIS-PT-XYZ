<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Kesehatan - LAZIS PLN BATAM</title>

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
        <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1920&q=80" alt="Kesehatan" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div id="globalParticles" class="global-particles"></div>
        <div class="container pln-hero-body">
            <div class="pln-hero-content-box left-align reveal-up">
                <div class="pln-hero-tag"><i class="fa-solid fa-heart-pulse"></i> PROGRAM KESEHATAN UMAT</div>
                <h1 class="pln-hero-title">Layanan Kesehatan Inklusif <span>Untuk Semua</span></h1>
                <p class="pln-hero-desc">Meringankan beban biaya pengobatan mustahik dan mewujudkan masyarakat yang lebih sehat melalui akses layanan medis dan gizi yang layak.</p>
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
                    <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=800&q=80" alt="Program Kesehatan">
                </div>
                <div class="about-content reveal-up">
                    <div class="section-badge"><i class="fa-solid fa-notes-medical"></i> Latar Belakang Program</div>
                    <h2>Kesehatan Umat <span>Yang Terabaikan</span></h2>
                    <p>Program Kesehatan Umat dirancang khusus untuk memfasilitasi mustahik yang kesulitan mendapatkan akses dan biaya pengobatan yang layak, terutama di daerah pelosok dan pesisir Kepulauan Riau.</p>
                    <p>Kami hadir memberikan solusi mulai dari bantuan langsung pengobatan hingga program pencegahan stunting dan gizi buruk bagi balita keluarga dhuafa.</p>

                    <div class="about-features" style="margin-top: 24px;">
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-stethoscope"></i></div> Bantuan Biaya Pengobatan Dhuafa</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-truck-medical"></i></div> Aksi Medis Keliling & Khitanan Massal</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-apple-whole"></i></div> Penanganan Stunting & Gizi Buruk</div>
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
                <h2>Bentuk Layanan <span>Medis Kami</span></h2>
                <p>Upaya nyata kami dalam memastikan mustahik mendapatkan hak kesehatannya.</p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card reveal-up">
                    <div class="pillar-icon"><i class="fa-solid fa-hand-holding-medical"></i></div>
                    <h4>Bantuan Biaya Rawat Inap</h4>
                    <p>Meringankan atau membayarkan tagihan rumah sakit serta obat-obatan bagi pasien dhuafa yang tidak tercakup oleh asuransi BPJS.</p>
                </div>
                <div class="pillar-card reveal-up delay-100">
                    <div class="pillar-icon"><i class="fa-solid fa-truck-medical"></i></div>
                    <h4>Ambulans Gratis Dhuafa</h4>
                    <p>Penyediaan armada ambulans gratis untuk antar jemput pasien kurang mampu, mulai dari rumah menuju fasilitas kesehatan hingga ke pemakaman.</p>
                </div>
                <div class="pillar-card reveal-up delay-200">
                    <div class="pillar-icon"><i class="fa-solid fa-user-doctor"></i></div>
                    <h4>Klinik & Pengobatan Gratis</h4>
                    <p>Aksi pengobatan massal yang bekerja sama dengan dokter spesialis secara berkala di perkampungan nelayan dan pulau terpencil.</p>
                </div>
                <div class="pillar-card reveal-up delay-300">
                    <div class="pillar-icon"><i class="fa-solid fa-bowl-food"></i></div>
                    <h4>Nutrisi Tambahan Balita</h4>
                    <p>Pembagian paket susu, vitamin, dan makanan bergizi untuk balita malnutrisi guna mencegah stunting di kalangan masyarakat kelas bawah.</p>
                </div>
            </div>
        </div>
    </section>



    <!-- 5. IMPACT METRICS -->
    <section class="prog-impact-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-chart-line"></i> Jejak Kebaikan Kami</div>
                <h2>Dampak Nyata <span>Program Kesehatan</span></h2>
                <p>Ribuan jiwa telah terselamatkan dan mendapatkan layanan kesehatan layak berkat kepercayaan para muzaki.</p>
            </div>
            <div class="prog-impact-cards-grid reveal-up">
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-user-injured"></i></div>
                    <h3 class="prog-impact-num">1.500+</h3>
                    <h4 class="prog-impact-label">Pasien Terbantu</h4>
                    <p class="prog-impact-desc">Dhuafa yang mendapatkan biaya pengobatan gratis</p>
                </div>
                <div class="prog-impact-card featured">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-truck-medical"></i></div>
                    <h3 class="prog-impact-num">3</h3>
                    <h4 class="prog-impact-label">Ambulans Gratis</h4>
                    <p class="prog-impact-desc">Armada siap antar pasien darurat tanpa biaya</p>
                </div>
                <div class="prog-impact-card">
                    <div class="prog-impact-card-icon"><i class="fa-solid fa-stethoscope"></i></div>
                    <h3 class="prog-impact-num">50+</h3>
                    <h4 class="prog-impact-label">Aksi Medis</h4>
                    <p class="prog-impact-desc">Kegiatan pengobatan massal di daerah terpencil</p>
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
                <p class="prog-testi-body">"Anak saya divonis sakit serius dan perlu operasi. Kami tidak punya biaya sama sekali. Alhamdulillah, LAZIS PLN Batam hadir dan menanggung seluruh biaya. Anak saya kini sehat dan sekolah kembali."</p>
                <div class="prog-testi-divider"></div>
                <div class="prog-testi-meta">
                    <div class="prog-testi-avatar"><i class="fa-solid fa-user"></i></div>
                    <div>
                        <h5 class="testi-name">Bapak Ridwan</h5>
                        <span class="testi-role">Penerima Bantuan Kesehatan, Kepulauan Riau</span>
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
            <div class="cta-prog-icon"><i class="fa-solid fa-heart-pulse"></i></div>
            <h2>Setiap Donasi Menyelamatkan Satu Nyawa</h2>
            <p>Di luar sana ada saudara kita yang sakit dan tidak mampu berobat. Jadilah wasilah kesembuhan mereka.</p>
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

