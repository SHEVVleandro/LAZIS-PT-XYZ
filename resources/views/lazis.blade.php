<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAZIS PLN BATAM - Solusi Zakat &amp; Pemberdayaan Umat</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v=32">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="page-loaded">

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

    <!-- 1. LIVE TICKER BAR -->
    <div class="hero-header-container">
        <div class="top-ticker-bar">
        <div class="ticker-viewport">
            <div class="ticker-track">
                <div class="ticker-group" id="ticker-group-1">
                    <div class="ticker-item"><i class="fa-solid fa-clock-rotate-left"></i> <span id="sholat-ticker-1"><strong>Waktu Sholat Batam:</strong> Memuat...</span></div>
                    <div class="ticker-item"><i class="fa-solid fa-coins"></i> <span id="emas-ticker-1"><strong>Harga Emas Zakat:</strong> Memuat... / gram</span></div>
                    <div class="ticker-item"><i class="fa-solid fa-ring"></i> <span id="perak-ticker-1"><strong>Harga Perak Zakat:</strong> Memuat... / gram</span></div>
                </div>
                <div class="ticker-group" id="ticker-group-2">
                    <div class="ticker-item"><i class="fa-solid fa-clock-rotate-left"></i> <span id="sholat-ticker-2"><strong>Waktu Sholat Batam:</strong> Memuat...</span></div>
                    <div class="ticker-item"><i class="fa-solid fa-coins"></i> <span id="emas-ticker-2"><strong>Harga Emas Zakat:</strong> Memuat... / gram</span></div>
                    <div class="ticker-item"><i class="fa-solid fa-ring"></i> <span id="perak-ticker-2"><strong>Harga Perak Zakat:</strong> Memuat... / gram</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. NAVBAR -->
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

    <!-- 3. HERO SECTION -->
    <section class="pln-style-hero">
        <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?auto=format&fit=crop&w=1600&q=80" alt="Arsitektur Religi" class="hero-bg-img">
        <div class="hero-dark-overlay"></div>
        <div id="globalParticles" class="global-particles"></div>
        <div class="container pln-hero-body">
            <div class="pln-hero-content-box left-align reveal-up">
                <div class="pln-hero-tag"><i class="fa-solid fa-mosque"></i> LEMBAGA AMIL ZAKAT RESMI PLN BATAM</div>
                <h1 class="pln-hero-title">Menyalurkan Amanah Zakat &amp; Infaq, Membangun Kemaslahatan <span>Umat di Batam</span></h1>
                <p class="pln-hero-desc">Menebar cahaya kebaikan melalui pengelolaan zakat, infaq, dan sedekah yang amanah untuk kemandirian umat serta masyarakat pesisir Kepulauan Riau.</p>
                <div class="hero-buttons-wrap">
                    <a href="/kalkulator" class="btn-hero-primary"><i class="fa-solid fa-calculator"></i> Hitung Zakat Cepat</a>
                    <a href="#program" class="btn-hero-outline">Jelajahi Program &rarr;</a>
                </div>
            </div>
        </div>
    </section>
    </div>

    <!-- 4. STATS SECTION -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card reveal-up">
                    <div class="stat-header"><span>Total Penyaluran</span> <i class="fa-solid fa-chart-line"></i></div>
                    <div class="stat-value">Rp 14.8M</div>
                    <p class="stat-up-text">+18% dari tahun lalu</p>
                </div>
                <div class="stat-card reveal-up delay-100">
                    <div class="stat-header"><span>Penerima Manfaat</span> <i class="fa-solid fa-users"></i></div>
                    <div class="stat-value">6.450+</div>
                    <p class="stat-desc-text">Mustahik Kepulauan Riau</p>
                </div>
                <div class="stat-card reveal-up delay-200">
                    <div class="stat-header"><span>Muzakki &amp; Donatur</span> <i class="fa-solid fa-user-check"></i></div>
                    <div class="stat-value">4.200+</div>
                    <p class="stat-desc-text">Pegawai &amp; Masyarakat Umum</p>
                </div>
                <div class="stat-card reveal-up delay-300">
                    <div class="stat-header"><span>Status Akuntabilitas</span> <i class="fa-solid fa-certificate"></i></div>
                    <div class="stat-value stat-value-aqua">Opini WTP</div>
                    <p class="stat-desc-text">Audit Keuangan &amp; Syariah</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. TENTANG KAMI SECTION -->
    <section class="about-section">
        <div class="about-bg-blur"></div>
        <div class="container">
            <div class="about-grid">
                <!-- Image Side -->
                <div class="about-img-wrap reveal-scale">
                    <div class="about-img-frame">
                        <img src="{{ asset('images/plnbatam.jpeg') }}" alt="Kegiatan Sosial LAZIS PLN">
                        <div class="about-img-overlay"></div>
                    </div>
                    <!-- Floating stats card -->
                    <div class="about-stat-card">
                        <div class="about-stat-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                        <div class="about-stat-info">
                            <span class="about-stat-number">10.000+</span>
                            <span class="about-stat-label">Mustahiq Terbantu</span>
                        </div>
                    </div>
                    <!-- Floating badge -->
                    <div class="about-trust-badge">
                        <i class="fa-solid fa-certificate"></i>
                        <span>Terpercaya Sejak 2015</span>
                    </div>
                </div>

                <!-- Content Side -->
                <div class="about-content reveal-up">
                    <div class="section-badge"><i class="fa-solid fa-handshake-angle"></i> Tentang Kami</div>
                    <h2>Mengapa Mempercayakan Zakat Anda Kepada <span>LAZIS PLN Batam?</span></h2>
                    <p>Kami hadir sebagai lembaga amil zakat profesional yang berkomitmen penuh untuk mengelola dana umat secara transparan, tepat sasaran, dan berdampak luas bagi kesejahteraan masyarakat Batam dan sekitarnya.</p>

                    <div class="about-features">
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <div class="feature-text">
                                <strong>Legal &amp; Terdaftar Resmi di Kemenag</strong>
                                <span>Beroperasi resmi dengan izin penuh dari pemerintah</span>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                            <div class="feature-text">
                                <strong>Laporan Keuangan Transparan &amp; Diaudit</strong>
                                <span>Setiap rupiah tercatat dan dapat dipertanggungjawabkan</span>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fa-solid fa-bullseye"></i></div>
                            <div class="feature-text">
                                <strong>Program Pemberdayaan Tepat Sasaran</strong>
                                <span>Distribusi zakat langsung ke mustahiq yang membutuhkan</span>
                            </div>
                        </div>
                    </div>

                    <!-- TOMBOL KENALI KAMI - menggunakan class khusus agar selalu terlihat -->
                    <a href="/tentang" class="btn-about-cta">Kenali Kami Lebih Dekat <i class="fa-solid fa-arrow-right btn-arrow-icon"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. PROGRAMS SECTION -->
    <section class="programs-section" id="program">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-hands-holding-heart"></i> Pilar Kebaikan Utama</div>
                <h2>Pemberdayaan Umat <span>Berkelanjutan</span></h2>
                <p>Setiap rupiah zakat dan infaq yang Anda amanahkan dikelola secara transparan ke dalam pilar strategis untuk kemandirian umat.</p>
            </div>
            <div class="programs-grid">
                <div class="program-card reveal-scale">
                    <div class="program-img-wrap">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=600&q=80" alt="Pendidikan">
                        <span class="program-badge">Pendidikan</span>
                    </div>
                    <div class="program-body">
                        <h3>Bright Smart (Beasiswa Dhuafa)</h3>
                        <p>Bantuan beasiswa pendidikan penuh dan perlengkapan sekolah bagi anak-anak yatim serta dhuafa berprestasi di Batam.</p>
                        <a href="/program/pendidikan" class="btn-card">Pelajari Program</a>
                    </div>
                </div>
                <div class="program-card reveal-scale delay-100">
                    <div class="program-img-wrap">
                        <img src="https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&w=600&q=80" alt="Kesehatan">
                        <span class="program-badge">Kesehatan</span>
                    </div>
                    <div class="program-body">
                        <h3>Bright Health (Layanan Medis)</h3>
                        <p>Fasilitas pengobatan gratis bagi kaum dhuafa serta layanan ambulans siaga 24 jam untuk pulau-pulau hinterland.</p>
                        <a href="/program/kesehatan" class="btn-card">Pelajari Program</a>
                    </div>
                </div>
                <div class="program-card reveal-scale delay-200">
                    <div class="program-img-wrap">
                        <img src="https://images.unsplash.com/photo-1556740738-b6a63e27c4df?auto=format&fit=crop&w=600&q=80" alt="Ekonomi">
                        <span class="program-badge">Ekonomi</span>
                    </div>
                    <div class="program-body">
                        <h3>Bright Empower (Modal UMKM)</h3>
                        <p>Pemberdayaan ekonomi umat melalui bantuan modal usaha produktif dan pendampingan intensif bagi mustahik.</p>
                        <a href="/program/ekonomi" class="btn-card">Pelajari Program</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. INTERACTIVE ZAKAT CALCULATOR WIDGET -->
    <section class="zakat-calc-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-calculator"></i> Simulasi Zakat</div>
                <h2>Kalkulator Zakat <span>Penghasilan</span></h2>
                <p>Hitung kewajiban zakat penghasilan Anda dengan mudah dan transparan sesuai standar syariah.</p>
            </div>
            <div class="calc-container reveal-up">
                <div class="calc-form-group">
                    <label for="monthlyIncome">Masukkan Total Pendapatan / Gaji Per Bulan:</label>
                    <div class="calc-input-wrap">
                        <span class="calc-currency">Rp</span>
                        <input type="text"
                               inputmode="numeric"
                               id="monthlyIncome"
                               class="calc-input"
                               placeholder="Contoh: 12000000"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                </div>
                <button type="button" class="btn-calc" onclick="calculateZakat()">Hitung Zakat Sekarang</button>
                <div id="zakatResult" class="calc-result-box" style="display: none;"></div>
            </div>
        </div>
    </section>

    <!-- 8. CALL TO ACTION BANNER -->
    <section class="cta-banner-wrapper">
        <div class="container">
            <div class="cta-banner reveal-up">
                <div class="cta-content">
                    <h2>Sudahkah Anda Menunaikan Zakat Bulan Ini?</h2>
                    <p>Bersihkan harta, raih keberkahan berlipat ganda. Sedikit dari yang kita miliki, bisa jadi senyuman besar bagi mereka yang membutuhkan. Mari salurkan zakat Anda bersama LAZIS PLN Batam sekarang juga.</p>
                    <a href="/donasi" class="btn-cta-large">
                        <i class="fa-solid fa-wallet"></i> Bayar Zakat Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. BERITA TERBARU -->
    <section class="news-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-regular fa-newspaper"></i> Kabar Penyaluran</div>
                <h2>Berita &amp; Artikel <span>Terbaru</span></h2>
                <p>Ikuti terus update terkini mengenai penyaluran dana zakat, infaq, dan sedekah Anda kepada para mustahik.</p>
            </div>
            <div class="programs-grid">
                <div class="program-card reveal-scale">
                    <div class="program-img-wrap">
                        <img src="https://images.unsplash.com/photo-1594708767771-a7502209ff51?auto=format&fit=crop&w=600&q=80" alt="Sembako">
                    </div>
                    <div class="program-body">
                        <div class="news-meta"><i class="fa-regular fa-calendar-days"></i> 15 Okt 2023 &bull; Berita Penyaluran</div>
                        <h3>Distribusi 500 Paket Sembako untuk Warga Pulau Kasu</h3>
                        <p>LAZIS PLN Batam kembali menyalurkan ratusan paket sembako untuk membantu kebutuhan harian warga pesisir.</p>
                        <a href="/berita" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>
                <div class="program-card reveal-scale delay-100">
                    <div class="program-img-wrap">
                        <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=600&q=80" alt="Beasiswa">
                    </div>
                    <div class="program-body">
                        <div class="news-meta"><i class="fa-regular fa-calendar-days"></i> 02 Okt 2023 &bull; Program Pendidikan</div>
                        <h3>Penyerahan Beasiswa Prestasi Kepada 150 Anak Yatim</h3>
                        <p>Dukungan pendidikan terus mengalir. Hari ini LAZIS PLN Batam meresmikan program beasiswa dhuafa periode 2023.</p>
                        <a href="/berita" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>
                <div class="program-card reveal-scale delay-200">
                    <div class="program-img-wrap">
                        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=600&q=80" alt="Klinik">
                    </div>
                    <div class="program-body">
                        <div class="news-meta"><i class="fa-regular fa-calendar-days"></i> 28 Sep 2023 &bull; Program Kesehatan</div>
                        <h3>Peresmian Layanan Ambulans Gratis Siaga 24 Jam</h3>
                        <p>Fasilitas baru berupa ambulans gratis kini siap melayani masyarakat Batam yang membutuhkan respon medis darurat.</p>
                        <a href="/berita" class="btn-card">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. FAQ -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-circle-question"></i> Informasi &amp; Bantuan</div>
                <h2>Pertanyaan yang Sering <span>Diajukan (FAQ)</span></h2>
                <p>Temukan jawaban seputar prosedur penyaluran, perhitungan zakat, dan transparansi lembaga.</p>
            </div>
            <div class="faq-container reveal-up">
                <div class="faq-item">
                    <button class="faq-question"><span>Bagaimana cara menghitung zakat penghasilan (profesi)?</span> <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="faq-answer">Zakat penghasilan dikeluarkan sebesar 2,5% dari total pendapatan kotor atau bersih setiap bulan, apabila total pendapatan dalam 1 tahun telah mencapai nishab (setara dengan nilai 85 gram emas).</div>
                </div>
                <div class="faq-item">
                    <button class="faq-question"><span>Apakah LAZIS PLN Batam sudah berbadan hukum resmi?</span> <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="faq-answer">Ya, LAZIS PLN Batam merupakan lembaga amil zakat resmi yang beroperasi di bawah naungan PT PLN (Persero) Unit Pelaksana Batam serta terdaftar secara legal untuk mengumpulkan dan menyalurkan dana Zakat, Infaq, dan Sedekah (ZIS).</div>
                </div>
                <div class="faq-item">
                    <button class="faq-question"><span>Bagaimana saya bisa mendapatkan laporan penyaluran dana?</span> <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="faq-answer">Kami menerbitkan laporan berkala setiap bulan dan tahun yang telah melalui proses audit keuangan independen demi menjaga prinsip transparansi dan akuntabilitas kepada seluruh muzakki.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-question"><span>Apakah bisa menyalurkan infaq atau sedekah tanpa minimal nominal?</span> <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="faq-answer">Tentu saja! Tidak ada batasan minimal nominal untuk infaq dan sedekah. Berapapun yang Anda salurkan sangat berarti untuk membantu meringankan beban saudara-saudara kita yang membutuhkan.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. BANKS SECTION -->
    <section class="banks-section" id="rekening">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-building-columns"></i> Transaksi Amanah</div>
                <h2>Rekening Penyaluran <span>Zakat, Infaq, dan Sedekah (ZIS) Resmi</span></h2>
                <p>Salurkan zakat, infaq, dan sedekah Anda melalui rekening resmi lembaga terpercaya atas nama LAZIS PLN Batam.</p>
            </div>
            <div class="banks-grid">
                <!-- BSI -->
                <div class="bank-card reveal-up">
                    <div>
                        <div class="bank-header-wrap">
                            <div class="bank-logo-box">
                                <svg width="100%" height="100%" viewBox="0 0 300 120" xmlns="http://www.w3.org/2000/svg">
                                    <text x="10" y="90" font-family="Arial, sans-serif" font-weight="900" font-size="90" fill="#00A39D" letter-spacing="-5">BSI</text>
                                    <path d="M180,20 L190,40 L210,30 L200,50 L220,60 L200,70 L210,90 L190,80 L170,90 L180,70 L160,60 L180,50 Z" fill="#F37021"/>
                                </svg>
                            </div>
                            <span class="bank-name">Bank Syariah Indonesia (BSI)</span>
                        </div>
                        <div class="bank-acc-num">771 223 4567</div>
                        <div class="bank-holder">a.n. LAZIS PLN Batam (Zakat)</div>
                    </div>
                    <button class="btn-copy" onclick="alert('Nomor rekening berhasil disalin!')"><i class="fa-regular fa-copy"></i> Salin No. Rekening</button>
                </div>
                <!-- Bank Riau Kepri Syariah -->
                <div class="bank-card reveal-up delay-100">
                    <div>
                        <div class="bank-header-wrap">
                            <div class="bank-logo-box">
                                <svg width="100%" height="100%" viewBox="0 0 300 120" xmlns="http://www.w3.org/2000/svg">
                                    <g transform="translate(10, 10)">
                                        <path d="M40,0 C40,0 20,40 0,50 C20,50 40,0 40,0 Z" fill="#FDB813"/>
                                        <path d="M35,20 C35,20 15,60 0,70 C15,70 35,20 35,20 Z" fill="#ED1C24"/>
                                        <path d="M0,80 Q 25,85 50,80 Q 25,82 0,80 Z" fill="#00A651"/>
                                    </g>
                                    <text x="65" y="60" font-family="Arial, sans-serif" font-weight="900" font-size="55" fill="#ED1C24" letter-spacing="-3">BRK</text>
                                    <text x="65" y="95" font-family="Arial, sans-serif" font-weight="bold" font-size="30" fill="#231F20">Syariah</text>
                                </svg>
                            </div>
                            <span class="bank-name">Bank Riau Kepri Syariah</span>
                        </div>
                        <div class="bank-acc-num">106 20 88990</div>
                        <div class="bank-holder">a.n. LAZIS PLN BATAM (Infaq)</div>
                    </div>
                    <button class="btn-copy" onclick="alert('Nomor rekening berhasil disalin!')"><i class="fa-regular fa-copy"></i> Salin No. Rekening</button>
                </div>
                <!-- Bank Muamalat -->
                <div class="bank-card reveal-up delay-200">
                    <div>
                        <div class="bank-header-wrap">
                            <div class="bank-logo-box">
                                <svg width="100%" height="100%" viewBox="0 0 300 120" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0" y="20" width="40" height="40" rx="8" fill="#4B2C70" />
                                    <text x="10" y="48" font-family="Arial, sans-serif" font-weight="900" font-size="30" fill="#FFF">M</text>
                                    <text x="50" y="55" font-family="Times New Roman, serif" font-weight="bold" font-style="italic" font-size="40" fill="#4B2C70">Bank</text>
                                    <text x="50" y="95" font-family="Arial, sans-serif" font-weight="900" font-size="40" fill="#4B2C70" letter-spacing="-1">Muamalat</text>
                                </svg>
                            </div>
                            <span class="bank-name">Bank Muamalat</span>
                        </div>
                        <div class="bank-acc-num">411 008 7654</div>
                        <div class="bank-holder">a.n. LAZIS PLN Batam (Sedekah)</div>
                    </div>
                    <button class="btn-copy" onclick="alert('Nomor rekening berhasil disalin!')"><i class="fa-regular fa-copy"></i> Salin No. Rekening</button>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-rich">
        <div class="container">
            <div class="footer-bottom">
                &copy; {{ date('Y') }} LAZIS PLN BATAM. All Rights Reserved. Professional &amp; Trusted Zakat Institution.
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
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -50px 0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal-up, .reveal-scale').forEach((el) => {
                observer.observe(el);
            });

            document.querySelectorAll('.faq-question').forEach(button => {
                button.addEventListener('click', () => {
                    const item = button.parentElement;
                    const isActive = item.classList.contains('active');

                    document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('active'));

                    if (!isActive) {
                        item.classList.add('active');
                    }
                });
            });
        });

        function calculateZakat() {
            const income = parseFloat(document.getElementById('monthlyIncome').value) || 0;
            const resultBox = document.getElementById('zakatResult');
            const monthlyNishab = 10270000;

            resultBox.style.display = 'block';

            if (income <= 0) {
                resultBox.innerHTML = `Silakan masukkan nominal pendapatan yang valid.`;
                return;
            }

            if (income >= monthlyNishab) {
                const zakatAmount = income * 0.025;
                resultBox.innerHTML = `Pendapatan Anda telah mencapai nishab.<br>Zakat penghasilan yang sebaiknya dikeluarkan per bulan adalah: <strong>Rp ${zakatAmount.toLocaleString('id-ID')}</strong>`;
            } else {
                resultBox.innerHTML = `Pendapatan bulanan Anda belum mencapai nishab bulanan (&plusmn; Rp 10.270.000).<br>Namun, Anda tetap sangat dianjurkan untuk menunaikan <strong>Infaq dan Sedekah</strong> terbaik Anda!`;
            }
        }

        // Live Ticker Data Fetching
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Fetch Prayer Times (Jadwal Sholat) - Batam
            fetch('https://api.aladhan.com/v1/timingsByCity?city=Batam&country=Indonesia')
                .then(response => response.json())
                .then(data => {
                    if(data && data.data && data.data.timings) {
                        const timings = data.data.timings;
                        const sholatText = `<strong>Waktu Sholat Batam:</strong> Subuh ${timings.Fajr} &bull; Dzuhur ${timings.Dhuhr} &bull; Ashar ${timings.Asr} &bull; Maghrib ${timings.Maghrib} &bull; Isya ${timings.Isha}`;
                        document.getElementById('sholat-ticker-1').innerHTML = sholatText;
                        document.getElementById('sholat-ticker-2').innerHTML = sholatText;
                    }
                })
                .catch(error => console.error("Error fetching prayer times:", error));

            // 2. Simulate Real-time Daily Gold & Silver Prices 
            // In a real production app, this would come from a backend API, but here we generate a deterministic pseudo-random price based on today's date to make it change per day.
            const today = new Date();
            const seed = today.getFullYear() * 10000 + (today.getMonth() + 1) * 100 + today.getDate();
            
            // Random function based on seed
            function pseudoRandom(seed) {
                var x = Math.sin(seed++) * 10000;
                return x - Math.floor(x);
            }

            // Base price and daily fluctuation
            const baseEmas = 1450000; // 1,450,000 IDR
            const basePerak = 15000;  // 15,000 IDR
            
            // Generate daily fluctuation between -1.5% and +1.5%
            const fluctuationEmas = pseudoRandom(seed) * 0.03 - 0.015;
            const fluctuationPerak = pseudoRandom(seed + 1) * 0.04 - 0.02; // Slightly more volatile

            const todayEmas = Math.round(baseEmas * (1 + fluctuationEmas) / 1000) * 1000; // Round to nearest 1000
            const todayPerak = Math.round(basePerak * (1 + fluctuationPerak) / 100) * 100; // Round to nearest 100

            const formatCurrency = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val);

            const emasText = `<strong>Harga Emas Zakat:</strong> ${formatCurrency(todayEmas)} / gram`;
            const perakText = `<strong>Harga Perak Zakat:</strong> ${formatCurrency(todayPerak)} / gram`;

            document.getElementById('emas-ticker-1').innerHTML = emasText;
            document.getElementById('emas-ticker-2').innerHTML = emasText;
            
            document.getElementById('perak-ticker-1').innerHTML = perakText;
            document.getElementById('perak-ticker-2').innerHTML = perakText;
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

