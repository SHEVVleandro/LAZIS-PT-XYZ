<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Donasi {{ $kategori }} - LAZIS PLN Batam</title>
    <!-- CSS Terpisah & Ultra-Ringan -->
    <link rel="stylesheet" href="{{ asset('css/lazis-new.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/berita.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/laporan-donasi.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="berita-page donasi-page page-loaded">
    @php
        $kategoriLower = strtolower($kategori);
        
        // 1. Zakat Maal (Default) - Visual Islami Penuh Berkah, Elegan & Ultra-Ringan
        $bgImage = asset('images/zakat-maal-hero.jpg');
        $bgImageWebp = asset('images/zakat-maal-hero.webp');
        $heroTag = 'LAPORAN ZAKAT MAAL';
        $heroDesc = 'Transparansi amanah zakat maal yang dititipkan melalui LAZIS PLN Batam untuk menyucikan harta dan memberdayakan mustahik 8 asnaf.';
        $descText = 'Zakat Maal membersihkan harta dan menyucikan jiwa. Terima kasih telah menunaikan kewajiban Anda bersama kami untuk kesejahteraan umat.';
        $icon = 'fa-sack-dollar';
        $statTotal = 'Rp 125.000.000';
        $statDonors = '345';
        $statBadge = 'Muzakki Berzakat';
        $feature1 = 'Tepat Sasaran 8 Asnaf';
        $feature2 = 'Audit Syariat & Akuntabel';
        $feature3 = 'Pemberdayaan Berkelanjutan';
        $prayerText = '"Semoga Allah SWT melimpahkan pahala atas apa yang telah Anda tunaikan, menjadikannya pembersih bagi harta Anda, serta melimpahkan keberkahan bagi keluarga tercinta."';

        // 2. Infaq
        if (str_contains($kategoriLower, 'infaq')) {
            $bgImage = 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=1920&q=80';
            $bgImageWebp = null;
            $heroTag = 'LAPORAN INFAQ UMAT';
            $heroDesc = 'Laporan transparansi infaq untuk pembangunan sarana ibadah, fasilitas air bersih pulau, dan kemaslahatan bersama di Batam.';
            $descText = 'Infaq adalah investasi abadi yang pahalanya terus mengalir tanpa henti. Setiap rupiah yang Anda titipkan menjadi penerang kebaikan dan sarana pemberdayaan umat.';
            $icon = 'fa-hand-holding-dollar';
            $statTotal = 'Rp 86.400.000';
            $statDonors = '420';
            $statBadge = 'Munfiq Berpartisipasi';
            $feature1 = 'Sarana Dakwah & Ibadah';
            $feature2 = 'Infrastruktur Pesisir';
            $feature3 = 'Penyaluran Cepat & Amanah';
            $prayerText = '"Perumpamaan orang yang menginfakkan hartanya di jalan Allah seperti sebutir benih yang menumbuhkan tujuh tangkai, pada setiap tangkai ada seratus biji. Semoga Allah melipatgandakan rezeki Anda."';
        } 
        // 3. Sedekah
        elseif (str_contains($kategoriLower, 'sedekah')) {
            $bgImage = 'https://images.unsplash.com/photo-1560732488-6b0df240254a?auto=format&fit=crop&w=1920&q=80';
            $heroTag = 'LAPORAN SEDEKAH HARIAN';
            $heroDesc = 'Laporan sedekah subuh dan sedekah harian yang disalurkan secara amanah kepada kaum dhuafa, janda lansia, dan yatim piatu di Kepulauan Riau.';
            $descText = 'Sedekah menolak bala, menentramkan hati, dan mendatangkan keberkahan rezeki. Kepedulian tulus Anda menghidupkan harapan bagi mereka yang berada dalam keterbatasan.';
            $icon = 'fa-hand-holding-heart';
            $statTotal = 'Rp 64.750.000';
            $statDonors = '538';
            $statBadge = 'Orang Baik Bersedekah';
            $feature1 = 'Santunan Kaum Dhuafa';
            $feature2 = 'Sedekah Subuh & Beras Yatim';
            $feature3 = 'Tanggap Darurat Sosial';
            $prayerText = '"Bentengilah hartamu dengan zakat, obatilah orang sakitmu dengan sedekah, dan hadapilah musibah dengan doa. Jazakumullah khairan katsiran atas sedekah tulus Anda."';
        } 
        // 4. Pendidikan
        elseif (str_contains($kategoriLower, 'pendidikan')) {
            $bgImage = 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1920&q=80';
            $heroTag = 'LAPORAN PROGRAM PENDIDIKAN';
            $heroDesc = 'Laporan donasi program beasiswa dhuafa, perlengkapan belajar anak pulau, dan pembinaan santri tahfidz di pelosok Kepulauan Riau.';
            $descText = 'Pendidikan adalah jembatan memutus mata rantai kemiskinan. Donasi Anda membantu anak-anak kurang mampu untuk tetap bersekolah, menggapai cita-cita, dan menjadi generasi berprestasi.';
            $icon = 'fa-user-graduate';
            $statTotal = 'Rp 98.300.000';
            $statDonors = '298';
            $statBadge = 'Sahabat Pendidikan';
            $feature1 = 'Beasiswa Dhuafa & Pesisir';
            $feature2 = 'Seragam & Perlengkapan Belajar';
            $feature3 = 'Pembinaan Generasi Qurani';
            $prayerText = '"Jika seseorang meninggal dunia, terputuslah amalnya kecuali tiga perkara: sedekah jariyah, ilmu yang bermanfaat, dan anak sholeh yang mendoakannya. Terima kasih telah mencerdaskan anak bangsa."';
        } 
        // 5. Kesehatan
        elseif (str_contains($kategoriLower, 'kesehatan')) {
            $bgImage = 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1920&q=80';
            $heroTag = 'LAPORAN PROGRAM KESEHATAN';
            $heroDesc = 'Laporan donasi layanan kesehatan gratis, operasional ambulans darurat 24 jam, dan bantuan pengobatan bagi pasien dhuafa kurang mampu.';
            $descText = 'Kesehatan yang prima adalah hak setiap insan. Bantuan kepedulian Anda sangat berharga untuk menyediakan layanan medis gratis, obat-obatan, dan operasional ambulans bagi mustahik.';
            $icon = 'fa-notes-medical';
            $statTotal = 'Rp 79.500.000';
            $statDonors = '215';
            $statBadge = 'Pahlawan Kesehatan';
            $feature1 = 'Ambulans Darurat Siaga 24 Jam';
            $feature2 = 'Bantuan Biaya Pengobatan';
            $feature3 = 'Layanan Medis Gratis Pulau';
            $prayerText = '"Barangsiapa melepaskan kesusahan seorang mukmin di dunia, niscaya Allah melepaskan kesusahannya di hari kiamat. Semoga Allah membalas dengan kesehatan paripurna untuk Anda sekeluarga."';
        }

        // Data awal donatur (5 baris pertama) disesuaikan untuk masing-masing kategori
        $initialDonors = [
            'zakat' => [
                ['date' => '16 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => 'Semoga bermanfaat untuk umat dan penyucian harta', 'nominal' => 'Rp 500.000'],
                ['date' => '16 Okt 2023', 'name' => 'Bapak Budi Prasetyo', 'initials' => 'BP', 'theme' => 'theme-blue', 'msg' => 'Zakat penghasilan bulanan keluarga Budi', 'nominal' => 'Rp 1.000.000'],
                ['date' => '15 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 250.000'],
                ['date' => '14 Okt 2023', 'name' => 'Keluarga Ibu Siti', 'initials' => 'KS', 'theme' => 'theme-amber', 'msg' => 'Zakat tabungan semoga membawa berkah berlimpah', 'nominal' => 'Rp 750.000'],
                ['date' => '14 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 100.000'],
            ],
            'infaq' => [
                ['date' => '16 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => 'Infaq operasional sarana air bersih pulau', 'nominal' => 'Rp 300.000'],
                ['date' => '16 Okt 2023', 'name' => 'Bapak Ir. Herman', 'initials' => 'IH', 'theme' => 'theme-navy', 'msg' => 'Infaq berkah sarana ibadah dan dakwah pesisir', 'nominal' => 'Rp 1.500.000'],
                ['date' => '15 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 200.000'],
                ['date' => '15 Okt 2023', 'name' => 'Komunitas Karyawan PLN', 'initials' => 'KP', 'theme' => 'theme-blue', 'msg' => 'Infaq jumat berkah untuk renovasi musholla binaan', 'nominal' => 'Rp 2.500.000'],
                ['date' => '14 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 150.000'],
            ],
            'sedekah' => [
                ['date' => '16 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => 'Sedekah subuh, semoga lekas diberi kelapangan rezeki', 'nominal' => 'Rp 100.000'],
                ['date' => '16 Okt 2023', 'name' => 'Ibu Hj. Maryam Batam', 'initials' => 'HM', 'theme' => 'theme-purple', 'msg' => 'Sedekah santunan anak yatim dan piatu dhuafa', 'nominal' => 'Rp 500.000'],
                ['date' => '15 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 50.000'],
                ['date' => '15 Okt 2023', 'name' => 'Keluarga Bpk. Ridwan', 'initials' => 'KR', 'theme' => 'theme-amber', 'msg' => 'Sedekah tolak bala dan keselamatan keluarga', 'nominal' => 'Rp 350.000'],
                ['date' => '14 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 100.000'],
            ],
            'pendidikan' => [
                ['date' => '16 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => 'Semoga adik-adik binaan makin semangat bersekolah', 'nominal' => 'Rp 500.000'],
                ['date' => '16 Okt 2023', 'name' => 'Bapak Arif Wicaksono', 'initials' => 'AW', 'theme' => 'theme-navy', 'msg' => 'Beasiswa SPP dan buku untuk santri berprestasi', 'nominal' => 'Rp 1.200.000'],
                ['date' => '15 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 250.000'],
                ['date' => '15 Okt 2023', 'name' => 'Alumni Peduli Pendidikan', 'initials' => 'AP', 'theme' => 'theme-blue', 'msg' => 'Bantuan tas dan seragam sekolah anak pulau pesisir', 'nominal' => 'Rp 2.000.000'],
                ['date' => '14 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 150.000'],
            ],
            'kesehatan' => [
                ['date' => '16 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => 'Doa kesembuhan untuk ibunda tercinta yang sedang sakit', 'nominal' => 'Rp 400.000'],
                ['date' => '16 Okt 2023', 'name' => 'dr. Hendra & Rekan', 'initials' => 'DH', 'theme' => 'theme-blue', 'msg' => 'Bantuan biaya tindakan medis dan obat pasien dhuafa', 'nominal' => 'Rp 2.500.000'],
                ['date' => '15 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 200.000'],
                ['date' => '15 Okt 2023', 'name' => 'Keluarga Ibu Diana', 'initials' => 'KD', 'theme' => 'theme-amber', 'msg' => 'Dukungan operasional BBM ambulans siaga LAZIS PLN', 'nominal' => 'Rp 850.000'],
                ['date' => '14 Okt 2023', 'name' => 'Hamba Allah', 'initials' => 'HA', 'theme' => 'theme-green', 'msg' => '', 'nominal' => 'Rp 100.000'],
            ],
        ];

        // Tentukan key kategori saat ini
        $catKey = 'zakat';
        if (str_contains($kategoriLower, 'infaq')) $catKey = 'infaq';
        elseif (str_contains($kategoriLower, 'sedekah')) $catKey = 'sedekah';
        elseif (str_contains($kategoriLower, 'pendidikan')) $catKey = 'pendidikan';
        elseif (str_contains($kategoriLower, 'kesehatan')) $catKey = 'kesehatan';

        $currentDonors = $initialDonors[$catKey] ?? $initialDonors['zakat'];
    @endphp

    <div class="hero-header-container">
        <!-- NAVBAR -->
        <div class="pln-navbar-wrapper" id="navbarWrapper">
            <div class="mobile-overlay" id="mobileOverlay"></div>
            <div class="pln-navbar-inner">
                <a href="/" class="pln-logo"><img src="{{ asset('images/lazis-pln.png') }}" alt="LAZIS PLN Batam Logo"></a>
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
                        <a href="javascript:void(0)" class="dropbtn nav-active-highlight">Berita <i class="fa-solid fa-chevron-down"></i></a>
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

        <section class="pln-style-hero">
            @if (!empty($bgImageWebp))
                <picture class="hero-picture-wrap">
                    <source srcset="{{ $bgImageWebp }}" type="image/webp">
                    <img src="{{ $bgImage }}" alt="Laporan Donasi {{ $kategori }}" class="hero-bg-img" fetchpriority="high" decoding="async">
                </picture>
            @else
                <img src="{{ $bgImage }}" alt="Laporan Donasi {{ $kategori }}" class="hero-bg-img" fetchpriority="high" decoding="async">
            @endif
            <div class="hero-dark-overlay"></div>
            <div class="container pln-hero-body">
                <div class="pln-hero-content-box center-align reveal-up">
                    <div class="pln-hero-tag"><i class="fa-solid fa-list-check"></i> {{ $heroTag }}</div>
                    <h1 class="pln-hero-title">Laporan Donasi <span>{{ $kategori }}</span></h1>
                    <p class="pln-hero-desc">{{ $heroDesc }}</p>
                </div>
            </div>
        </section>
    </div>

    <!-- IMPACT & STATS SECTION (LEBAR PENUH & MODERN) -->
    <section class="donasi-impact-section">
        <div class="container">
            <div class="donasi-impact-grid">
                
                <!-- Info Impact -->
                <div class="donasi-impact-content reveal-up">
                    <div class="impact-badge-pill">
                        <i class="fa-solid fa-shield-halved"></i> Penyaluran Terpercaya LAZIS PLN
                    </div>
                    <div class="impact-icon-wrapper">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>
                    <h2>Keutamaan <span>{{ $kategori }}</span></h2>
                    <p>{{ $descText }}</p>
                    <div class="impact-features">
                        <div class="impact-feature-card">
                            <div class="feature-icon-circle"><i class="fa-solid fa-check"></i></div>
                            <span>{{ $feature1 }}</span>
                        </div>
                        <div class="impact-feature-card">
                            <div class="feature-icon-circle"><i class="fa-solid fa-check"></i></div>
                            <span>{{ $feature2 }}</span>
                        </div>
                        <div class="impact-feature-card">
                            <div class="feature-icon-circle"><i class="fa-solid fa-check"></i></div>
                            <span>{{ $feature3 }}</span>
                        </div>
                    </div>
                </div>

                <!-- Modern Stats Cards -->
                <div class="donasi-stats-wrapper">
                    <div class="modern-stat-card reveal-scale delay-100">
                        <div class="stat-glow-accent"></div>
                        <div class="modern-stat-header">
                            <div class="stat-label-wrap">
                                <i class="fa-solid fa-coins text-aqua"></i>
                                <span>Total Terkumpul</span>
                            </div>
                            <div class="stat-icon-badge">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                        </div>
                        <div class="modern-stat-value highlight">{{ $statTotal }}</div>
                        <div class="modern-stat-footer">
                            <span class="stat-sub-badge"><i class="fa-solid fa-arrow-trend-up"></i> Terus Bertambah</span>
                            <span>Amanah kategori {{ $kategori }}</span>
                        </div>
                    </div>

                    <div class="modern-stat-card emerald reveal-scale delay-200">
                        <div class="stat-glow-accent"></div>
                        <div class="modern-stat-header">
                            <div class="stat-label-wrap">
                                <i class="fa-solid fa-user-group text-emerald"></i>
                                <span>Jumlah Donatur</span>
                            </div>
                            <div class="stat-icon-badge">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                        <div class="modern-stat-value">{{ $statDonors }}</div>
                        <div class="modern-stat-footer">
                            <span class="stat-sub-badge"><i class="fa-solid fa-heart"></i> {{ $statBadge }}</span>
                            <span>Telah berpartisipasi menyalurkan kepedulian</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- TABEL DONASI (LEBAR PENUH & TANPA SCROLLBAR HORIZONTAL) -->
    <section class="donasi-table-section">
        <div class="container donasi-table-container">
            <div class="donasi-table-wrapper reveal-up">
                
                <!-- Card Top Info Bar -->
                <div class="donasi-card-topbar">
                    <div class="live-pulse-indicator">
                        <span class="pulse-dot"></span>
                        <span>Update Transparan Real-Time</span>
                    </div>
                    <div class="table-summary-counter">
                        <i class="fa-solid fa-hand-holding-heart"></i> Menampilkan <strong id="visibleDonorCount">5</strong> dari <strong>{{ $statDonors }}</strong> Donatur
                    </div>
                </div>

                <!-- Card Header -->
                <div class="donasi-table-header">
                    <div class="header-icon-badge">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <h3>Daftar Donatur {{ $kategori }} Terbaru</h3>
                    <div class="donasi-prayer-box">
                        <i class="fa-solid fa-quote-left prayer-icon"></i>
                        <p class="prayer-text">{{ $prayerText }}</p>
                    </div>
                </div>

                <!-- Modern Table (Full Width) -->
                <div class="table-responsive-modern">
                    <table class="donasi-table" id="donasiTable">
                        <thead>
                            <tr>
                                <th class="col-date">Tanggal</th>
                                <th class="col-donor">Nama Donatur</th>
                                <th class="col-msg">Pesan Kebaikan & Doa</th>
                                <th class="col-nominal">Nominal</th>
                            </tr>
                        </thead>
                        <tbody id="donasiTableBody">
                            @foreach ($currentDonors as $item)
                            <tr>
                                <td class="col-date">
                                    <div class="date-badge">
                                        <i class="fa-regular fa-calendar-check"></i>
                                        <span>{{ $item['date'] }}</span>
                                    </div>
                                </td>
                                <td class="col-donor">
                                    <div class="donor-identity">
                                        <div class="donor-avatar {{ $item['theme'] }}">{{ $item['initials'] }}</div>
                                        <div class="donor-info-block">
                                            <span class="donor-name-text">{{ $item['name'] }}</span>
                                            <span class="donor-verified-badge"><i class="fa-solid fa-circle-check"></i> Donatur Terverifikasi</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-msg">
                                    @if (!empty($item['msg']))
                                        <div class="donor-msg-bubble">
                                            <i class="fa-solid fa-quote-left"></i>
                                            <span>"{{ $item['msg'] }}"</span>
                                        </div>
                                    @else
                                        <span class="donor-msg-empty">
                                            <i class="fa-solid fa-heart"></i> Mendoakan dalam hening
                                        </span>
                                    @endif
                                </td>
                                <td class="col-nominal nominal-cell">
                                    <span class="nominal-amount">{{ $item['nominal'] }}</span>
                                    <span class="nominal-status-tag">Terkonfirmasi</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Interaktif Load More -->
                <div class="donasi-load-wrapper">
                    <div class="load-more-helper">
                        Menampilkan <span id="currentLoadedLabel">5</span> dari <span id="totalDonorsLabel">{{ $statDonors }}</span> riwayat donasi
                    </div>
                    <div class="load-more-progress-track">
                        <div class="load-more-progress-bar initial-width" id="loadProgressBar"></div>
                    </div>
                    <button type="button" class="btn-load-more" id="btnLoadMore">
                        <i class="fa-solid fa-arrows-rotate btn-icon"></i>
                        <span id="btnLoadText">Muat Donatur Lainnya</span>
                    </button>
                    <div class="donasi-completed-card" id="allLoadedMessage">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Seluruh riwayat donatur terbaru telah ditampilkan</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA Bawah -->
    <section class="berita-cta-section reveal-up">
        <div class="container">
            <div class="cta-box">
                <div class="cta-content">
                    <i class="fa-solid fa-hand-holding-heart cta-icon"></i>
                    <h2>Mari Bersama <span>Berbagi Kebaikan</span></h2>
                    <p>Setiap tetes kepedulian Anda sangat berarti. Salurkan {{ $kategori }} Anda bersama LAZIS PLN Batam dengan mudah, aman, dan tepat sasaran.</p>
                </div>
                <div class="cta-buttons">
                    <a href="/donasi" class="cta-btn-primary"><i class="fa-solid fa-heart"></i> Mulai Donasi</a>
                    <a href="/kalkulator" class="cta-btn-outline"><i class="fa-solid fa-calculator"></i> Kalkulator Zakat</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="penyaluran-footer">
        <div class="container">
            &copy; {{ date('Y') }} LAZIS PLN BATAM. All Rights Reserved. Lembaga Pengelola Zakat, Infaq & Sedekah Terpercaya.
        </div>
    </footer>

    <!-- SCRIPT (RINGAN & TANPA DEPENDENSI) -->
    <script>
        window.addEventListener('scroll', function() {
            const navbarWrapper = document.getElementById('navbarWrapper');
            if (navbarWrapper) {
                if (window.scrollY > 30) {
                    navbarWrapper.classList.add('scrolled');
                } else {
                    navbarWrapper.classList.remove('scrolled');
                }
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            // Mobile navigation toggle
            const mobileToggle = document.getElementById('mobileToggle');
            const navLinks = document.querySelector('.pln-nav-links');
            const mobileOverlay = document.getElementById('mobileOverlay');

            if (mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                    if (mobileOverlay) mobileOverlay.classList.toggle('active');
                    this.classList.toggle('active');
                    if (this.classList.contains('active')) {
                        this.innerHTML = '<i class="fa-solid fa-xmark"></i>';
                    } else {
                        this.innerHTML = '<i class="fa-solid fa-bars"></i>';
                    }
                });

                if (mobileOverlay) {
                    mobileOverlay.addEventListener('click', function() {
                        navLinks.classList.remove('active');
                        mobileOverlay.classList.remove('active');
                        mobileToggle.classList.remove('active');
                        mobileToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
                    });
                }
            }

            // Scroll reveal observer
            const observerOptions = { root: null, rootMargin: '0px 0px -50px 0px', threshold: 0.1 };
            if (window.IntersectionObserver) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('active'); });
                }, observerOptions);
                document.querySelectorAll('.reveal-up, .reveal-scale').forEach(el => observer.observe(el));
            }

            // ==========================================
            // LOGIKA INTERAKTIF "MUAT LEBIH BANYAK"
            // Diselaraskan untuk masing-masing kategori
            // ==========================================
            const currentCategoryKey = "{{ $catKey }}";
            const totalDatabase = {{ (int) str_replace('.', '', $statDonors) }};

            // Database batch donatur lanjutan yang kaya dan relevan per kategori
            const batchDatabase = {
                'zakat': [
                    [
                        { date: '13 Okt 2023', name: 'dr. Ahmad Fauzi', initials: 'AF', theme: 'theme-navy', msg: 'Zakat profesi bulanan, semoga berkah bagi yang berhak', nominal: 'Rp 1.500.000' },
                        { date: '13 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Titipan zakat maal untuk asnaf fakir miskin', nominal: 'Rp 350.000' },
                        { date: '12 Okt 2023', name: 'Hj. Nurhayati Batam', initials: 'HN', theme: 'theme-purple', msg: 'Zakat emas tahunan keluarga besar Nurhayati', nominal: 'Rp 2.000.000' },
                        { date: '12 Okt 2023', name: 'Komunitas Pegawai PLN', initials: 'KP', theme: 'theme-blue', msg: 'Zakat penghasilan kolektif unit transmisi', nominal: 'Rp 3.500.000' },
                        { date: '11 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 150.000' }
                    ],
                    [
                        { date: '11 Okt 2023', name: 'Bapak Hendra Wijaya', initials: 'HW', theme: 'theme-navy', msg: 'Zakat perniagaan semoga usaha berkah dan lancar', nominal: 'Rp 1.000.000' },
                        { date: '10 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Bismillah menyucikan harta keluarga', nominal: 'Rp 500.000' },
                        { date: '10 Okt 2023', name: 'PT Mitra Sukses Batam', initials: 'MS', theme: 'theme-blue', msg: 'Zakat perusahaan untuk kemaslahatan masyarakat', nominal: 'Rp 5.000.000' },
                        { date: '09 Okt 2023', name: 'Ibu Rahmawati', initials: 'RW', theme: 'theme-amber', msg: 'Zakat tabungan haji, semoga berkah dunia akhirat', nominal: 'Rp 700.000' },
                        { date: '09 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 200.000' }
                    ]
                ],
                'infaq': [
                    [
                        { date: '13 Okt 2023', name: 'Bpk. Fajar Ramadhan', initials: 'FR', theme: 'theme-navy', msg: 'Infaq pembangunan sumur bor pesisir Batam', nominal: 'Rp 1.000.000' },
                        { date: '13 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Infaq jariyah untuk penerangan musholla pulau', nominal: 'Rp 250.000' },
                        { date: '12 Okt 2023', name: 'Ibu Hj. Aminah', initials: 'HA', theme: 'theme-purple', msg: 'Infaq pengadaan Al-Quran dan karpet ibadah', nominal: 'Rp 1.500.000' },
                        { date: '12 Okt 2023', name: 'Mitra Sinergi PLN', initials: 'MS', theme: 'theme-blue', msg: 'Infaq csr sarana air bersih masyarakat dhuafa', nominal: 'Rp 4.000.000' },
                        { date: '11 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 100.000' }
                    ],
                    [
                        { date: '11 Okt 2023', name: 'Keluarga Bpk. Santoso', initials: 'KS', theme: 'theme-amber', msg: 'Infaq berkah subuh untuk sarana wudhu jamaah', nominal: 'Rp 750.000' },
                        { date: '10 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Semoga menjadi amal jariyah yang abadi', nominal: 'Rp 300.000' },
                        { date: '10 Okt 2023', name: 'Komunitas Gowes Batam', initials: 'GB', theme: 'theme-blue', msg: 'Infaq aksi peduli sosial pesisir pulau terluar', nominal: 'Rp 2.200.000' },
                        { date: '09 Okt 2023', name: 'Ibu Ratna Juwita', initials: 'RJ', theme: 'theme-navy', msg: 'Infaq untuk listrik pesantren dhuafa', nominal: 'Rp 500.000' },
                        { date: '09 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 150.000' }
                    ]
                ],
                'sedekah': [
                    [
                        { date: '13 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Sedekah subuh, doa tolak bala dan kesehatan keluarga', nominal: 'Rp 100.000' },
                        { date: '13 Okt 2023', name: 'Ibu Sri Wahyuni', initials: 'SW', theme: 'theme-amber', msg: 'Sedekah makan siang santri dan anak yatim', nominal: 'Rp 600.000' },
                        { date: '12 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 50.000' },
                        { date: '12 Okt 2023', name: 'Bapak Doni Kurniawan', initials: 'DK', theme: 'theme-navy', msg: 'Sedekah beras untuk janda lansia pesisir', nominal: 'Rp 800.000' },
                        { date: '11 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 100.000' }
                    ],
                    [
                        { date: '11 Okt 2023', name: 'Keluarga Ibu Fatimah', initials: 'KF', theme: 'theme-purple', msg: 'Sedekah jumat berkah untuk kaum dhuafa', nominal: 'Rp 450.000' },
                        { date: '10 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Bismillah sedekah untuk kelapangan rezeki', nominal: 'Rp 200.000' },
                        { date: '10 Okt 2023', name: 'Majelis Taklim Khairunnisa', initials: 'MT', theme: 'theme-blue', msg: 'Sedekah patungan santunan anak yatim Batam', nominal: 'Rp 3.000.000' },
                        { date: '09 Okt 2023', name: 'Bapak Gunawan', initials: 'BG', theme: 'theme-navy', msg: 'Sedekah wujud syukur atas nikmat kesehatan', nominal: 'Rp 500.000' },
                        { date: '09 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 50.000' }
                    ]
                ],
                'pendidikan': [
                    [
                        { date: '13 Okt 2023', name: 'Ibu Dr. Maya Kartika', initials: 'MK', theme: 'theme-purple', msg: 'Beasiswa SPP untuk 2 anak yatim berprestasi', nominal: 'Rp 1.500.000' },
                        { date: '13 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Semoga kelak adik-adik jadi anak sholeh dan pintar', nominal: 'Rp 250.000' },
                        { date: '12 Okt 2023', name: 'Bapak Rio Pratama', initials: 'RP', theme: 'theme-navy', msg: 'Bantuan paket buku dan alat tulis santri pesisir', nominal: 'Rp 750.000' },
                        { date: '12 Okt 2023', name: 'Komunitas Sahabat Guru', initials: 'SG', theme: 'theme-blue', msg: 'Dukungan fasilitas belajar madrasah terpencil', nominal: 'Rp 2.800.000' },
                        { date: '11 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 100.000' }
                    ],
                    [
                        { date: '11 Okt 2023', name: 'Keluarga Bpk. Gunadi', initials: 'KG', theme: 'theme-amber', msg: 'Sedekah jariyah pendidikan santri tahfidz Quran', nominal: 'Rp 1.000.000' },
                        { date: '10 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Semoga berkah dan mencetak generasi Qurani', nominal: 'Rp 300.000' },
                        { date: '10 Okt 2023', name: 'PT Telaga Energi', initials: 'TE', theme: 'theme-blue', msg: 'Beasiswa pendidikan pesisir LAZIS PLN Batam', nominal: 'Rp 5.000.000' },
                        { date: '09 Okt 2023', name: 'Ibu Nurul Aini', initials: 'NA', theme: 'theme-navy', msg: 'Paket seragam dan sepatu sekolah anak yatim', nominal: 'Rp 600.000' },
                        { date: '09 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 150.000' }
                    ]
                ],
                'kesehatan': [
                    [
                        { date: '13 Okt 2023', name: 'Keluarga Bpk. Anshori', initials: 'KA', theme: 'theme-amber', msg: 'Doa kesembuhan orang tua kami yang sedang rawat inap', nominal: 'Rp 1.000.000' },
                        { date: '13 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Bantuan biaya tebus resep obat pasien dhuafa', nominal: 'Rp 300.000' },
                        { date: '12 Okt 2023', name: 'dr. Sarah Nabila', initials: 'SN', theme: 'theme-purple', msg: 'Infaq obat-obatan untuk layanan klinik keliling', nominal: 'Rp 1.500.000' },
                        { date: '12 Okt 2023', name: 'Relawan Medis Batam', initials: 'RM', theme: 'theme-blue', msg: 'Operasional bahan habis pakai ambulans laut', nominal: 'Rp 3.000.000' },
                        { date: '11 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 200.000' }
                    ],
                    [
                        { date: '11 Okt 2023', name: 'Bapak Tri Wibowo', initials: 'TW', theme: 'theme-navy', msg: 'Bantuan biaya tindakan operasi pasien dhuafa', nominal: 'Rp 1.200.000' },
                        { date: '10 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: 'Semoga saudara-saudara kita lekas diberikan kesembuhan', nominal: 'Rp 500.000' },
                        { date: '10 Okt 2023', name: 'Komunitas Apoteker Peduli', initials: 'AP', theme: 'theme-blue', msg: 'Paket vitamin dan obat gratis kaum lansia', nominal: 'Rp 2.500.000' },
                        { date: '09 Okt 2023', name: 'Ibu Widya Astuti', initials: 'WA', theme: 'theme-amber', msg: 'Sedekah kesehatan untuk perawatan pasien stroke dhuafa', nominal: 'Rp 750.000' },
                        { date: '09 Okt 2023', name: 'Hamba Allah', initials: 'HA', theme: 'theme-green', msg: '', nominal: 'Rp 100.000' }
                    ]
                ]
            };

            const additionalDonors = batchDatabase[currentCategoryKey] || batchDatabase['zakat'];

            const btnLoadMore = document.getElementById('btnLoadMore');
            const btnLoadText = document.getElementById('btnLoadText');
            const tableBody = document.getElementById('donasiTableBody');
            const visibleDonorCount = document.getElementById('visibleDonorCount');
            const currentLoadedLabel = document.getElementById('currentLoadedLabel');
            const loadProgressBar = document.getElementById('loadProgressBar');
            const allLoadedMessage = document.getElementById('allLoadedMessage');

            let currentBatch = 0;
            let currentTotalLoaded = 5;

            if (btnLoadMore) {
                btnLoadMore.addEventListener('click', function() {
                    if (currentBatch >= additionalDonors.length) {
                        return;
                    }

                    // 1. Tampilkan state loading
                    btnLoadMore.classList.add('is-loading');
                    btnLoadText.textContent = 'Memuat Data Donatur...';

                    // 2. Simulasi proses pemuatan data yang cepat & mulus (400ms)
                    setTimeout(function() {
                        const batchData = additionalDonors[currentBatch];

                        batchData.forEach(function(donor) {
                            const tr = document.createElement('tr');
                            tr.className = 'row-fade-in';

                            const messageHtml = donor.msg 
                                ? `<div class="donor-msg-bubble"><i class="fa-solid fa-quote-left"></i><span>"${donor.msg}"</span></div>`
                                : `<span class="donor-msg-empty"><i class="fa-solid fa-heart"></i> Mendoakan dalam hening</span>`;

                            tr.innerHTML = `
                                <td class="col-date">
                                    <div class="date-badge">
                                        <i class="fa-regular fa-calendar-check"></i>
                                        <span>${donor.date}</span>
                                    </div>
                                </td>
                                <td class="col-donor">
                                    <div class="donor-identity">
                                        <div class="donor-avatar ${donor.theme}">${donor.initials}</div>
                                        <div class="donor-info-block">
                                            <span class="donor-name-text">${donor.name}</span>
                                            <span class="donor-verified-badge"><i class="fa-solid fa-circle-check"></i> Donatur Terverifikasi</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-msg">
                                    ${messageHtml}
                                </td>
                                <td class="col-nominal nominal-cell">
                                    <span class="nominal-amount">${donor.nominal}</span>
                                    <span class="nominal-status-tag">Terkonfirmasi</span>
                                </td>
                            `;

                            tableBody.appendChild(tr);
                        });

                        currentBatch++;
                        currentTotalLoaded += batchData.length;

                        // Perbarui teks indikator & progress bar
                        visibleDonorCount.textContent = currentTotalLoaded;
                        currentLoadedLabel.textContent = currentTotalLoaded;
                        
                        const progressPercent = Math.min(Math.round((currentTotalLoaded / totalDatabase) * 100 * 3), 100);
                        loadProgressBar.style.width = Math.max(progressPercent, 40) + '%';

                        // Kembalikan tombol ke keadaan semula
                        btnLoadMore.classList.remove('is-loading');
                        btnLoadText.textContent = 'Muat Donatur Lainnya';

                        // Jika semua batch telah selesai dimuat
                        if (currentBatch >= additionalDonors.length) {
                            btnLoadMore.style.display = 'none';
                            if (allLoadedMessage) {
                                allLoadedMessage.style.display = 'inline-flex';
                            }
                            loadProgressBar.style.width = '100%';
                        }
                    }, 400);
                });
            }
        });
    </script>
</body>
</html>
