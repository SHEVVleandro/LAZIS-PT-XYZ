<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Zakat - LAZIS PLN BATAM</title>
    <meta name="description" content="Hitung zakat Anda dengan mudah dan akurat. Kalkulator zakat penghasilan, maal, fitrah, emas, dan perak dari LAZIS PLN BATAM.">

    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v=31">
    <link rel="stylesheet" href="{{ asset('css/kalkulator-zakat.css') }}?v=1">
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

    <!-- NAVBAR -->
    <div class="hero-header-container kalk-hero-container">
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
                <a href="/kalkulator" style="color: var(--pln-aqua-light);">Kalkulator Zakat</a>
                <a href="/donasi">Donasi</a>
                <a href="/kontak">Kontak</a>
            </nav>
            <button class="pln-mobile-toggle" id="mobileToggle"><i class="fa-solid fa-bars"></i></button>
            <div class="pln-nav-right">
                <a href="/donasi" class="btn-donate-nav"><i class="fa-solid fa-heart"></i> Donasi Sekarang</a>
            </div>
        </div>
    </div>

        <!-- HERO SECTION KALKULATOR -->
        <section class="pln-style-hero kalk-hero">
            <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1920&q=80" alt="Kalkulator Zakat" class="hero-bg-img">
            <div class="hero-dark-overlay kalk-overlay"></div>
        <div id="globalParticles" class="global-particles"></div>
            <div class="kalk-hero-particles" id="heroParticles"></div>
            <div class="container pln-hero-body">
                <div class="pln-hero-content-box left-align reveal-up">
                    <div class="pln-hero-tag"><i class="fa-solid fa-calculator"></i> KALKULATOR ZAKAT DIGITAL</div>
                    <h1 class="pln-hero-title">Hitung Zakat Anda <span>Dengan Mudah</span></h1>
                    <p class="pln-hero-desc">Gunakan kalkulator zakat kami yang akurat dan sesuai syariat Islam. Hitung zakat penghasilan, maal, fitrah, emas, perak, dan perdagangan dalam satu platform.</p>
                    <div class="hero-buttons-wrap">
                        <a href="#kalkulator-section" class="btn-hero-primary" id="mulaiHitung"><i class="fa-solid fa-calculator"></i> Mulai Hitung Sekarang</a>
                        <a href="#panduan-zakat" class="btn-hero-outline"><i class="fa-solid fa-book-open"></i> Panduan Zakat</a>
                    </div>
                </div>
            </div>
            <!-- Floating Badges -->
            <div class="kalk-float-badge badge-top-right reveal-scale">
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>Sesuai Syariat</strong>
                    <small>Fatwa MUI Terkini</small>
                </div>
            </div>
            <div class="kalk-float-badge badge-bottom-right reveal-scale delay-200">
                <i class="fa-solid fa-coins"></i>
                <div>
                    <strong>Nisab Update</strong>
                    <small>Harga Emas Terkini</small>
                </div>
            </div>
        </section>
    </div>

    <!-- NISHAB INFO BAR - PREMIUM CARD GRID -->
    <section class="nishab-info-bar">
        <div class="container">
            <div class="nishab-section-title reveal-up">
                <div class="nishab-title-badge"><i class="fa-solid fa-chart-line"></i> Data Real-time</div>
                <h2>Parameter <span>Zakat Terkini</span></h2>
                <p>Acuan perhitungan berdasarkan harga emas dan ketentuan BAZNAS yang selalu diperbarui</p>
            </div>
            <div class="nishab-cards-grid">
                <div class="nishab-stat-card reveal-up" style="--card-color: #f59e0b; --card-bg: rgba(245,158,11,0.08);">
                    <div class="nishab-stat-icon"><i class="fa-solid fa-coins"></i></div>
                    <div class="nishab-stat-body">
                        <span class="nishab-stat-label">Harga Emas Saat Ini</span>
                        <strong class="nishab-stat-value" id="goldPriceDisplay">Rp 1.750.000</strong>
                        <small class="nishab-stat-unit">per gram</small>
                    </div>
                    <div class="nishab-stat-glow"></div>
                </div>
                <div class="nishab-stat-card reveal-up delay-100" style="--card-color: #00b4d8; --card-bg: rgba(0,180,216,0.08);">
                    <div class="nishab-stat-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                    <div class="nishab-stat-body">
                        <span class="nishab-stat-label">Nisab Zakat Maal</span>
                        <strong class="nishab-stat-value" id="nishabMaalDisplay">85 gram</strong>
                        <small class="nishab-stat-unit">â‰ˆ Rp 148.750.000</small>
                    </div>
                    <div class="nishab-stat-glow"></div>
                </div>
                <div class="nishab-stat-card reveal-up delay-200" style="--card-color: #10b981; --card-bg: rgba(16,185,129,0.08);">
                    <div class="nishab-stat-icon"><i class="fa-solid fa-percent"></i></div>
                    <div class="nishab-stat-body">
                        <span class="nishab-stat-label">Tarif Zakat Penghasilan</span>
                        <strong class="nishab-stat-value">2,5%</strong>
                        <small class="nishab-stat-unit">dari penghasilan bersih</small>
                    </div>
                    <div class="nishab-stat-glow"></div>
                </div>
                <div class="nishab-stat-card reveal-up delay-300" style="--card-color: #8b5cf6; --card-bg: rgba(139,92,246,0.08);">
                    <div class="nishab-stat-icon"><i class="fa-solid fa-wheat-awn"></i></div>
                    <div class="nishab-stat-body">
                        <span class="nishab-stat-label">Zakat Fitrah</span>
                        <strong class="nishab-stat-value">2,5 Kg</strong>
                        <small class="nishab-stat-unit">beras / 3,5 liter per jiwa</small>
                    </div>
                    <div class="nishab-stat-glow"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN CALCULATOR SECTION -->
    <section class="kalk-main-section" id="kalkulator-section">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-calculator"></i> Kalkulator Interaktif</div>
                <h2>Pilih Jenis <span>Zakat Anda</span></h2>
                <p>Pilih kategori zakat yang ingin Anda hitung, lalu isi form yang tersedia dengan data yang sesuai.</p>
            </div>

            <!-- ZAKAT TYPE TABS -->
            <div class="zakat-tabs-wrapper reveal-up">
                <div class="zakat-tabs-list" id="zakatTabs">
                    <button class="zakat-tab active" data-tab="penghasilan" onclick="switchTab('penghasilan')">
                        <i class="fa-solid fa-briefcase"></i>
                        <span>Penghasilan</span>
                    </button>
                    <button class="zakat-tab" data-tab="maal" onclick="switchTab('maal')">
                        <i class="fa-solid fa-gem"></i>
                        <span>Maal</span>
                    </button>
                    <button class="zakat-tab" data-tab="fitrah" onclick="switchTab('fitrah')">
                        <i class="fa-solid fa-wheat-awn"></i>
                        <span>Fitrah</span>
                    </button>
                    <button class="zakat-tab" data-tab="emas" onclick="switchTab('emas')">
                        <i class="fa-solid fa-coins"></i>
                        <span>Emas & Perak</span>
                    </button>
                    <button class="zakat-tab" data-tab="perdagangan" onclick="switchTab('perdagangan')">
                        <i class="fa-solid fa-store"></i>
                        <span>Perdagangan</span>
                    </button>
                </div>
            </div>

            <!-- CALCULATOR CARDS -->
            <div class="kalk-cards-layout">

                <!-- LEFT: FORM PANEL -->
                <div class="kalk-form-panel reveal-up">
                    <div class="kalk-panel-header">
                        <div class="kalk-panel-icon" id="panelIcon"><i class="fa-solid fa-briefcase"></i></div>
                        <div>
                            <h3 id="panelTitle">Zakat Penghasilan</h3>
                            <p id="panelSubtitle">Zakat atas penghasilan / profesi yang diterima</p>
                        </div>
                    </div>

                    <!-- FORM: PENGHASILAN -->
                    <div class="zakat-form active" id="form-penghasilan">
                        <div class="calc-form-group">
                            <label for="penghasilan_bulanan"><i class="fa-solid fa-money-bill-wave"></i> Penghasilan Bulanan Kotor</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="penghasilan_bulanan" placeholder="Contoh: 10.000.000" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="penghasilan_lain"><i class="fa-solid fa-plus-circle"></i> Penghasilan Lain-lain (Opsional)</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="penghasilan_lain" placeholder="Bonus, tunjangan, dll." onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="hutang_bulanan"><i class="fa-solid fa-minus-circle"></i> Cicilan / Hutang Wajib Bulanan</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="hutang_bulanan" placeholder="KPR, cicilan wajib, dll." onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-info-box">
                            <i class="fa-solid fa-circle-info"></i>
                            <p>Nisab zakat penghasilan setara dengan <strong>85 gram emas</strong>. Jika penghasilan bersih setahun â‰¥ nisab, maka wajib dizakati <strong>2,5%</strong>.</p>
                        </div>
                        <button class="btn-calc-main" onclick="hitungZakatPenghasilan()">
                            <i class="fa-solid fa-calculator"></i> Hitung Zakat Penghasilan
                        </button>
                    </div>

                    <!-- FORM: MAAL -->
                    <div class="zakat-form" id="form-maal">
                        <div class="calc-form-group">
                            <label for="tabungan"><i class="fa-solid fa-vault"></i> Total Tabungan / Deposito</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="tabungan" placeholder="Total saldo tabungan" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="investasi"><i class="fa-solid fa-chart-line"></i> Nilai Investasi (Saham, Reksadana)</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="investasi" placeholder="Nilai portfolio investasi" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="piutang"><i class="fa-solid fa-handshake"></i> Piutang yang Dapat Dikembalikan</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="piutang" placeholder="Piutang yang diharapkan kembali" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="hutang_maal"><i class="fa-solid fa-file-invoice-dollar"></i> Total Hutang yang Jatuh Tempo</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="hutang_maal" placeholder="Hutang yang harus dibayar" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-info-box">
                            <i class="fa-solid fa-circle-info"></i>
                            <p>Zakat maal dihitung dari total harta bersih yang telah mencapai <strong>nisab</strong> dan telah dimiliki selama <strong>1 haul (1 tahun)</strong>.</p>
                        </div>
                        <button class="btn-calc-main" onclick="hitungZakatMaal()">
                            <i class="fa-solid fa-calculator"></i> Hitung Zakat Maal
                        </button>
                    </div>

                    <!-- FORM: FITRAH -->
                    <div class="zakat-form" id="form-fitrah">
                        <div class="calc-form-group">
                            <label for="jumlah_jiwa"><i class="fa-solid fa-users"></i> Jumlah Jiwa yang Ditanggung</label>
                            <div class="calc-input-wrap kalk-input-number">
                                <button class="btn-num-control" onclick="decrementJiwa()"><i class="fa-solid fa-minus"></i></button>
                                <input type="number" class="calc-input calc-input-center" id="jumlah_jiwa" value="1" min="1" max="20" readonly>
                                <button class="btn-num-control" onclick="incrementJiwa()"><i class="fa-solid fa-plus"></i></button>
                            </div>
                            <small class="kalk-hint">Termasuk diri sendiri, istri, dan tanggungan</small>
                        </div>
                        <div class="calc-form-group">
                            <label><i class="fa-solid fa-box"></i> Pilih Jenis Pembayaran</label>
                            <div class="kalk-radio-group">
                                <label class="kalk-radio-card">
                                    <input type="radio" name="fitrah_type" value="beras" checked onchange="updateFitrahType()">
                                    <div class="kalk-radio-content">
                                        <i class="fa-solid fa-wheat-awn"></i>
                                        <strong>Beras</strong>
                                        <small>2,5 Kg/jiwa</small>
                                    </div>
                                </label>
                                <label class="kalk-radio-card">
                                    <input type="radio" name="fitrah_type" value="uang" onchange="updateFitrahType()">
                                    <div class="kalk-radio-content">
                                        <i class="fa-solid fa-money-bill"></i>
                                        <strong>Uang</strong>
                                        <small>Senilai beras</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="calc-form-group" id="harga_beras_group">
                            <label for="harga_beras"><i class="fa-solid fa-tag"></i> Harga Beras per Kg (Setempat)</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="harga_beras" placeholder="Contoh: 15.000" value="15.000" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-info-box">
                            <i class="fa-solid fa-circle-info"></i>
                            <p>Zakat fitrah wajib dikeluarkan sebelum <strong>sholat Idul Fitri</strong> oleh setiap muslim yang mampu, untuk setiap jiwa yang ditanggung.</p>
                        </div>
                        <button class="btn-calc-main" onclick="hitungZakatFitrah()">
                            <i class="fa-solid fa-calculator"></i> Hitung Zakat Fitrah
                        </button>
                    </div>

                    <!-- FORM: EMAS -->
                    <div class="zakat-form" id="form-emas">
                        <div class="calc-form-group">
                            <label><i class="fa-solid fa-coins"></i> Jenis Logam Mulia</label>
                            <div class="kalk-radio-group">
                                <label class="kalk-radio-card">
                                    <input type="radio" name="logam_type" value="emas" checked onchange="updateLogamType()">
                                    <div class="kalk-radio-content">
                                        <i class="fa-solid fa-coins" style="color: #f59e0b;"></i>
                                        <strong>Emas</strong>
                                        <small>Nisab 85 gram</small>
                                    </div>
                                </label>
                                <label class="kalk-radio-card">
                                    <input type="radio" name="logam_type" value="perak" onchange="updateLogamType()">
                                    <div class="kalk-radio-content">
                                        <i class="fa-solid fa-coins" style="color: #94a3b8;"></i>
                                        <strong>Perak</strong>
                                        <small>Nisab 595 gram</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="berat_logam"><i class="fa-solid fa-weight-hanging"></i> Berat Emas/Perak yang Dimiliki (gram)</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">gr</span>
                                <input type="text" inputmode="decimal" class="calc-input" id="berat_logam" placeholder="Contoh: 100" onkeydown="blockNonDigitDecimal(event)" onpaste="handlePasteDecimal(event)" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1')">
                            </div>
                        </div>
                        <div class="calc-form-group" id="harga_logam_group">
                            <label for="harga_logam"><i class="fa-solid fa-tag"></i> Harga <span id="logam_label">Emas</span> per Gram</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="harga_logam" placeholder="Contoh: 1.750.000" value="1.750.000" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-info-box" id="emas_info_box">
                            <i class="fa-solid fa-circle-info"></i>
                            <p>Nisab zakat emas adalah <strong>85 gram</strong> emas murni. Zakat yang dikeluarkan sebesar <strong>2,5%</strong> dari total nilai emas.</p>
                        </div>
                        <button class="btn-calc-main" onclick="hitungZakatEmas()">
                            <i class="fa-solid fa-calculator"></i> Hitung Zakat Logam Mulia
                        </button>
                    </div>

                    <!-- FORM: PERDAGANGAN -->
                    <div class="zakat-form" id="form-perdagangan">
                        <div class="calc-form-group">
                            <label for="nilai_stok"><i class="fa-solid fa-boxes-stacked"></i> Nilai Stok Barang Dagangan</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="nilai_stok" placeholder="Nilai stok saat ini" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="kas_dagang"><i class="fa-solid fa-cash-register"></i> Kas / Uang Tunai Usaha</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="kas_dagang" placeholder="Uang tunai dan di rekening" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="piutang_dagang"><i class="fa-solid fa-file-invoice"></i> Piutang Usaha yang Bisa Ditagih</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="piutang_dagang" placeholder="Piutang yang pasti kembali" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-form-group">
                            <label for="hutang_dagang"><i class="fa-solid fa-receipt"></i> Hutang Usaha yang Jatuh Tempo</label>
                            <div class="calc-input-wrap">
                                <span class="calc-currency">Rp</span>
                                <input type="text" inputmode="numeric" class="calc-input" id="hutang_dagang" placeholder="Kewajiban yang harus dibayar" onkeydown="blockNonDigit(event)" onpaste="handlePasteNumeric(event)" oninput="formatNumber(this)">
                            </div>
                        </div>
                        <div class="calc-info-box">
                            <i class="fa-solid fa-circle-info"></i>
                            <p>Zakat perdagangan = 2,5% Ã— (Stok + Kas + Piutang - Hutang). Dihitung setelah usaha berjalan <strong>minimal 1 tahun</strong> dan melebihi nisab.</p>
                        </div>
                        <button class="btn-calc-main" onclick="hitungZakatPerdagangan()">
                            <i class="fa-solid fa-calculator"></i> Hitung Zakat Perdagangan
                        </button>
                    </div>
                </div>

                <!-- RIGHT: RESULT PANEL -->
                <div class="kalk-result-panel">
                    <!-- DEFAULT STATE -->
                    <div class="kalk-result-default" id="resultDefault">
                        <div class="kalk-result-illustration">
                            <div class="kalk-illus-ring ring-1"></div>
                            <div class="kalk-illus-ring ring-2"></div>
                            <div class="kalk-illus-ring ring-3"></div>
                            <div class="kalk-illus-icon"><i class="fa-solid fa-calculator"></i></div>
                        </div>
                        <h4>Hasil Perhitungan</h4>
                        <p>Isi form di sebelah kiri dan klik tombol <strong>"Hitung Zakat"</strong> untuk melihat hasil perhitungan zakat Anda.</p>
                        <div class="kalk-step-hints">
                            <div class="kalk-step">
                                <span class="step-num">1</span>
                                <span>Pilih jenis zakat</span>
                            </div>
                            <div class="kalk-step">
                                <span class="step-num">2</span>
                                <span>Isi data keuangan</span>
                            </div>
                            <div class="kalk-step">
                                <span class="step-num">3</span>
                                <span>Lihat hasil & bayar</span>
                            </div>
                        </div>
                    </div>

                    <!-- RESULT STATE -->
                    <div class="kalk-result-content" id="resultContent" style="display:none;">
                        <div class="kalk-result-header">
                            <div class="kalk-result-icon-wrap">
                                <i class="fa-solid fa-check-circle" id="resultIcon"></i>
                            </div>
                            <h4 id="resultTitle">Hasil Perhitungan</h4>
                            <p id="resultSubtitle">Zakat Penghasilan</p>
                        </div>

                        <!-- Status Wajib/Tidak Wajib -->
                        <div class="kalk-status-badge" id="resultStatusBadge">
                            <i class="fa-solid fa-circle-check" id="statusIcon"></i>
                            <span id="statusText">Wajib Zakat</span>
                        </div>

                        <!-- Detail Perhitungan -->
                        <div class="kalk-detail-list" id="resultDetailList">
                            <!-- Akan diisi oleh JS -->
                        </div>

                        <!-- Nominal Zakat -->
                        <div class="kalk-result-nominal" id="resultNominal">
                            <div class="nominal-label">Zakat yang Wajib Dibayarkan</div>
                            <div class="nominal-value" id="nominalValue">Rp 0</div>
                            <div class="nominal-sublabel" id="nominalSublabel">per bulan</div>
                        </div>

                        <!-- CTA Buttons -->
                        <div class="kalk-result-actions" id="resultWajibActions">
                            <a href="/rekening" class="btn-bayar-zakat" id="btnBayarZakat">
                                <i class="fa-solid fa-heart"></i> Bayar Zakat Sekarang
                            </a>
                            <button class="btn-reset-calc" onclick="resetKalkulator()">
                                <i class="fa-solid fa-rotate-left"></i> Hitung Ulang
                            </button>
                        </div>

                        <!-- Info box untuk tidak wajib -->
                        <div class="kalk-not-wajib-info" id="resultNotWajib" style="display:none;">
                            <i class="fa-solid fa-circle-info"></i>
                            <p>Harta Anda belum mencapai nisab, sehingga belum wajib zakat. Namun Anda tetap bisa bersedekah dan berinfaq kapan saja.</p>
                            <a href="/donasi" class="btn-sedekah">
                                <i class="fa-solid fa-heart"></i> Sedekah & Infaq
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- PANDUAN ZAKAT -->
    <section class="panduan-section" id="panduan-zakat">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-book-open"></i> Panduan Islami</div>
                <h2>Memahami <span>Jenis-Jenis Zakat</span></h2>
                <p>Pelajari berbagai jenis zakat beserta syarat, nisab, dan cara perhitungannya sesuai syariat Islam.</p>
            </div>

            <div class="panduan-grid">
                <div class="panduan-card reveal-up">
                    <div class="panduan-card-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e40af 100%);">
                        <i class="fa-solid fa-briefcase"></i>
                        <h4>Zakat Penghasilan</h4>
                    </div>
                    <div class="panduan-card-body">
                        <div class="panduan-detail-item">
                            <span class="pd-label">Nisab</span>
                            <span class="pd-value">85 gram emas / tahun</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Kadar</span>
                            <span class="pd-value highlight">2,5%</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Haul</span>
                            <span class="pd-value">Setiap bulan / tahun</span>
                        </div>
                        <p class="panduan-desc">Zakat atas penghasilan profesi yang diterima dari pekerjaan, bisnis, atau jasa yang halal.</p>
                    </div>
                </div>

                <div class="panduan-card reveal-up delay-100">
                    <div class="panduan-card-header" style="background: linear-gradient(135deg, #0f172a 0%, #0077b6 100%);">
                        <i class="fa-solid fa-gem"></i>
                        <h4>Zakat Maal</h4>
                    </div>
                    <div class="panduan-card-body">
                        <div class="panduan-detail-item">
                            <span class="pd-label">Nisab</span>
                            <span class="pd-value">85 gram emas</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Kadar</span>
                            <span class="pd-value highlight">2,5%</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Haul</span>
                            <span class="pd-value">1 Tahun Penuh</span>
                        </div>
                        <p class="panduan-desc">Zakat atas harta kekayaan yang dimiliki selama satu tahun, termasuk tabungan, investasi, dan piutang.</p>
                    </div>
                </div>

                <div class="panduan-card reveal-up delay-200">
                    <div class="panduan-card-header" style="background: linear-gradient(135deg, #0f172a 0%, #059669 100%);">
                        <i class="fa-solid fa-wheat-awn"></i>
                        <h4>Zakat Fitrah</h4>
                    </div>
                    <div class="panduan-card-body">
                        <div class="panduan-detail-item">
                            <span class="pd-label">Nisab</span>
                            <span class="pd-value">Setiap muslim</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Kadar</span>
                            <span class="pd-value highlight">2,5 Kg Beras</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Waktu</span>
                            <span class="pd-value">Sebelum Idul Fitri</span>
                        </div>
                        <p class="panduan-desc">Zakat wajib bagi setiap muslim yang mampu, dikeluarkan pada bulan Ramadhan menjelang Idul Fitri.</p>
                    </div>
                </div>

                <div class="panduan-card reveal-up delay-300">
                    <div class="panduan-card-header" style="background: linear-gradient(135deg, #0f172a 0%, #b45309 100%);">
                        <i class="fa-solid fa-coins"></i>
                        <h4>Zakat Emas & Perak</h4>
                    </div>
                    <div class="panduan-card-body">
                        <div class="panduan-detail-item">
                            <span class="pd-label">Nisab Emas</span>
                            <span class="pd-value">85 gram</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Kadar</span>
                            <span class="pd-value highlight">2,5%</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Nisab Perak</span>
                            <span class="pd-value">595 gram</span>
                        </div>
                        <p class="panduan-desc">Zakat atas kepemilikan emas dan perak yang tersimpan dan telah mencapai nisab serta haul satu tahun.</p>
                    </div>
                </div>

                <div class="panduan-card reveal-up">
                    <div class="panduan-card-header" style="background: linear-gradient(135deg, #0f172a 0%, #7c3aed 100%);">
                        <i class="fa-solid fa-store"></i>
                        <h4>Zakat Perdagangan</h4>
                    </div>
                    <div class="panduan-card-body">
                        <div class="panduan-detail-item">
                            <span class="pd-label">Nisab</span>
                            <span class="pd-value">85 gram emas</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Kadar</span>
                            <span class="pd-value highlight">2,5%</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Haul</span>
                            <span class="pd-value">1 Tahun Usaha</span>
                        </div>
                        <p class="panduan-desc">Zakat atas aset usaha perdagangan yang meliputi stok barang, kas, dan piutang dikurangi hutang usaha.</p>
                    </div>
                </div>

                <div class="panduan-card reveal-up delay-100">
                    <div class="panduan-card-header" style="background: linear-gradient(135deg, #0f172a 0%, #dc2626 100%);">
                        <i class="fa-solid fa-tractor"></i>
                        <h4>Zakat Pertanian</h4>
                    </div>
                    <div class="panduan-card-body">
                        <div class="panduan-detail-item">
                            <span class="pd-label">Nisab</span>
                            <span class="pd-value">653 Kg Gabah</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Kadar</span>
                            <span class="pd-value highlight">5% - 10%</span>
                        </div>
                        <div class="panduan-detail-item">
                            <span class="pd-label">Haul</span>
                            <span class="pd-value">Setiap Panen</span>
                        </div>
                        <p class="panduan-desc">Zakat atas hasil pertanian. 5% untuk yang menggunakan irigasi berbayar, 10% untuk pengairan alami.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ ZAKAT -->
    <section class="faq-section" style="background: #f8fafc;">
        <div class="container">
            <div class="section-header reveal-up">
                <div class="section-badge"><i class="fa-solid fa-circle-question"></i> Pertanyaan Umum</div>
                <h2>FAQ <span>Seputar Zakat</span></h2>
                <p>Temukan jawaban atas pertanyaan yang paling sering ditanyakan tentang zakat.</p>
            </div>
            <div class="faq-container reveal-up">
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        Apakah zakat penghasilan bisa dibayarkan setiap bulan? <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Ya, zakat penghasilan boleh dibayarkan setiap bulan (2,5% dari penghasilan bulanan bersih) sebagai bentuk kemudahan. Ini diperbolehkan oleh mayoritas ulama kontemporer dan lebih dianjurkan agar tidak memberatkan di akhir tahun.
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        Bagaimana cara menghitung nisab zakat saat ini? <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Nisab zakat setara dengan 85 gram emas murni. Jika harga emas saat ini Rp 1.750.000/gram, maka nisab = 85 Ã— Rp 1.750.000 = Rp 148.750.000. Penghasilan atau harta yang melebihi nilai ini wajib dizakati.
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        Apakah hutang bisa mengurangi harta yang dizakati? <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Ya, hutang yang jatuh tempo boleh dikurangkan dari total harta sebelum dihitung zakatnya. Namun ada syaratnya: hutang tersebut harus segera dibayarkan (bukan hutang jangka panjang seperti KPR yang masih bertahun-tahun).
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        Siapa saja yang berhak menerima zakat (mustahiq)? <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Ada 8 golongan penerima zakat sesuai QS. At-Taubah 9:60: (1) Fakir, (2) Miskin, (3) Amil zakat, (4) Muallaf, (5) Riqab (memerdekakan budak), (6) Gharimin (orang yang terlilit hutang), (7) Fisabilillah, dan (8) Ibnu Sabil (musafir yang kehabisan bekal).
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        Apakah emas yang dipakai sehari-hari tetap wajib dizakati? <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Ada perbedaan pendapat ulama. Mayoritas ulama (Malikiyah, Syafiiyah, Hanabilah) berpendapat emas perhiasan yang dipakai sehari-hari tidak wajib zakat. Namun sebagian ulama (Hanafiyah) mewajibkan zakatnya. Untuk kehati-hatian, sebaiknya tetap dizakati.
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        Bagaimana jika zakat dibayarkan melalui LAZIS PLN Batam? <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        LAZIS PLN BATAM adalah Lembaga Amil Zakat yang resmi dan terpercaya. Dengan membayar melalui kami, zakat Anda akan disalurkan langsung kepada 8 golongan yang berhak di wilayah Batam dan sekitarnya secara transparan dan terkelola dengan baik.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-prog-section">
        <div class="cta-prog-deco deco-1"></div>
        <div class="cta-prog-deco deco-2"></div>
        <div class="container cta-prog-content reveal-up">
            <div class="cta-prog-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
            <h2>Zakat Anda = Perubahan Nyata</h2>
            <p>Setiap rupiah yang Anda zakatkan melalui LAZIS PLN BATAM akan tersalurkan kepada mustahiq yang tepat dengan pengelolaan yang amanah dan transparan.</p>
            <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap; margin-top:32px;">
                <a href="/rekening" class="btn-hero-primary"><i class="fa-solid fa-building-columns"></i> Lihat Rekening Zakat</a>
                <a href="/tentang" class="btn-hero-outline" style="border-color:white; color:white;"><i class="fa-solid fa-shield-halved"></i> Mengapa Kami?</a>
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
        // =============================================
        // KONSTANTA
        // =============================================
        const GOLD_PRICE = 1750000; // Rp per gram
        const NISAB_EMAS = 85; // gram
        const NISAB_PERAK = 595; // gram
        const SILVER_PRICE = 15000; // Rp per gram (estimasi)
        const ZAKAT_RATE = 0.025; // 2.5%
        const NISAB_RUPIAH = GOLD_PRICE * NISAB_EMAS; // Rp 148.750.000

        // =============================================
        // HELPER: Format Number
        // =============================================
        // =============================================
        // HELPER: Block non-digit keystrokes
        // =============================================
        function blockNonDigit(e) {
            // Allow: backspace, delete, tab, escape, enter, arrows, home, end, ctrl/cmd shortcuts
            const allowed = [8,9,13,27,35,36,37,38,39,40,46];
            if (allowed.includes(e.keyCode)) return;
            if ((e.ctrlKey || e.metaKey) && [65,67,86,88,90].includes(e.keyCode)) return;
            // Block anything that is not a digit 0-9
            if (e.key && !/^[0-9]$/.test(e.key)) {
                e.preventDefault();
            }
        }

        function blockNonDigitDecimal(e) {
            const allowed = [8,9,13,27,35,36,37,38,39,40,46];
            if (allowed.includes(e.keyCode)) return;
            if ((e.ctrlKey || e.metaKey) && [65,67,86,88,90].includes(e.keyCode)) return;
            if (e.key && !/^[0-9.]$/.test(e.key)) {
                e.preventDefault();
            }
        }

        function handlePasteNumeric(e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            const digits = text.replace(/[^0-9]/g, '');
            if (digits) {
                e.target.value = parseInt(digits).toLocaleString('id-ID');
            }
        }

        function handlePasteDecimal(e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            const cleaned = text.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
            e.target.value = cleaned;
        }

        function formatNumber(input) {
            let value = input.value.replace(/[^0-9]/g, '');
            if (value) {
                input.value = parseInt(value).toLocaleString('id-ID');
            } else {
                input.value = '';
            }
        }

        function parseNumber(str) {
            if (!str) return 0;
            return parseInt(str.replace(/[^0-9]/g, '')) || 0;
        }

        function formatRupiah(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        // =============================================
        // TAB SWITCHING
        // =============================================
        const tabConfig = {
            penghasilan: { icon: 'fa-briefcase', title: 'Zakat Penghasilan', subtitle: 'Zakat atas penghasilan / profesi yang diterima' },
            maal: { icon: 'fa-gem', title: 'Zakat Maal', subtitle: 'Zakat atas harta kekayaan yang dimiliki' },
            fitrah: { icon: 'fa-wheat-awn', title: 'Zakat Fitrah', subtitle: 'Zakat wajib di bulan Ramadhan menjelang Idul Fitri' },
            emas: { icon: 'fa-coins', title: 'Zakat Emas & Perak', subtitle: 'Zakat atas kepemilikan logam mulia' },
            perdagangan: { icon: 'fa-store', title: 'Zakat Perdagangan', subtitle: 'Zakat atas aset usaha dan bisnis' }
        };

        function switchTab(tabName) {
            // Update tab buttons
            document.querySelectorAll('.zakat-tab').forEach(t => t.classList.remove('active'));
            document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');

            // Update forms
            document.querySelectorAll('.zakat-form').forEach(f => f.classList.remove('active'));
            document.getElementById(`form-${tabName}`).classList.add('active');

            // Update panel header
            const config = tabConfig[tabName];
            document.getElementById('panelIcon').innerHTML = `<i class="fa-solid ${config.icon}"></i>`;
            document.getElementById('panelTitle').textContent = config.title;
            document.getElementById('panelSubtitle').textContent = config.subtitle;

            // Reset result
            resetKalkulator();
        }

        // =============================================
        // SHOW RESULT
        // =============================================
        function showResult(data) {
            document.getElementById('resultDefault').style.display = 'none';
            document.getElementById('resultContent').style.display = 'block';

            document.getElementById('resultTitle').textContent = data.title;
            document.getElementById('resultSubtitle').textContent = data.subtitle;

            const statusBadge = document.getElementById('resultStatusBadge');
            const statusIcon = document.getElementById('statusIcon');
            const statusText = document.getElementById('statusText');

            if (data.wajib) {
                statusBadge.className = 'kalk-status-badge status-wajib';
                statusIcon.className = 'fa-solid fa-circle-check';
                statusText.textContent = 'Wajib Zakat';
                document.getElementById('resultWajibActions').style.display = 'flex';
                document.getElementById('resultNotWajib').style.display = 'none';
            } else {
                statusBadge.className = 'kalk-status-badge status-belum';
                statusIcon.className = 'fa-solid fa-circle-minus';
                statusText.textContent = 'Belum Wajib Zakat';
                document.getElementById('resultWajibActions').style.display = 'none';
                document.getElementById('resultNotWajib').style.display = 'flex';
            }

            // Detail list
            const detailList = document.getElementById('resultDetailList');
            detailList.innerHTML = '';
            data.details.forEach(d => {
                detailList.innerHTML += `
                    <div class="kalk-detail-item">
                        <span class="kd-label">${d.label}</span>
                        <span class="kd-value ${d.highlight ? 'highlight' : ''}">${d.value}</span>
                    </div>
                `;
            });

            // Nominal
            document.getElementById('nominalValue').textContent = data.nominal;
            document.getElementById('nominalSublabel').textContent = data.sublabel || '';

            // Animate in
            const resultContent = document.getElementById('resultContent');
            resultContent.style.animation = 'none';
            resultContent.offsetHeight; // trigger reflow
            resultContent.style.animation = 'slideInResult 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards';
        }

        function resetKalkulator() {
            document.getElementById('resultDefault').style.display = 'flex';
            document.getElementById('resultContent').style.display = 'none';
        }

        // =============================================
        // HITUNG ZAKAT PENGHASILAN
        // =============================================
        function hitungZakatPenghasilan() {
            const penghasilan = parseNumber(document.getElementById('penghasilan_bulanan').value);
            const lain = parseNumber(document.getElementById('penghasilan_lain').value);
            const hutang = parseNumber(document.getElementById('hutang_bulanan').value);

            if (!penghasilan) { showAlert('Mohon isi penghasilan bulanan Anda.'); return; }

            const totalBruto = penghasilan + lain;
            const bersihBulanan = totalBruto - hutang;
            const bersihTahunan = bersihBulanan * 12;
            const zakatBulanan = bersihBulanan * ZAKAT_RATE;
            const zakatTahunan = bersihTahunan * ZAKAT_RATE;
            const wajib = bersihBulanan >= (NISAB_RUPIAH / 12);

            showResult({
                title: 'Zakat Penghasilan',
                subtitle: 'Berdasarkan data yang Anda masukkan',
                wajib: wajib,
                details: [
                    { label: 'Penghasilan Bulanan Bruto', value: formatRupiah(totalBruto) },
                    { label: 'Pengurang (Hutang Wajib)', value: '- ' + formatRupiah(hutang) },
                    { label: 'Penghasilan Bersih/Bulan', value: formatRupiah(bersihBulanan) },
                    { label: 'Nisab (85gr Emas/12)', value: formatRupiah(NISAB_RUPIAH / 12) },
                    { label: 'Kadar Zakat', value: '2,5%', highlight: true },
                ],
                nominal: wajib ? formatRupiah(zakatBulanan) : formatRupiah(0),
                sublabel: wajib ? `per bulan (${formatRupiah(zakatTahunan)}/tahun)` : 'Belum mencapai nisab'
            });
        }

        // =============================================
        // HITUNG ZAKAT MAAL
        // =============================================
        function hitungZakatMaal() {
            const tabungan = parseNumber(document.getElementById('tabungan').value);
            const investasi = parseNumber(document.getElementById('investasi').value);
            const piutang = parseNumber(document.getElementById('piutang').value);
            const hutang = parseNumber(document.getElementById('hutang_maal').value);

            const totalHarta = tabungan + investasi + piutang;
            if (!totalHarta) { showAlert('Mohon isi minimal satu jenis harta Anda.'); return; }

            const hartaBersih = Math.max(0, totalHarta - hutang);
            const zakat = hartaBersih * ZAKAT_RATE;
            const wajib = hartaBersih >= NISAB_RUPIAH;

            showResult({
                title: 'Zakat Maal',
                subtitle: 'Berdasarkan total harta kekayaan Anda',
                wajib: wajib,
                details: [
                    { label: 'Total Tabungan / Deposito', value: formatRupiah(tabungan) },
                    { label: 'Total Investasi', value: formatRupiah(investasi) },
                    { label: 'Piutang yang Bisa Ditagih', value: formatRupiah(piutang) },
                    { label: 'Total Harta Bruto', value: formatRupiah(totalHarta) },
                    { label: 'Dikurangi Hutang', value: '- ' + formatRupiah(hutang) },
                    { label: 'Harta Bersih', value: formatRupiah(hartaBersih) },
                    { label: 'Nisab (85 gram Emas)', value: formatRupiah(NISAB_RUPIAH) },
                    { label: 'Kadar Zakat', value: '2,5%', highlight: true },
                ],
                nominal: wajib ? formatRupiah(zakat) : formatRupiah(0),
                sublabel: wajib ? 'per tahun' : 'Belum mencapai nisab'
            });
        }

        // =============================================
        // HITUNG ZAKAT FITRAH
        // =============================================
        function hitungZakatFitrah() {
            const jiwa = parseInt(document.getElementById('jumlah_jiwa').value) || 1;
            const type = document.querySelector('input[name="fitrah_type"]:checked').value;
            const hargaBeras = parseNumber(document.getElementById('harga_beras').value);

            if (type === 'uang' && !hargaBeras) { showAlert('Mohon isi harga beras per kg.'); return; }

            const berasPerJiwa = 2.5; // kg
            const totalBeras = jiwa * berasPerJiwa;
            const totalUang = totalBeras * (hargaBeras || 15000);

            showResult({
                title: 'Zakat Fitrah',
                subtitle: `Untuk ${jiwa} jiwa tanggungan`,
                wajib: true,
                details: [
                    { label: 'Jumlah Jiwa Ditanggung', value: jiwa + ' jiwa' },
                    { label: 'Kadar per Jiwa', value: '2,5 Kg beras' },
                    { label: 'Total Beras Wajib', value: totalBeras.toFixed(1) + ' Kg' },
                    { label: 'Harga Beras per Kg', value: formatRupiah(hargaBeras) },
                    { label: 'Metode Bayar', value: type === 'beras' ? 'Beras / Natura' : 'Uang Tunai', highlight: true },
                ],
                nominal: type === 'beras'
                    ? `${totalBeras.toFixed(1)} Kg Beras`
                    : formatRupiah(totalUang),
                sublabel: type === 'beras'
                    ? `(setara Â±${formatRupiah(totalUang)})`
                    : `untuk ${jiwa} jiwa`
            });
        }

        // =============================================
        // HITUNG ZAKAT EMAS
        // =============================================
        function hitungZakatEmas() {
            const type = document.querySelector('input[name="logam_type"]:checked').value;
            const berat = parseFloat(document.getElementById('berat_logam').value) || 0;
            const harga = parseNumber(document.getElementById('harga_logam').value);

            if (!berat) { showAlert('Mohon isi berat logam mulia Anda.'); return; }
            if (!harga) { showAlert('Mohon isi harga per gram logam mulia.'); return; }

            const nisab = type === 'emas' ? NISAB_EMAS : NISAB_PERAK;
            const nilaiTotal = berat * harga;
            const nilaiNisab = nisab * harga;
            const zakat = nilaiTotal * ZAKAT_RATE;
            const wajib = berat >= nisab;

            showResult({
                title: type === 'emas' ? 'Zakat Emas' : 'Zakat Perak',
                subtitle: `Berdasarkan kepemilikan ${type} Anda`,
                wajib: wajib,
                details: [
                    { label: `Berat ${type.charAt(0).toUpperCase() + type.slice(1)}`, value: berat.toFixed(2) + ' gram' },
                    { label: `Harga ${type.charAt(0).toUpperCase() + type.slice(1)} per gram`, value: formatRupiah(harga) },
                    { label: 'Total Nilai', value: formatRupiah(nilaiTotal) },
                    { label: `Nisab (${nisab} gram)`, value: formatRupiah(nilaiNisab) },
                    { label: 'Kadar Zakat', value: '2,5%', highlight: true },
                ],
                nominal: wajib ? formatRupiah(zakat) : formatRupiah(0),
                sublabel: wajib ? 'per tahun' : 'Belum mencapai nisab'
            });
        }

        // =============================================
        // HITUNG ZAKAT PERDAGANGAN
        // =============================================
        function hitungZakatPerdagangan() {
            const stok = parseNumber(document.getElementById('nilai_stok').value);
            const kas = parseNumber(document.getElementById('kas_dagang').value);
            const piutang = parseNumber(document.getElementById('piutang_dagang').value);
            const hutang = parseNumber(document.getElementById('hutang_dagang').value);

            if (!stok && !kas) { showAlert('Mohon isi minimal nilai stok atau kas usaha Anda.'); return; }

            const totalAset = stok + kas + piutang;
            const hartaBersih = Math.max(0, totalAset - hutang);
            const zakat = hartaBersih * ZAKAT_RATE;
            const wajib = hartaBersih >= NISAB_RUPIAH;

            showResult({
                title: 'Zakat Perdagangan',
                subtitle: 'Berdasarkan aset usaha Anda',
                wajib: wajib,
                details: [
                    { label: 'Nilai Stok Barang', value: formatRupiah(stok) },
                    { label: 'Kas / Rekening Usaha', value: formatRupiah(kas) },
                    { label: 'Piutang yang Bisa Ditagih', value: formatRupiah(piutang) },
                    { label: 'Total Aset Usaha', value: formatRupiah(totalAset) },
                    { label: 'Dikurangi Hutang Usaha', value: '- ' + formatRupiah(hutang) },
                    { label: 'Harta Usaha Bersih', value: formatRupiah(hartaBersih) },
                    { label: 'Nisab', value: formatRupiah(NISAB_RUPIAH) },
                    { label: 'Kadar Zakat', value: '2,5%', highlight: true },
                ],
                nominal: wajib ? formatRupiah(zakat) : formatRupiah(0),
                sublabel: wajib ? 'per tahun' : 'Belum mencapai nisab'
            });
        }

        // =============================================
        // UI HELPERS
        // =============================================
        function incrementJiwa() {
            const input = document.getElementById('jumlah_jiwa');
            if (parseInt(input.value) < 20) input.value = parseInt(input.value) + 1;
        }

        function decrementJiwa() {
            const input = document.getElementById('jumlah_jiwa');
            if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
        }

        function updateFitrahType() {
            const type = document.querySelector('input[name="fitrah_type"]:checked').value;
            const group = document.getElementById('harga_beras_group');
            group.style.display = type === 'uang' ? 'block' : 'block'; // always show for now
        }

        function updateLogamType() {
            const type = document.querySelector('input[name="logam_type"]:checked').value;
            document.getElementById('logam_label').textContent = type === 'emas' ? 'Emas' : 'Perak';
            const hargaInput = document.getElementById('harga_logam');
            const infoBox = document.getElementById('emas_info_box');

            if (type === 'emas') {
                hargaInput.value = '1.750.000';
                infoBox.querySelector('p').innerHTML = 'Nisab zakat emas adalah <strong>85 gram</strong> emas murni. Zakat yang dikeluarkan sebesar <strong>2,5%</strong> dari total nilai emas.';
            } else {
                hargaInput.value = '15.000';
                infoBox.querySelector('p').innerHTML = 'Nisab zakat perak adalah <strong>595 gram</strong> perak murni. Zakat yang dikeluarkan sebesar <strong>2,5%</strong> dari total nilai perak.';
            }
        }

        function showAlert(msg) {
            const alert = document.createElement('div');
            alert.className = 'kalk-toast-alert';
            alert.innerHTML = `<i class="fa-solid fa-triangle-exclamation"></i> ${msg}`;
            document.body.appendChild(alert);
            setTimeout(() => { alert.classList.add('show'); }, 10);
            setTimeout(() => { alert.classList.remove('show'); setTimeout(() => alert.remove(), 300); }, 3000);
        }

        function toggleFaq(btn) {
            const item = btn.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        }

        // =============================================
        // NAVBAR & ANIMATIONS
        // =============================================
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

        setTimeout(function() { hidePreloader(); }, 1200);

        function hidePreloader() {
            const preloader = document.getElementById('preloader');
            if (preloader) preloader.classList.add('preloader-hidden');
        }

        document.addEventListener("DOMContentLoaded", function() {
            const observerOptions = { root: null, rootMargin: '0px 0px -50px 0px', threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('active');
                });
            }, observerOptions);

            document.querySelectorAll('.reveal-up, .reveal-scale').forEach((el) => {
                observer.observe(el);
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            // Display nisab info
            document.getElementById('goldPriceDisplay').textContent = `Rp ${GOLD_PRICE.toLocaleString('id-ID')}/gram`;
            document.getElementById('nishabMaalDisplay').textContent = `${NISAB_EMAS} gram (â‰ˆ ${formatRupiah(NISAB_RUPIAH)})`;

            // Generate particles
            generateParticles();
        });

        // =============================================
        // HERO PARTICLES
        // =============================================
        function generateParticles() {
            const container = document.getElementById('heroParticles');
            if (!container) return;
            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                particle.className = 'kalk-particle';
                particle.style.cssText = `
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 100}%;
                    animation-delay: ${Math.random() * 5}s;
                    animation-duration: ${4 + Math.random() * 6}s;
                    width: ${4 + Math.random() * 8}px;
                    height: ${4 + Math.random() * 8}px;
                    opacity: ${0.1 + Math.random() * 0.3};
                `;
                container.appendChild(particle);
            }
        }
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

