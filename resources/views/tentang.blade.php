<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - LAZIS PLN BATAM</title>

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
                <a href="/tentang" style="color: var(--pln-aqua-light);">Tentang Kami</a>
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

    <!-- 2. HERO SECTION TENTANG KAMI -->
    <section class="pln-style-hero">
        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1920&q=80" alt="Arsitektur Religi" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div id="globalParticles" class="global-particles"></div>
        <div class="container pln-hero-body">
            <div class="pln-hero-content-box left-align reveal-up">
                <div class="pln-hero-tag"><i class="fa-solid fa-building-columns"></i> PROFIL & LEGALITAS RESMI LEMBAGA</div>
                <h1 class="pln-hero-title">Membangun Kepercayaan, <span>Menyalurkan Kebaikan Umat</span></h1>
                <p class="pln-hero-desc">Komitmen tanpa henti dari LAZIS PLN BATAM dalam mengelola zakat, infaq, dan sedekah secara profesional dan transparan untuk mewujudkan kemandirian sosial dan ekonomi di Kepulauan Riau.</p>
                <div class="hero-buttons-wrap">
                    <a href="#sejarah" class="btn-hero-primary"><i class="fa-solid fa-landmark"></i> Sejarah & Legalitas</a>
                    <a href="#visimisi" class="btn-hero-outline">Visi & Misi Kami &rarr;</a>
                </div>
            </div>
        </div>
    </section>
    </div>

    <!-- 3. STATS SECTION -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card reveal-up">
                    <div class="stat-header"><span>Legalitas Lembaga</span> <i class="fa-solid fa-certificate"></i></div>
                    <div class="stat-value aqua">SK Kemenag</div>
                    <p style="font-size: 0.95rem; color: #64748b; margin-top: 8px;">Terdaftar & Resmi Diawasi</p>
                </div>
                <div class="stat-card reveal-up delay-100">
                    <div class="stat-header"><span>Standar Audit</span> <i class="fa-solid fa-file-shield"></i></div>
                    <div class="stat-value green">Opini WTP</div>
                    <p style="font-size: 0.95rem; color: #64748b; margin-top: 8px;">Wajar Tanpa Pengecualian</p>
                </div>
                <div class="stat-card reveal-up delay-200">
                    <div class="stat-header"><span>Wilayah Layanan</span> <i class="fa-solid fa-map-location-dot"></i></div>
                    <div class="stat-value normal">Kepulauan Riau</div>
                    <p style="font-size: 0.95rem; color: #64748b; margin-top: 8px;">Batam & Pulau Hinterland</p>
                </div>
                <div class="stat-card reveal-up delay-300">
                    <div class="stat-header"><span>Tata Kelola</span> <i class="fa-solid fa-scale-balanced"></i></div>
                    <div class="stat-value aqua">Syariah & Akuntabel</div>
                    <p style="font-size: 0.95rem; color: #64748b; margin-top: 8px;">Berbasis Good Governance</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SEJARAH & LATAR BELAKANG -->
    <section class="about-section" id="sejarah" style="padding: 80px 0;">
        <div class="container">
            <div class="about-grid">
                <div class="about-img-wrap reveal-scale">
                    <img src="{{ asset('images/plnbatam.jpeg') }}" alt="Kegiatan Sosial LAZIS PLN">
                </div>
                <div class="about-content reveal-up">
                    <div class="section-badge"><i class="fa-solid fa-landmark"></i> Sejarah & Dedikasi</div>
                    <h2>Lahir dari Semangat Kepedulian <span>Insan PLN Batam</span></h2>
                    <p>Berawal dari inisiatif mulia para pegawai PT PLN (Persero) Unit Pelaksana Batam yang ingin menyatukan potensi zakat profesi, infaq, dan sedekah dalam satu wadah yang terstruktur dan profesional.</p>
                    <p>Kini, LAZIS PLN BATAM telah bertransformasi menjadi salah satu pilar utama kesejahteraan umat di Kepulauan Riau, menyalurkan bantuan tepat sasaran mulai dari pelosok daratan Batam hingga pulau-pulau hinterland.</p>

                    <div class="about-features" style="margin-top: 24px;">
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div> Resmi & Berbadan Hukum di Bawah Naungan PLN</div>
                        <div class="feature-item"><div class="feature-icon"><i class="fa-solid fa-heart-circle-check"></i></div> Penyaluran Tepat Sasaran & Berkelanjutan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. PILAR UTAMA PENYALURAN (BARU) -->
    <section class="pillars-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-hand-holding-heart"></i> Fokus Pengabdian</div>
                <h2>Empat Pilar Utama <span>Penyaluran Zakat, Infaq, dan Sedekah (ZIS)</span></h2>
                <p>Strategi komprehensif dalam mengentaskan kemiskinan dan meningkatkan taraf hidup mustahik.</p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card reveal-up">
                    <div class="pillar-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                    <h4>Pendidikan Cahaya</h4>
                    <p>Beasiswa dhuafa, bantuan fasilitas sekolah, dan pembinaan generasi muda berprestasi di Kepri.</p>
                </div>
                <div class="pillar-card reveal-up delay-100">
                    <div class="pillar-icon"><i class="fa-solid fa-briefcase"></i></div>
                    <h4>Ekonomi Mandiri</h4>
                    <p>Modal usaha mikro, pelatihan kewirausahaan, serta pendampingan UMKM mustahik agar berdaya.</p>
                </div>
                <div class="pillar-card reveal-up delay-200">
                    <div class="pillar-icon"><i class="fa-solid fa-notes-medical"></i></div>
                    <h4>Kesehatan Umat</h4>
                    <p>Layanan medis gratis, pengobatan dhuafa, dan penanganan gizi buruk di pulau-pulau terpencil.</p>
                </div>
                <div class="pillar-card reveal-up delay-300">
                    <div class="pillar-icon"><i class="fa-solid fa-hands-holding-child"></i></div>
                    <h4>Dakwah & Kemanusiaan</h4>
                    <p>Bantuan tanggap darurat bencana, pembinaan dai pedalaman, serta syiar Islam yang masif.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. JEJAK LANGKAH / SEJARAH PERKEMBANGAN (BARU) -->
    <section class="milestone-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-timeline"></i> Perjalanan Waktu</div>
                <h2>Jejak Langkah & <span>Sejarah Perkembangan</span></h2>
                <p>Konsistensi dan pertumbuhan kepercayaan muzakki dari tahun ke tahun.</p>
            </div>

            <div class="milestone-grid">
                <div class="milestone-card reveal-up">
                    <div class="milestone-year">2016</div>
                    <h4>Inisiasi & Pembentukan</h4>
                    <p>Gerakan awal pengumpulan zakat internal pegawai PLN BATAM secara sukarela.</p>
                </div>
                <div class="milestone-card reveal-up delay-100">
                    <div class="milestone-year">2019</div>
                    <h4>Legalitas Resmi Kemenag</h4>
                    <p>Pengukuhan status kelembagaan resmi sebagai Lembaga Amil Zakat terverifikasi.</p>
                </div>
                <div class="milestone-card reveal-up delay-200">
                    <div class="milestone-year">2022</div>
                    <h4>Ekspansi Pulau Hinterland</h4>
                    <p>Perluasan jangkauan program sosial hingga ke pulau-pulau terluar Kepulauan Riau.</p>
                </div>
                <div class="milestone-card reveal-up delay-300">
                    <div class="milestone-year">2025 - Kini</div>
                    <h4>Transformasi Digital Zakat, Infaq, dan Sedekah (ZIS)</h4>
                    <p>Penerapan sistem kalkulator zakat digital, pelaporan online, dan audit WTP transparan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. VISI & MISI SECTION -->
    <section class="vm-section-wrapper" id="visimisi">
        <div class="container">
            <div class="vm-section-header reveal-up">
                <div class="vm-section-badge"><i class="fa-solid fa-compass"></i> Arah & Tujuan Strategis</div>
                <h2>Visi & Misi <span>LAZIS PLN Batam</span></h2>
                <p>Komitmen penuh yang menjadi pedoman utama dalam setiap langkah pengabdian kami kepada umat.</p>
            </div>

            <div class="vision-mission-grid">
                <!-- VISI -->
                <div class="vm-card reveal-up">
                    <div class="vm-icon"><i class="fa-solid fa-eye"></i></div>
                    <h3>Visi Utama</h3>
                    <p class="vm-text">Menjadi Lembaga Amil Zakat yang terpercaya, profesional, dan amanah dalam mewujudkan kemandirian umat serta kesejahteraan masyarakat di Batam dan Kepulauan Riau.</p>
                </div>

                <!-- MISI -->
                <div class="vm-card reveal-up delay-100">
                    <div class="vm-icon"><i class="fa-solid fa-bullseye"></i></div>
                    <h3>Misi Lembaga</h3>
                    <ul class="vm-list">
                        <li>Mengoptimalkan penghimpunan dana Zakat, Infaq, dan Sedekah (ZIS) dari pegawai PLN dan masyarakat luas secara transparan.</li>
                        <li>Menyalurkan dana zakat secara tepat sasaran melalui pilar pendidikan, kesehatan, dan ekonomi.</li>
                        <li>Membangun tata kelola lembaga yang akuntabel berstandar audit syariah internasional.</li>
                        <li>Mengembangkan program pemberdayaan mustahik agar bertransformasi menjadi muzakki.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. NILAI-NILAI UTAMA (CORE VALUES) -->
    <section class="values-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-gem"></i> Budaya Kerja</div>
                <h2>Nilai-Nilai <span>Integritas Kami</span></h2>
                <p>Prinsip moral yang dipegang teguh oleh seluruh pengurus dan amil dalam menjalankan amanah umat.</p>
            </div>

            <div class="values-grid">
                <div class="value-item-card reveal-up">
                    <i class="fa-solid fa-hand-holding-hand"></i>
                    <h4>Amanah</h4>
                    <p>Menjaga setiap kepercayaan muzakki dengan menyalurkan dana sesuai ketentuan syariah.</p>
                </div>
                <div class="value-item-card reveal-up delay-100">
                    <i class="fa-solid fa-scale-balanced"></i>
                    <h4>Transparan</h4>
                    <p>Menyajikan laporan keuangan dan penyaluran secara terbuka, jujur, dan dapat diakses publik.</p>
                </div>
                <div class="value-item-card reveal-up delay-200">
                    <i class="fa-solid fa-user-tie"></i>
                    <h4>Profesional</h4>
                    <p>Dikelola oleh tenaga ahli yang kompeten, disiplin, dan berorientasi pada hasil optimal.</p>
                </div>
                <div class="value-item-card reveal-up delay-300">
                    <i class="fa-solid fa-people-group"></i>
                    <h4>Kolaboratif</h4>
                    <p>Bekerja sama dengan berbagai elemen masyarakat untuk memperluas jangkauan kebaikan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. DEWAN PENGURUS & MANAJEMEN -->
    <section class="team-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-users"></i> Kepengurusan</div>
                <h2>Dewan Pengurus & <span>Manajemen Eksekutif</span></h2>
                <p>Didukung oleh para profesional berintegritas tinggi dalam mengelola dan menyalurkan amanah umat.</p>
            </div>

            <div class="team-grid">
                <!-- Card 1: Foto profesional pria berjas, tampak natural -->
                <div class="team-card reveal-up">
                    <div class="team-img-box">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&h=420&q=80" alt="Dr. H. Ahmad Fauzi">
                    </div>
                    <div class="team-info">
                        <div class="team-name">Dr. H. Ahmad Fauzi, M.Si</div>
                        <div class="team-role">Ketua Dewan Pembina</div>
                        <p class="team-desc">Berpengalaman dalam tata kelola kelembagaan sosial Islam dan filantropi modern.</p>
                    </div>
                </div>
                <!-- Card 2: Foto pria profesional berjas, lebih natural -->
                <div class="team-card reveal-up delay-100">
                    <div class="team-img-box">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&h=420&q=80" alt="Rian Hidayat">
                    </div>
                    <div class="team-info">
                        <div class="team-name">Rian Hidayat, S.T.</div>
                        <div class="team-role">Ketua Eksekutif / Amil Utama</div>
                        <p class="team-desc">Memimpin operasional harian serta perluasan jangkauan program kemaslahatan umat.</p>
                    </div>
                </div>
                <!-- Card 3: Foto wanita profesional berkerudung -->
                <div class="team-card reveal-up delay-200">
                    <div class="team-img-box">
                        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=600&h=420&q=80" alt="Siti Rahmawati">
                    </div>
                    <div class="team-info">
                        <div class="team-name">Siti Rahmawati, Ak.</div>
                        <div class="team-role">Direktur Keuangan & Audit</div>
                        <p class="team-desc">Memastikan seluruh laporan keuangan transparan dan berstandar Wajar Tanpa Pengecualian.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9b. DAMPAK NYATA — IMPACT SECTION -->
    <section class="impact-section">
        <div class="impact-bg-pattern"></div>
        <div class="container">
            <div class="impact-header reveal-up">
                <div class="impact-badge"><i class="fa-solid fa-chart-line"></i> Bukti Nyata Kepercayaan Umat</div>
                <h2>Dampak <span>Nyata</span> yang Kami Hadirkan</h2>
                <p>Sejak berdiri, LAZIS PLN BATAM telah menyentuh ribuan kehidupan.<br>Setiap angka adalah wajah, harapan, dan perubahan yang nyata.</p>
            </div>

            <div class="impact-grid">
                <div class="impact-card reveal-up">
                    <div class="impact-card-glow"></div>
                    <div class="impact-icon-wrap">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="impact-number">Rp 2,4 M+</div>
                    <div class="impact-title">Dana Zakat, Infaq, dan Sedekah (ZIS) Tersalurkan</div>
                    <p class="impact-desc">Total dana zakat, infaq & sedekah yang telah didistribusikan kepada yang berhak menerima.</p>
                    <div class="impact-divider"></div>
                    <div class="impact-tag"><i class="fa-solid fa-circle-check"></i> Teraudit & Transparan</div>
                </div>

                <div class="impact-card reveal-up delay-100">
                    <div class="impact-card-glow"></div>
                    <div class="impact-icon-wrap">
                        <i class="fa-solid fa-people-pulling"></i>
                    </div>
                    <div class="impact-number">1.200+</div>
                    <div class="impact-title">Mustahik Terbantu</div>
                    <p class="impact-desc">Keluarga kurang mampu yang telah merasakan manfaat langsung dari program pemberdayaan kami.</p>
                    <div class="impact-divider"></div>
                    <div class="impact-tag"><i class="fa-solid fa-circle-check"></i> Di Batam & Kepulauan Riau</div>
                </div>

                <div class="impact-card reveal-up delay-200">
                    <div class="impact-card-glow"></div>
                    <div class="impact-icon-wrap">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="impact-number">340+</div>
                    <div class="impact-title">Penerima Beasiswa</div>
                    <p class="impact-desc">Generasi muda dhuafa yang kini melanjutkan pendidikan berkat dukungan beasiswa LAZIS PLN Batam.</p>
                    <div class="impact-divider"></div>
                    <div class="impact-tag"><i class="fa-solid fa-circle-check"></i> SD hingga Perguruan Tinggi</div>
                </div>

                <div class="impact-card reveal-up delay-300">
                    <div class="impact-card-glow"></div>
                    <div class="impact-icon-wrap">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div class="impact-number">180+</div>
                    <div class="impact-title">UMKM Diberdayakan</div>
                    <p class="impact-desc">Usaha mikro mustahik yang mendapat modal & pendampingan agar mandiri dan tidak lagi bergantung pada bantuan.</p>
                    <div class="impact-divider"></div>
                    <div class="impact-tag"><i class="fa-solid fa-circle-check"></i> Program Ekonomi Mandiri</div>
                </div>
            </div>

            <div class="impact-footer-note reveal-up">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Data diperbarui per Desember 2024 &mdash; Laporan lengkap dapat diakses melalui kantor LAZIS PLN BATAM</span>
            </div>
        </div>
    </section>


    <!-- 10. GALERI AKSI KEMANUSIAAN -->
    <section class="gallery-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-images"></i> Dokumentasi Lapangan</div>
                <h2>Galeri Aksi <span>Kebaikan Umat</span></h2>
                <p>Potret nyata penyaluran zakat, infaq, dan sedekah kepada para mustahik di Batam dan Kepulauan Riau.</p>
            </div>

            <div class="gallery-grid">
                <div class="gallery-item reveal-up">
                    <img src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=600&q=80" alt="Penyaluran Sembako">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Penyaluran Bantuan Sembako Pesisir</div>
                    </div>
                </div>
                <div class="gallery-item reveal-up delay-100">
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=600&q=80" alt="Beasiswa Pendidikan">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Program Beasiswa Generasi Cahaya</div>
                    </div>
                </div>
                <div class="gallery-item reveal-up delay-200">
                    <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=600&q=80" alt="Bantuan Kesehatan">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Layanan Kesehatan & Aksi Medis Umat</div>
                    </div>
                </div>
                <div class="gallery-item reveal-up delay-300">
                    <img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=600&q=80" alt="Pemberdayaan Ekonomi">
                    <div class="gallery-overlay">
                        <div class="gallery-title">Pemberdayaan Ekonomi UMKM Mustahik</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BANNER TENTANG -->
    <section class="tk-cta-section">
        <div class="container">
            <div class="tk-cta-inner reveal-up">
                <div class="tk-cta-text">
                    <h2>Bersama Kita Wujudkan <span>Kemandirian Umat</span></h2>
                    <p>Kepercayaan Anda adalah amanah terbesar kami. Bergabunglah bersama ribuan muzakki yang telah mempercayakan zakatnya kepada LAZIS PLN BATAM.</p>
                </div>
                <div class="tk-cta-actions">
                    <a href="/donasi" class="btn-hero-primary"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
                    <a href="/rekening" class="btn-hero-outline">Lihat Rekening &rarr;</a>
                </div>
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

