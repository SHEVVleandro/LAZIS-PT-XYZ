<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penyaluran - LAZIS PLN Batam</title>
    <meta name="description" content="Laporan aktual penyaluran dana Zakat, Infaq, dan Sedekah (ZIS) LAZIS PLN Batam kepada para mustahik dan program-program kebaikan di Kepulauan Riau.">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/berita.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/laporan-penyaluran.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="berita-page penyaluran-page page-loaded">

    <!-- ======================================
         HERO HEADER CONTAINER (sama seperti berita.blade.php)
         ====================================== -->
    <div class="hero-header-container">

        <!-- NAVBAR -->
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
                        <a href="javascript:void(0)" class="dropbtn">Program <i class="fa-solid fa-chevron-down"></i></a>
                        <div class="dropdown-content">
                            <a href="/program/pendidikan">Pendidikan</a>
                            <a href="/program/kesehatan">Kesehatan</a>
                            <a href="/program/ekonomi">Ekonomi</a>
                            <a href="/program/dakwah">Sosial Dakwah</a>
                            <a href="/program/kemanusiaan">Kemanusiaan</a>
                        </div>
                    </div>
                    <div class="nav-item-dropdown">
                        <a href="javascript:void(0)" class="dropbtn" style="color: var(--pln-aqua-light);">Berita <i class="fa-solid fa-chevron-down"></i></a>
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

        <!-- HERO SECTION (persis seperti halaman lain) -->
        <section class="pln-style-hero">
            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1920&q=80" alt="Laporan Penyaluran LAZIS PLN Batam" class="hero-bg-img">
            <div class="hero-dark-overlay"></div>
            <div class="container pln-hero-body">
                <div class="pln-hero-content-box left-align reveal-up">
                    <div class="pln-hero-tag"><i class="fa-solid fa-hand-holding-heart"></i> TRANSPARANSI & AKUNTABILITAS</div>
                    <h1 class="pln-hero-title">Laporan <span>Penyaluran</span></h1>
                    <p class="pln-hero-desc">Bentuk nyata amanah dari Zakat, Infaq, dan Sedekah (ZIS) yang telah Bapak/Ibu titipkan melalui LAZIS PLN Batam, kami salurkan kepada mereka yang paling berhak menerimanya.</p>
                    <div class="hero-buttons-wrap">
                        <a href="#penyaluran-unggulan" class="btn-hero-primary"><i class="fa-solid fa-newspaper"></i> Lihat Laporan</a>
                        <a href="/donasi" class="btn-hero-outline">Donasi Sekarang &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

    </div><!-- end .hero-header-container -->

    <!-- ======================================
         STATS RINGKASAN DAMPAK
         ====================================== -->
    <section class="lp-stats-section">
        <div class="container">
            <div class="lp-stats-grid">
                <div class="lp-stat-card reveal-up">
                    <div class="lp-stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="lp-stat-value">5.200+</div>
                    <div class="lp-stat-label">Penerima Manfaat</div>
                </div>
                <div class="lp-stat-card reveal-up delay-100">
                    <div class="lp-stat-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                    <div class="lp-stat-value">Rp 2,5 M</div>
                    <div class="lp-stat-label">Total Dana Disalurkan</div>
                </div>
                <div class="lp-stat-card reveal-up delay-200">
                    <div class="lp-stat-icon"><i class="fa-solid fa-building-columns"></i></div>
                    <div class="lp-stat-value">5</div>
                    <div class="lp-stat-label">Program Utama</div>
                </div>
                <div class="lp-stat-card reveal-up delay-300">
                    <div class="lp-stat-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div class="lp-stat-value">45</div>
                    <div class="lp-stat-label">Titik Penyaluran</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================
         PENYALURAN UNGGULAN
         ====================================== -->
    <section class="penyaluran-featured-section" id="penyaluran-unggulan">
        <div class="container">
            <div class="section-header-penyaluran reveal-up">
                <span class="section-badge"><i class="fa-solid fa-fire"></i> Penyaluran Pilihan</span>
                <h2>Laporan <span>Unggulan</span></h2>
                <p>Sorotan kegiatan penyaluran LAZIS PLN Batam yang paling berkesan dan berdampak besar bagi masyarakat.</p>
            </div>
            <div class="penyaluran-featured-grid">
                <!-- Main Card -->
                <div class="penyaluran-featured-main reveal-scale">
                    <div class="penyaluran-featured-img">
                        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=80" alt="Distribusi Sembako">
                        <div class="featured-penyaluran-badge">Terbaru</div>
                    </div>
                    <div class="penyaluran-featured-body">
                        <span class="penyaluran-badge-label bg-kemanusiaan">Kemanusiaan</span>
                        <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 15 Oktober 2023 &bull; Pulau Kasu, Batam</div>
                        <h2>Distribusi 500 Paket Sembako untuk Warga Pulau Kasu</h2>
                        <p>LAZIS PLN Batam kembali menyalurkan ratusan paket sembako untuk membantu kebutuhan harian warga pesisir yang membutuhkan. Bantuan ini merupakan bagian dari program rutin bulanan yang telah berjalan dan terus memberikan dampak nyata bagi ribuan keluarga pra-sejahtera.</p>
                        <div class="penyaluran-impact-row">
                            <div class="penyaluran-impact-chip"><i class="fa-solid fa-box-open"></i> 500 Paket</div>
                            <div class="penyaluran-impact-chip"><i class="fa-solid fa-users"></i> 500 Keluarga</div>
                            <div class="penyaluran-impact-chip"><i class="fa-solid fa-map-pin"></i> 3 Pulau</div>
                        </div>
                        <a href="#" class="btn-penyaluran-main">Baca Laporan Lengkap <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
                <!-- Side Cards -->
                <div class="penyaluran-side">
                    <div class="penyaluran-side-card reveal-scale delay-100">
                        <div class="penyaluran-side-img">
                            <img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?auto=format&fit=crop&w=400&q=80" alt="Kurban">
                        </div>
                        <div class="penyaluran-side-body">
                            <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 20 Jun 2023 &bull; Penyaluran</div>
                            <h4>Ribuan Mustahik Terima Daging Kurban Idul Adha 1444H</h4>
                            <a href="#" class="btn-penyaluran-side">Baca <i class="fa-solid fa-chevron-right"></i></a>
                        </div>
                    </div>
                    <div class="penyaluran-side-card reveal-scale delay-200">
                        <div class="penyaluran-side-img">
                            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80" alt="Beasiswa">
                        </div>
                        <div class="penyaluran-side-body">
                            <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 10 Sep 2023 &bull; Pendidikan</div>
                            <h4>Penyaluran Beasiswa Cahaya Pintar Semester Ganjil 2023</h4>
                            <a href="#" class="btn-penyaluran-side">Baca <i class="fa-solid fa-chevron-right"></i></a>
                        </div>
                    </div>
                    <div class="penyaluran-side-card reveal-scale delay-300">
                        <div class="penyaluran-side-img">
                            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=400&q=80" alt="Kesehatan">
                        </div>
                        <div class="penyaluran-side-body">
                            <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 05 Jul 2023 &bull; Kesehatan</div>
                            <h4>Bakti Sosial Kesehatan Gratis di 5 Kelurahan Batam</h4>
                            <a href="#" class="btn-penyaluran-side">Baca <i class="fa-solid fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================
         FILTER KATEGORI
         ====================================== -->
    <section class="penyaluran-filter-section">
        <div class="container">
            <div class="penyaluran-filter-wrap reveal-up">
                <button class="penyaluran-filter-btn active" data-filter="semua">Semua</button>
                <button class="penyaluran-filter-btn" data-filter="penyaluran">Penyaluran</button>
                <button class="penyaluran-filter-btn" data-filter="pendidikan">Pendidikan</button>
                <button class="penyaluran-filter-btn" data-filter="kesehatan">Kesehatan</button>
                <button class="penyaluran-filter-btn" data-filter="ekonomi">Ekonomi</button>
                <button class="penyaluran-filter-btn" data-filter="dakwah">Dakwah</button>
                <button class="penyaluran-filter-btn" data-filter="kemanusiaan">Kemanusiaan</button>
            </div>
        </div>
    </section>

    <!-- ======================================
         GRID LAPORAN LENGKAP
         ====================================== -->
    <section class="penyaluran-list-section">
        <div class="container">
            <div class="section-header-penyaluran reveal-up">
                <span class="section-badge"><i class="fa-solid fa-list"></i> Semua Laporan</span>
                <h2>Aktivitas Penyaluran <span>Terkini</span></h2>
            </div>
            <div class="penyaluran-grid" id="penyaluranGrid">

                <!-- Card 1 -->
                <div class="penyaluran-card reveal-scale" data-kategori="kemanusiaan">
                    <div class="penyaluran-card-img">
                        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=600&q=80" alt="Sembako">
                        <div class="penyaluran-card-badge-wrap">
                            <span class="penyaluran-card-badge bg-kemanusiaan">Kemanusiaan</span>
                        </div>
                    </div>
                    <div class="penyaluran-card-body">
                        <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 15 Okt 2023 &bull; Pulau Kasu</div>
                        <h3><a href="#">Distribusi 500 Paket Sembako untuk Warga Pulau Kasu</a></h3>
                        <p>LAZIS PLN Batam menyalurkan paket sembako untuk kebutuhan harian warga pesisir guna meringankan beban ekonomi keluarga pra-sejahtera.</p>
                        <div class="penyaluran-card-impact">
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-box-open"></i> 500 Paket</div>
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-users"></i> 500 Keluarga</div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="penyaluran-card reveal-scale delay-100" data-kategori="penyaluran">
                    <div class="penyaluran-card-img">
                        <img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?auto=format&fit=crop&w=600&q=80" alt="Kurban">
                        <div class="penyaluran-card-badge-wrap">
                            <span class="penyaluran-card-badge bg-penyaluran">Penyaluran</span>
                        </div>
                    </div>
                    <div class="penyaluran-card-body">
                        <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 20 Jun 2023 &bull; Batam & Kepri</div>
                        <h3><a href="#">Ribuan Mustahik Terima Daging Kurban Idul Adha</a></h3>
                        <p>Laporan penyaluran daging kurban Idul Adha 1444H di berbagai pelosok Kepulauan Riau, membawa kebahagiaan bagi mereka yang jarang menikmati daging.</p>
                        <div class="penyaluran-card-impact">
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-cow"></i> 15 Ekor Sapi</div>
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-users"></i> 1.200 Penerima</div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="penyaluran-card reveal-scale delay-200" data-kategori="pendidikan">
                    <div class="penyaluran-card-img">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=600&q=80" alt="Beasiswa">
                        <div class="penyaluran-card-badge-wrap">
                            <span class="penyaluran-card-badge bg-pendidikan">Pendidikan</span>
                        </div>
                    </div>
                    <div class="penyaluran-card-body">
                        <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 10 Sep 2023 &bull; Batam</div>
                        <h3><a href="#">Penyaluran Beasiswa Cahaya Pintar Semester Ganjil</a></h3>
                        <p>Penyerahan beasiswa pendidikan kepada siswa SD, SMP, dan SMA berprestasi dari keluarga kurang mampu agar mereka terus dapat meraih cita-cita.</p>
                        <div class="penyaluran-card-impact">
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-graduation-cap"></i> Rp 150 Juta</div>
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-user-graduate"></i> 120 Siswa</div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="penyaluran-card reveal-scale" data-kategori="kesehatan">
                    <div class="penyaluran-card-img">
                        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=600&q=80" alt="Kesehatan">
                        <div class="penyaluran-card-badge-wrap">
                            <span class="penyaluran-card-badge bg-kesehatan">Kesehatan</span>
                        </div>
                    </div>
                    <div class="penyaluran-card-body">
                        <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 05 Jul 2023 &bull; Batam</div>
                        <h3><a href="#">Bakti Sosial Kesehatan Gratis di 5 Kelurahan</a></h3>
                        <p>Pemeriksaan kesehatan, gigi, dan mata gratis diberikan kepada ratusan warga kurang mampu di Batam dalam bakti sosial rutin LAZIS PLN Batam.</p>
                        <div class="penyaluran-card-impact">
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-stethoscope"></i> 5 Titik</div>
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-users"></i> 300 Warga</div>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="penyaluran-card reveal-scale delay-100" data-kategori="ekonomi">
                    <div class="penyaluran-card-img">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=600&q=80" alt="Ekonomi">
                        <div class="penyaluran-card-badge-wrap">
                            <span class="penyaluran-card-badge bg-ekonomi">Ekonomi</span>
                        </div>
                    </div>
                    <div class="penyaluran-card-body">
                        <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 10 Sep 2023 &bull; Batam</div>
                        <h3><a href="#">Bantuan Modal Usaha Bagi 50 UMKM di Batam</a></h3>
                        <p>Program pemberdayaan ekonomi umat terus berjalan dengan memberikan suntikan modal dan pelatihan untuk pedagang kecil dan UMKM.</p>
                        <div class="penyaluran-card-impact">
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-store"></i> 50 UMKM</div>
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-sack-dollar"></i> Rp 75 Juta</div>
                        </div>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="penyaluran-card reveal-scale delay-200" data-kategori="dakwah">
                    <div class="penyaluran-card-img">
                        <img src="https://images.unsplash.com/photo-1511649475669-e288648b2339?auto=format&fit=crop&w=600&q=80" alt="Dakwah">
                        <div class="penyaluran-card-badge-wrap">
                            <span class="penyaluran-card-badge bg-dakwah">Dakwah</span>
                        </div>
                    </div>
                    <div class="penyaluran-card-body">
                        <div class="penyaluran-meta"><i class="fa-regular fa-calendar-days"></i> 25 Agu 2023 &bull; Kepri</div>
                        <h3><a href="#">Tunjangan Dai & Pembinaan Muallaf Agustus 2023</a></h3>
                        <p>Penyaluran tunjangan operasional bagi para dai yang mengabdi di daerah terpencil, serta pembinaan rutin bagi saudara-saudara muallaf di Kepulauan Riau.</p>
                        <div class="penyaluran-card-impact">
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-person-praying"></i> 25 Dai</div>
                            <div class="penyaluran-impact-item"><i class="fa-solid fa-users"></i> 60 Muallaf</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ======================================
         CTA DONASI
         ====================================== -->
    <section class="penyaluran-cta-section reveal-up">
        <div class="container">
            <div class="penyaluran-cta-box">
                <div class="penyaluran-cta-content">
                    <i class="fa-solid fa-hands-holding-heart cta-icon-top"></i>
                    <h2>Bersama Kita Bisa <span>Membuat Perbedaan</span></h2>
                    <p>Setiap rupiah yang Anda donasikan akan disalurkan secara tepat sasaran, transparan, dan akuntabel kepada saudara-saudara kita yang membutuhkan di Batam dan Kepulauan Riau.</p>
                </div>
                <div class="penyaluran-cta-buttons">
                    <a href="/donasi" class="penyaluran-cta-btn-primary"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
                    <a href="/kalkulator" class="penyaluran-cta-btn-outline"><i class="fa-solid fa-calculator"></i> Hitung Zakat</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="penyaluran-footer">
        <div class="container">
            &copy; {{ date('Y') }} LAZIS PLN BATAM. All Rights Reserved. Professional & Trusted Zakat Institution.
        </div>
    </footer>

    <!-- ======================================
         SCRIPTS
         ====================================== -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            const navbarWrapper = document.getElementById('navbarWrapper');
            if (window.scrollY > 30) {
                navbarWrapper.classList.add('scrolled');
            } else {
                navbarWrapper.classList.remove('scrolled');
            }
        });

        document.addEventListener("DOMContentLoaded", function () {
            // Mobile menu toggle
            const mobileToggle = document.getElementById('mobileToggle');
            const navLinks = document.querySelector('.pln-nav-links');
            const mobileOverlay = document.getElementById('mobileOverlay');

            if (mobileToggle) {
                mobileToggle.addEventListener('click', function () {
                    navLinks.classList.toggle('active');
                    mobileOverlay.classList.toggle('active');
                    this.classList.toggle('active');
                    this.innerHTML = this.classList.contains('active')
                        ? '<i class="fa-solid fa-xmark"></i>'
                        : '<i class="fa-solid fa-bars"></i>';
                });

                mobileOverlay.addEventListener('click', function () {
                    navLinks.classList.remove('active');
                    mobileOverlay.classList.remove('active');
                    mobileToggle.classList.remove('active');
                    mobileToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
                });
            }

            // Mobile dropdown
            document.querySelectorAll('.nav-item-dropdown').forEach(function (dropdown) {
                dropdown.addEventListener('click', function (e) {
                    if (window.innerWidth <= 991) {
                        this.classList.toggle('active');
                    }
                });
            });

            // Reveal animations
            const observerOptions = { root: null, rootMargin: '0px 0px -50px 0px', threshold: 0.1 };
            if (window.IntersectionObserver) {
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) entry.target.classList.add('active');
                    });
                }, observerOptions);
                document.querySelectorAll('.reveal-up, .reveal-scale').forEach(function (el) {
                    observer.observe(el);
                });
            } else {
                document.querySelectorAll('.reveal-up, .reveal-scale').forEach(function (el) {
                    el.classList.add('active');
                });
            }

            // Filter kartu penyaluran
            const filterBtns = document.querySelectorAll('.penyaluran-filter-btn');
            const cards = document.querySelectorAll('#penyaluranGrid .penyaluran-card');

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(function (b) { b.classList.remove('active'); });
                    this.classList.add('active');
                    const filter = this.dataset.filter;
                    cards.forEach(function (card) {
                        if (filter === 'semua' || card.dataset.kategori === filter) {
                            card.style.display = 'flex';
                            setTimeout(function () { card.classList.add('active'); }, 10);
                        } else {
                            card.style.display = 'none';
                            card.classList.remove('active');
                        }
                    });
                });
            });
        });
    </script>

</body>
</html>
