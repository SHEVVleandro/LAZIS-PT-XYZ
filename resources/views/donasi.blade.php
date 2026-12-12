<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi & Rekening - LAZIS PLN Batam</title>
    <meta name="description" content="Donasikan zakat, infaq, dan sedekah Anda melalui LAZIS PLN Batam. Tersedia berbagai rekening bank dan QRIS untuk kemudahan Anda.">

    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v=32">
    <link rel="stylesheet" href="{{ asset('css/donasi.css') }}?v={{ time() }}">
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

    <script>
        window.addEventListener('load', function() {
            var preloader = document.getElementById('preloader');
            if (preloader) preloader.style.display = 'none';
        });
        (function() {
            var isInternal = document.referrer.includes(window.location.hostname);
            var isReload = performance.navigation.type === 1;
            if (isInternal && !isReload) {
                var preloader = document.getElementById('preloader');
                if (preloader) preloader.style.display = 'none';
            }
        })();
    </script>

    <!-- NAVBAR -->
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
                    <a href="/donasi" style="color: var(--pln-aqua-light);">Donasi</a>
                <a href="/kontak">Kontak</a>
                </nav>
                <button class="pln-mobile-toggle" id="mobileToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="pln-nav-right">
                    <a href="/donasi" class="btn-donate-nav" style="background:linear-gradient(135deg,#00b4d8,#0077b6);"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
                </div>
            </div>
        </div>

        <!-- ============================================================
             HERO SECTION - DONASI (Standard Theme)
             ============================================================ -->
        <section class="pln-style-hero hero-donasi">
            <img src="{{ asset('images/plnbatam.jpeg') }}" alt="Donasi Zakat" class="hero-bg-img">
            <div class="hero-dark-overlay"></div>
            <div id="globalParticles" class="global-particles"></div>

            <!-- Floating Badges -->
            <div class="donasi-float-badge donasi-badge-left">
                <i class="fa-solid fa-hand-holding-dollar"></i>
                <div>
                    <strong>Transparan</strong>
                    <small>Laporan Audit WTP</small>
                </div>
            </div>
            <div class="donasi-float-badge donasi-badge-right">
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>Amanah</strong>
                    <small>Terdaftar Kemenag</small>
                </div>
            </div>

            <div class="container pln-hero-body hero-body-donasi">
                <div class="donasi-hero-layout">

                    <!-- Hero Info Left Aligned -->
                    <div class="pln-hero-content-box reveal-up hero-box-donasi">
                        <div class="pln-hero-tag tag-donasi"><i class="fa-solid fa-hand-holding-heart"></i> DONASI & REKENING ZAKAT</div>
                        <h1 class="pln-hero-title title-donasi">Setiap Rupiah Anda <br><span>Membangun Harapan</span></h1>
                        <p class="pln-hero-desc desc-donasi">Kepercayaan Anda adalah amanah bagi kami. Setiap donasi yang diberikan akan disalurkan secara transparan kepada mustahiq yang benar-benar membutuhkan di Kepulauan Riau.</p>

                        <div class="donasi-hero-stats">
                            <div class="stat-item-donasi">
                                <strong>Rp 14,8M</strong>
                                <span>Total Tersalurkan</span>
                            </div>
                            <div class="stat-divider-donasi"></div>
                            <div class="stat-item-donasi">
                                <strong>1.200+</strong>
                                <span>Penerima Manfaat</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Donasi Cepat Card -->
                    <div class="reveal-up quick-card-wrapper">
                        <div class="donasi-quick-card">
                            <div class="donasi-quick-header">
                                <div class="donasi-quick-title"><i class="fa-solid fa-heart"></i> Donasi Cepat</div>
                                <div class="donasi-quick-subtitle">Pilih program & nominal donasi Anda</div>
                            </div>

                            <!-- Program Tabs -->
                            <div class="donasi-program-tabs">
                                <button class="donasi-prog-tab active" onclick="selectProgram(this,'Zakat Maal')">Zakat Maal</button>
                                <button class="donasi-prog-tab" onclick="selectProgram(this,'Infaq')">Infaq</button>
                                <button class="donasi-prog-tab" onclick="selectProgram(this,'Sedekah')">Sedekah</button>
                                <button class="donasi-prog-tab" onclick="selectProgram(this,'Pendidikan')">Pendidikan</button>
                                <button class="donasi-prog-tab" onclick="selectProgram(this,'Kesehatan')">Kesehatan</button>
                            </div>

                            <!-- Amount Presets -->
                            <label class="donasi-amount-label">Pilih Nominal</label>
                            <div class="donasi-presets">
                                <button class="donasi-preset-btn" onclick="setAmount(this, 50000)">Rp 50rb</button>
                                <button class="donasi-preset-btn" onclick="setAmount(this, 100000)">Rp 100rb</button>
                                <button class="donasi-preset-btn" onclick="setAmount(this, 250000)">Rp 250rb</button>
                                <button class="donasi-preset-btn" onclick="setAmount(this, 500000)">Rp 500rb</button>
                                <button class="donasi-preset-btn" onclick="setAmount(this, 1000000)">Rp 1 Juta</button>
                                <button class="donasi-preset-btn" onclick="setAmount(this, 0)">Lainnya</button>
                            </div>

                            <!-- Custom Amount -->
                            <div class="donasi-custom-wrap">
                                <span class="donasi-custom-currency">Rp</span>
                                <input type="text" id="donasiAmount" class="donasi-custom-input" placeholder="Atau masukkan nominal lain..." oninput="formatDonasiInput(this)">
                            </div>

                            <!-- Action -->
                            <button class="btn-primary donasi-submit-btn" onclick="submitDonasi()">
                                <i class="fa-solid fa-heart"></i> Donasikan Sekarang
                            </button>
                            <div class="donasi-secure-badge">
                                <i class="fa-solid fa-shield-halved" style="color:#10b981;"></i> Transaksi aman &amp; tersertifikasi BAZNAS
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div><!-- /hero-header-container -->

    <!-- ============================================================
         CARA DONASI SECTION - Redesigned
         ============================================================ -->
    <section class="cara-donasi-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-route"></i> 4 Langkah Mudah</div>
                <h2>Cara <span>Berdonasi</span></h2>
                <p>Pilih metode yang paling nyaman untuk Anda — cepat, aman, dan terpercaya</p>
            </div>

            <div class="cara-donasi-grid">
                <div class="cara-donasi-card reveal-up">
                    <div class="cara-donasi-step-line"></div>
                    <span class="cara-donasi-num">01</span>
                    <div class="cara-donasi-icon cara-icon-1">
                        <i class="fa-solid fa-mobile-screen"></i>
                    </div>
                    <h4>Scan QRIS</h4>
                    <p>Buka e-wallet favorit Anda dan scan QR Code resmi LAZIS PLN Batam</p>
                    <div class="cara-donasi-tag cara-tag-1">Tercepat</div>
                </div>
                <div class="cara-donasi-card reveal-up delay-100">
                    <div class="cara-donasi-step-line"></div>
                    <span class="cara-donasi-num">02</span>
                    <div class="cara-donasi-icon cara-icon-2">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <h4>Transfer Bank</h4>
                    <p>Pilih rekening bank yang tersedia di bawah dan konfirmasi ke tim kami via WhatsApp</p>
                    <div class="cara-donasi-tag cara-tag-2">5 Bank Tersedia</div>
                </div>
                <div class="cara-donasi-card reveal-up delay-200">
                    <div class="cara-donasi-step-line"></div>
                    <span class="cara-donasi-num">03</span>
                    <div class="cara-donasi-icon cara-icon-3">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <h4>Via WhatsApp</h4>
                    <p>Hubungi tim kami langsung via WhatsApp untuk donasi tunai atau kebutuhan khusus</p>
                    <div class="cara-donasi-tag cara-tag-3">Langsung Respon</div>
                </div>
                <div class="cara-donasi-card reveal-up delay-300">
                    <div class="cara-donasi-step-line"></div>
                    <span class="cara-donasi-num">04</span>
                    <div class="cara-donasi-icon cara-icon-4">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <h4>Terima Bukti Donasi</h4>
                    <p>Anda mendapatkan bukti donasi resmi & laporan penyaluran yang transparan dan akuntabel</p>
                    <div class="cara-donasi-tag cara-tag-4">Laporan Transparan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         REKENING SECTION
         ============================================================ -->
    <section class="rekening-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-building-columns"></i> Rekening Resmi</div>
                <h2>Rekening <span>Donasi</span></h2>
                <p>Pastikan transfer ke rekening resmi LAZIS PLN Batam di bawah ini. Klik nomor rekening untuk menyalin.</p>
            </div>

            <div class="rekening-grid">

                <!-- Bank BRI -->
                <div class="rekening-card reveal-up" style="--card-accent:#00529C;">
                    <div class="rekening-bank-logo" style="background: transparent; color:#00529C;">
                        <!-- BRI SVG Logo -->
                        <svg viewBox="0 0 1024 1024" style="height:32px;" xmlns="http://www.w3.org/2000/svg"><path fill="#00529C" d="M375.467 256h-119.467v512h119.467c94.314 0 170.667-76.353 170.667-170.667v-170.667c0-94.314-76.353-170.667-170.667-170.667z m-34.133 426.667h-34.133v-341.334h34.133c47.157 0 85.333 38.176 85.333 85.333v170.667c0 47.157-38.176 85.334-85.333 85.334zM597.333 768h119.467c62.695 0 113.882-50.686 114.331-113.313l.002-385.354h-85.333v385.354c0 15.719-12.614 28.313-28.999 28.313h-119.468v85.333zM768 256h85.333v85.333h-85.333v-85.333zM256 768h-85.333v-512h85.333v512z"/></svg>
                    </div>
                    <div class="rekening-bank-name">Bank BRI</div>
                    <div class="rekening-type" style="background:rgba(0,82,156,0.1);color:#00529C;"><i class="fa-solid fa-circle-dot"></i> Zakat, Infaq & Sedekah</div>
                    <div class="rekening-divider"></div>
                    <div class="rekening-field">
                        <div class="rekening-field-label">Atas Nama</div>
                        <div class="rekening-field-value">LAZIS PLN Batam</div>
                    </div>
                    <div class="rekening-nomor-wrap" onclick="copyRekening('1234-5678-9012', 'Bank BRI')">
                        <span class="rekening-nomor-num">1234-5678-9012</span>
                        <button class="btn-copy-rekening" style="--card-accent:#00529C;--logo-bg:rgba(0,82,156,0.1);">
                            <i class="fa-regular fa-copy"></i> Salin
                        </button>
                    </div>
                </div>

                <!-- Bank Mandiri -->
                <div class="rekening-card reveal-up delay-100" style="--card-accent:#002A54;">
                    <div class="rekening-bank-logo" style="background: transparent; color:#F2A123;">
                        <!-- Mandiri Logo representation -->
                        <svg viewBox="0 0 200 60" style="height:32px;" xmlns="http://www.w3.org/2000/svg">
                            <rect width="200" height="60" fill="transparent"/>
                            <path d="M20,10 L30,40 L40,10 Z" fill="#F2A123"/>
                            <path d="M15,20 L30,50 L45,20 Z" fill="#002A54"/>
                            <text x="60" y="40" font-family="Arial" font-weight="900" font-size="28" fill="#002A54" letter-spacing="-1">mandiri</text>
                        </svg>
                    </div>
                    <div class="rekening-bank-name">Bank Mandiri</div>
                    <div class="rekening-type" style="background:rgba(0,42,84,0.1);color:#002A54;"><i class="fa-solid fa-circle-dot"></i> Zakat, Infaq & Sedekah</div>
                    <div class="rekening-divider"></div>
                    <div class="rekening-field">
                        <div class="rekening-field-label">Atas Nama</div>
                        <div class="rekening-field-value">LAZIS PLN Batam</div>
                    </div>
                    <div class="rekening-nomor-wrap" onclick="copyRekening('1090-0923-4567-890', 'Bank Mandiri')">
                        <span class="rekening-nomor-num">1090-0923-4567</span>
                        <button class="btn-copy-rekening" style="--card-accent:#002A54;--logo-bg:rgba(0,42,84,0.1);">
                            <i class="fa-regular fa-copy"></i> Salin
                        </button>
                    </div>
                </div>

                <!-- Bank BSI -->
                <div class="rekening-card reveal-up delay-200" style="--card-accent:#00A39D;">
                    <div class="rekening-bank-logo" style="background: transparent; color:#00A39D;">
                        <!-- BSI representation -->
                        <svg viewBox="0 0 200 60" style="height:32px;" xmlns="http://www.w3.org/2000/svg">
                            <text x="10" y="42" font-family="Arial" font-weight="900" font-size="34" fill="#00A39D" letter-spacing="-2">BSI</text>
                        </svg>
                    </div>
                    <div class="rekening-bank-name">Bank BSI</div>
                    <div class="rekening-type" style="background:rgba(0,163,157,0.1);color:#00A39D;"><i class="fa-solid fa-circle-dot"></i> Zakat, Infaq & Sedekah</div>
                    <div class="rekening-divider"></div>
                    <div class="rekening-field">
                        <div class="rekening-field-label">Atas Nama</div>
                        <div class="rekening-field-value">LAZIS PLN Batam</div>
                    </div>
                    <div class="rekening-nomor-wrap" onclick="copyRekening('7123-456-789', 'Bank BSI')">
                        <span class="rekening-nomor-num">7123-456-789</span>
                        <button class="btn-copy-rekening" style="--card-accent:#10b981;--logo-bg:rgba(16,185,129,0.1);">
                            <i class="fa-regular fa-copy"></i> Salin
                        </button>
                    </div>
                </div>

                <!-- Bank BNI -->
                <div class="rekening-card reveal-up delay-100" style="--card-accent:#E75425;">
                    <div class="rekening-bank-logo" style="background: transparent; color:#E75425;">
                        <!-- BNI representation -->
                        <svg viewBox="0 0 200 60" style="height:32px;" xmlns="http://www.w3.org/2000/svg">
                            <text x="10" y="42" font-family="Arial" font-weight="900" font-size="34" fill="#005E6A" letter-spacing="-1">BNI</text>
                            <text x="75" y="42" font-family="Arial" font-style="italic" font-weight="900" font-size="34" fill="#E75425" letter-spacing="-2">46</text>
                        </svg>
                    </div>
                    <div class="rekening-bank-name">Bank BNI</div>
                    <div class="rekening-type" style="background:rgba(231,84,37,0.1);color:#E75425;"><i class="fa-solid fa-circle-dot"></i> Infaq & Sedekah</div>
                    <div class="rekening-divider"></div>
                    <div class="rekening-field">
                        <div class="rekening-field-label">Atas Nama</div>
                        <div class="rekening-field-value">LAZIS PLN Batam</div>
                    </div>
                    <div class="rekening-nomor-wrap" onclick="copyRekening('0987-6543-210', 'Bank BNI')">
                        <span class="rekening-nomor-num">0987-6543-210</span>
                        <button class="btn-copy-rekening" style="--card-accent:#E75425;--logo-bg:rgba(231,84,37,0.1);">
                            <i class="fa-regular fa-copy"></i> Salin
                        </button>
                    </div>
                </div>

                <!-- Bank BCA -->
                <div class="rekening-card reveal-up delay-200" style="--card-accent:#00349A;">
                    <div class="rekening-bank-logo" style="background: transparent; color:#00349A;">
                        <!-- BCA representation -->
                        <svg viewBox="0 0 200 60" style="height:32px;" xmlns="http://www.w3.org/2000/svg">
                            <text x="10" y="42" font-family="Arial" font-style="italic" font-weight="900" font-size="36" fill="#00349A" letter-spacing="-1">BCA</text>
                        </svg>
                    </div>
                    <div class="rekening-bank-name">Bank BCA</div>
                    <div class="rekening-type" style="background:rgba(0,52,154,0.1);color:#00349A;"><i class="fa-solid fa-circle-dot"></i> Infaq & Sedekah</div>
                    <div class="rekening-divider"></div>
                    <div class="rekening-field">
                        <div class="rekening-field-label">Atas Nama</div>
                        <div class="rekening-field-value">LAZIS PLN Batam</div>
                    </div>
                    <div class="rekening-nomor-wrap" onclick="copyRekening('1234-5678-90', 'Bank BCA')">
                        <span class="rekening-nomor-num">1234-5678-90</span>
                        <button class="btn-copy-rekening" style="--card-accent:#0077b6;--logo-bg:rgba(0,119,182,0.1);">
                            <i class="fa-regular fa-copy"></i> Salin
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Card -->
                <div class="rekening-card reveal-up delay-300 rekening-card-konfirmasi">
                    <div class="rekening-bank-logo"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="rekening-bank-name">Konfirmasi Donasi</div>
                    <div class="rekening-type"><i class="fa-solid fa-circle-dot"></i> Wajib Setelah Transfer</div>
                    <div class="rekening-divider"></div>
                    <div class="rekening-field">
                        <div class="rekening-field-label">Setelah transfer, harap konfirmasi via</div>
                        <div class="rekening-field-value">Kirim bukti transfer disertai nama & program yang dituju</div>
                    </div>
                    <a href="https://wa.me/628XXXXXXXXX?text=Assalamualaikum%2C%20saya%20ingin%20konfirmasi%20donasi..." target="_blank" class="btn-konfirmasi-wa">
                        <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp Sekarang
                    </a>
                </div>

            </div><!-- /rekening-grid -->
        </div>
    </section>

    <!-- ============================================================
         QRIS SECTION - Seamless dark to footer
         ============================================================ -->
    <section class="qris-section">
        <div class="container">
            <div class="qris-layout">
                <!-- Left: Info -->
                <div class="reveal-up">
                    <div class="qris-badge-top"><i class="fa-solid fa-qrcode"></i> Scan & Bayar</div>
                    <h2 class="qris-heading">Donasi Lebih Mudah<br>dengan <span>QRIS</span></h2>
                    <p class="qris-description">Scan QR Code menggunakan aplikasi dompet digital favorit Anda — GoPay, OVO, Dana, ShopeePay, atau m-banking manapun.</p>
                    <div class="qris-step-list">
                        <div class="qris-step-item"><div class="qris-step-number">1</div> Buka aplikasi dompet digital / m-banking Anda</div>
                        <div class="qris-step-item"><div class="qris-step-number">2</div> Pilih menu "Scan QR" atau "QRIS"</div>
                        <div class="qris-step-item"><div class="qris-step-number">3</div> Arahkan kamera ke QR Code di samping</div>
                        <div class="qris-step-item"><div class="qris-step-number">4</div> Masukkan nominal donasi & konfirmasi pembayaran</div>
                    </div>
                </div>

                <!-- Right: QR Code -->
                <div class="reveal-up delay-200">
                    <div class="qris-card-wrapper">
                        <div class="qris-visual-box">
                            <i class="fa-solid fa-qrcode"></i>
                            <span>Tambahkan QR Code<br>QRIS resmi Anda di sini</span>
                        </div>
                        <div class="qris-official-tag"><i class="fa-solid fa-shield-halved"></i> QRIS Resmi LAZIS PLN Batam</div>
                        <div class="qris-footer-text">Berlaku untuk semua aplikasi pembayaran</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         FOOTER BANNER - seamlessly continues from QRIS dark bg
         ============================================================ -->
    <section class="donasi-footer-banner">
        <div class="container">
            <div class="donasi-footer-inner reveal-up">
                <div class="donasi-footer-icon"><i class="fa-solid fa-hands-holding-heart"></i></div>
                <h2>Bersama Kita Bisa <br>Membuat Perbedaan</h2>
                <p>Setiap donasi Anda adalah investasi kebaikan yang tak ternilai. Mari bersama wujudkan Batam yang lebih berdaya.</p>
                <div class="donasi-footer-btns">
                    <a href="#" class="btn-footer-donasi-white" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
                        <i class="fa-solid fa-heart"></i> Donasi Sekarang
                    </a>
                    <a href="/kalkulator" class="btn-footer-donasi-outline">
                        <i class="fa-solid fa-calculator"></i> Hitung Zakat Dulu
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Copy Toast -->
    <div class="copy-toast" id="copyToast">
        <i class="fa-solid fa-check-circle copy-toast-icon"></i>
        <span id="copyToastText">Nomor rekening berhasil disalin!</span>
    </div>

    <!-- FOOTER -->
    <footer class="footer-rich">
        <div class="container">
            <div class="footer-bottom">
                &copy; {{ date('Y') }} LAZIS PLN Batam. All Rights Reserved. Professional & Trusted Zakat Institution.
            </div>
        </div>
    </footer>

    <!-- ============================================================
         SCRIPTS
         ============================================================ -->
    <script src="{{ asset('js/particles.js') }}"></script>
    <script>
    // ---- Particles ----
    (function() {
        const container = document.getElementById('donasiParticles');
        if (!container) return;
        const colors = ['rgba(0,180,216,0.6)', 'rgba(103,232,249,0.5)', 'rgba(16,185,129,0.4)', 'rgba(255,255,255,0.3)'];
        for (let i = 0; i < 22; i++) {
            const p = document.createElement('div');
            p.className = 'donasi-particle';
            const size = Math.random() * 6 + 3;
            p.style.cssText = `
                width:${size}px;height:${size}px;
                left:${Math.random()*100}%;
                bottom:-${size}px;
                background:${colors[Math.floor(Math.random()*colors.length)]};
                animation-duration:${Math.random()*12+8}s;
                animation-delay:-${Math.random()*12}s;
            `;
            container.appendChild(p);
        }
    })();

    // ---- Program Tab Select ----
    var selectedProgram = 'Zakat Maal';
    function selectProgram(btn, name) {
        document.querySelectorAll('.donasi-prog-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        selectedProgram = name;
    }

    // ---- Amount Preset ----
    function setAmount(btn, val) {
        document.querySelectorAll('.donasi-preset-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        const input = document.getElementById('donasiAmount');
        if (val > 0) {
            input.value = val.toLocaleString('id-ID');
        } else {
            input.value = '';
            input.focus();
        }
    }

    function formatDonasiInput(el) {
        let v = el.value.replace(/\D/g, '');
        el.value = v ? parseInt(v).toLocaleString('id-ID') : '';
        document.querySelectorAll('.donasi-preset-btn').forEach(b => b.classList.remove('selected'));
    }

    // ---- Submit Donasi ----
    function submitDonasi() {
        const rawVal = document.getElementById('donasiAmount').value.replace(/\./g, '').replace(/,/g, '');
        const amount = parseInt(rawVal) || 0;
        if (amount < 1000) {
            alert('Nominal donasi minimal Rp 1.000');
            return;
        }
        const formatted = amount.toLocaleString('id-ID');
        const msg = encodeURIComponent(`Assalamualaikum, saya ingin berdonasi:\n\nProgram: ${selectedProgram}\nNominal: Rp ${formatted}\n\nMohon informasi rekening / konfirmasi donasi. Terima kasih.`);
        window.open(`https://wa.me/628XXXXXXXXX?text=${msg}`, '_blank');
    }

    // ---- Copy Rekening ----
    function copyRekening(nomor, bank) {
        const clean = nomor.replace(/-/g, '');
        if (navigator.clipboard) {
            navigator.clipboard.writeText(clean);
        } else {
            const ta = document.createElement('textarea');
            ta.value = clean;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }
        const toast = document.getElementById('copyToast');
        document.getElementById('copyToastText').textContent = `Rekening ${bank} (${nomor}) berhasil disalin!`;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // ---- Scroll Reveal ----
    (function() {
        const els = document.querySelectorAll('.reveal-up, .reveal-scale');
        const obs = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('active'); obs.unobserve(e.target); } });
        }, { threshold: 0.1 });
        els.forEach(el => obs.observe(el));
    })();

    // ---- Navbar scroll (Dioptimalkan agar tidak ngelag/frame drop) ----
    let isScrolling = false;
    window.addEventListener('scroll', function() {
        if (!isScrolling) {
            window.requestAnimationFrame(function() {
                const navbarWrapper = document.getElementById('navbarWrapper');
                if (navbarWrapper) {
                    if (window.scrollY > 30) {
                        navbarWrapper.classList.add('scrolled');
                    } else {
                        navbarWrapper.classList.remove('scrolled');
                    }
                }
                isScrolling = false;
            });
            isScrolling = true;
        }
    }, { passive: true });
    </script>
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

